// public/js/sidebar.js

class SidebarManager {
    constructor() {
        this.sidebar = document.getElementById("sidebar");
        this.overlay = document.getElementById("sidebar-overlay");
        this.toggleBtn = document.getElementById("sidebar-toggle");
        this.accordionButtons = document.querySelectorAll(".accordion-button");
        this.navLinks = document.querySelectorAll(".nav-link");

        this.STORAGE_KEY = "sidebar_state";
        this.ACCORDION_STORAGE_KEY = "accordion_states";
        this.isMobile = window.innerWidth < 1024;

        this.init();
    }

    init() {
        this.setupEventListeners();
        this.restoreSidebarState();
        this.restoreAccordionStates();
        this.highlightActiveRoute();
        this.handleResize();
    }

    // Manejo seguro de localStorage
    getFromStorage(key, defaultValue = null) {
        try {
            const value = localStorage.getItem(key);
            return value ? JSON.parse(value) : defaultValue;
        } catch (e) {
            console.warn("localStorage no disponible:", e);
            return defaultValue;
        }
    }

    saveToStorage(key, value) {
        try {
            localStorage.setItem(key, JSON.stringify(value));
            return true;
        } catch (e) {
            console.warn("No se pudo guardar en localStorage:", e);
            return false;
        }
    }

    // Event Listeners
    setupEventListeners() {
        // Toggle sidebar
        if (this.toggleBtn) {
            this.toggleBtn.addEventListener("click", () =>
                this.toggleSidebar()
            );
        }

        // Overlay click
        if (this.overlay) {
            if (this.isMobile && this.isSidebarOpen()) {
                this.overlay.classList.remove("hidden");
            } else {
                this.overlay.classList.add("hidden");
            }
        }

        // Accordion buttons
        this.accordionButtons.forEach((button) => {
            button.addEventListener("click", (e) => {
                e.preventDefault();
                this.toggleAccordion(button);
            });
        });

        // Nav links - cerrar en móvil al hacer clic
        this.navLinks.forEach((link) => {
            link.addEventListener("click", () => {
                if (this.isMobile) {
                    this.closeSidebar();
                }
            });
        });

        // Resize handler
        window.addEventListener("resize", () => this.handleResize());

        // Cerrar con tecla Escape
        document.addEventListener("keydown", (e) => {
            if (e.key === "Escape" && this.isSidebarOpen()) {
                this.closeSidebar();
            }
        });
    }

    // Toggle Sidebar
    toggleSidebar() {
        if (this.isSidebarOpen()) {
            this.closeSidebar();
        } else {
            this.openSidebar();
        }
    }

    openSidebar() {
        if (!this.sidebar) return;

        this.sidebar.classList.remove("-translate-x-full");

        if (this.overlay) {
            this.overlay.classList.remove("opacity-0", "pointer-events-none");
            this.overlay.classList.add("opacity-100");
        }

        this.saveToStorage(this.STORAGE_KEY, { open: true });

        // Prevenir scroll en body cuando el sidebar está abierto en móvil
        if (this.isMobile) {
            document.body.style.overflow = "hidden";
        }
    }

    closeSidebar() {
        if (!this.sidebar) return;

        this.sidebar.classList.add("-translate-x-full");

        if (this.overlay) {
            this.overlay.classList.add("opacity-0", "pointer-events-none");
            this.overlay.classList.remove("opacity-100");
        }

        this.saveToStorage(this.STORAGE_KEY, { open: false });

        // Restaurar scroll en body
        if (this.isMobile) {
            document.body.style.overflow = "";
        }
    }

    isSidebarOpen() {
        return (
            this.sidebar &&
            !this.sidebar.classList.contains("-translate-x-full")
        );
    }

    // Restaurar estado del sidebar
    restoreSidebarState() {
        const savedState = this.getFromStorage(this.STORAGE_KEY);

        // En desktop, el sidebar está siempre abierto
        if (!this.isMobile) {
            this.openSidebar();
            return;
        }

        // En móvil, restaurar el estado guardado (por defecto cerrado)
        if (savedState && savedState.open) {
            this.openSidebar();
        } else {
            this.closeSidebar();
        }
    }

