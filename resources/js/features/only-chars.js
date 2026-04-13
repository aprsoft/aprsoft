export function initOnlyChars() {

    const regex = /[^\p{L}\s]/gu; // Permite cualquier letra Unicode + espacios

    document.addEventListener('keydown', (event) => {

        const input = event.target;

        if (!input.matches('[data-only-chars]')) return;

        const allowedKeys = [
            'Backspace',
            'Delete',
            'Tab',
            'ArrowLeft',
            'ArrowRight',
            'Home',
            'End',
        ];

        if (allowedKeys.includes(event.key)) return;

        // Permitir solo letras
        if (!/^\p{L}$/u.test(event.key) && event.key !== ' ') {
            event.preventDefault();
        }
    });

    document.addEventListener('input', (event) => {

        const input = event.target;

        if (!input.matches('[data-only-chars]')) return;

        const cleaned = input.value.replace(regex, '');

        if (cleaned !== input.value) {
            input.value = cleaned;

            // 🔥 Necesario para Livewire
            input.dispatchEvent(new Event('input', { bubbles: true }));
        }
    });
}
