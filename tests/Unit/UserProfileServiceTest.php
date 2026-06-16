<?php

namespace Tests\Feature\Services;

use Tests\TestCase;
use App\Models\User;
use App\Services\UserProfileService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;

class UserProfileServiceTest extends TestCase
{
    use RefreshDatabase;

    protected $service;
    protected $disk;
    protected $directory;
    protected $storageDir;
    protected $uploadDirectory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->disk = 'public';
        $this->directory = 'images';
        $this->storageDir = 'profile';
        $this->uploadDirectory = "{$this->directory}/{$this->storageDir}";

        Storage::fake($this->disk);

        // Setup configuration parameters
        Config::set('image_upload.disk', $this->disk);
        Config::set('image_upload.path', $this->directory);
        Config::set('image_upload.directory.profile_image', $this->storageDir);


        $this->service = new UserProfileService();
    }

    public function test_create_saves_profile_without_image(): void
    {
        $user = User::factory()->create();
        $data = ['age' => 25, 'bio' => 'Hello World', 'extra_field' => 'ignored'];

        $this->service->create($user, $data);

        $this->assertDatabaseHas('profiles', [
            'user_id' => $user->id,
            'age' => 25,
            'bio' => 'Hello World',
        ]);
    }

    public function test_update_modifies_profile_without_changing_image(): void
    {
        $user = User::factory()->create();
        $user->profile()->update(['profile_image' => 'old.jpg']);

        $this->service->update($user, ['age' => 26, 'bio' => 'Updated bio']);

        $this->assertDatabaseHas('profiles', [
            'user_id' => $user->id,
            'age' => 26,
            'bio' => 'Updated bio',
            'profile_image' => 'old.jpg',
        ]);
    }

    public function test_update_replaces_image_and_deletes_old_file(): void
    {
        // Ensure ID > 12 to trigger deletion criteria
        $user = User::factory()->create(['id' => 15, 'name' => 'John Doe']);

        // Create an old file in fake storage
        Storage::disk($this->disk)->put($this->uploadDirectory . '/old_image.jpg', 'content');

        $user->profile()->update([
            'profile_image' => 'old_image.jpg'
        ]);

        $newFile = UploadedFile::fake()->image('testing.jpg');

        $this->service->update($user, ['age' => 20, 'profile_image' => $newFile]);

        $user->load('profile');
        $newFileName = $user->profile->profile_image;

        // Verify database updated
        $this->assertEquals($newFileName, $user->profile->profile_image);

        // Verify new file exists, old file is purged
        Storage::disk($this->disk)->assertExists($this->uploadDirectory . '/' . $newFileName);
        Storage::disk($this->disk)->assertMissing($this->uploadDirectory . '/old_image.jpg');
    }

    public function test_update_does_not_delete_seeder_image(): void
    {
        // ID <= 12 and name matches image format rules
        $user = User::factory()->create(['id' => 5, 'name' => 'John']);

        Storage::disk($this->disk)->put($this->uploadDirectory . '/john.jpg', 'content');

        $user->profile()->update([
            'profile_image' => 'john.jpg'
        ]);

        $newFile = UploadedFile::fake()->image('testing.jpg');

        $this->service->update($user, ['profile_image' => $newFile]);

        // Seeder file must still exist
        Storage::disk($this->disk)->assertExists($this->uploadDirectory . '/john.jpg');
    }
}
