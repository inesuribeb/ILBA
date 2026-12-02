<?php
/**
 * Component: Tratamiento card
 *
 * Uso:
 * get_template_part( 'components/beauty-medical/tratamiento-card', null, array( 'post_id' => get_the_ID() ) );
 *
 * Opcional: pasar 'promo' en $args para cambiar o vaciar la etiqueta de promoción.
 * get_template_part( '...', null, array( 'post_id' => get_the_ID(), 'promo' => '' ) );
 */

$post_id = ! empty( $args['post_id'] ) ? (int) $args['post_id'] : get_the_ID();
if ( ! $post_id ) return;

$nombre   = get_field( 'tr_nombre', $post_id ) ?: get_the_title( $post_id );
$duracion = get_field( 'tr_duracion', $post_id );
$img      = get_field( 'tr_img_card', $post_id );

// Tratamientos que muestran "Desde X €" (slug del post).
// Estos no van a la tienda, van a contacto.
$precio_desde_slugs = array(
    'tratamientos-personalizados-de-biologique-recherche',
);
$es_desde = in_array( get_post_field( 'post_name', $post_id ), $precio_desde_slugs, true );

// Precio: si está relleno se formatea, si no → "A consultar".
// Se comprueba vacío a mano para que un 0 cuente como precio.
$precio_raw   = get_field( 'tr_precio', $post_id );
$tiene_precio = ( $precio_raw !== '' && $precio_raw !== null && $precio_raw !== false );

if ( $tiene_precio ) {
    $precio_num   = (float) $precio_raw;
    $decimales    = ( floor( $precio_num ) == $precio_num ) ? 0 : 2; // 120 € / 89,90 €
    $precio_texto = number_format_i18n( $precio_num, $decimales ) . "\u{00A0}€";
} else {
    $precio_texto = 'A consultar';
}

// Etiqueta de promoción (arriba a la derecha de la imagen).
// Vacía = no se muestra.
$promo = isset( $args['promo'] ) ? trim( (string) $args['promo'] ) : 'Black Friday −20%';

// Destino de la card:
// - Precio normal + producto enlazado (tr_producto) → ficha de WooCommerce
// - "Desde", "A consultar" o sin producto enlazado → contacto
$url_contacto = home_url( '/contacto/' );
$url_card     = $url_contacto;

if ( $tiene_precio && ! $es_desde ) {
    $producto_id = get_field( 'tr_producto', $post_id );
    if ( $producto_id && get_post_status( $producto_id ) === 'publish' ) {
        $url_card = get_permalink( $producto_id );
    }
}

// Etiquetas (hasta 4) + Keywords (hasta 5) → se muestran juntas sobre la foto
$tags = array();
for ( $i = 1; $i <= 4; $i++ ) {
    $tag = trim( (string) get_field( 'tr_etiqueta_' . $i, $post_id ) );
    if ( $tag !== '' ) $tags[] = $tag;
}
for ( $i = 1; $i <= 5; $i++ ) {
    $tag = trim( (string) get_field( 'tr_keyword_' . $i, $post_id ) );
    if ( $tag !== '' ) $tags[] = $tag;
}
$tags = array_unique( $tags );

// Clases del precio
$precio_clases = 'tratamiento-card__precio';
if ( ! $tiene_precio ) $precio_clases .= ' tratamiento-card__precio--consultar';
?>

<article class="tratamiento-card">
    <div class="tratamiento-card__link">

        <div class="tratamiento-card__media">
            <?php if ( $img ) : ?>
                <?php echo wp_get_attachment_image( $img['ID'], 'large', false, array(
                    'class'   => 'tratamiento-card__img',
                    'alt'     => esc_attr( $img['alt'] ?: $nombre ),
                    'loading' => 'lazy',
                ) ); ?>
            <?php endif; ?>

            <?php /* Promo desactivada de momento
            <?php if ( $promo !== '' ) : ?>
                <span class="tratamiento-card__promo"><?php echo esc_html( $promo ); ?></span>
            <?php endif; ?>
            */ ?>

            <?php if ( $tags ) : ?>
                <ul class="tratamiento-card__tags">
                    <?php foreach ( $tags as $tag ) : ?>
                        <li class="tratamiento-card__tag"><?php echo esc_html( $tag ); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <div class="tratamiento-card__body">
            <div class="tratamiento-card__header">

                <h3 class="tratamiento-card__title">
                    <a class="tratamiento-card__title-link" href="<?php echo esc_url( $url_card ); ?>">
                        <?php echo esc_html( $nombre ); ?>
                    </a>
                </h3>

                <div class="tratamiento-card__meta">
                    <span class="<?php echo esc_attr( $precio_clases ); ?>">
                        <?php if ( $es_desde && $tiene_precio ) : ?><span class="tratamiento-card__precio-desde">Desde</span><?php endif; ?><?php echo esc_html( $precio_texto ); ?>
                    </span>

                    <?php if ( $duracion ) : ?>
                        <span class="tratamiento-card__duracion"><?php echo esc_html( $duracion ); ?></span>
                    <?php endif; ?>
                </div>

            </div>

            <a class="tratamiento-card__cta" href="<?php echo esc_url( $url_card ); ?>">MÁS INFO</a>
        </div>

    </div>
</article>