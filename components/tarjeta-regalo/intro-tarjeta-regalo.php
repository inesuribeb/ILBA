<?php
/**
 * Component: Intro tarjeta regalo
 * Misma estructura y clases que intro-tratamiento, contenido fijo.
 * Importes: productos de la categoría "tarjetas-regalo".
 */

$nombre  = 'Tarjeta regalo';
$titular = 'Tú regalas. Del resto nos ocupamos nosotros.';
$img_url = get_stylesheet_directory_uri() . '/images/navidad_regalo.avif';

// --- Importes (productos de la categoría Tarjetas regalo) ---
$tarjetas = function_exists( 'wc_get_products' ) ? wc_get_products( array(
    'status'   => 'publish',
    'limit'    => -1,
    'category' => array( 'tarjetas-regalo' ),
) ) : array();

$tarjetas = array_values( array_filter( $tarjetas, function( $p ) {
    return $p->is_purchasable() && $p->get_price() !== '';
} ) );

usort( $tarjetas, function( $a, $b ) {
    return (float) $a->get_price() <=> (float) $b->get_price();
} );

// 150 → "150 €" · 150.5 → "150,50 €"
$formatear = function( $precio ) {
    $num = (float) $precio;
    $dec = ( floor( $num ) == $num ) ? 0 : 2;
    return number_format_i18n( $num, $dec ) . "\u{00A0}€";
};

$importes_texto = array_map( function( $p ) use ( $formatear ) {
    return $formatear( $p->get_price() );
}, $tarjetas );

// "150 €, 200 €, 300 € o 500 €"
$lista_importes = '';
if ( count( $importes_texto ) > 1 ) {
    $ultimo         = array_pop( $importes_texto );
    $lista_importes = implode( ', ', $importes_texto ) . ' o ' . $ultimo;
} elseif ( $importes_texto ) {
    $lista_importes = $importes_texto[0];
}

$hay_tarjetas = ! empty( $tarjetas );
$endpoint     = class_exists( 'WC_AJAX' ) ? WC_AJAX::get_endpoint( 'add_to_cart' ) : '';
?>

<section class="intro-tratamiento intro-tratamiento--tarjeta" data-tarjeta-regalo>

    <div class="intro-tratamiento__media">
        <img
            class="intro-tratamiento__img"
            src="<?php echo esc_url( $img_url ); ?>"
            alt="Tarjeta regalo ILBA"
            loading="eager"
            fetchpriority="high"
        >
    </div>

    <div class="intro-tratamiento__contenido">

        <!-- 1: Título, titular, precio -->
        <div class="intro-tratamiento__cabecera">
            <h1 class="intro-tratamiento__titulo"><?php echo esc_html( $nombre ); ?></h1>
            <p class="intro-tratamiento__titular"><?php echo esc_html( $titular ); ?></p>

            <?php if ( $hay_tarjetas ) : ?>
                <p class="intro-tratamiento__precio" aria-live="polite">
                    <?php echo esc_html( $formatear( $tarjetas[0]->get_price() ) ); ?>
                </p>
            <?php endif; ?>
        </div>

        <!-- 2: Intro -->
        <div class="intro-tratamiento__intro">
            <p>Regalar un facial sin saber qué necesita la piel de la otra persona es complicado. Regalarle la posibilidad de elegir, no tanto. Con las tarjetas regalo de ILBA tú eliges el importe y nosotros nos encargamos del resto. Puede canjearlo por cualquiera de nuestros tratamientos faciales o corporales y, cuando venga al centro, le asesoraremos para encontrar el que más le convenga. ¿Y si le sobra dinero? No se pierde: dejamos el saldo anotado en su ficha para que pueda utilizarlo en otro tratamiento o en productos de cosmética.</p>

            <h2 class="intro-tratamiento__subtitulo">¿Cómo funciona?</h2>
            <ol class="intro-tratamiento__pasos">
                <?php if ( $lista_importes ) : ?>
                    <li>Elige el importe: <?php echo esc_html( $lista_importes ); ?>.</li>
                <?php else : ?>
                    <li>Elige el importe.</li>
                <?php endif; ?>
                <li>Regala la tarjeta. No hace falta que elijas el tratamiento ni la fecha.</li>
                <li>La persona que la recibe contacta con ILBA y elige su tratamiento con nuestro asesoramiento.</li>
            </ol>

            <p>¿Quieres regalar otro importe? Puedes comprar varias tarjetas o llamar al centro. Te preparamos una tarjeta por el importe que quieras y puedes abonarla mediante transferencia bancaria. Así de fácil.</p>
        </div>

        <!-- 3: Importe + destinataria + botón -->
        <div class="intro-tratamiento__acciones">

            <?php if ( $hay_tarjetas ) : ?>

                <form class="intro-tratamiento__form" data-endpoint="<?php echo esc_url( $endpoint ); ?>">

                    <fieldset class="intro-tratamiento__importes">
                        <legend class="intro-tratamiento__importes-titulo">Importe</legend>

                        <div class="intro-tratamiento__importes-lista">
                            <?php foreach ( $tarjetas as $i => $tarjeta ) :
                                $input_id = 'tarjeta-importe-' . $tarjeta->get_id();
                                $texto    = $formatear( $tarjeta->get_price() );
                            ?>
                                <input
                                    type="radio"
                                    class="intro-tratamiento__importe-input"
                                    name="tarjeta_regalo_producto"
                                    id="<?php echo esc_attr( $input_id ); ?>"
                                    value="<?php echo esc_attr( $tarjeta->get_id() ); ?>"
                                    data-precio="<?php echo esc_attr( $texto ); ?>"
                                    <?php checked( $i, 0 ); ?>
                                >
                                <label class="intro-tratamiento__importe" for="<?php echo esc_attr( $input_id ); ?>">
                                    <?php echo esc_html( $texto ); ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </fieldset>

                    <fieldset class="intro-tratamiento__regalo">
                        <legend class="intro-tratamiento__importes-titulo">¿Para quién es?</legend>

                        <div class="intro-tratamiento__campo">
                            <label for="regalo-nombre">Nombre y apellidos</label>
                            <input type="text" id="regalo-nombre" name="regalo_nombre" required maxlength="80" autocomplete="off">
                        </div>

                        <div class="intro-tratamiento__campo">
                            <label for="regalo-email">Email</label>
                            <input type="email" id="regalo-email" name="regalo_email" required maxlength="100" autocomplete="off">
                        </div>

                        <div class="intro-tratamiento__campo">
                            <label for="regalo-dedicatoria">Dedicatoria <span>(opcional)</span></label>
                            <textarea id="regalo-dedicatoria" name="regalo_dedicatoria" rows="3" maxlength="300"></textarea>
                        </div>

                        <p class="intro-tratamiento__nota">Enviaremos la tarjeta a este email cuando se confirme el pago. Solo lo usaremos para eso.</p>
                    </fieldset>

                    <button type="submit" class="intro-tratamiento__cta intro-tratamiento__cta--carrito">Añadir al carrito</button>

                    <p class="intro-tratamiento__form-error" role="alert" hidden></p>

                </form>

            <?php else : ?>
                <a class="intro-tratamiento__cta" href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>">Pedir información</a>
            <?php endif; ?>

        </div>

    </div>

</section>