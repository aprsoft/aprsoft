<?php

namespace App\Http\Controllers\Tenant\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;
use App\Models\Document;
use App\Models\Region;
use App\Models\Tenant;
use App\Services\Dte\Managers\DteManager;
// use App\Services\Document\DocumentServiceFactory;
use App\Services\Dte\DteFactory;
use App\Services\Dte\Get\DteGetManager;
use App\Services\Dte\Post\DtePostManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class HomeController extends Controller
{
    // private DteManager $dteManager;

    // public function __construct(DteManager $dteManager)
    // {
    //     $this->dteManager = $dteManager;
    // }

    private Document $document;

    public function __invoke(Request $request)
    {  
        
//     dd(Validator::make(
//     ['rut' => '12345678-5'],
//     ['rut' => 'cl_rut']
// )->passes());


// $region = Region::find(7);
// dd($region->provinces->first()->communes->pluck('name'));

//     $tenant = Tenant::find('desarrollo');
     //dd(tenant());

// $tenant->data = array_merge(
//     $tenant->data ?? [],
//     [
//         'facturacion_afecta' => true,
//     ]
// );
//         // $data=[
        //     'parent_id'           => null,
        //     'user_id'             => null,
        //     'customer_id'         => 101,
        //     'supplier_id'         => null,
        //     'meter_id'            => 106,
        //     'reading_id'          => 59970,
        //     'lectura'             => 50,
        //     'typedocument_id'     => 12,
        //     'estado_documento'    => 'VIGENTE',
        //     'condicion_documento' => 'PAGADO',
        //     'fecha'               => '2025-12-31', 


        // ]; 


        // $dte = new DteGetManager();
        // $response = $dte->getDocumentsSupplier(1,'2025-12-01');
        // dd($response);

    //      $dte = new DteGetManager();
    //    $response = $dte->getDetailsSupplier(
    //                 '77398220-1',
    //                 33,
    //               11808768,
    //                 'json'
    //             );
    //     dd($response->data)
    

        // $this->document=Document::find(2);
        // // dd($document);
        // $dte = new DteGetManager();
        // $response = $dte->getDocument($this->document,'pdf');
        // dd($response);
       


        //  $service = DocumentServiceFactory::make($data);
       
        //  $document = $service->create($data);
        // $document=Document::find(59440);

        // $dte = new DteGetManager($document);
        // dd( $dte->getDocument('pdf'));


    //    $document=Document::find(59440);
    //    $dte = new DtePostManager($document);
    //    dd($dte->send());
       
        //  //dd($document);
        // $response = $this->dteManager->emitir($document);
        // dd($response);

            // $document = Document::leftjoin('customers','customers.id','documents.customer_id')
            //     ->leftjoin('typedocuments','typedocuments.id','documents.typedocument_id')
            //     ->select(                                           
            //     DB::raw("CONCAT(customers.nombres, ' ', customers.apellido_paterno, ' ', customers.apellido_materno) as cliente")
            //     )->get();

            //     dd(($document));

        return view('dashboard');
    }
}
