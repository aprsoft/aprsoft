/**
 * Valida un correo electrónico
 * @param {string} email
 * @returns {boolean}
 */
function isValidEmail(email) {
    if (!email) return false;
    // Expresión regular básica para email
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

/**
 * Formatea y valida un input de email en tiempo real
 * @param {HTMLInputElement} input
 */
function formatEmailInput(input) {
    const parent = input.parentElement;
    const validIcon = parent.querySelector('.valid-icon');
    const invalidIcon = parent.querySelector('.invalid-icon');

    input.addEventListener('input', function () {
        const value = this.value.trim();

        if (value === '') {
            validIcon?.classList.add('hidden');
            invalidIcon?.classList.add('hidden');
            return;
        }

        if (isValidEmail(value)) {
            validIcon?.classList.remove('hidden');
            invalidIcon?.classList.add('hidden');
        } else {
            validIcon?.classList.add('hidden');
            invalidIcon?.classList.remove('hidden');
        }
    });
}

/**
 * Inicializa todos los inputs de email
 */
export function initEmailFields() {
    const inputs = document.querySelectorAll('input[type="email"]');
    inputs.forEach(input => formatEmailInput(input));
}
