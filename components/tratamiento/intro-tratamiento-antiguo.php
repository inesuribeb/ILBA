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

// Se puede comprar: tiene precio y no es "Desde"
$puede_comprar = $tiene_precio && ! $es_desde;
$producto_id   = $puede_comprar ? (int) get_field( 'tr_producto', $post_id ) : 0;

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

        <!-- 3: Duración + botón -->
        <div class="intro-tratamiento__acciones">
            <?php if ( $duracion ) : ?>
                <p class="intro-tratamiento__duracion"><?php echo esc_html( $duracion ); ?></p>
            <?php endif; ?>

            <?php if ( $puede_comprar ) : ?>
                <button
                    type="button"
                    class="intro-tratamiento__cta"
                    data-tratamiento-id="<?php echo esc_attr( $post_id ); ?>"
                    <?php if ( $producto_id ) : ?>data-producto-id="<?php echo esc_attr( $producto_id ); ?>"<?php endif; ?>
                >Próximamente disponible</button>
            <?php else : ?>
                <a class="intro-tratamiento__cta" href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>">Pedir información</a>
            <?php endif; ?>
        </div>

    </div>

</section>