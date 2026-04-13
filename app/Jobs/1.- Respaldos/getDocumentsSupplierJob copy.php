<?php

namespace App\Jobs;

use App\Models\Customer;
use App\Models\Detail;
use App\Models\Document;
use App\Models\Supplier;

use Illuminate\Bus\Queueable;
use App\Models\ErrorDocumento;
use App\Models\ErrorLog;
use App\Models\Typedocument;
use App\Models\User;
use App\Services\Dte\Get\DteGetManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use App\Traits\TransaccionesDte;

class getDocumentsSupplierJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;    

    protected int $pagina;
    protected string $fecha;
  

    public function __construct(int $pagina, string $fecha)
    {
        $this->pagina = $pagina;
        $this->fecha = $fecha;
        
    }

    public function handle(): void
    {          
       
        Log::info("DescargarDocumentosProveedoresJob.ok");

        $formato = 'json';
        $dte = new DteGetManager();  
        $response = $dte->getDocumentsSupplier($this->pagina, $this->fecha);

        if (!$response) {
             ErrorLog::create([                               
                    'message'     => $response->message,        
                    'errors'      => $response,                           
                ]);

        }

        foreach ($response->data as $doc) {             
                try {
                 
                    $rutEmisor = $doc['RUTEmisor'] . '-' . $doc['DV'];                
                    $typedocument = Typedocument::where('codigo',$doc['TipoDTE'])->first();         
                               
                    $yaExiste = Document::where('folio', $doc['Folio'])
                        ->where('typedocument_id', $typedocument->id)
                        ->where('estado_documento', 'VIGENTE')
                        ->whereNotNull('supplier_id')
                        ->exists();


                    if ($yaExiste) {                       
                        Log::info("Documento proveedor ya existe: folio {$doc['Folio']}, tipo {$doc['TipoDTE']}, RUT {$rutEmisor}");
                        continue;
                    }
                    $dte =new DteGetManager();                    
                    $detalleDoc = $dte->getDetailsSupplier($rutEmisor, $doc['TipoDTE'], $doc['Folio'], $formato);  
                           
      
                    if (!isset($detalleDoc->json)) {
                        throw new \Exception("Undefined property: stdClass::\$json");
                        Log::error("Undefined property: stdClass::\$json");
                    }

                    $jsonReferencia = property_exists($detalleDoc->json, 'Referencia')
                        ? json_encode($detalleDoc->json->Referencia)
                        : null;

                    $emisor = $detalleDoc->json->Encabezado->Emisor;

                    DB::transaction(function () use ($detalleDoc, $emisor, $doc, $jsonReferencia) {
                     
                        $supplier = Supplier::firstOrCreate(
                            ['rut' => $emisor->RUTEmisor],
                            [
                                'giro_proveedor' =>  $detalleDoc->json->Encabezado->Emisor->GiroEmis?? 'POR DEFINIR',
                                'nombres' =>  $detalleDoc->json->Encabezado->Emisor->RznSoc,
                                'direccion_proveedor' =>  $detalleDoc->json->Encabezado->Emisor->DirOrigen??  'POR DEFINIR',
                                'telefono_fijo' =>  $detalleDoc->json->Encabezado->Emisor->Telefono??  'POR DEFINIR',
                                'comuna' =>  $detalleDoc->json->Encabezado->Emisor->CmnaOrigen??  'POR DEFINIR',
                                'ciudad' =>  $detalleDoc->json->Encabezado->Emisor->CiudadOrigen??  'POR DEFINIR',
                                'email_proveedor' => isset($detalleDoc->json->Encabezado->Emisor->CorreoEmisor)?$detalleDoc->json->Encabezado->Emisor->CorreoEmisor:null,
                                'Acteco' => json_encode($detalleDoc->json->Encabezado->Emisor->Acteco?? null),
                            ]                          
                        );            

                        $typedocument = Typedocument::where('codigo', $detalleDoc->json->Encabezado->IdDoc->TipoDTE)->first();

                        $document = Document::create([
                            'supplier_id' => $supplier->id,
                            'typedocument_id' => optional($typedocument)->id,
                            'folio' => $detalleDoc->json->Encabezado->IdDoc->Folio,
                            'RUTSolicita' => $detalleDoc->json->Encabezado->IdDoc->RUTSolicita?? null,
                            'fmaPago' => $detalleDoc->json->Encabezado->IdDoc->FmaPago?? 4,                         
                            'TpoTranCompra' => $detalleDoc->json->Encabezado->IdDoc->TpoTranCompra?? null,
                            'TpoTranVenta' => $detalleDoc->json->Encabezado->IdDoc->TpoTranVenta?? null,
                            'fecha' => $detalleDoc->json->Encabezado->IdDoc->FchEmis?? null,
                            'exento' => $detalleDoc->json->Encabezado->Totales->MntExe?? null,
                            'neto' => $detalleDoc->json->Encabezado->Totales->MntNeto?? null,
                            'TasaIVA' => $detalleDoc->json->Encabezado->Totales->TasaIVA?? null,
                            'iva' => $detalleDoc->json->Encabezado->Totales->IVA?? null,
                            'total' => $detalleDoc->json->Encabezado->Totales->MntTotal?? null,
                            'Referencia' => $jsonReferencia,
                            'acuses' => json_encode($doc->Acuses),
                            'estado_documento' => 'VIGENTE',
                        ]);

                        $detalles = $detalleDoc->json->Detalle ?? [];
                       

                        if (is_array($detalles) && count($detalles)) {
                            foreach ($detalles as $d) {
                                $cantidad = $d->QtyItem ?? 1;
                                $valor = $d->PrcItem ?? $d->MontoItem;
                                $neto = $d->MontoItem;

                                Detail::create([
                                    'document_id' => $document->id,
                                    'estado_detalle' => 'VIGENTE',
                                    'cantidad' => $cantidad,
                                    'valor' => $valor,
                                    'neto' => $neto,
                                    'iva' => $neto * 0.19,
                                    'total' => $neto * 1.19,
                                    'detalle' => $d->NmbItem,
                                ]);
                            }
                        } else {
                            $total = $detalleDoc->json->Encabezado->Totales->MntTotal ?? 0;
                            $neto = $total / 1.19;
                            $iva = $total - $neto;

                            Detail::create([
                                'document_id' => $document->id,
                                'estado_detalle' => 'VIGENTE',
                                'cantidad' => 1,
                                'valor' => $total,
                                'neto' => $neto,
                                'iva' => $iva,
                                'total' => $total,
                                'detalle' => 'DETALLE NO ESPECIFICADO',
                            ]);
                        }

                        Log::info("Documento folio {$doc->Folio} registrado exitosamente (página {$this->pagina})");
                    });

                    

                  
                } catch (\Throwable $e) {

                    $mensaje = $e->getMessage();
                    

                    // Log::error("Error en línea " . $e->getLine() . " del archivo " . $e->getFile());
                    // Log::error("Error procesando documento folio: {$doc->Folio}, RUT: {$rutEmisor}, tipo: {$doc->TipoDTE}, página {$this->pagina}: {$mensaje}");

                    // ErrorDocumento::create([
                    //     'folio' => $doc->Folio,
                    //     'rut_emisor' => $rutEmisor,
                    //     'tipo_dte' => $doc->TipoDTE,
                    //     'pagina' => $this->pagina,
                    //     'mensaje' => $mensaje,
                    //     'linea' => $e->getLine()?? 0,
                    // ]);
                    continue;
                }
            
        }
    }
}
