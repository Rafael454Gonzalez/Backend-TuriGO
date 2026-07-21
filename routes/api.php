<?php

use App\Http\Controllers\Admin\CategoriaController;
use App\Http\Controllers\Admin\ComentarioController as AdminComentarioController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LugarController as AdminLugarController;
use App\Http\Controllers\Admin\SubcategoriaController;
use App\Http\Controllers\Admin\BibliotecaMultimediaController;
use App\Http\Controllers\Admin\ConfiguracionController;
use App\Http\Controllers\Admin\MediaMorphController;
use App\Http\Controllers\Admin\ExportImportController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Cliente\FavoritoController;
use App\Http\Controllers\Public\BibliotecaController;
use App\Http\Controllers\Public\AparienciaController;
use App\Http\Controllers\Turismo\LugarController as TurismoLugarController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// ─── PÚBLICAS (con caché) ─────────────────────────────────────────
Route::get('/biblioteca', [BibliotecaController::class, 'index']);
Route::get('/biblioteca/por-tipo/{tipo}', [BibliotecaController::class, 'porTipo']);
Route::get('/biblioteca/por-tag/{tag}', [BibliotecaController::class, 'porTag']);
Route::get('/biblioteca/{slug}', [BibliotecaController::class, 'show']);
Route::get('/configuracion/grupo/{grupo}', [\App\Http\Controllers\Public\ConfiguracionController::class, 'grupo']);
Route::get('/configuracion/{clave}', [\App\Http\Controllers\Public\ConfiguracionController::class, 'clave']);
Route::get('/apariencia', [AparienciaController::class, 'index']);
Route::get('/apariencia/pantalla/{pantalla}', [AparienciaController::class, 'pantalla']);
Route::get('/media/{modelType}/{modelId}', [\App\Http\Controllers\Public\MediaController::class, 'index']);

// ─── AUTH ──────────────────────────────────────────────────────────
Route::prefix('auth')->group(function () {
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/register', [RegisterController::class, 'register']);
    Route::post('/check-username', [RegisterController::class, 'checkUsername']);
    Route::post('/check-email', [RegisterController::class, 'checkEmail']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [LoginController::class, 'logout']);
        Route::get('/perfil', [ProfileController::class, 'show']);
        Route::put('/perfil', [ProfileController::class, 'update']);
    });
});

// ─── TURISMO ───────────────────────────────────────────────────────
Route::prefix('turismo')->group(function () {
    Route::get('/categorias', [TurismoLugarController::class, 'categorias']);
    Route::get('/clima', [TurismoLugarController::class, 'clima']);
    Route::get('/ruta', [TurismoLugarController::class, 'ruta']);
    Route::get('/lugares/{id}', [TurismoLugarController::class, 'detalle']);
    Route::get('/{tipo}', [TurismoLugarController::class, 'porTipo'])
        ->whereIn('tipo', ['zonas', 'hoteles', 'restaurantes']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/lugares/{lugarId}/comentarios', [TurismoLugarController::class, 'agregarComentario']);
        Route::get('/lugares/{lugarId}/comentarios', [TurismoLugarController::class, 'comentarios']);
    });
});

// ─── FAVORITOS ─────────────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/favoritos', [FavoritoController::class, 'index']);
    Route::post('/favoritos/{lugarId}/toggle', [FavoritoController::class, 'toggle']);
    Route::get('/favoritos/{lugarId}/check', [FavoritoController::class, 'check']);
});

// ─── ADMIN ─────────────────────────────────────────────────────────
Route::prefix('admin')->middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Contenido existente
    Route::apiResource('categorias', CategoriaController::class);
    Route::apiResource('subcategorias', SubcategoriaController::class);
    Route::apiResource('lugares', AdminLugarController::class);
    Route::post('/lugares/{id}/toggle-status', [AdminLugarController::class, 'toggleStatus']);

    Route::get('/comentarios/pendientes', [AdminComentarioController::class, 'pendientes']);
    Route::post('/comentarios/{id}/aprobar', [AdminComentarioController::class, 'aprobar']);
    Route::post('/comentarios/{id}/rechazar', [AdminComentarioController::class, 'rechazar']);
    Route::delete('/comentarios/{id}', [AdminComentarioController::class, 'destroy']);

    // Biblioteca Multimedia
    Route::get('/biblioteca', [BibliotecaMultimediaController::class, 'index']);
    Route::post('/biblioteca', [BibliotecaMultimediaController::class, 'store']);
    Route::get('/biblioteca/{id}', [BibliotecaMultimediaController::class, 'show']);
    Route::put('/biblioteca/{id}', [BibliotecaMultimediaController::class, 'update']);
    Route::delete('/biblioteca/{id}', [BibliotecaMultimediaController::class, 'destroy']);
    Route::post('/biblioteca/{id}/toggle', [BibliotecaMultimediaController::class, 'toggle']);
    Route::post('/biblioteca/upload', [BibliotecaMultimediaController::class, 'upload']);

    // Apariencia / Branding
    Route::put('/apariencia/branding', function (\Illuminate\Http\Request $req) {
        return app(\App\Http\Controllers\Admin\ConfiguracionController::class)->actualizarGrupo($req, 'branding');
    });
    Route::put('/apariencia/tema', function (\Illuminate\Http\Request $req) {
        return app(\App\Http\Controllers\Admin\ConfiguracionController::class)->actualizarGrupo($req, 'tema');
    });

    // Configuración
    Route::get('/configuracion', [ConfiguracionController::class, 'index']);
    Route::put('/configuracion', [ConfiguracionController::class, 'update']);
    Route::get('/configuracion/{id}/historial', [ConfiguracionController::class, 'historial']);
    Route::post('/configuracion/{id}/restaurar', [ConfiguracionController::class, 'restaurar']);

    // Media Morph
    Route::post('/media/asociar', [MediaMorphController::class, 'asociar']);
    Route::delete('/media/desasociar', [MediaMorphController::class, 'desasociar']);

    // Export / Import
    Route::get('/configuracion/exportar', [ExportImportController::class, 'exportar']);
    Route::post('/configuracion/importar', [ExportImportController::class, 'importar']);

    // Upload genérico
    Route::post('/upload', [\App\Http\Controllers\Admin\UploadController::class, 'upload']);
});
