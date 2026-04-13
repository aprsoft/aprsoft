export function initEmailFields() {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    document.addEventListener('input', (event) => {
        const input = event.target;
        if (!input.hasAttribute('data-email')) return;

        const parent = input.parentElement;
        const validIcon = parent.querySelector('.valid-icon');
        const invalidIcon = parent.querySelector('.invalid-icon');

        const value = input.value.trim();

        if (value === '') {
            // Vacío → mostrar X
            invalidIcon?.classList.remove('hidden');
            validIcon?.classList.add('hidden');
        } else if (emailRegex.test(value)) {
            // Válido → mostrar check
            validIcon?.classList.remove('hidden');
            invalidIcon?.classList.add('hidden');
        } else {
            // Inválido → mostrar X
            invalidIcon?.classList.remove('hidden');
            validIcon?.classList.add('hidden');
        }
    });
}
