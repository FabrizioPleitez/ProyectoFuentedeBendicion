<?php

namespace Database\Seeders;

use App\Models\CategoriaEgreso;
use App\Models\Configuracion;
use App\Models\CuentaFinanciera;
use App\Models\MetodoPago;
use App\Models\MotivoAnulacion;
use App\Models\TipoIngreso;
use Illuminate\Database\Seeder;

class CatalogosFinancierosSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->tiposIngreso() as $nombre) {
            TipoIngreso::firstOrCreate(['nombre' => $nombre], [
                'activo' => true,
                'requiere_miembro' => str_starts_with(strtolower($nombre), 'diezmo') || str_contains(strtolower($nombre), 'pacto'),
            ]);
        }

        foreach ($this->categoriasEgreso() as $nombre) {
            CategoriaEgreso::firstOrCreate(['nombre' => $nombre], ['activo' => true]);
        }

        foreach ($this->metodosPago() as $nombre) {
            MetodoPago::firstOrCreate(['nombre' => $nombre], ['activo' => true]);
        }

        $motivos = ['Error de registro', 'Documento incorrecto', 'Duplicado', 'Corrección financiera'];
        foreach ($motivos as $nombre) {
            MotivoAnulacion::firstOrCreate(['nombre' => $nombre], ['activo' => true]);
        }

        Configuracion::updateOrCreate(
            ['clave' => 'nombre_iglesia'],
            ['valor' => 'Iglesia Fuente de Bendición', 'descripcion' => 'Nombre institucional configurable']
        );
        Configuracion::updateOrCreate(
            ['clave' => 'moneda'],
            ['valor' => 'HNL', 'descripcion' => 'Moneda principal configurable']
        );

        CuentaFinanciera::firstOrCreate(
            ['nombre' => 'Caja principal', 'tipo_cuenta' => 'caja'],
            [
                'saldo_inicial' => 0,
                'fecha_saldo_inicial' => now()->toDateString(),
                'activo' => true,
            ]
        );
    }

    private function tiposIngreso(): array
    {
        return [
            'Diezmo mensual',
            'Diezmo de negocio',
            'Ofrenda general',
            'Ofrenda de pacto',
            'Donaciones',
            'Actividades',
            'Otros ingresos',
        ];
    }

    private function categoriasEgreso(): array
    {
        return [
            'Servicios públicos',
            'Mantenimiento',
            'Ayuda social',
            'Materiales',
            'Actividades',
            'Salarios',
            'Transporte',
            'Otros gastos',
        ];
    }

    private function metodosPago(): array
    {
        return ['Efectivo', 'Transferencia bancaria', 'Depósito bancario', 'Cheque', 'Otros'];
    }
}
