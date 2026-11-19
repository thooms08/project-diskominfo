// Generate floating particles on the login left panel.
// The container's height is measured and exposed as --panel-h so the
// floatUp keyframe can travel the full panel height (GPU-friendly transform).
(function () {
    const container = document.getElementById("particles");
    if (!container) return;

    const applyHeight = () => {
        container.style.setProperty("--panel-h", container.offsetHeight + "px");
    };
    applyHeight();
    window.addEventListener("resize", applyHeight);

    const types = ["diamond", "ring", "square", "cross"];
    const COUNT = 50;
    const fragment = document.createDocumentFragment();

    for (let i = 0; i < COUNT; i++) {
        const particle = document.createElement("div");
        const type = types[Math.floor(Math.random() * types.length)];
        particle.className = "particle " + type;

        // Random horizontal position across the panel
        particle.style.left = Math.random() * 100 + "%";

        // Size variation per type so the field feels richer
        let size;
        switch (type) {
            case "square":
                size = 5 + Math.random() * 8; // 5-13px
                break;
            case "diamond":
                size = 8 + Math.random() * 10; // 8-18px
                break;
            case "ring":
                size = 10 + Math.random() * 14; // 10-24px
                break;
            default: // cross
                size = 9 + Math.random() * 11; // 9-20px
        }
        particle.style.width = size + "px";
        particle.style.height = size + "px";

        // Random timing; negative delay spreads particles across the cycle
        // so the panel is already populated on first paint.
        particle.style.animationDuration = 6 + Math.random() * 10 + "s";
        particle.style.animationDelay = -(Math.random() * 16) + "s";

        fragment.appendChild(particle);
    }

    container.appendChild(fragment);
})();

const togglePassword = document.getElementById("togglePassword");
const passwordInput = document.getElementById("password");
const eyeIcon = document.getElementById("eyeIcon");
togglePassword.addEventListener("click", function () {
    const type =
        passwordInput.getAttribute("type") === "password" ? "text" : "password";
    passwordInput.setAttribute("type", type);
    if (type === "password") {
        eyeIcon.classList.remove("fa-eye-slash");
        eyeIcon.classList.add("fa-eye");
    } else {
        eyeIcon.classList.remove("fa-eye");
        eyeIcon.classList.add("fa-eye-slash");
    }
});
if (window.__KOBIK_LOGIN_ERROR__) {
    Swal.fire({
        icon: "error",
        title: "Gagal Login!",
        text: window.__KOBIK_LOGIN_ERROR__,
        confirmButtonColor: "#1A6EE8",
        confirmButtonText: "Coba Lagi",
    });
}
