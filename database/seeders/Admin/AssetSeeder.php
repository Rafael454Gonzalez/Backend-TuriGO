<?php

namespace Database\Seeders\Admin;

use App\Models\BibliotecaMultimedia;
use App\Models\Configuracion;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class AssetSeeder extends Seeder
{
    public function run(): void
    {
        $frontendAssets = realpath(__DIR__ . '/../../../../frontend-TuriGo/assets');
        $destDir = storage_path('app/public/biblioteca');

        $assets = [
            ['file' => 'logo_turigo.png', 'nombre' => 'Logo TuriGo', 'slug' => 'logo-turigo', 'tags' => ['logo', 'branding'], 'ordem' => 1],
            ['file' => 'fondo_login.png', 'nombre' => 'Fondo Login', 'slug' => 'fondo-login', 'tags' => ['fondo', 'auth'], 'ordem' => 2],
        ];

        foreach ($assets as $asset) {
            $sourcePath = $frontendAssets . '/' . $asset['file'];
            $destPath = $destDir . '/' . $asset['file'];

            if (!File::exists($sourcePath)) {
                echo "WARNING: Source file not found: {$sourcePath}" . PHP_EOL;
                continue;
            }

            File::copy($sourcePath, $destPath);

            $recurso = BibliotecaMultimedia::firstOrCreate(
                ['slug' => $asset['slug']],
                [
                    'nombre' => $asset['nombre'],
                    'tipo' => 'imagen',
                    'valor' => '',
                    'archivo' => 'biblioteca/' . $asset['file'],
                    'tags' => $asset['tags'],
                    'orden' => $asset['ordem'],
                    'activo' => true,
                ]
            );

            echo "Created: {$recurso->slug}" . PHP_EOL;
        }

        $logo = BibliotecaMultimedia::where('slug', 'logo-turigo')->first();
        $fondo = BibliotecaMultimedia::where('slug', 'fondo-login')->first();

        if ($logo && !Configuracion::where('clave', 'logo_principal')->exists()) {
            Configuracion::create([
                'grupo' => 'branding',
                'clave' => 'logo_principal',
                'tipo' => 'recurso',
                'recurso_id' => $logo->id,
                'valor' => ['value' => ''],
                'activo' => true,
            ]);
            echo "Created config: branding.logo_principal" . PHP_EOL;
        }

        if ($fondo && !Configuracion::where('clave', 'fondo_login')->exists()) {
            Configuracion::create([
                'grupo' => 'branding',
                'clave' => 'fondo_login',
                'tipo' => 'recurso',
                'recurso_id' => $fondo->id,
                'valor' => ['value' => ''],
                'activo' => true,
            ]);
            echo "Created config: branding.fondo_login" . PHP_EOL;
        }
    }
}
