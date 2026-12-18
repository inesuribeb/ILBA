<?php
/**
 * Component: Intro tratamiento
 *
 * Uso:
 * get_template_part( 'components/tratamientos/intro-tratamiento', null, array( 'post_id' => get_the_ID() ) );
 *
 * Compra: productos enlazados en tr_producto (1 sesión, bono 6, bono 12…).
 * - Varios → selector de formato (fuera de los formularios) + compra / regalo
 * - Uno    → compra / regalo, sin selector
 * - Ninguno (con precio cerrado) → "Próximamente disponible"
 */

$post_id = ! empty( $args['post_id'] ) ? (int) $args['post_id'] : get_the_ID();
if ( ! $post_id ) return;

$nombre   = get_field( 'tr_nombre', $post_id ) ?: get_the_title( $post_id );
$titular  = get_field( 'tr_hero_titular', $post_id );
$intro    = get_field( 'tr_intro', $post_id );
$duracion = get_field( 'tr_duracion', $post_id );
$img      = get_field( 'tr_img_card', $post_id );

// 150 → "150 €" · 150.5 → "150,50 €"
$formatear = function( $precio ) {
    $num = (float) $precio;
    $dec = ( floor( $num ) == $num ) ? 0 : 2;
    return number_format_i18n( $num, $dec ) . "\u{00A0}€";
};

// Tratamientos que muestran "Desde X €" (mismo array que en la card)
$precio_desde_slugs = array(
    'tratamientos-personalizados-de-biologique-recherche',
);
$es_desde = in_array( get_post_field( 'post_name', $post_id ), $precio_desde_slugs, true );

// Precio: si está relleno se formatea, si no → "A consultar"
$precio_raw   = get_field( 'tr_precio', $post_id );
$tiene_precio = ( $precio_raw !== '' && $precio_raw !== null && $precio_raw !== false );
$precio_texto = $tiene_precio ? $formatear( $precio_raw ) : 'A consultar';

// Tiene precio cerrado (no "Desde")
$puede_comprar = $tiene_precio && ! $es_desde;

// --- Productos de WooCommerce vinculados y comprables (1 sesión, bonos…) ---
$opciones = array();

if ( $puede_comprar && function_exists( 'wc_get_product' ) ) {
    $ids = array_filter( array_map( 'intval', (array) get_field( 'tr_producto', $post_id ) ) );

    foreach ( $ids as $pid ) {
        $producto = wc_get_product( $pid );

        if ( ! $producto || $producto->get_status() !== 'publish' || ! $producto->is_purchasable() || $producto->get_price() === '' ) {
            continue;
        }

        $etiqueta = get_post_meta( $pid, 'producto_opcion_etiqueta', true );

        $opciones[] = array(
            'id'       => $pid,
            'etiqueta' => $etiqueta ?: $producto->get_name(),
            'precio'   => (float) $producto->get_price(),
        );
    }

    // De más barata a más cara: 1 sesión → bono 6 → bono 12
    usort( $opciones, function( $a, $b ) {
        return $a['precio'] <=> $b['precio'];
    } );
}

$se_puede_anadir = ! empty( $opciones );
$hay_selector    = count( $opciones ) > 1;
$producto_id     = $se_puede_anadir ? $opciones[0]['id'] : 0;

// Con selector, la cabecera muestra el precio de la opción elegida (empieza por la primera)
if ( $hay_selector ) {
    $precio_texto = $formatear( $opciones[0]['precio'] );
}

$endpoint = class_exists( 'WC_AJAX' ) ? WC_AJAX::get_endpoint( 'add_to_cart' ) : '';

$precio_clases = 'intro-tratamiento__precio';
if ( ! $tiene_precio ) $precio_clases .= ' intro-tratamiento__precio--consultar';
?>

