/**
 * Valida un RUT chileno
 * @param {string} rut - Puede contener puntos y guion
 * @returns {boolean}
 */
function isValidRut(rut) {
    if (!rut) return false;

    // Limpiar: quitar puntos y guion
    const clean = rut.replace(/\./g, '').replace('-', '').toUpperCase();

    if (clean.length < 2) return false;

    const body = clean.slice(0, -1);
    const dv = clean.slice(-1);

    // Cuerpo solo números
    if (!/^\d+$/.test(body)) return false;

    // Calcular dígito verificador correcto
    let suma = 0;
    let multiplicador = 2;

    for (let i = body.length - 1; i >= 0; i--) {
        suma += parseInt(body[i], 10) * multiplicador;
        multiplicador = (multiplicador === 7) ? 2 : multiplicador + 1;
    }

    let expected = 11 - (suma % 11);
    expected = expected === 11 ? '0' :
               expected === 10 ? 'K' :
               expected.toString();

    return dv === expected;
}


/**
 * Formatea y valida un input como RUT en tiempo real
 * @param {HTMLInputElement} input 
 */
function formatRutInput(input) {
    const parent = input.parentElement;
    const validIcon = parent.querySelector('.valid-icon');
    const invalidIcon = parent.querySelector('.invalid-icon');

    input.addEventListener('input', function () {
        // Permitir solo números y k/K, ignorar otros caracteres
        let value = this.value.replace(/[^0-9kK]/g, '').toUpperCase();

        if (value.length <= 1) {
            this.value = value;
            validIcon?.classList.add('hidden');
            invalidIcon?.classList.add('hidden');
            return;
        }

        // Separar cuerpo y dígito verificador
        let body = value.slice(0, -1);
        let dv = value.slice(-1);

        // Formatear el cuerpo con puntos
        const formattedBody = body.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        this.value = `${formattedBody}-${dv}`;

        // Mostrar icono de valid/invalid
        if (isValidRut(this.value)) {
            validIcon?.classList.remove('hidden');
            invalidIcon?.classList.add('hidden');
        } else {
            validIcon?.classList.add('hidden');
            invalidIcon?.classList.remove('hidden');
        }
    });
}

/**
 * Inicializa todos los inputs de RUT
 */
export function initRutFields() {
    const inputs = document.querySelectorAll('input.rut');
    inputs.forEach(input => formatRutInput(input));
}
