// rol.js

/**
 * Valida un rol chileno.
 *
 * @param {string} rol - Puede contener puntos y guion.
 * @returns {boolean} true si el rol es válido
 */
function isValidRol(rol) {
    if (!rol) return false;

    // Limpia puntos y guion, y normaliza a mayúsculas
    const clean = rol.replace(/\./g, '').replace('-', '').toUpperCase();

    if (clean.length < 2) return false;

    const body = clean.slice(0, -1);
    const dv = clean.slice(-1);

    // El cuerpo debe ser solo numérico
    if (!/^\d+$/.test(body)) return false;

    // Cálculo del dígito verificador
    let suma = 0;
    let multiplicador = 2;

    for (let i = body.length - 1; i >= 0; i--) {
        suma += Number(body[i]) * multiplicador;
        multiplicador = multiplicador === 7 ? 2 : multiplicador + 1;
    }

    const resto = suma % 11;
    const dvEsperado =
        resto === 0 ? '0' :
        resto === 1 ? 'K' :
        String(11 - resto);

    return dv === dvEsperado;
}

/**
 * Aplica formato y validación de rol en tiempo real
 * a un input específico.
 *
 * @param {HTMLInputElement} input
 */
function formatrolInput(input) {
    const parent = input.parentElement;
    const validIcon = parent?.querySelector('.valid-icon');
    const invalidIcon = parent?.querySelector('.invalid-icon');

    input.addEventListener('input', () => {

        // Permite solo números y K
        let value = input.value.replace(/[^0-9kK]/g, '').toUpperCase();

        // Si no hay suficiente largo, no se valida
        if (value.length <= 1) {
            input.value = value;
            validIcon?.classList.add('hidden');
            invalidIcon?.classList.add('hidden');
            return;
        }

        const body = value.slice(0, -1);
        const dv = value.slice(-1);

        // Formato con puntos de miles
        const formattedBody = body.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        input.value = `${formattedBody}-${dv}`;

        // Validación visual
        if (isValidRol(input.value)) {
            validIcon?.classList.remove('hidden');
            invalidIcon?.classList.add('hidden');
        } else {
            validIcon?.classList.add('hidden');
            invalidIcon?.classList.remove('hidden');
        }
    });
}

/**
 * Inicializa todos los inputs con clase "rol".
 *
 * Debe llamarse cuando el DOM ya esté renderizado
 * (app.js, Livewire navigated, etc.).
 */
export function initRolFields() {
    document.querySelectorAll('input.rol')
        .forEach(input => formatrolInput(input));
}
