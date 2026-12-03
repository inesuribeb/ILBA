/**
 * Banner fijo + panel lateral "Regala"
 * - Clic en el banner: abre el panel y esconde el banner
 * - Cierra con la X, clic en el fondo o tecla Escape
 */
( function () {
    const banner = document.querySelector( '.banner-fijo' );
    const drawer = document.getElementById( 'regala-drawer' );
    if ( ! banner || ! drawer ) return;

    const panel   = drawer.querySelector( '.regala-drawer__panel' );
    const cerrar  = drawer.querySelector( '.regala-drawer__cerrar' );

    function abrir() {
        drawer.classList.add( 'is-open' );
        drawer.removeAttribute( 'inert' );
        drawer.setAttribute( 'aria-hidden', 'false' );
        banner.classList.add( 'is-oculto' );
        banner.setAttribute( 'aria-expanded', 'true' );
        document.body.classList.add( 'regala-drawer-abierto' );

        // Foco a la X cuando termina de entrar
        setTimeout( function () { cerrar && cerrar.focus(); }, 50 );
    }

    function cerrarDrawer() {
        drawer.classList.remove( 'is-open' );
        drawer.setAttribute( 'inert', '' );
        drawer.setAttribute( 'aria-hidden', 'true' );
        banner.classList.remove( 'is-oculto' );
        banner.setAttribute( 'aria-expanded', 'false' );
        document.body.classList.remove( 'regala-drawer-abierto' );
        banner.focus();
    }

    banner.addEventListener( 'click', abrir );

    drawer.querySelectorAll( '[data-regala-cerrar]' ).forEach( function ( el ) {
        el.addEventListener( 'click', cerrarDrawer );
    } );

    document.addEventListener( 'keydown', function ( e ) {
        if ( e.key === 'Escape' && drawer.classList.contains( 'is-open' ) ) {
            cerrarDrawer();
        }
    } );

    // Mantener el tabulador dentro del panel mientras está abierto
    panel.addEventListener( 'keydown', function ( e ) {
        if ( e.key !== 'Tab' ) return;

        const focusables = panel.querySelectorAll( 'a[href], button:not([disabled])' );
        if ( ! focusables.length ) return;

        const primero = focusables[0];
        const ultimo  = focusables[ focusables.length - 1 ];

        if ( e.shiftKey && document.activeElement === primero ) {
            e.preventDefault();
            ultimo.focus();
        } else if ( ! e.shiftKey && document.activeElement === ultimo ) {
            e.preventDefault();
            primero.focus();
        }
    } );
} )();