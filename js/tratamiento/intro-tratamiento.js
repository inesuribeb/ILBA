/**
 * Intro tratamiento — añadir al carrito (compra normal y regalo)
 * Usa el endpoint AJAX de WooCommerce y lanza "added_to_cart"
 * para que se actualicen el carrito y sus fragmentos.
 *
 * Selector de formato (1 sesión / bono 6 / bono 12):
 * los radios [data-tratamiento-opcion] están fuera de los formularios;
 * al cambiar, se copia su ID a los product_id de todos los formularios
 * y se actualiza el precio de la cabecera.
 */
( function () {
    const acciones = document.querySelector( '[data-tratamiento-compra]' );
    if ( ! acciones ) return;

    const endpoint = acciones.dataset.endpoint;
    if ( ! endpoint ) return;

    // --- Selector de formato ---

    const seccion = acciones.closest( '.intro-tratamiento' );
    const precio  = seccion ? seccion.querySelector( '.intro-tratamiento__precio' ) : null;
    const opciones = acciones.querySelectorAll( '[data-tratamiento-opcion]' );

    const aplicarOpcion = ( radio ) => {
        acciones.querySelectorAll( 'form[data-add-to-cart] input[name="product_id"]' ).forEach( ( input ) => {
            input.value = radio.value;
        } );

        if ( precio && radio.dataset.precio ) {
            precio.textContent = radio.dataset.precio;
        }
    };

    const aplicarOpcionMarcada = () => {
        const marcada = acciones.querySelector( '[data-tratamiento-opcion]:checked' );
        if ( marcada ) aplicarOpcion( marcada );
    };

    opciones.forEach( ( radio ) => {
        radio.addEventListener( 'change', () => {
            if ( radio.checked ) aplicarOpcion( radio );
        } );
    } );

    // Al cargar (por si el navegador recuerda otra opción marcada)
    aplicarOpcionMarcada();

    // --- Formularios (compra normal y regalo) ---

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
                    // reset() devuelve product_id al valor del HTML: se reaplica la opción elegida
                    aplicarOpcionMarcada();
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