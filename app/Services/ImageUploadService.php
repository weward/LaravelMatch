<?php

namespace App\Services;

use App\Exceptions\ImageDeletionException;
use App\Exceptions\ImageStoringException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\Routing\Exception\InvalidArgumentException;

class ImageUploadService
{
    private $image;
    private $dir;
    private $fileName;
    private $filePath;

    /**
     * Process the image upload 
     * 
     * @return string 
     */
    public function save(): string
    {
        $this->fileName = $this->generateImageName();

        $path = $this->storeImage($this->fileName);

        return $path;
    }

    /**
     * Store Image
     * 
     * @param string  $fileName
     * 
     * @return string
     */
    private function storeImage($fileName): string
    {
        $this->composeFilePath($fileName);

        try {
            Storage::disk(config('image_upload.disk'))->put($this->filePath, file_get_contents($this->image));

            return $fileName;
        } catch (\Throwable $th) {
            throw new ImageStoringException();
        }

        return null;
    }

    /**
     * Delete stored image
     * 
     * @param string  $fileName 
     * 
     * @return void
     */
    public function delete($fileName = null): void
    {
        $fileName = $fileName ?? $this->fileName;

        if (!$fileName) {
            throw new ImageDeletionException("Image deletion failed. Missing fileName parameter.");
        }

        try {
            $this->composeFilePath($fileName);

            Storage::disk(config('image_upload.disk'))->delete($this->filePath);
        } catch (\Throwable $th) {
            throw new ImageDeletionException();
        }
    }

    /**
     * Generate image name
     * 
     * @return string
     */
    private function generateImageName(): string
    {
        return time() . '_' . Str::random(10) . '.' . $this->image->getClientOriginalExtension();
    }

    /**
     * Return Uploaded Image
     * 
     * @return $this 
     */
    public function getFile()
    {
        return $this->image;
    }

    /**
     * Return upload directory
     * 
     * @return $this 
     */
    public function getUploadDirectory()
    {
        return $this->dir;
    }

    /**
     * Return file path
     * 
     * @return $this 
     */
    public function getFilePath()
    {
        return $this->filePath;
    }

    /**
     * Set image file to process
     * 
     * @param string  $image 
     * 
     * @return $this 
     */
    public function file($image)
    {
        $this->image = $image;

        return $this;
    }

    /**
     * Set image file name
     * 
     * @param string  $fileName 
     * 
     * @return $this 
     */
    public function fileName($fileName)
    {
        $this->fileName = $fileName;

        return $this;
    }


    /**
     * Set upload directory
     * 
     * @param string  $dir  The upload sub-directory
     * 
     * @return $this 
     */
    public function directory($dir)
    {
        $this->dir = $dir;

        return $this;
    }

    /**
     * Compose and set actual file path
     * 
     * @param string  $fileName 
     * 
     * @return string 
     */
    private function composeFilePath($fileName = null): void
    {
        $fileName = $fileName ?? $this->fileName;

        if (!$fileName) {
            throw new InvalidArgumentException("The image fileName parameter is missing.");
        }

        $storageDir = config('image_upload.path');

        if (!$storageDir) {
            throw new InvalidArgumentException("The storageDir parameter is not set.");
        }

        $storagePath = ($this->dir) ? "{$storageDir}/{$this->dir}" : $storageDir;
        $filePath = "{$storagePath}/{$fileName}";

        $this->setFilePath($filePath);
    }

    /**
     * Set actual file path
     * 
     * @param string  $filePath
     */
    private function setFilePath($filePath)
    {
        $this->filePath = $filePath;
    }
}
