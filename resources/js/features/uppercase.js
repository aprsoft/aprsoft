/**
 * Convierte en mayúsculas cualquier texto ingresado en inputs de tipo text en tiempo real
 * Aplica a todos los inputs tipo text automáticamente
 */
export function initUppercaseInputs() {
    const inputs = document.querySelectorAll('input[type="text"]');

    inputs.forEach(input => {
        input.addEventListener('input', () => {
            // Guardar la posición del cursor
            const start = input.selectionStart;
            const end = input.selectionEnd;

            // Convertir a mayúsculas
            input.value = input.value.toUpperCase();

            // Restaurar posición del cursor
            input.setSelectionRange(start, end);
        });
    });
}

// Inicializar al cargar la página
// document.addEventListener('DOMContentLoaded', initUppercaseInputs);

// Para Vite, también se puede exportar
// export { initUppercaseInputs };
