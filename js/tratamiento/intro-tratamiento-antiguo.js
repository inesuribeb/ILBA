/**
 * Intro tratamiento — añadir al carrito (compra normal y regalo)
 * Usa el endpoint AJAX de WooCommerce y lanza "added_to_cart"
 * para que se actualicen el carrito y sus fragmentos.
 */
( function () {
    const acciones = document.querySelector( '[data-tratamiento-compra]' );
    if ( ! acciones ) return;

    const endpoint = acciones.dataset.endpoint;
    if ( ! endpoint ) return;

    acciones.querySelectorAll( 'form[data-add-to-cart]' ).forEach( ( form ) => {
        const boton      = form.querySelector( 'button[type="submit"]' );
        const error      = form.querySelector( '.intro-tratamiento__form-error' );
        const textoBoton = boton.textContent;

        const mostrarError = ( mensaje ) => {
            error.textContent = mensaje;
            error.hidden = false;
        };

        form.addEventListener( 'submit', async ( e ) => {
            e.preventDefault();
            if ( ! form.reportValidity() ) return;

            error.hidden = true;
            error.textContent = '';
            boton.disabled = true;
            boton.textContent = 'Añadiendo…';

            try {
                const res  = await fetch( endpoint, {
                    method: 'POST',
                    body: new FormData( form ),
                    credentials: 'same-origin',
                } );
                const data = await res.json();

                if ( ! data || data.error ) {
                    throw new Error( 'add_to_cart' );
                }

                if ( window.jQuery ) {
                    window.jQuery( document.body ).trigger( 'added_to_cart', [ data.fragments, data.cart_hash, window.jQuery( boton ) ] );
                }

                if ( form.hasAttribute( 'data-reset' ) ) {
                    form.reset();
                }

                boton.textContent = 'Añadido';
                setTimeout( () => {
                    boton.textContent = textoBoton;
                    boton.disabled = false;
                }, 1500 );

            } catch ( err ) {
                mostrarError( 'No se ha podido añadir al carrito. Inténtalo de nuevo.' );
                boton.textContent = textoBoton;
                boton.disabled = false;
            }
        } );
    } );
} )();