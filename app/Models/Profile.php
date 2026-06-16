<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = ['bio', 'profile_image', 'age'];
    protected $appends = ['profile_image_url'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getProfileImageUrlAttribute()
    {
        if (!$this->profile_image) {
            return null;
        }

        $storageDir = config('image_upload.path');
        $profileImageDir = config('image_upload.directory.profile_image');
        $path = url("{$storageDir}/{$profileImageDir}/{$this->profile_image}");

        return $path;
    }
}
