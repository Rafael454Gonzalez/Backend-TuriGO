<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\MediaMorph;
use Illuminate\Http\JsonResponse;

class MediaController extends Controller
{
    public function index(string $modelType, int $modelId): JsonResponse
    {
        $modelType = str_replace('-', '\\', $modelType);
        $modelType = 'App\\Models\\' . ucfirst($modelType);

        $items = MediaMorph::with('multimedia')
            ->where('model_type', $modelType)
            ->where('model_id', $modelId)
            ->get()
            ->mapWithKeys(function ($morph) {
                return [$morph->role => $morph->multimedia];
            });

        return $this->success($items);
    }
}
