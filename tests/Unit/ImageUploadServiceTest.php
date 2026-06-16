<?php

namespace Tests\Unit;

use App\Exceptions\ImageDeletionException;
use App\Exceptions\ImageStoringException;
use App\Services\ImageUploadService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Routing\Exception\InvalidArgumentException;
use Tests\TestCase;

class ImageUploadServiceTest extends TestCase
{
    private $service;
    private $disk;
    private $storageDir;
    private $basePath;

    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->disk = 'public';
        $this->basePath = 'uploads/images';
        $this->storageDir = 'profile';
        // Prevent real filesystem changes
        Storage::fake($this->disk);
        // Setup configuration parameters
        Config::set('image_upload.disk', $this->disk);
        Config::set('image_upload.path', $this->basePath);
        Config::set('image_upload.directory.profile_image', $this->storageDir);

        $this->service = new ImageUploadService();
    }

    public function test_it_uploads_image_to_specific_subdirectory()
    {
        $file = UploadedFile::fake()->image('testing.jpg');

        $fileName = $this->service
            ->file($file)
            ->directory($this->storageDir)
            ->save();

        $expectedPath = "{$this->basePath}/{$this->storageDir}/{$fileName}";

        Storage::disk($this->disk)->assertExists($expectedPath);
        $this->assertEquals($this->storageDir, $this->service->getUploadDirectory());
        $this->assertEquals($expectedPath, $this->service->getFilePath());
    }

    public function test_it_throws_exception_if_disk_write_fails()
    {
        $file = UploadedFile::fake()->image('testing.jpg');

        Storage::shouldReceive('disk')->andThrow(new \Exception('Disk failure'));

        $this->expectException(ImageStoringException::class);

        $this->service->file($file)->save();
    }

    public function test_it_throws_exception_if_config_path_is_missing()
    {
        Config::set('image_upload.path', null);
        $file = UploadedFile::fake()->image('testing.jpg');

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('The storageDir parameter is not set.');

        $this->service->file($file)->save();
    }

    public function test_it_deletes_file_by_name()
    {
        $fileName = 'testing.jpg';

        $fullPath = "{$this->basePath}/{$this->storageDir}/{$fileName}";

        Storage::disk($this->disk)->put($fullPath, 'fake-content');
        Storage::disk($this->disk)->assertExists($fullPath);

        $this->service->directory($this->storageDir)->delete($fileName);

        Storage::disk($this->disk)->assertMissing($fullPath);
    }

    public function test_it_deletes_internally_tracked_file()
    {
        $file = UploadedFile::fake()->image('testing.jpg');

        $fileName = $this->service->directory($this->storageDir)->file($file)->save();
        $expectedPath = "{$this->basePath}/{$this->storageDir}/{$fileName}";

        Storage::disk($this->disk)->assertExists($expectedPath);
        // Same instance is on
        $this->service->delete();

        Storage::disk($this->disk)->assertMissing($expectedPath);
    }

    public function test_it_throws_exception_when_deleting_without_file_context()
    {
        $this->expectException(ImageDeletionException::class);
        $this->expectExceptionMessage('Image deletion failed. Missing fileName parameter.');

        $this->service->delete(null);
    }

    public function test_it_throws_exception_if_filesystem_deletion_fails()
    {
        Storage::shouldReceive('disk')->andThrow(new \Exception('Delete failure'));

        $this->expectException(ImageDeletionException::class);

        $this->service->delete('testing.jpg');
    }

    public function test_it_tracks_and_exposes_setters_and_getters()
    {
        $file = UploadedFile::fake()->image('testing.jpg');

        $this->service->file($file);
        $this->service->directory($this->storageDir);

        $this->assertSame($file, $this->service->getFile());
        $this->assertEquals($this->storageDir, $this->service->getUploadDirectory());
    }
}
