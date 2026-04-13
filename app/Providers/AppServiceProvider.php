<?php

namespace App\Providers;

use App\Models\User;
use App\Observers\UserObserver;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

use App\Services\Dte\Contracts\DteProvider;
use App\Services\Dte\Providers\OpenFacturaService;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Registrar servicios de la aplicación.
     *
     * Este método se ejecuta antes de que el contenedor de servicios (IoC)
     * inicialice el boot de la aplicación. Aquí puedes:
     *
     * - Registrar bindings e interfaces personalizadas.
     * - Registrar servicios singletons.
     * - Inyectar configuraciones o extensiones de librerías.
     * - Registrar proveedores externos o de paquetes que necesiten configuración previa.
     *
     * Ejemplos típicos:
     *   $this->app->bind(Interface::class, Implementacion::class);
     *   $this->app->singleton(MiServicio::class, fn() => new MiServicio());
     *
     * Actualmente está vacío porque no se requiere lógica de registro adicional.
     */
    public function register(): void
    {
        //
    }

    /**
     * Inicializar servicios de la aplicación.
     *
     * Este método se ejecuta cuando ya todos los servicios, configuraciones y
     * proveedores están cargados. Es el lugar para:
     *
     * - Forzar el uso de HTTPS.
     * - Registrar macros.
     * - Configurar validaciones personalizadas.
     * - Enlazar listeners o comportamientos globales.
     * - Cargar configuraciones o ajustes que dependan del entorno.
     *
     * En este caso:
     * Se fuerza el esquema HTTPS cuando el entorno NO es "local".
     * Esto asegura que en producción todas las URLs generadas por Laravel
     * usen "https://" evitando contenido mixto.
     */
    
    public function boot(): void
    {
        User::observe(UserObserver::class); 
        
        $this->app->bind(DteProvider::class, OpenFacturaService::class);

        if (config('app.env') !== 'local') {
            URL::forceScheme('https');
        }
    }
}

/*
|--------------------------------------------------------------------------
| Resumen del AppServiceProvider
|--------------------------------------------------------------------------
| - register(): se utiliza para registrar servicios, bindings, singletons y 
|   cualquier configuración antes del arranque del sistema. Ahora está vacío.
|
| - boot(): se usa para inicializar componentes una vez que Laravel está 
|   completamente cargado. Aquí se fuerza el uso de HTTPS en entornos que 
|   no sean "local", evitando contenido mixto e inconsistencias de protocolo.
|
| Qué se puede hacer en este provider:
|   ✔ Registrar servicios e interfaces personalizadas
|   ✔ Configurar librerías globales
|   ✔ Definir macros, castings y validaciones
|   ✔ Forzar comportamientos de URL o rutas
|   ✔ Conectar listeners globales
|   ✔ Preparar ajustes de entorno para producción
|
| En resumen: es uno de los puntos clave para inicializar y ajustar el 
| comportamiento global de la aplicación.
*/
