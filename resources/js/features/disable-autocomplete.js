document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('input').forEach(input => {
        // Evita que el navegador guarde/proponga datos
        input.setAttribute('autocomplete', 'off');

        // Para inputs password específicamente, se recomienda "new-password"
        if (input.type === 'password') {
            input.setAttribute('autocomplete', 'new-password');
        }
    });
});
// autocomplete.js

/**
 * Desactiva el autocompletado en inputs.
 * - Usa "new-password" para contraseñas (estándar recomendado)
 * - Usa "off" para el resto de inputs
 *
 * Debe ejecutarse cuando el DOM ya esté disponible
 * (por ejemplo, después de cargar la vista o desde app.js).
 */
export function initDisableAutocomplete() {
    document.querySelectorAll('input').forEach(input => {

        if (input.type === 'password') {
            input.setAttribute('autocomplete', 'new-password');
            return;
        }

        input.setAttribute('autocomplete', 'off');
    });
}
