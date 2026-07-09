<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaMorph;
use Illuminate\Http\Request;

class MediaMorphController extends Controller
{
    public function asociar(Request $request)
    {
        $validated = $request->validate([
            'multimedia_id' => 'required|exists:App\Models\BibliotecaMultimedia,id',
            'model_type' => 'required|string',
            'model_id' => 'required|integer',
            'role' => 'required|string|max:50',
        ]);

        $mediaMorph = MediaMorph::asociar(
            $validated['multimedia_id'],
            $validated['model_type'],
            $validated['model_id'],
            $validated['role']
        );

        return $this->success($mediaMorph, 'Recurso asociado exitosamente');
    }

    public function desasociar(Request $request)
    {
        $validated = $request->validate([
            'multimedia_id' => 'required|exists:App\Models\BibliotecaMultimedia,id',
            'model_type' => 'required|string',
            'model_id' => 'required|integer',
            'role' => 'required|string|max:50',
        ]);

        $deleted = MediaMorph::where('multimedia_id', $validated['multimedia_id'])
            ->where('model_type', $validated['model_type'])
            ->where('model_id', $validated['model_id'])
            ->where('role', $validated['role'])
            ->delete();

        if ($deleted) {
            return $this->success(null, 'Recurso desasociado exitosamente');
        }

        return $this->error('No se encontró la asociación', 404);
    }
}