<section class="intro-tratamiento">

    <div class="intro-tratamiento__media">
        <?php if ( $img ) : ?>
            <?php echo wp_get_attachment_image( $img['ID'], 'large', false, array(
                'class'         => 'intro-tratamiento__img',
                'alt'           => esc_attr( $img['alt'] ?: $nombre ),
                'loading'       => 'eager',
                'fetchpriority' => 'high',
            ) ); ?>
        <?php endif; ?>
    </div>

    <div class="intro-tratamiento__contenido">

        <!-- 1: Título, titular, precio -->
        <div class="intro-tratamiento__cabecera">
            <h1 class="intro-tratamiento__titulo"><?php echo esc_html( $nombre ); ?></h1>

            <?php if ( $titular ) : ?>
                <p class="intro-tratamiento__titular"><?php echo esc_html( $titular ); ?></p>
            <?php endif; ?>

            <p class="<?php echo esc_attr( $precio_clases ); ?>"<?php if ( $hay_selector ) : ?> aria-live="polite"<?php endif; ?>>
                <?php if ( $es_desde && $tiene_precio ) : ?><span class="intro-tratamiento__precio-desde">Desde</span><?php endif; ?><?php echo esc_html( $precio_texto ); ?>
            </p>
        </div>

        <!-- 2: Intro -->
        <?php if ( $intro ) : ?>
            <div class="intro-tratamiento__intro">
                <p><?php echo nl2br( esc_html( $intro ) ); ?></p>
            </div>
        <?php endif; ?>

        <!-- 3: Duración + formato + compra / regalo -->
        <div class="intro-tratamiento__acciones"
            <?php if ( $se_puede_anadir ) : ?>data-tratamiento-compra data-endpoint="<?php echo esc_url( $endpoint ); ?>"<?php endif; ?>
        >
            <?php if ( $duracion ) : ?>
                <p class="intro-tratamiento__duracion"><?php echo esc_html( $duracion ); ?></p>
            <?php endif; ?>

            <?php if ( $se_puede_anadir ) : ?>

                <?php if ( $hay_selector ) : ?>
                    <!-- Formato: fuera de los formularios; el JS copia el ID a sus product_id -->
                    <fieldset class="intro-tratamiento__importes">
                        <legend class="intro-tratamiento__importes-titulo">Elige formato</legend>

                        <div class="intro-tratamiento__importes-lista">
                            <?php foreach ( $opciones as $i => $opcion ) :
                                $input_id = 'tratamiento-opcion-' . $post_id . '-' . $opcion['id'];
                                $precio   = $formatear( $opcion['precio'] );
                            ?>
                                <input
                                    type="radio"
                                    class="intro-tratamiento__importe-input"
                                    name="tratamiento_opcion_<?php echo esc_attr( $post_id ); ?>"
                                    id="<?php echo esc_attr( $input_id ); ?>"
                                    value="<?php echo esc_attr( $opcion['id'] ); ?>"
                                    data-tratamiento-opcion
                                    data-precio="<?php echo esc_attr( $precio ); ?>"
                                    <?php checked( $i, 0 ); ?>
                                >
                                <label class="intro-tratamiento__importe" for="<?php echo esc_attr( $input_id ); ?>">
                                    <span class="intro-tratamiento__importe-nombre"><?php echo esc_html( $opcion['etiqueta'] ); ?></span>
                                    <span class="intro-tratamiento__importe-precio"><?php echo esc_html( $precio ); ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </fieldset>
                <?php endif; ?>

                <!-- Compra para una misma -->
                <form class="intro-tratamiento__form intro-tratamiento__form--compra" data-add-to-cart>
                    <input type="hidden" name="product_id" value="<?php echo esc_attr( $producto_id ); ?>">
                    <input type="hidden" name="quantity" value="1">

                    <button type="submit" class="intro-tratamiento__cta intro-tratamiento__cta--carrito">Añadir al carrito</button>

                    <p class="intro-tratamiento__form-error" role="alert" hidden></p>
                </form>

                <!-- Regalo -->
                <details class="intro-tratamiento__regalar">
                    <summary class="intro-tratamiento__regalar-trigger">
                        ¿Es para regalo?
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                    </summary>

                    <form class="intro-tratamiento__form intro-tratamiento__form--regalo" data-add-to-cart data-reset>
                        <input type="hidden" name="product_id" value="<?php echo esc_attr( $producto_id ); ?>">
                        <input type="hidden" name="quantity" value="1">
                        <input type="hidden" name="es_regalo" value="1">

                        <fieldset class="intro-tratamiento__regalo">
                            <legend class="intro-tratamiento__importes-titulo">¿Para quién es?</legend>

                            <div class="intro-tratamiento__campo">
                                <label for="regalo-nombre-<?php echo esc_attr( $post_id ); ?>">Nombre y apellidos</label>
                                <input type="text" id="regalo-nombre-<?php echo esc_attr( $post_id ); ?>" name="regalo_nombre" required maxlength="80" autocomplete="off">
                            </div>

                            <div class="intro-tratamiento__campo">
                                <label for="regalo-email-<?php echo esc_attr( $post_id ); ?>">Email</label>
                                <input type="email" id="regalo-email-<?php echo esc_attr( $post_id ); ?>" name="regalo_email" required maxlength="100" autocomplete="off">
                            </div>

                            <div class="intro-tratamiento__campo">
                                <label for="regalo-dedicatoria-<?php echo esc_attr( $post_id ); ?>">Dedicatoria <span>(opcional)</span></label>
                                <textarea id="regalo-dedicatoria-<?php echo esc_attr( $post_id ); ?>" name="regalo_dedicatoria" rows="3" maxlength="300"></textarea>
                            </div>

                            <p class="intro-tratamiento__nota">Enviaremos el bono a este email cuando se confirme el pago. Solo lo usaremos para eso.</p>
                        </fieldset>

                        <button type="submit" class="intro-tratamiento__cta intro-tratamiento__cta--carrito">Añadir regalo al carrito</button>

                        <p class="intro-tratamiento__form-error" role="alert" hidden></p>
                    </form>
                </details>

            <?php elseif ( $puede_comprar ) : ?>
                <button type="button" class="intro-tratamiento__cta" disabled>Próximamente disponible</button>
            <?php else : ?>
                <a class="intro-tratamiento__cta" href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>">Pedir información</a>
            <?php endif; ?>
        </div>

    </div>

</section>