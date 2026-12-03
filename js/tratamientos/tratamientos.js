document.addEventListener('DOMContentLoaded', () => {
    const wrapper  = document.querySelector('.tratamientos-archive__wrapper');
    const filtrar  = document.querySelector('.tratamientos-archive__filtrar');
    const cerrarBt = document.querySelector('.tratamientos-filtrado__close');
    const links    = document.querySelectorAll('.tratamientos-filtrado__link');
    if (!wrapper || !filtrar) return;

    const esMovil = window.matchMedia('(max-width: 1024px)');

    const abrir = () => {
        wrapper.classList.add('is-filtrado-open');
        filtrar.setAttribute('aria-expanded', 'true');
    };

    const cerrar = () => {
        wrapper.classList.remove('is-filtrado-open');
        filtrar.setAttribute('aria-expanded', 'false');
    };

    // Filtrar: abre / cierra
    filtrar.addEventListener('click', () => {
        wrapper.classList.contains('is-filtrado-open') ? cerrar() : abrir();
    });

    // X: cierra y devuelve el foco a Filtrar
    cerrarBt?.addEventListener('click', () => {
        cerrar();
        filtrar.focus();
    });

    // Escape cierra
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && wrapper.classList.contains('is-filtrado-open')) {
            cerrar();
            filtrar.focus();
        }
    });

    // Links: estado activo; en móvil cierran el overlay
    links.forEach((link) => {
        link.addEventListener('click', () => {
            links.forEach((l) => l.classList.remove('is-active'));
            link.classList.add('is-active');
            if (esMovil.matches) cerrar();
        });
    });
});