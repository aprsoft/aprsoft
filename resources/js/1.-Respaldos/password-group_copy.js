document.querySelectorAll(".pw-wrapper").forEach(wrapper => {
    const input = wrapper.querySelector("input");
    const check = wrapper.querySelector(".pw-check, .pw-check-confirm");
    const x = wrapper.querySelector(".pw-x, .pw-x-confirm");

    input?.addEventListener("input", () => {
        const val = input.value.trim();
        const isPassword = input.hasAttribute("data-password");
        const isConfirm = input.hasAttribute("data-password-confirm");

        if (isPassword) {
            if (/^[a-zA-Z0-9]{1,8}$/.test(val)) {
                check?.classList.remove("hidden");
                x?.classList.add("hidden");
            } else {
                check?.classList.add("hidden");
                x?.classList.remove("hidden");
            }
        }

        if (isConfirm) {
            const mainVal = wrapper.closest('form')?.querySelector('input[data-password]')?.value || "";
            if (val === mainVal && /^[a-zA-Z0-9]{1,8}$/.test(mainVal)) {
                check?.classList.remove("hidden");
                x?.classList.add("hidden");
            } else {
                check?.classList.add("hidden");
                x?.classList.remove("hidden");
            }
        }
    });
});
