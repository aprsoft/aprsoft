/**
 * ---------------------------------------------------------
 * Bootstrap base de Laravel (Axios, CSRF, etc.)
 * ---------------------------------------------------------
 * Este archivo es generado por Breeze y configura:
 * - Axios
 * - Headers X-Requested-With
 * - Token CSRF
 */
import './bootstrap';



/**
 * ---------------------------------------------------------
 * Vendors / Librerías externas
 * ---------------------------------------------------------
 */

// PowerGrid (componentes Livewire con JS propio)
import './../../vendor/power-components/livewire-powergrid/dist/powergrid';

// Livewire 3 (incluye Alpine internamente)
import { Alpine, Livewire } from '../../vendor/livewire/livewire/dist/livewire.esm';

// Plugin de notificaciones (TALL Toasts)
import ToastComponent from '../../vendor/usernotnull/tall-toasts/resources/js/tall-toasts';

import Swal from 'sweetalert2'

window.Swal = Swal



/**
 * ---------------------------------------------------------
 * Core del Frontend
 * ---------------------------------------------------------
 * initFrontendFeatures es el punto ÚNICO donde se
 * inicializa todo el JS propio del proyecto:
 * - inputs (uppercase, numeric, email, etc.)
 * - datepickers (flatpickr)
 * - helpers de UI
 *
 * IMPORTANTE:
 * Este método puede ejecutarse múltiples veces sin romper
 * nada (debe ser idempotente).
 */
import { initFrontendFeatures } from './core/frontend';


/**
 * ---------------------------------------------------------
 * Plugins Alpine
 * ---------------------------------------------------------
 * Aunque no escribamos Alpine directamente,
 * algunos paquetes (como tall-toasts) lo requieren.
 */
Alpine.plugin(ToastComponent);


/**
 * ---------------------------------------------------------
 * CARGA INICIAL DE LA PÁGINA
 * ---------------------------------------------------------
 * DOMContentLoaded se ejecuta UNA SOLA VEZ,
 * cuando el HTML inicial ya está disponible.
 *
 * Aquí inicializamos por primera vez:
 * - listeners JS
 * - datepickers
 * - validaciones de inputs
 */
document.addEventListener('DOMContentLoaded', () => {
    initFrontendFeatures();
});


/**
 * ---------------------------------------------------------
 * HOOK: livewire:navigated
 * ---------------------------------------------------------
 * Este evento se dispara cuando Livewire navega
 * entre vistas usando wire:navigate (SPA).
 *
 * Livewire:
 * - reemplaza el DOM
 * - elimina listeners JS anteriores
 *
 * Por eso volvemos a ejecutar initFrontendFeatures()
 * para reaplicar el comportamiento JS.
 */
document.addEventListener('livewire:navigated', () => {
    initFrontendFeatures();
});


/**
 * ---------------------------------------------------------
 * HOOK: message.processed
 * ---------------------------------------------------------
 * Se ejecuta cada vez que Livewire:
 * - re-renderiza un componente
 * - actualiza el DOM tras una acción (click, submit, model)
 *
 * Sin esto, el JS se perdería después de cada render.
 */
document.addEventListener('message.processed', () => {
    initFrontendFeatures();
});



/**
 * ---------------------------------------------------------
 * ARRANQUE DE LIVEWIRE
 * ---------------------------------------------------------
 * Inicia Livewire y Alpine.
 *
 * NOTA:
 * Esto NO reejecuta tu JS automáticamente,
 * por eso necesitamos los hooks anteriores.
 */
Livewire.start();
