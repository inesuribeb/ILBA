(() => {
    const root = document.querySelector('[data-tarjeta-regalo]');
    if (!root) return;

    const form   = root.querySelector('.intro-tratamiento__form');
    const precio = root.querySelector('.intro-tratamiento__precio');
    if (!form) return;

    const boton      = form.querySelector('.intro-tratamiento__cta--carrito');
    const error      = form.querySelector('.intro-tratamiento__form-error');
    const endpoint   = form.dataset.endpoint;
    const textoBoton = boton.textContent.trim();

    // Precio de la cabecera = importe elegido
    form.querySelectorAll('.intro-tratamiento__importe-input').forEach((radio) => {
        radio.addEventListener('change', () => {
            if (radio.checked && precio) precio.textContent = radio.dataset.precio;
        });
    });

    const mostrarError = (texto) => {
        if (!error) return;
        error.textContent = texto;
        error.hidden = false;
    };

    const ocultarError = () => {
        if (error) error.hidden = true;
    };

    // Sustituye los fragmentos que devuelve WooCommerce (contador + modal)
    const aplicarFragmentos = (fragments) => {
        Object.entries(fragments || {}).forEach(([selector, html]) => {
            document.querySelectorAll(selector).forEach((el) => {
                el.outerHTML = html;
            });
        });
    };

    // Abre el modal del carrito (doble rAF para que se vea la transición)
    const abrirCarrito = () => {
        requestAnimationFrame(() => requestAnimationFrame(() => {
            const modal = document.getElementById('modal-carrito');
            if (!modal) return;
            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
        }));
    };

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        ocultarError();

        // Validación nativa (campos required, email…)
        if (!form.reportValidity()) return;

        const datos = new FormData(form);

        boton.disabled = true;
        boton.textContent = 'Añadiendo…';

        try {
            const res = await fetch(endpoint, {
                method: 'POST',
                credentials: 'same-origin',
                body: new URLSearchParams({
                    product_id: datos.get('tarjeta_regalo_producto'),
                    quantity: 1,
                    regalo_nombre: datos.get('regalo_nombre') || '',
                    regalo_email: datos.get('regalo_email') || '',
                    regalo_dedicatoria: datos.get('regalo_dedicatoria') || '',
                }),
            });

            const data = await res.json();
            if (!data || data.error) throw new Error('add_to_cart');

            aplicarFragmentos(data.fragments);

            if (window.jQuery) {
                window.jQuery(document.body).trigger('added_to_cart', [data.fragments, data.cart_hash]);
            }

            // Limpia los datos de la destinataria para poder añadir otra tarjeta
            form.querySelector('[name="regalo_nombre"]').value = '';
            form.querySelector('[name="regalo_email"]').value = '';
            form.querySelector('[name="regalo_dedicatoria"]').value = '';

            abrirCarrito();
        } catch (err) {
            mostrarError('No se ha podido añadir la tarjeta. Revisa los datos e inténtalo de nuevo.');
        } finally {
            boton.disabled = false;
            boton.textContent = textoBoton;
        }
    });
})();