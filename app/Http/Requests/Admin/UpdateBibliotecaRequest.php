<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBibliotecaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => 'sometimes|required|string|max:255',
            'tipo' => 'sometimes|required|in:imagen,icono,svg,emoji,sticker,video,documento,audio,archivo',
            'valor' => 'sometimes|required|string|max:500',
            'libreria' => 'nullable|string|max:100',
            'archivo' => 'nullable',
            'alt_text' => 'nullable|string|max:500',
            'activo' => 'nullable|boolean',
            'orden' => 'nullable|integer|min:0',
            'descripcion' => 'nullable|string|max:2000',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:100',
        ];
    }
}
