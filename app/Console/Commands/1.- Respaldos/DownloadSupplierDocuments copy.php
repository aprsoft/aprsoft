<?php

namespace App\Console\Commands;

use Illuminate\Support\Facades\Log;
use Illuminate\Console\Command;
use App\Jobs\DescargarDocumentosProveedoresJob;
use App\Jobs\getDocumentsSupplierJob;
use App\Services\Dte\Get\DteGetManager;

class DownloadSupplierDocuments extends Command
{
  

    /**
     * El nombre y firma del comando.
     */
    protected $signature = 'descargarDocumentos:proveedores {fecha? : Fecha de inicio formato YYYY-MM-DD}';

    /**
     * La descripción del comando.
     */
    protected $description = 'Procesa documentos de proveedores en segundo plano, por páginas';

    /**
     * Ejecuta el comando.
     */
    public function handle()
    {

         try {
            $fecha = $this->argument('fecha') ?? now()->format('Y-m-d');
            $this->info("Iniciando procesamiento de documentos desde la fecha: $fecha");
 
            $dte = new DteGetManager();  
            $primeraPagina = $dte->getDocumentsSupplier(1,$fecha);
          

            if (is_null($primeraPagina)) {
                $this->warn("No se encontraron documentos desde la fecha: $fecha");
                return Command::SUCCESS;
            }

            $totalPaginas = $primeraPagina->last_page;

            $this->info("Se detectaron $totalPaginas páginas de documentos. Despachando Jobs...");

            for ($i = 1; $i <= $totalPaginas; $i++) {
                getDocumentsSupplierJob::dispatchSync($i, $fecha);
            }

            $this->info("Todos los trabajos fueron despachados correctamente.");

            return Command::SUCCESS;

        } catch (\Throwable $e) {
            Log::error('Error en job ProcesarDocumentosProveedorJob: ' . $e->getMessage());
            throw $e; // para que Laravel lo marque como fallido si sigue fallando
        }


        
    }
}
