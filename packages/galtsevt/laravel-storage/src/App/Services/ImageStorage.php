<?php

namespace Galtsevt\LaravelStorage\App\Services;

use Illuminate\Support\Facades\File;
use Intervention\Image\Encoders\{AutoEncoder, WebpEncoder};
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Imagick\Driver as ImagickDriver;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\Interfaces\{EncodedImageInterface, EncoderInterface, ImageInterface};
use Illuminate\Support\Facades\Storage;
class ImageStorage
{
    protected ?ImageInterface $image = null;
    protected ?\Illuminate\Http\UploadedFile $originalFile = null;
    protected EncoderInterface $encoder;
    protected string $name;
    protected string $mainPath = 'app' . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'images';

    protected int $originWidth;
    protected int $thumbnailWidth;
    protected bool $progressive = false;

    public function __construct(int $originWidth = null, int $thumbnailWidth = null)
    {
        $this->originWidth = $originWidth ?? config('laravel-storage.default.width.origin', 1800);
        $this->thumbnailWidth = $this->thumbnailWidth ?? config('laravel-storage.default.width.thumbnail', 500);
    }

    public function load($image, int $quality = 90): static
    {
        // Check if it's an SVG file before processing with Intervention Image
        if ($image instanceof \Illuminate\Http\UploadedFile && $image->getClientOriginalExtension() === 'svg') {
            $this->originalFile = $image;
            return $this;
        }

        $manager = new ImageManager(extension_loaded('imagick') ? new ImagickDriver() : new GdDriver());
        $this->image = $manager->read($image);

        if (config('laravel-storage.progressive_image')) {
            $this->progressive = true;
            $this->encoder = new WebpEncoder($quality);
            $this->image->toWebp();
        } else
            $this->encoder = new AutoEncoder($quality);
        return $this;
    }

    public function resize(?int $width = null, ?int $height = null): static
    {
        // Skip resizing for SVG files
        if ($this->originalFile instanceof \Illuminate\Http\UploadedFile && $this->originalFile->getClientOriginalExtension() === 'svg') {
            return $this;
        }

        if ($width || $height)
            $this->image->scaleDown($width, $height);
        return $this;
    }

    public function crop(int $width, int $height, int $offsetX = 0, int $offsetY = 0): static
    {
        // Skip cropping for SVG files
        if ($this->originalFile instanceof \Illuminate\Http\UploadedFile && $this->originalFile->getClientOriginalExtension() === 'svg') {
            return $this;
        }

        $this->image->crop($width, $height, $offsetX, $offsetY);
        return $this;
    }

    public function optimizeResolution(): static
    {
        // Skip optimization for SVG files
        if ($this->originalFile instanceof \Illuminate\Http\UploadedFile && $this->originalFile->getClientOriginalExtension() === 'svg') {
            return $this;
        }

        if ($this->image->width() > $this->originWidth)
            $this->resize($this->originWidth);
        return $this;
    }

    protected function getExtension(): string
    {
        // Handle SVG files
        if ($this->originalFile instanceof \Illuminate\Http\UploadedFile && $this->originalFile->getClientOriginalExtension() === 'svg') {
            return '.svg';
        }

        if ($this->progressive)
            return '.webp';
        if ($this->image->origin()->mediaType()) {
            $mediaType = $this->image->origin()->mediaType();
        } else {
            $encodedImage = $this->image->encode($this->encoder);
            $mediaType = $encodedImage->mediaType();
        }
        return match ($mediaType) {
            'image/jpeg' => '.jpg',
            'image/png' => '.png',
            'image/gif' => '.gif',
            'image/webp' => '.webp',
            'image/svg+xml' => '.svg',
            default => '.jpeg',
        };
    }

    protected function getName(): string
    {
        return $this->name ?? ($this->name = uniqid() . '_download' . $this->getExtension());
    }

    public function getPath(string $path, bool $isThumbnail = false): string
    {
        $dir = storage_path(
            $this->mainPath . DIRECTORY_SEPARATOR . $path . DIRECTORY_SEPARATOR . ($isThumbnail ? 'thmb' : 'full')
        );

        if (!File::exists($dir))
            File::makeDirectory($dir, 0755, true);

        return $dir;
    }


    public function save(string $path, bool $withThumbnail = true): bool|string
    {
        // Handle SVG files
        if ($this->originalFile instanceof \Illuminate\Http\UploadedFile && $this->originalFile->getClientOriginalExtension() === 'svg') {
            $name = uniqid() . '.svg';
            $fullPath = 'images/' . $path . '/' . $name;
            $this->originalFile->storeAs(
                'images/' . $path . '/full',
                $name,
                'public'
            );
            if ($withThumbnail) {
                // Create thumbnail directory if it doesn't exist
                $thumbnailDir = storage_path('app/public/images/' . $path . '/thmb');
                if (!File::exists($thumbnailDir)) {
                    File::makeDirectory($thumbnailDir, 0755, true);
                }
                Storage::disk('public')->copy(
                    'images/' . $path . '/full/' . $name,
                    'images/' . $path . '/thmb/' . $name
                );            }
            return $name;
        }

        // Handle regular images
        if ($this->image->save($this->getPath($path) . DIRECTORY_SEPARATOR . $this->getName())) {
            if ($withThumbnail) {
                $this->resize($this->thumbnailWidth);
                $this->image->save($this->getPath($path, true) . DIRECTORY_SEPARATOR . $this->getName());
            }
            return $this->getName();
        }
        return false;
    }

    public function delete(string $path, string $name): bool
    {
        $originImagePath = $this->getPath($path) . DIRECTORY_SEPARATOR . $name;
        $thumbnailImagePath = $this->getPath($path, true) . DIRECTORY_SEPARATOR . $name;
        if ($hasOrigin = is_file($originImagePath))
            unlink($originImagePath);
        if ($hasThumbnail = is_file($thumbnailImagePath))
            unlink($thumbnailImagePath);
        return $hasOrigin || $hasThumbnail;
    }

    public function hasImage(): bool
    {
        return (bool)$this->image || (bool)$this->originalFile;
    }

}
