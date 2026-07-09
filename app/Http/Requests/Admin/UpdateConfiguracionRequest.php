<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateConfiguracionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'configs' => 'required|array|min:1',
            'configs.*.id' => 'required|exists:configuraciones,id',
            'configs.*.valor' => 'required',
            'configs.*.recurso_id' => 'nullable|exists:App\Models\BibliotecaMultimedia,id',
        ];
    }
}
