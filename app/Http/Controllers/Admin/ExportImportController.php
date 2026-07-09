<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\ExportImportService;
use Illuminate\Http\Request;

class ExportImportController extends Controller
{
    public function __construct(
        protected ExportImportService $exportImportService
    ) {}

    public function exportar()
    {
        $data = $this->exportImportService->exportarConfiguraciones();
        return response()->json($data, 200, [
            'Content-Disposition' => 'attachment; filename="configuraciones-' . now()->format('Y-m-d-His') . '.json"',
        ]);
    }

    public function importar(Request $request)
    {
        $request->validate([
            'archivo' => 'required|file|mimes:json|max:5120',
        ]);

        $contenido = json_decode($request->file('archivo')->get(), true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return $this->error('El archivo JSON no es válido: ' . json_last_error_msg());
        }

        if (is_array(reset($contenido))) {
            $data = $contenido;
        } else {
            $data = $contenido['configuraciones'] ?? [$contenido];
        }

        try {
            $resultados = $this->exportImportService->importarConfiguraciones($data);
            return $this->success($resultados, 'Importación completada');
        } catch (\InvalidArgumentException $e) {
            return $this->error($e->getMessage());
        }
    }
}
