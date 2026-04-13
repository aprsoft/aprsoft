<?php

namespace App\Http\Controllers\Central;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Stancl\Tenancy\Database\Models\Domain;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Events\NewTenantUserCreated;



class TenantController extends Controller
{

    public function site()
    {           
        return view('site_web');
    }

    public function index()
    {  
        //  dd('TenantController:index.blade.php');
        $domains= Domain::get();    
        return view('central.index',compact('domains'));
    }

    public function index2()
    {  
        //  dd('TenantController:index.blade.php');
        $domains= Domain::get();    
        return view('central.index2',compact('domains'));
    }

    public function create()
    {
        return view('central.create');
    }
    
    public function store()
    {
        /**
             * Store a new tenant.
             *
             * Este método crea un nuevo tenant junto con su dominio asociado.
             * Se asegura que:
             *  - La base de datos del tenant se cree correctamente.
             *  - La creación de dominios en la base de datos central se haga dentro de una transacción.
             *  - Si ocurre cualquier error después de crear la BD del tenant, se elimina automáticamente.
             *  - Los errores de validación y excepciones inesperadas se muestran en pantalla.
             *
             * @return \Illuminate\Http\RedirectResponse
        */


        // Inicializamos la variable tenant en null para poder eliminarlo en caso de error
        $tenant = null;

        try {
            // 1️⃣ Validación de entrada
            request()->validate([
                'id' => 'required|alpha_dash|unique:tenants,id',
            ]);

            // 2️⃣ Obtener dominio base desde la configuración de central_domains
            $centralDomains = config('tenancy.central_domains');

            if (empty($centralDomains) || !is_array($centralDomains)) {
                // Lanzar excepción si no hay dominios centrales configurados
                throw new \Exception('No se encontró configuración válida en tenancy.central_domains');
            }

            $baseDomain = $centralDomains[0];

            // 3️⃣ Crear el tenant
            // Este paso crea la entrada en la tabla tenants y la base de datos del tenant
            $tenant = Tenant::create([
                'id' => request('id'),
            ]);
           
            

            // 4️⃣ Crear dominios asociados dentro de una transacción de la BD central
            // Esto asegura que si falla la creación del dominio, se revierten los cambios en la BD central
            DB::transaction(function() use ($tenant, $baseDomain) {
                $tenant->domains()->create([
                    'domain' => request('id') . '.' . $baseDomain,
                ]);
            });

            
            NewTenantUserCreated::dispatch($tenant);

    

            // 5️⃣ Retornar respuesta exitosa
            return redirect()
                ->route('central.dashboard')
                ->with('success', 'Tenant creado correctamente');

        } catch (ValidationException $e) {
            // dd($e->getMessage());
            // 6️⃣ Manejo de errores de validación
            // Se muestran los errores de validación y un mensaje general en pantalla

            
            return back()            
                ->withErrors($e->errors())
                ->with('error', 'Error de validación al crear el tenant');
      
        } catch (\Exception $e) { 
            // dd($e->getMessage());
            // 7️⃣ Manejo de cualquier otro error inesperado
            // Si se creó el tenant, eliminarlo para evitar inconsistencias
            if ($tenant) {
                try {
                    $tenant->delete(); // Esto elimina la base de datos del tenant si el trait HasDatabase está activo
                } catch (\Exception $ex) {
                    // Aquí puedes registrar el error en logs si la eliminación falla
                }
            }

            // Mostrar mensaje de error en pantalla
            return back()
                ->with('error', 'Ocurrió un error al crear el tenant: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        // Buscar tenant por ID
        $tenant = Tenant::find($id);

        // dd($tenant);

        if (! $tenant) {
            return redirect()->back()->with('error', 'El tenant no existe.');
        }

        // Eliminar tenant, dominios y recursos asociados
        $tenant->delete();

        return redirect()->route('central.dashboard')->with('success', 'Tenant eliminado');
    }
    
}
