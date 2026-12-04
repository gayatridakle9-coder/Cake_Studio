document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".qty-input").forEach(input => {
        input.addEventListener("change", () => {
            if (input.value < 1) input.value = 1;
        });
    });
});
z