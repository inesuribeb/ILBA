<?php
/**
 * Component: Intro tratamiento
 *
 * Uso:
 * get_template_part( 'components/tratamientos/intro-tratamiento', null, array( 'post_id' => get_the_ID() ) );
 */

$post_id = ! empty( $args['post_id'] ) ? (int) $args['post_id'] : get_the_ID();
if ( ! $post_id ) return;

$nombre   = get_field( 'tr_nombre', $post_id ) ?: get_the_title( $post_id );
$titular  = get_field( 'tr_hero_titular', $post_id );
$intro    = get_field( 'tr_intro', $post_id );
$duracion = get_field( 'tr_duracion', $post_id );
$img      = get_field( 'tr_img_card', $post_id );

// Tratamientos que muestran "Desde X €" (mismo array que en la card)
$precio_desde_slugs = array(
    'tratamientos-personalizados-de-biologique-recherche',
);
$es_desde = in_array( get_post_field( 'post_name', $post_id ), $precio_desde_slugs, true );

// Precio: si está relleno se formatea, si no → "A consultar"
$precio_raw   = get_field( 'tr_precio', $post_id );
$tiene_precio = ( $precio_raw !== '' && $precio_raw !== null && $precio_raw !== false );

if ( $tiene_precio ) {
    $precio_num   = (float) $precio_raw;
    $decimales    = ( floor( $precio_num ) == $precio_num ) ? 0 : 2;
    $precio_texto = number_format_i18n( $precio_num, $decimales ) . "\u{00A0}€";
} else {
    $precio_texto = 'A consultar';
}

// Tiene precio cerrado (no "Desde")
$puede_comprar = $tiene_precio && ! $es_desde;

// Producto de WooCommerce vinculado y comprable
$producto_id = $puede_comprar ? (int) get_field( 'tr_producto', $post_id ) : 0;
$producto    = ( $producto_id && function_exists( 'wc_get_product' ) ) ? wc_get_product( $producto_id ) : null;
$se_puede_anadir = $producto && $producto->is_purchasable();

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

            <p class="<?php echo esc_attr( $precio_clases ); ?>">
                <?php if ( $es_desde && $tiene_precio ) : ?><span class="intro-tratamiento__precio-desde">Desde</span><?php endif; ?><?php echo esc_html( $precio_texto ); ?>
            </p>
        </div>

        <!-- 2: Intro -->
        <?php if ( $intro ) : ?>
            <div class="intro-tratamiento__intro">
                <p><?php echo nl2br( esc_html( $intro ) ); ?></p>
            </div>
        <?php endif; ?>

        <!-- 3: Duración + compra / regalo -->
        <div class="intro-tratamiento__acciones"
            <?php if ( $se_puede_anadir ) : ?>data-tratamiento-compra data-endpoint="<?php echo esc_url( $endpoint ); ?>"<?php endif; ?>
        >
            <?php if ( $duracion ) : ?>
                <p class="intro-tratamiento__duracion"><?php echo esc_html( $duracion ); ?></p>
            <?php endif; ?>

            <?php if ( $se_puede_anadir ) : ?>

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