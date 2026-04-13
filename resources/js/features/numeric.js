export function initNumeric() {

    const regex = /\D+/g; // Todo lo que NO sea número

    document.addEventListener('input', (event) => {

        const input = event.target;

        if (!input.matches('[data-numeric]')) return;

        const cleaned = input.value.replace(regex, '');

        if (cleaned !== input.value) {
            input.value = cleaned;

            // 🔥 Importante para Livewire
            input.dispatchEvent(new Event('input', { bubbles: true }));
        }
    });

}
