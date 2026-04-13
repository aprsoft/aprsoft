<?php

namespace App\Http\Controllers\Tenant\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerMeter;
use App\Models\Document;
use App\Models\Meter;
use App\Models\Supplier;
use Illuminate\Http\Request;

use App\Services\Document\DocumentServiceFactory;

class DocumentController extends Controller
{
    public function index(
        Request $request,
        ?Supplier $supplier = null,
        ?Customer $customer = null,
        ?Meter $meter = null
    ) {
        $route      = $request->route();
        $hasParams  = ! empty($route->parameters());

        $entity = $hasParams
            ? null
            : match ($route->getName()) {
                'documents.customer.index'   => 'customers',
                'documents.supplier.index'   => 'suppliers',
                'documents.customer.overdue' => 'overdue',
                default                      => 'all',
            };

        return view('Tenant.Admin.documents.index', array_filter([
            'entity'   => $entity,
            'customer' => $customer,
            'supplier' => $supplier,
            'meter'    => $meter,
        ]));
    }


    public function show(Document $document)
    {
          
        return view('tenant.admin.documents.show',compact('document'));
    } 

    public function create()
    {
        return view('tenant.admin.documents.create');
    }

    public function overdue(Customer $customer)
    {
        // dd($customer);
        return view('tenant.admin.documents.overdue',compact('customer'));
    }
    
    // public function store(Request $request)
    // {
    //     $data = $request->all();

    //     try {
    //         $service = DocumentServiceFactory::make($data);
    //         $document = $service->create($data);

    //         return response()->json([
    //             'success' => true,
    //             'document' => $document,
    //         ]);

    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => $e->getMessage(),
    //         ], 422);
    //     }
    // }
    
    
}
