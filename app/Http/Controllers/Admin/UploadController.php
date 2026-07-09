<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\UploadService;
use App\Http\Requests\Admin\UploadFileRequest;
use Illuminate\Http\JsonResponse;

class UploadController extends Controller
{
    public function __construct(
        private readonly UploadService $uploadService
    ) {}

    public function upload(UploadFileRequest $request): JsonResponse
    {
        $result = $this->uploadService->upload(
            $request->file('file'),
            $request->only('tipo', 'nombre')
        );

        return $this->success($result, 'Archivo subido exitosamente');
    }
}
