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

// SweetAlert2
import Swal from 'sweetalert2';
window.Swal = Swal;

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
 *
 * NOTA:
 * Debido a que Livewire puede re-renderizar el DOM,
 * este método DEBE ejecutarse nuevamente después de
 * cada actualización del componente.
 */
import { initFrontendFeatures } from './core/frontend';

/**
 * ---------------------------------------------------------
 * Plugins Alpine
 * ---------------------------------------------------------
 * Aunque no escribamos Alpine directamente,
 * algunos paquetes (como tall-toasts) lo requieren.
 *
 * NOTA:
 * Alpine se inicializa internamente por Livewire 3,
 * aquí solo registramos plugins.
 */
Alpine.plugin(ToastComponent);

/**
 * ---------------------------------------------------------
 * CARGA INICIAL DE LIVEWIRE
 * ---------------------------------------------------------
 * livewire:init se ejecuta:
 * - una vez al cargar la página
 * - antes del primer render de componentes
 *
 * Es el lugar CORRECTO en Livewire 3 para inicializar
 * cualquier comportamiento JS propio del proyecto.
 */
document.addEventListener('livewire:init', () => {
    // Inicialización inicial de todo el frontend
    initFrontendFeatures();

    /**
     * -----------------------------------------------------
     * HOOK: morph.updated (Livewire 3)
     * -----------------------------------------------------
     * Este hook se ejecuta cada vez que Livewire:
     * - re-renderiza un componente
     * - reemplaza nodos del DOM
     *
     * IMPORTANTE:
     * Livewire destruye y recrea el DOM, por lo que
     * los listeners JS se pierden.
     *
     * Por eso volvemos a ejecutar initFrontendFeatures()
     * después de cada actualización.
     */
    Livewire.hook('morph.updated', () => {
        initFrontendFeatures();
    });
});

/**
 * ---------------------------------------------------------
 * HOOK: livewire:navigated
 * ---------------------------------------------------------
 * Este evento se dispara cuando Livewire navega
 * entre vistas usando wire:navigate (SPA).
 *
 * Livewire:
 * - reemplaza el DOM completo
 * - elimina listeners JS anteriores
 *
 * Por eso volvemos a ejecutar initFrontendFeatures()
 * para reaplicar el comportamiento JS global.
 */
document.addEventListener('livewire:navigated', () => {
    initFrontendFeatures();
});

/**
 * ---------------------------------------------------------
 * ARRANQUE DE LIVEWIRE
 * ---------------------------------------------------------
 * Inicia Livewire y Alpine.
 *
 * NOTA IMPORTANTE:
 * Livewire.start() NO reejecuta automáticamente
 * tu JS personalizado.
 *
 * Por eso los hooks anteriores son obligatorios
 * para mantener el comportamiento JS consistente.
 */
Livewire.start();
