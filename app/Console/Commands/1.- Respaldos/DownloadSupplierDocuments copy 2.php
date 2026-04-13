<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Jobs\getDocumentsSupplierJob;
use App\Services\Dte\Get\DteGetManager;
use App\Models\Tenant; // modelo real del tenant

class DownloadSupplierDocuments extends Command
{
    protected $signature   = 'descargarDocumentos:proveedores {fecha? : Fecha de inicio formato YYYY-MM-DD}';
    protected $description = 'Procesa documentos de proveedores por páginas para todos los tenants';

    public function handle()
    {
        $fecha = $this->argument('fecha') ?? now()->format('Y-m-d');
        $this->info("Iniciando procesamiento de documentos desde la fecha: $fecha");

        $tenants = Tenant::all(); // iterar sobre los tenants

        if ($tenants->isEmpty()) {
            $this->warn("No hay tenants registrados.");
            return Command::SUCCESS;
        }

        foreach ($tenants as $tenant) {
            $this->info("Procesando tenant: {$tenant->id}");

            $tenant->run(function () use ($fecha) {
                $dte = new DteGetManager();
                $primeraPagina = $dte->getDocumentsSupplier(1, $fecha);

                if (is_null($primeraPagina)) {
                    $this->warn("No se encontraron documentos para tenant actual.");
                    return;
                }

                $totalPaginas = $primeraPagina->last_page ?? 1;
                $this->info("Se detectaron $totalPaginas páginas.");

                for ($i = 1; $i <= $totalPaginas; $i++) {
                    getDocumentsSupplierJob::dispatchSync($i, $fecha);
                    $this->info("Página $i procesada.");
                }
            });
        }

        $this->info("Procesamiento finalizado.");
        return Command::SUCCESS;
    }
}
