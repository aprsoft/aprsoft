<?php

namespace App\Http\Controllers\Tenant\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Support\Facades\Log;
use Stancl\Tenancy\Tenancy;


class UserController extends Controller
{  use ValidatesRequests;
   
    /**
     * Display a listing of the resource.
     */
    public function index()
    {   

    // $tenancy = app(Tenancy::class);

    // // Obtener el tenant actual
    // $tenant = $tenancy->tenant; // propiedad, no método
    // dd($tenant);

       return view('tenant.admin.users.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tenant.admin.users.create');
    }   

    public function store(Request $request)
    {
        // Normalizar RUT ANTES de validar
        $request->merge([
            'rut' => strtoupper(str_replace(['.', '-'], '', $request->role)),
        ]);

        $request->validate([
            // 'role' => 'required|max:12|cl_rut|unique:users,role',
            'rut' => 'required|max:12|cl_rut',
            'name' => 'required',
            'apellido_paterno' => 'required|min:3',
            'apellido_materno' => 'required|min:3',
            // 'email' => 'required||email:dns|unique:users,email|max:40',
            'email' => 'required||email:dns|max:40',
            'movil' => 'digits_between:8,11',
            'password' => config('aprsoft.manual_password', false)
                ? ['required', 'string', 'min:6', 'max:10'] // contraseña manual obligatoria con 6-10 caracteres
                : ['nullable'],
        ], [
        'role.cl_rut' => 'El RUT ingresado no es válido.',
        'role.unique' => 'El RUT ingresado ya está registrado.',

        ]);

        // try {
        //     User::create([
        //         'rut' => $request->role,
        //         'name' => $request->name,
        //         'first_surname' => $request->first_surname,
        //         'second_surname' => $request->second_surname,
        //         'email' => $request->email,   
        //         'movil' => $request->movil,           
        //         'email_verified_at' => now(),
        //         'password' => Hash::make($request->password),
        //         'remember_token' => Str::random(10),
        //     ]);

        //     return redirect()->route('users.index')
        //         ->with('success', 'Usuario creado correctamente.');

        // } catch (\Illuminate\Database\QueryException $e) {

        //     return redirect()->back()
        //         ->with('error', 'Error al guardar el usuario en la base de datos.')
        //         ->withInput();

        // } catch (\Exception $e) {

        //     return redirect()->back()
        //         ->with('error', 'Ha ocurrido un error inesperado.')
        //         ->withInput();
        // }
            try {

                $passwordFromRequest = $request->input('password');       
                $useManualPassword = config('aprsoft.manual_password', false);

                User::create([
                    
                    'name' => $request->name,                
                    'email' => $request->email,             
                    'email_verified_at' => now(),
                    'password' => $request->password ??=
                            $useManualPassword
                                ? ($passwordFromRequest ?? 'password') 
                                : Str::random(6),                            
                        
                    'remember_token' => Str::random(6), 
                    
                ]);

                toast()
                    ->success('This toast will display only for 3 seconds')
                    ->duration(3000)
                    ->push();
            
            
        

                return redirect()->route('users.index');

            } catch (\Illuminate\Database\QueryException $e) {
                
                Log::error('Error SQL al crear usuario', [
                    'exception' => $e,
                    'sql' => $e->getSql(),
                    'bindings' => $e->getBindings(),
                    'tenant' => tenant('id') ?? 'central',
                ]);

                return back()
                    ->with('error', 'Error al guardar el usuario en la base de datos.')
                    ->withInput();

            } catch (\Exception $e) {

                Log::error('Error inesperado al crear usuario', [
                    'exception' => $e,
                    'tenant' => tenant('id') ?? 'central',
                ]);

                return back()
                    ->with('error', 'Ocurrió un error inesperado.')
                    ->withInput();
            }


    }



    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return view('tenant.admin.users.show',compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('tenant.admin.users.edit',compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, string $id)
     public function update(Request $request, User $user)
    {
            $user->name = $request->name;
            $user->apellido_paterno = $request->apellido_paterno;
            $user->apellido_materno = $request->second_surname;
            $user->email = $request->email;
            $user->movil = $request->movil;
            $user->save();
           

        return redirect()->route('users.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        return redirect()->route('tenant.admin.users.index');
    }
}