    // Accordion functionality
    toggleAccordion(button) {
        const accordionId = button.dataset.accordionId;
        const content = document.querySelector(
            `[data-accordion-content="${accordionId}"]`
        );
        const chevron = button.querySelector(".bi-chevron-down");

        if (!content) return;

        const isOpen =
            content.style.maxHeight && content.style.maxHeight !== "0px";

        if (isOpen) {
            this.closeAccordion(button, content, chevron, accordionId);
        } else {
            this.openAccordion(button, content, chevron, accordionId);
        }
    }

    openAccordion(button, content, chevron, accordionId) {
        content.style.maxHeight = content.scrollHeight + "px";
        button.classList.add("active");
        if (chevron) chevron.style.transform = "rotate(180deg)";

        // Guardar estado
        this.saveAccordionState(accordionId, true);
    }

    closeAccordion(button, content, chevron, accordionId) {
        content.style.maxHeight = "0px";
        button.classList.remove("active");
        if (chevron) chevron.style.transform = "rotate(0deg)";

        // Guardar estado
        this.saveAccordionState(accordionId, false);
    }

    saveAccordionState(accordionId, isOpen) {
        const states = this.getFromStorage(this.ACCORDION_STORAGE_KEY, {});
        states[accordionId] = isOpen;
        this.saveToStorage(this.ACCORDION_STORAGE_KEY, states);
    }

    restoreAccordionStates() {
        const states = this.getFromStorage(this.ACCORDION_STORAGE_KEY, {});

        this.accordionButtons.forEach((button) => {
            const accordionId = button.dataset.accordionId;
            const content = document.querySelector(
                `[data-accordion-content="${accordionId}"]`
            );
            const chevron = button.querySelector(".bi-chevron-down");

            if (!content) return;

            // Verificar si hay un link activo en este accordion
            const hasActiveLink =
                content.querySelector(".nav-link[data-route]") &&
                Array.from(content.querySelectorAll(".nav-link")).some((link) =>
                    window.location.pathname.includes(link.getAttribute("href"))
                );

            // Si hay un link activo o el estado guardado es abierto, abrir el accordion
            if (hasActiveLink || states[accordionId]) {
                this.openAccordion(button, content, chevron, accordionId);
            }
        });
    }

    // Resaltar ruta activa
    highlightActiveRoute() {
        const currentPath = window.location.pathname;

        this.navLinks.forEach((link) => {
            const href = link.getAttribute("href");

            if (
                currentPath === href ||
                (href !== "/" && currentPath.startsWith(href))
            ) {
                link.classList.add("active-route");

                // Abrir el accordion que contiene el link activo
                const accordionContent = link.closest(
                    "[data-accordion-content]"
                );
                if (accordionContent) {
                    const accordionId =
                        accordionContent.dataset.accordionContent;
                    const button = document.querySelector(
                        `[data-accordion-id="${accordionId}"]`
                    );
                    const chevron = button?.querySelector(".bi-chevron-down");

                    if (button && accordionContent) {
                        this.openAccordion(
                            button,
                            accordionContent,
                            chevron,
                            accordionId
                        );
                    }
                }
            }
        });
    }

    // Manejo de resize
    handleResize() {
        const wasMobile = this.isMobile;
        this.isMobile = window.innerWidth < 1024;

        // Si cambió de móvil a desktop
        if (wasMobile && !this.isMobile) {
            this.openSidebar();
            document.body.style.overflow = "";
        }

        // Si cambió de desktop a móvil
        if (!wasMobile && this.isMobile) {
            const savedState = this.getFromStorage(this.STORAGE_KEY);
            if (savedState?.open) {
                this.openSidebar();
            } else {
                this.closeSidebar();
            }
        }
    }
}

// Inicializar cuando el DOM esté listo
if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", () => {
        new SidebarManager();
    });
} else {
    new SidebarManager();
}
