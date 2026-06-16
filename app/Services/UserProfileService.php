<?php

namespace App\Services;

use App\Exceptions\ProfileSavingException;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class UserProfileService
{
    protected $profileImageDirectory;

    public function __construct()
    {
        $this->profileImageDirectory = config('image_upload.directory.profile_image');
    }

    /**
     * Create a new user profile
     * 
     * @param User  $user 
     * @param array|null  $data  
     * 
     * @return void
     */
    public function create($user, $data = null)
    {
        $saveData = collect($data)->only([
            'age',
            'bio',
        ]);

        try {
            if (isset($data['profile_image'])) {
                $saveData['profile_image'] = $this->processProfileImage($data['profile_image']);
            }

            $user->profile()->create($saveData->all());
        } catch (\Throwable $th) {
            // Delete uploaded photo 
            $this->deleteProfileImage($saveData['profile_image'] ?? null);

            throw new ProfileSavingException("Profile creation failed.");
        }
    }

    /**
     * Update an existing user profile
     * 
     * @param User  $user 
     * @param array  $data  
     * 
     * @return void
     */
    public function update($user, $data)
    {
        $user->load(['profile']);

        $saveData = collect($data)->only([
            'age',
            'bio',
        ]);

        DB::beginTransaction();

        try {
            $oldProfileImage = $user->profile->profile_image;

            if (isset($data['profile_image'])) {
                $saveData['profile_image'] = $this->processProfileImage($data['profile_image']);
            }

            $user->profile()->update($saveData->all());
            // Delete the old profile_image file
            if ($saveData->has('profile_image') && $oldProfileImage) {
                // FOR DEMO PURPOSES LETS PREVENT THE DELETION OF SEEDED USER'S ORIGINAL PROFILE IMAGE
                $seederOriginalProfileImageName =  strtolower($user->name) .  '.jpg';
                if ($user->id > 12 || ($oldProfileImage != $seederOriginalProfileImageName)) {
                    $this->deleteProfileImage($oldProfileImage);
                }
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            // Delete uploaded photo
            $this->deleteProfileImage($saveData['profile_image'] ?? null);

            throw new ProfileSavingException("Profile update failed.");
        }
    }

    /** 
     * Process profile image upload 
     * 
     * @param UploadedFile  $uploadedImage
     * 
     * @return string|null  Actual file name
     */
    public function processProfileImage($uploadedImage = null)
    {
        if (!$uploadedImage) {
            return;
        }

        $imageUploadService = new ImageUploadService;

        $fileName = $imageUploadService
            ->file($uploadedImage)
            ->directory($this->profileImageDirectory)
            ->save();

        return $fileName;
    }

    /** 
     * Delete profile image
     * 
     * @param string  $profileImage
     * 
     * @return void|null
     */
    public function deleteProfileImage($profileImage = null)
    {
        if (!$profileImage) {
            return;
        }

        $imageUploadService = new ImageUploadService;
        $imageUploadService->directory($this->profileImageDirectory)->delete($profileImage);
    }
}
