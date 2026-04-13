<?php

namespace App\Livewire\Users;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class UserCreate extends Component
{
    public string $rut = '';
    public string $name = '';
    public string $apellido_paterno = '';
    public string $apellido_materno = '';
    public string $email = '';
    public ?string $movil = null;
    public ?string $password = null;

    protected function rules(): array
    {
        return [
            'rut' => ['required', 'max:12', 'cl_rut'],
            'name' => ['required'],
            'apellido_paterno' => ['required', 'min:3'],
            'apellido_materno' => ['required', 'min:3'],
            'email' => ['required', 'email:dns', 'max:40'],
            'movil' => ['nullable', 'digits_between:8,11'],
            'password' => config('aprsoft.manual_password', false)
                ? ['required', 'string', 'min:6', 'max:10']
                : ['nullable'],
        ];
    }

    protected array $messages = [
        'rut.cl_rut' => 'El RUT ingresado no es válido.',
        'rut.unique' => 'El RUT ingresado ya está registrado.',
    ];

    public function save(): void
    {
        // Normalizar RUT antes de validar
        $this->rut = strtoupper(str_replace(['.', '-'], '', $this->rut));

        $this->validate();

        try {
            $useManualPassword = config('aprsoft.manual_password', false);

            $password = $useManualPassword
                ? ($this->password ?? 'password')
                : Str::random(6);

            User::create([
                'rut'                => $this->rut,
                'name'               => $this->name,
                'apellido_paterno'   => $this->apellido_paterno,
                'apellido_materno'   => $this->apellido_materno,
                'email'              => $this->email,
                'movil'              => $this->movil,
                'email_verified_at'  => now(),
                'password'           => Hash::make($password),
                'remember_token'     => Str::random(6),
            ]);

            toast()
                ->success('Usuario creado correctamente')
                ->duration(3000)
                ->push();

            $this->redirectRoute('users.index');

        } catch (\Illuminate\Database\QueryException $e) {

            Log::error('Error SQL al crear usuario', [
                'exception' => $e,
                'sql' => $e->getSql(),
                'bindings' => $e->getBindings(),
                'tenant' => tenant('id') ?? 'central',
            ]);

            $this->addError('general', 'Error al guardar el usuario en la base de datos.');

        } catch (\Exception $e) {

            Log::error('Error inesperado al crear usuario', [
                'exception' => $e,
                'tenant' => tenant('id') ?? 'central',
            ]);

            $this->addError('general', 'Ocurrió un error inesperado.');
        }
    }

    public function render()
    {
        return view('livewire.users.user-create');
    }
}
