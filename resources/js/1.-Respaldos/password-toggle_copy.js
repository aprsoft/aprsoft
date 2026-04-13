document.querySelectorAll(".password-toggle").forEach(button => {
    const input = button.parentElement.querySelector("input");
    const iconOpen = button.querySelector(".icon-open");
    const iconClosed = button.querySelector(".icon-closed");

    // Mostrar password mientras se mantiene presionado
    button.addEventListener("mousedown", () => {
        input.type = "text";
        iconClosed.classList.add("hidden");
        iconOpen.classList.remove("hidden");
    });

    const hide = () => {
        input.type = "password";
        iconOpen.classList.add("hidden");
        iconClosed.classList.remove("hidden");
    };

    button.addEventListener("mouseup", hide);
    button.addEventListener("mouseleave", hide);
    button.addEventListener("touchend", hide);
});

// Verificar coincidencia passwords
const pass = document.querySelector(".password-field");
const passConfirm = document.querySelector(".password-field-confirm");
const indicator = document.querySelector(".password-match-indicator");

function checkMatch() {
    if (pass.value.length > 0 && pass.value === passConfirm.value) {
        indicator.classList.remove("hidden");
    } else {
        indicator.classList.add("hidden");
    }
}

pass.addEventListener("input", checkMatch);
passConfirm.addEventListener("input", checkMatch);
