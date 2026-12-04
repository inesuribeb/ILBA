(() => {
    const root = document.querySelector('[data-tarjeta-regalo]');
    if (!root) return;

    const radios   = root.querySelectorAll('.intro-tratamiento__importe-input');
    const precio   = root.querySelector('.intro-tratamiento__precio');
    const boton    = root.querySelector('.intro-tratamiento__cta--carrito');
    if (!boton) return;

    const endpoint   = boton.dataset.endpoint;
    const textoBoton = boton.textContent.trim();

    // Precio de la cabecera = importe elegido
    radios.forEach((radio) => {
        radio.addEventListener('change', () => {
            if (radio.checked && precio) precio.textContent = radio.dataset.precio;
        });
    });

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

    const mostrarError = () => {
        boton.textContent = 'No se ha podido añadir';
        setTimeout(() => { boton.textContent = textoBoton; }, 2500);
    };

    boton.addEventListener('click', async () => {
        const seleccionado = root.querySelector('.intro-tratamiento__importe-input:checked');
        if (!seleccionado || !endpoint) return;

        boton.disabled = true;
        boton.textContent = 'Añadiendo…';

        try {
            const res = await fetch(endpoint, {
                method: 'POST',
                credentials: 'same-origin',
                body: new URLSearchParams({
                    product_id: seleccionado.value,
                    quantity: 1,
                }),
            });

            const data = await res.json();
            if (!data || data.error) throw new Error('add_to_cart');

            aplicarFragmentos(data.fragments);

            // Avisa al resto de scripts de WooCommerce, si están cargados
            if (window.jQuery) {
                window.jQuery(document.body).trigger('added_to_cart', [data.fragments, data.cart_hash]);
            }

            abrirCarrito();
            boton.textContent = textoBoton;
        } catch (e) {
            mostrarError();
        } finally {
            boton.disabled = false;
        }
    });
})();