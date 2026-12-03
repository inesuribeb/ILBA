<?php
/**
 * Component: Banner fijo inferior + panel lateral "Regala"
 *
 * Al hacer clic en el banner se abre el panel por la derecha
 * y el banner se esconde. JS: js/banner-fijo/banner-fijo.js
 */
?>

<button type="button" class="banner-fijo" aria-controls="regala-drawer" aria-expanded="false">
    <span class="banner-fijo__text">
        Regala Ilba estas navidades
    </span>
    <svg class="banner-fijo__icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
    </svg>
</button>

<div class="regala-drawer" id="regala-drawer" aria-hidden="true" inert>

    <!-- Fondo oscuro: clic fuera cierra -->
    <div class="regala-drawer__overlay" data-regala-cerrar></div>

    <aside class="regala-drawer__panel" role="dialog" aria-modal="true" aria-labelledby="regala-drawer-titulo">

        <button type="button" class="regala-drawer__cerrar" data-regala-cerrar aria-label="Cerrar">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </button>

        <div class="regala-drawer__contenido">

            <h2 class="regala-drawer__titulo" id="regala-drawer-titulo">Regala belleza</h2>

            <p class="regala-drawer__texto">
                Elige entre uno de nuestros tratamientos o nuestras tarjetas personalizadas por importe.
            </p>

            <div class="regala-drawer__ctas">
                <a href="<?php echo esc_url( home_url( '/tratamientos/' ) ); ?>" class="regala-drawer__cta regala-drawer__cta--principal">
                    Nuestros tratamientos
                </a>

                <?php /* Tarjeta regalo: desactivada hasta que esté la página
                <a href="<?php echo esc_url( home_url( '/tarjeta-regalo/' ) ); ?>" class="regala-drawer__cta">
                    Tarjeta regalo
                </a>
                */ ?>

                <a href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>" class="regala-drawer__cta">
                    Contacto
                </a>
            </div>

        </div>

    </aside>
</div>