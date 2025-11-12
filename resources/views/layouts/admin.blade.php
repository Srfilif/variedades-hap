<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Variedades HAP - Admin</title>

        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Iconos -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLMDJzL31r+Q71KT8V3M2p2583+Lp3m33/08h2e6k5tBvO9/3wS3uG3aB+j1w=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://kit.fontawesome.com/198d3df6d4.js" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

        <meta name="csrf-token" content="{{ csrf_token() }}">
<script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        'inter': ['Inter', 'sans-serif'],
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-slow': 'pulse 3s infinite',
                        'bounce-gentle': 'bounce-gentle 2s infinite',
                        'slide-in': 'slide-in 0.3s ease-out',
                        'fade-in': 'fade-in 0.5s ease-out',
                        'gradient': 'gradient 8s linear infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-10px)' },
                        },
                        'bounce-gentle': {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-5px)' },
                        },
                        'slide-in': {
                            '0%': { transform: 'translateX(-100%)', opacity: '0' },
                            '100%': { transform: 'translateX(0)', opacity: '1' },
                        },
                        'fade-in': {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        gradient: {
                            '0%, 100%': { backgroundPosition: '0% 50%' },
                            '50%': { backgroundPosition: '100% 50%' },
                        }
                    },
                    backdropBlur: {
                        'xs': '2px',
                    },
                    colors: {
                        primary: {
                            50: '#f0f4ff',
                            100: '#e0e8ff',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            800: '#3730a3',
                            900: '#312e81',
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="font-inter bg-gray-50 dark:bg-gray-900 transition-colors duration-300">
    <!-- Loading Screen -->
    <div id="loading" class="fixed inset-0 z-50 flex items-center justify-center bg-white dark:bg-gray-900 transition-opacity duration-500">
        <div class="text-center">
            <div class="animate-spin rounded-full h-16 w-16 border-4 border-primary-200 border-t-primary-600 mb-4"></div>
            <p class="text-gray-600 dark:text-gray-400 animate-pulse">Cargando...</p>
        </div>
    </div>

    <!-- Fondos decorativos -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none" aria-hidden="true">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-gradient-to-br from-primary-400/20 to-purple-600/20 rounded-full blur-3xl animate-float"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-gradient-to-tr from-blue-400/20 to-cyan-600/20 rounded-full blur-3xl animate-float" style="animation-delay: 2s;"></div>
    </div>

    <!-- Navbar -->
    @include('components.navbar')

    <!-- Sidebar -->
    @include('components.sidebar')

    <!-- Overlay para móvil -->
    <div id="overlay" class="fixed inset-0 bg-black/30 backdrop-blur-sm z-20 hidden transition-opacity duration-300 lg:hidden" aria-hidden="true"></div>

    <!-- Contenido principal -->
    <div class="flex flex-col min-h-screen transition-all duration-300 lg:pl-72">
        <main id="mainContent" class="mt-16 flex-1 p-6">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer id="footer" class="transition-all duration-300 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 px-6 py-4">
            <div class="flex flex-col sm:flex-row items-center justify-between space-y-2 sm:space-y-0">
                <div class="text-center sm:text-left">
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        &copy; 2025 Nexyum Studios SAS |
                        <span class="block sm:inline text-primary-600 dark:text-primary-400">
                            Desarrollado con ❤️ en colombia
                        </span>
                    </p>
                </div>
                <div class="flex items-center space-x-4 text-sm text-gray-500 dark:text-gray-400">
                    <span>Versión 1.5.32</span>
                    <span>|</span>
                    <a href="#" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Soporte Técnico</a>
                </div>
            </div>
        </footer>
    </div>

    <!-- Tooltip -->
    <div id="tooltip" role="tooltip" class="fixed z-50 px-3 py-2 text-sm font-medium text-white bg-gray-900 dark:bg-gray-700 rounded-lg shadow-lg opacity-0 pointer-events-none transition-all duration-200 transform translate-x-2"></div>

    @vite('resources/js/sidebar.js')
    <style>
        /* Estilos de la barra de desplazamiento */
        .scrollbar-thin::-webkit-scrollbar {
            width: 6px;
        }

        .scrollbar-thin::-webkit-scrollbar-track {
            background: transparent;
        }

        .scrollbar-thumb-gray-300::-webkit-scrollbar-thumb {
            background-color: #d1d5db;
            border-radius: 3px;
        }

        .dark .scrollbar-thumb-gray-600::-webkit-scrollbar-thumb {
            background-color: #4b5563;
        }

        /* Estilos del efecto Ripple */
        .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: scale(0);
            animation: ripple-animation 0.6s linear;
            pointer-events: none;
        }

        @keyframes ripple-animation {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
    </style>

    @vite('resources/js/sidebar.js')
   <script>
document.addEventListener("DOMContentLoaded", () => {
    const themeToggle = document.getElementById("themeToggle");
    const loading = document.getElementById("loading");

    // === INIT THEME ===
    const initTheme = () => {
        const savedTheme = localStorage.getItem("theme");
        const prefersDark = window.matchMedia("(prefers-color-scheme: dark)").matches;

        const useDark = savedTheme === "dark" || (!savedTheme && prefersDark);
        document.documentElement.classList.toggle("dark", useDark);
    };

    // === TOGGLE THEME ===
    const toggleTheme = () => {
        const isDark = document.documentElement.classList.contains("dark");
        const newTheme = isDark ? "light" : "dark";

        document.documentElement.classList.toggle("dark", !isDark);
        localStorage.setItem("theme", newTheme);
console.
        updateThemeIcon();
    };

    // === UPDATE ICONS ===
    const updateThemeIcon = () => {
        const isDark = document.documentElement.classList.contains("dark");
        const sunIcon = themeToggle.querySelector(".bi-sun");
        const moonIcon = themeToggle.querySelector(".bi-moon-stars");

        sunIcon.classList.toggle("hidden", isDark);
        moonIcon.classList.toggle("hidden", !isDark);
    };

    // === LOADING ===
    const hideLoading = () => {
        if (!loading) return;
        setTimeout(() => {
            loading.style.opacity = "0";
            setTimeout(() => (loading.style.display = "none"), 500);
        }, 500);
    };

    // === RIPPLE EFFECT ===
    const addRippleEffect = () => {
        document.querySelectorAll("button").forEach(button => {
            if (getComputedStyle(button).position === "static") {
                button.style.position = "relative";
            }
            button.style.overflow = "hidden";

            button.addEventListener("click", function (e) {
                if (this.id === "sidebar-toggle") return;

                this.querySelectorAll(".ripple").forEach(r => r.remove());

                const ripple = document.createElement("span");
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;

                ripple.style.width = ripple.style.height = size + "px";
                ripple.style.left = `${x}px`;
                ripple.style.top = `${y}px`;
                ripple.className = "ripple";

                this.appendChild(ripple);
                setTimeout(() => ripple.remove(), 600);
            });
        });
    };

    // === INIT ===
    initTheme();
    updateThemeIcon();
    hideLoading();
    addRippleEffect();

    themeToggle?.addEventListener("click", toggleTheme);
});
</script>
    @stack('scripts')

<style>
/* Ripple effect */
.ripple {
    position: absolute;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.6);
    transform: scale(0);
    animation: ripple 0.6s linear;
    pointer-events: none;
}

@keyframes ripple {
    to {
        transform: scale(4);
        opacity: 0;
    }
}
</style>

</body>
</html>
