/* Aurora Theme - Main JavaScript */

(function () {
    "use strict";

    initTheme();
    initScrollTop();

    function initTheme() {
        var saved = localStorage.getItem("aurora-theme") || "light";
        applyTheme(saved);
    }

    function applyTheme(theme) {
        document.documentElement.setAttribute("data-bs-theme", theme);
        var icon = document.getElementById("themeIcon");
        if (icon) {
            icon.className = theme === "dark" ? "bi bi-sun" : "bi bi-moon-stars";
        }
        localStorage.setItem("aurora-theme", theme);
    }

    window.toggleTheme = function () {
        var current =
            document.documentElement.getAttribute("data-bs-theme") || "light";
        applyTheme(current === "dark" ? "light" : "dark");
    };

    function initScrollTop() {
        var btn = document.createElement("button");
        btn.className = "aurora-scroll-top";
        btn.innerHTML = '<i class="bi bi-chevron-up"></i>';
        btn.setAttribute("aria-label", "Scroll to top");
        btn.onclick = function () {
            window.scrollTo({ top: 0, behavior: "smooth" });
        };
        document.body.appendChild(btn);

        window.addEventListener("scroll", function () {
            if (window.scrollY > 300) {
                btn.classList.add("visible");
            } else {
                btn.classList.remove("visible");
            }
        });
    }

    window.auroraToast = function (message, type) {
        type = type || "info";
        var container = document.querySelector(".aurora-toast-container");
        if (!container) {
            container = document.createElement("div");
            container.className = "aurora-toast-container";
            document.body.appendChild(container);
        }

        var toast = document.createElement("div");
        toast.className = "aurora-toast aurora-toast-" + type;
        toast.textContent = message;
        container.appendChild(toast);

        setTimeout(function () {
            toast.style.opacity = "0";
            toast.style.transform = "translateX(20px)";
            setTimeout(function () {
                toast.remove();
            }, 300);
        }, 3000);
    };
})();
