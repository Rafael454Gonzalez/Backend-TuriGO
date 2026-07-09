<?php

namespace App\Services\Admin;

use App\Models\BibliotecaMultimedia;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BibliotecaService
{
    public function listar(array $filtros = [])
    {
        $query = BibliotecaMultimedia::query();

        if (!empty($filtros['tipo'])) {
            $query->porTipo($filtros['tipo']);
        }

        if (!empty($filtros['tag'])) {
            $query->conTag($filtros['tag']);
        }

        if (!empty($filtros['search'])) {
            $search = $filtros['search'];
            $query->where(function ($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                    ->orWhere('descripcion', 'like', "%{$search}%")
                    ->orWhere('tags', 'like', "%{$search}%");
            });
        }

        if (isset($filtros['activo'])) {
            $query->where('activo', $filtros['activo']);
        }

        $sortBy = $filtros['sort_by'] ?? 'orden';
        $sortDir = $filtros['sort_dir'] ?? 'asc';
        $query->orderBy($sortBy, $sortDir);

        $perPage = $filtros['per_page'] ?? 20;
        return $query->paginate($perPage);
    }

    public function crear(array $data): BibliotecaMultimedia
    {
        $data['activo'] = $data['activo'] ?? true;
        $data['usuario_id'] = auth()->id();

        if (!empty($data['tags']) && is_array($data['tags'])) {
            $data['tags'] = $data['tags'];
        }

        return BibliotecaMultimedia::create($data);
    }

    public function actualizar(int $id, array $data): BibliotecaMultimedia
    {
        $resource = BibliotecaMultimedia::findOrFail($id);
        $resource->update($data);
        return $resource->fresh();
    }

    public function eliminar(int $id): bool
    {
        $resource = BibliotecaMultimedia::findOrFail($id);
        return $resource->update(['activo' => false]);
    }

    public function toggleActivo(int $id): bool
    {
        $resource = BibliotecaMultimedia::findOrFail($id);
        return $resource->update(['activo' => !$resource->activo]);
    }

    public function subirArchivo(UploadedFile $file): array
    {
        $this->validarArchivo($file);

        $path = $file->store('recursos', 'public');
        $metadata = $this->getFileMetadata($file);

        if ($this->esImagen($file)) {
            $thumbnail = $this->generarThumbnail($path);
        }

        return [
            'archivo' => $path,
            'url' => Storage::disk('public')->url($path),
            'metadata' => $metadata,
            'thumbnail' => $thumbnail ?? null,
        ];
    }

    public function obtenerPorTipo(string $tipo)
    {
        return BibliotecaMultimedia::activos()->porTipo($tipo)->orderBy('orden')->get();
    }

    public function obtenerPorTag(string $tag)
    {
        return BibliotecaMultimedia::activos()->conTag($tag)->orderBy('orden')->get();
    }

    private function validarArchivo(UploadedFile $file): void
    {
        $maxSize = 10 * 1024 * 1024;
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg', 'mp4', 'pdf'];

        if ($file->getSize() > $maxSize) {
            abort(422, 'El archivo excede el tamaño máximo de 10MB.');
        }

        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, $allowed)) {
            abort(422, 'Formato de archivo no permitido. Formatos: ' . implode(', ', $allowed));
        }
    }

    private function getFileMetadata(UploadedFile $file): array
    {
        $metadata = [
            'mime' => $file->getMimeType(),
            'size' => $file->getSize(),
            'extension' => $file->getClientOriginalExtension(),
        ];

        if ($this->esImagen($file)) {
            [$width, $height] = getimagesize($file->path()) ?: [0, 0];
            $metadata['width'] = $width;
            $metadata['height'] = $height;
        }

        return $metadata;
    }

    private function esImagen(UploadedFile $file): bool
    {
        return str_starts_with($file->getMimeType(), 'image/');
    }

    private function generarThumbnail(string $path): string
    {
        $sourcePath = Storage::disk('public')->path($path);
        $thumbnailPath = 'recursos/thumbnails/' . pathinfo($path, PATHINFO_FILENAME) . '.webp';
        $thumbnailFullPath = Storage::disk('public')->path($thumbnailPath);

        $thumbDir = dirname($thumbnailFullPath);
        if (!is_dir($thumbDir)) {
            mkdir($thumbDir, 0755, true);
        }

        [$srcWidth, $srcHeight] = getimagesize($sourcePath);
        $thumbWidth = 150;
        $thumbHeight = 150;

        $srcImage = $this->createImageFromFile($sourcePath, $srcWidth, $srcHeight);
        if (!$srcImage) {
            return Storage::disk('public')->url($path);
        }

        $thumbImage = imagecreatetruecolor($thumbWidth, $thumbHeight);
        imagealphablending($thumbImage, false);
        imagesavealpha($thumbImage, true);

        imagecopyresampled($thumbImage, $srcImage, 0, 0, 0, 0, $thumbWidth, $thumbHeight, $srcWidth, $srcHeight);
        imagewebp($thumbImage, $thumbnailFullPath, 80);
        imagedestroy($srcImage);
        imagedestroy($thumbImage);

        return Storage::disk('public')->url($thumbnailPath);
    }

    private function createImageFromFile(string $path, int $width, int $height): \GdImage|false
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
