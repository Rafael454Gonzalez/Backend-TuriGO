<?php

namespace App\Services\Admin;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UploadService
{
    public function upload(UploadedFile $file, array $options = []): array
    {
        $this->validateFile($file);

        $disk = $options['disk'] ?? 'public';
        $directory = $options['directory'] ?? 'uploads';
        $path = $file->store($directory, $disk);

        $result = [
            'path' => $path,
            'url' => Storage::disk($disk)->url($path),
            'mime' => $file->getMimeType(),
            'size' => $file->getSize(),
            'extension' => $file->getClientOriginalExtension(),
            'original_name' => $file->getClientOriginalName(),
        ];

        if ($this->isImage($file)) {
            [$width, $height] = getimagesize($file->path()) ?: [0, 0];
            $result['width'] = $width;
            $result['height'] = $height;

            if ($options['thumbnail'] ?? true) {
                $result['thumbnail'] = $this->generateThumbnail($path, $disk);
            }
        }

        return $result;
    }

    public function generateThumbnail(string $path, string $disk = 'public'): string
    {
        $sourcePath = Storage::disk($disk)->path($path);
        $thumbnailPath = 'recursos/thumbnails/' . pathinfo($path, PATHINFO_FILENAME) . '.webp';
        $thumbnailFullPath = Storage::disk($disk)->path($thumbnailPath);

        $thumbDir = dirname($thumbnailFullPath);
        if (!is_dir($thumbDir)) {
            mkdir($thumbDir, 0755, true);
        }

        [$srcWidth, $srcHeight] = getimagesize($sourcePath);
        $thumbWidth = 150;
        $thumbHeight = 150;

        $srcImage = $this->createImage($sourcePath);
        if (!$srcImage) {
            return Storage::disk($disk)->url($path);
        }

        $thumbImage = imagecreatetruecolor($thumbWidth, $thumbHeight);
        imagealphablending($thumbImage, false);
        imagesavealpha($thumbImage, true);

        imagecopyresampled($thumbImage, $srcImage, 0, 0, 0, 0, $thumbWidth, $thumbHeight, $srcWidth, $srcHeight);
        imagewebp($thumbImage, $thumbnailFullPath, 80);
        imagedestroy($srcImage);
        imagedestroy($thumbImage);

        return Storage::disk($disk)->url($thumbnailPath);
    }

    public function validateFile(UploadedFile $file): void
    {
        $maxSize = $this->getMaxFileSize();
        $allowed = $this->getAllowedFormats();

        if ($file->getSize() > $maxSize) {
            abort(422, "El archivo excede el tamaño máximo de " . ($maxSize / 1024 / 1024) . "MB.");
        }

        $extension = strtolower($file->getClientOriginalExtension());
        $allExtensions = array_merge(...array_values($allowed));
        if (!in_array($extension, $allExtensions)) {
            abort(422, 'Formato de archivo no permitido.');
        }
    }

    public function getAllowedFormats(): array
    {
        return [
            'imagen' => ['jpg', 'jpeg', 'png', 'webp', 'gif'],
            'svg' => ['svg'],
            'video' => ['mp4', 'webm', 'mov'],
            'documento' => ['pdf', 'doc', 'docx', 'xls', 'xlsx'],
            'audio' => ['mp3', 'wav', 'ogg'],
            'archivo' => ['zip', 'rar', '7z'],
        ];
    }

    public function getMaxFileSize(): int
    {
        return 10 * 1024 * 1024;
    }

    private function isImage(UploadedFile $file): bool
    {
        return str_starts_with($file->getMimeType(), 'image/');
    }

    private function createImage(string $path): \GdImage|false
    {
        $info = getimagesize($path);
        if (!$info) return false;

        return match ($info[2]) {
            IMAGETYPE_JPEG => imagecreatefromjpeg($path),
            IMAGETYPE_PNG => imagecreatefrompng($path),
            IMAGETYPE_GIF => imagecreatefromgif($path),
            IMAGETYPE_WEBP => imagecreatefromwebp($path),
            default => false,
        };
    }
}
