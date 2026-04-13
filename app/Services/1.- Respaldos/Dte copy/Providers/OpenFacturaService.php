<?php

namespace App\Services\Dte\Providers;

use App\Models\Company;
use App\Models\Document;
use App\Services\Dte\Contracts\DteProvider;
use App\Services\Dte\Mappers\OpenFacturaMapperResolver;
use App\Services\Dte\ValueObjects\DteResponse;

class OpenFacturaService implements DteProvider
{
    public function __construct(
        private OpenFacturaMapperResolver $resolver
    ) { }

    public function emit(Document $document): DteResponse
    {
        $company  = Company::first();
        $customer = $document->customer;
        $meter    = $document->meter;

        $tipoDte = $document->typedocument->codigo;

        // Company y meter siempre obligatorios
        if (!$company || !$meter) {
            return new DteResponse(
                accepted: false,
                message: 'Faltan datos obligatorios para emitir el DTE',
                raw: []
            );
        }

        // Customer solo obligatorio si NO es boleta
        if (!in_array($tipoDte, [39, 41]) && !$customer) {
            return new DteResponse(
                accepted: false,
                message: 'El receptor es obligatorio para este tipo de documento',
                raw: []
            );
        }


        // Resolver el mapper correcto según el TipoDTE
        
        $mapper  = $this->resolver->resolve($document);
        $payload = $mapper->map($document);

        //dd($payload);

        // URL según entorno
        $apiUrl = config('dte.curlopt_url');
        if (!$this->hasInternet($apiUrl)) {
            return new DteResponse(
                accepted: false,
                message: 'No hay conexión a internet o el proveedor DTE no responde',
                raw: []
            );
        }

        // API Key por empresa
        $apiKey = $company->apikey;

        // $payload='{"response":["PDF","FOLIO"],"dte":{"Encabezado":{"IdDoc":{"TipoDTE":33,"Folio":0,"FchEmis":"2025-12-24","TpoTranCompra":"1","TpoTranVenta":"1","FmaPago":"2"},"Emisor":{"RUTEmisor":"76795561-8","RznSoc":"HAULMER SPA","GiroEmis":"VENTA AL POR MENOR POR CORREO, POR INTERNET Y VIA TELEFONICA","Acteco":"479100","DirOrigen":"ARTURO PRAT 527   CURICO","CmnaOrigen":"Curicó","Telefono":"0 0","CdgSIISucur":"81303347"},"Receptor":{"RUTRecep":"76430498-5","RznSocRecep":"HOSTY SPA","GiroRecep":"ACTIVIDADES DE CONSULTORIA DE INFORMATIC","DirRecep":"ARTURO PRAT 527 3 pis OF 1","CmnaRecep":"Curicó"},"Totales":{"MntNeto":2000,"TasaIVA":"19","IVA":380,"MntTotal":2380,"MontoPeriodo":2380,"VlrPagar":2380}},"Detalle":[{"NroLinDet":1,"NmbItem":"item","QtyItem":1,"PrcItem":2000,"MontoItem":2000}]}}';

        // $payload='{"response":["XML","PDF","TIMBRE","LOGO","FOLIO","RESOLUCION"],"dte":{"Encabezado":{"IdDoc":{"TipoDTE":39,"Folio":0,"FchEmis":"2025-12-26","IndServicio":"3"},"Emisor":{"RUTEmisor":"76795561-8","RznSocEmisor":"HAULMERSPA","GiroEmisor":"VENTA AL POR MENOR EN EMPRESAS DE VENTA A DISTANCIA VÍA INTERNET","CdgSIISucur":"81303347","DirOrigen":"ARTURO PRAT 527 CURICO","CmnaOrigen":"Curicó"},"Receptor":{"RUTRecep":"66666666-6"},"Totales":{"MntNeto":840,"IVA":160,"MntTotal":1000}},"Detalle":[{"NroLinDet":1,"NmbItem":"Item1","QtyItem":1,"PrcItem":1000,"MontoItem":1000}]}}';

        // $payload='{"response":["TIMBRE","FOLIO"],"dte":{"Encabezado":{"IdDoc":{"TipoDTE":39,"Folio":0,"FchEmis":"2025-11-28","IndServicio":3},"Emisor":{"RUTEmisor":"76795561-8","RznSocEmisor":"HAULMER SPA","GiroEmisor":"VENTA AL POR MENOR EN EMPRESAS DE VENTA A DISTANCIA VÍA INTERNET; COMERCIO ELEC","DirOrigen":"ARTURO PRAT 527   CURICO","CmnaOrigen":"Curico"},"Receptor":{"RUTRecep":"5204463-4","RznSocRecep":"ALBERTO PARADA MUÑOZ","DirRecep":"PARCELA Nº 19 C CAMINO INTERIOR","CmnaRecep":"ZAPALLAR"},"Totales":{"MntNeto":7782,"IVA":1478,"MntTotal":9258}},"Detalle":[{"NroLinDet":1,"NmbItem":"CARGO FIJO","QtyItem":1,"PrcItem":5165,"MontoItem":5165},{"NroLinDet":2,"NmbItem":"TRAMO 1 (1 a 15 METROS CUBICOS)","QtyItem":8,"PrcItem":512,"MontoItem":4096}]}}';

        // $payload='{"response":["TIMBRE","PDF","FOLIO"],"dte":{"Encabezado":{"IdDoc":{"TipoDTE":41,"Folio":0,"FchEmis":"2025-11-28","IndServicio":3},"Emisor":{"RUTEmisor":"76795561-8","RznSocEmisor":"HAULMER SPA","GiroEmisor":"VENTA AL POR MENOR EN EMPRESAS DE VENTA A DISTANCIA VÍA INTERNET; COMERCIO ELEC","DirOrigen":"ARTURO PRAT 527   CURICO","CmnaOrigen":"Curico"},"Receptor":{"RUTRecep":"5204463-4","RznSocRecep":"ALBERTO PARADA MUÑOZ","DirRecep":"PARCELA Nº 19 C CAMINO INTERIOR","CmnaRecep":"ZAPALLAR"},"Totales":{"MntExe":7780,"MntTotal":7780}},"Detalle":[{"NroLinDet":1,"NmbItem":"CARGO FIJO","QtyItem":1,"PrcItem":4340,"MontoItem":4340,"IndExe":1},{"NroLinDet":2,"NmbItem":"TRAMO 1 (1 a 15 METROS CUBICOS)","QtyItem":8,"PrcItem":430,"MontoItem":3440,"IndExe":1}],"DscRcgGlobal":[],"SubTotInfo":[{"NroSTI":1,"GlosaSTI":"SUBSIDIO INTERNO","SubTotExeSTI":1000}]}}';
        // $payload= '{"response":["XML","PDF","TIMBRE","LOGO","FOLIO","RESOLUCION"],"dte":{"Encabezado":{"IdDoc":{"TipoDTE":61,"Folio":0,"FchEmis":"2025-12-29","TpoTranVenta":"1","FmaPago":"2"},"Emisor":{"RUTEmisor":"76795561-8","RznSoc":"HAULMERSPA","GiroEmis":"VENTAALPORMENORENEMPRESASDEVENTAADISTANCIAVÍAINTERNET;COMERCIOELEC","Acteco":479100,"DirOrigen":"ARTUROPRAT527CURICO","CmnaOrigen":"Curicó","Telefono":"00","CdgSIISucur":"81303347"},"Receptor":{"RUTRecep":"76430498-5","RznSocRecep":"HOSTYSPA","GiroRecep":"EMPRESASDESERVICIOSINTEGRALESDEINFO","Contacto":"+56969195057","DirRecep":"ArturoPrat5273pisooficina1","CmnaRecep":"CURICÓ"},"Totales":{"MntNeto":1500,"TasaIVA":"19","IVA":285,"MntTotal":1785,"MontoPeriodo":1785,"VlrPagar":1785}},"Detalle":[{"NroLinDet":1,"NmbItem":"item1","QtyItem":1,"PrcItem":1500,"MontoItem":1500}],"Referencia":[{"NroLinRef":1,"TpoDocRef":"33","FolioRef":"213951","FchRef":"2025-12-29","CodRef":"3"}]}}';
        // dd($payload);

        try {
            $curl = curl_init();
            curl_setopt_array($curl, [
                CURLOPT_URL            => $apiUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING       => "",
                CURLOPT_MAXREDIRS      => 10,
                CURLOPT_TIMEOUT        => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST  => "POST",
                CURLOPT_POSTFIELDS     => $payload,
                CURLOPT_HTTPHEADER     => [
                    "apikey:".$apiKey,
                    // "Idempotency-Key:".$document->id,
                    "Content-Type: application/json",
                ],
            ]);

            $response = json_decode(curl_exec($curl), true);

            if (isset($response['FOLIO'])) {
                return new DteResponse(
                    accepted: true,
                    folio: $response['FOLIO'],                    
                    warnings: $response['WARNING'] ?? [],
                    raw: $response
                );
            }

            return new DteResponse(
                accepted: false,
                message: $response['error']['message']
                    ?? $response['message']
                    ?? 'Error desconocido',
                errors: $response['error']['details'] ?? [],
                raw: $response
            );

        } catch (\Exception $e) {
            return new DteResponse(
                accepted: false,
                message: $e->getMessage(),
                raw: []
            );
        }
    }

    protected function hasInternet(string $url, int $timeout = 3): bool
    {
        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_NOBODY          => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => $timeout,
            CURLOPT_CONNECTTIMEOUT => $timeout,
        ]);

        curl_exec($ch);

        return !curl_errno($ch);
    }


}
