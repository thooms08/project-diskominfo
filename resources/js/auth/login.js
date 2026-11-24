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
        particle.style.left = Math.random() * 100 + "%";

        let size;
        switch (type) {
            case "square":
                size = 5 + Math.random() * 8;
                break;
            case "diamond":
                size = 8 + Math.random() * 10;
                break;
            case "ring":
                size = 10 + Math.random() * 14;
                break;
            default:
                size = 9 + Math.random() * 11;
        }
        particle.style.width = size + "px";
        particle.style.height = size + "px";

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
