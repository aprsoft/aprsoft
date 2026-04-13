<?php

namespace App\Jobs;

use App\Models\Detail;
use App\Models\Document;
use App\Models\Supplier;
use App\Models\Typedocument;
use App\Models\ErrorLog;
use App\Models\Payment;
use App\Services\Dte\Get\DteGetManager;
use App\Services\Dte\DteSupplierMapper;
use App\Services\Dte\DteSupplierValidator;
use App\Services\Dte\DteTypeResolver;

use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Auth;

class GetDocumentsSupplierJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected int      $pagina;
    protected string   $fecha;
    protected $document = null;

    public function __construct(int $pagina, string $fecha)
    {
        $this->pagina = $pagina;
        $this->fecha  = $fecha;   
    }

    public function handle(): void
    {
        Log::info("GetDocumentsSupplierJob iniciado", [
            'pagina' => $this->pagina,
            'fecha'  => $this->fecha,
        ]);

        $formato = 'json';
        $dteManager = new DteGetManager();

        $response = $dteManager->getDocumentsSupplier($this->pagina, $this->fecha);

        if (!$response || !$response->accepted) {
            ErrorLog::create([
                'message' => $response->message ?? 'Error desconocido al obtener documentos de proveedores',
                'errors'  => json_encode($response),
            ]);
            return;
        }

        foreach ($response->data as $doc) {

            try {
                $rutEmisor = $doc['RUTEmisor'] . '-' . $doc['DV'];

                $typedocument = Typedocument::where('codigo', $doc['TipoDTE'])->first();

                $yaExiste = Document::where('folio', $doc['Folio'])
                    ->where('typedocument_id', optional($typedocument)->id)
                    ->where('estado_documento', 'VIGENTE')
                    ->whereNotNull('supplier_id')
                    ->exists();

                if ($yaExiste) {
                    Log::info("Documento proveedor ya existe", [
                        'folio' => $doc['Folio'],
                        'tipo'  => $doc['TipoDTE'],
                        'rut'   => $rutEmisor,
                    ]);
                    continue;
                }

                // 🔹 Obtener detalle del DTE
                $detalleDoc = $dteManager->getDetailsSupplier(
                    $rutEmisor,
                    $doc['TipoDTE'],
                    $doc['Folio'],
                    $formato
                );

                if (!$detalleDoc || !$detalleDoc->accepted) {
                    throw new \Exception('No se pudo obtener detalle del DTE');
                }

                // 🔹 Validación estructural
                DteSupplierValidator::validate($detalleDoc->data);

                // 🔹 Mapeo DTE → estructura interna
                $mapped = DteSupplierMapper::map($detalleDoc->data);

                // dd($mapped);

                DB::transaction(function () use ($mapped, $doc) {

                    // =========================
                    // SUPPLIER
                    // =========================
                    $supplier = Supplier::firstOrCreate(
                        ['rut' => $mapped['emisor']['rut']],
                        [
                            'nombres'             => $mapped['emisor']['razon'],
                            'giro_proveedor'      => $mapped['emisor']['giro'],
                            'direccion_proveedor' => $mapped['emisor']['direccion'],
                            'telefono_fijo'       => $mapped['emisor']['telefono'],
                            'comuna'              => $mapped['emisor']['comuna'],
                            'ciudad'              => $mapped['emisor']['ciudad'],
                            'email_proveedor'     => $mapped['emisor']['email'],
                            'Acteco'              => json_encode($mapped['emisor']['acteco']),
                        ]
                    );

                    // =========================
                    // DOCUMENT
                    // =========================
                    $typedocument = Typedocument::where(
                        'codigo',
                        $mapped['documento']['tipo_dte']
                    )->first();

                    $document = Document::create([
                        'supplier_id'     => $supplier->id,
                        'typedocument_id' => optional($typedocument)->id,
                        'folio'           => $mapped['documento']['folio'],
                        'fecha'           => $mapped['documento']['fecha'],
                        'fmaPago' => match ($mapped['documento']['fma_pago']) {
                            1 => 'CONTADO',
                            2 => 'CRÉDITO',
                            3 => 'SIN COSTO',
                            default => 'NO INFORMADO',
                        },
                        'exento' => DteTypeResolver::isExento($mapped['documento']['tipo_dte'])
                            ? $mapped['totales']['total']
                            : null,
                        'neto'  => $mapped['totales']['neto'],
                        'iva'   => $mapped['totales']['iva'],
                        'total' => $mapped['totales']['total'],
                        'Referencia' => $mapped['referencia']
                            ? json_encode($mapped['referencia'])
                            : null,
                        'acuses' => json_encode($doc['Acuses'] ?? []),
                        'estado_documento' => 'VIGENTE',
                        'condicion_documento' => 'CONTADO',
                    ]);

                    $payment=Payment::create([
                        'typedocumentpayment_id'=>1,
                        'supplier_id'=>$supplier->id,
                        'nombre_completo'=>$supplier->fullName,
                        'estado_pago'=>'VIGENTE',
                        'tipo_movimiento'=>'EGRESO',
                        'forma_pago'=>'SIN INFORMACION',
                        'monto'=> $mapped['totales']['total'],
                        'fecha'=> $mapped['documento']['fecha'],
                    ]);                   

                       
                    $document->payment()->attach($payment,['estado_abono'=>'VIGENTE','abono'=>$document->total]);
                  

                    // =========================
                    // DETALLES
                    // =========================

                    if (empty($mapped['detalle'])) {

                        Detail::create([
                            'document_id'   => $document->id,
                            'estado_detalle'=> 'VIGENTE',
                            'cantidad'      => 1,
                            'valor'         => $document->neto,
                            'neto'          => $document->neto,
                            'iva'           =>$document->iva,
                            'total'         => $document->total,
                            'detalle' => 'SIN INFORMACION DEL PROVEEDOR',
                        ]);

                        return;
                    }


                    foreach ($mapped['detalle'] as $d) {

                        $neto = $d['MontoItem'];

                        Detail::create([
                            'document_id'   => $document->id,
                            'estado_detalle'=> 'VIGENTE',
                            'cantidad'      => $d['QtyItem'] ?? 1,
                            'valor'         => $d['PrcItem'] ?? $neto,
                            'neto'          => $neto,
                            'iva' => DteTypeResolver::isExento($mapped['documento']['tipo_dte'])
                                ? 0
                                : $neto * 0.19,
                            'total' => DteTypeResolver::isExento($mapped['documento']['tipo_dte'])
                                ? $neto
                                : $neto * 1.19,
                            'detalle' => $d['NmbItem'],
                        ]);
                    }

                    Log::info("Documento proveedor registrado correctamente", [
                        'folio' => $mapped['documento']['folio'],
                        'tipo'  => $mapped['documento']['tipo_dte'],
                        'rut'   => $mapped['emisor']['rut'],
                    ]);
                });

            } catch (\Throwable $e) {

                Log::error('Error procesando documento', [
                    'document_id' => $document?->id,
                    'folio'       => $doc['Folio'] ?? null,
                    'tipo_dte'    => $doc['TipoDTE'] ?? null,
                    'rut_emisor'  => $rutEmisor ?? null,
                    'exception'   => $e,
                ]);

                ErrorLog::create([
                    'document_id' => $document?->id,
                    'folio'       => $doc['Folio'] ?? null,
                    'tipo_dte'    => $doc['TipoDTE'] ?? null,
                    'rut_emisor'  => $rutEmisor ?? null,
                    'message'     => $e->getMessage(),
                    'exception'   => get_class($e),
                    'file'        => $e->getFile(),
                    'line'        => $e->getLine(),
                ]);

                continue;
            }

        }
    }
}
