<?php
/**
 * Hooks de WooCommerce
 * Archivo: inc/woocommerce-hooks.php
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Adjunta el PDF del bono al email de confirmación del pedido
 */
add_filter( 'woocommerce_email_attachments', function( $attachments, $email_id, $order, $email = null ) {

    if ( ! $order instanceof WC_Order ) {
        return $attachments;
    }

    // Solo en los emails a la clienta de pedido pagado / completado
    $emails_bono = array( 'customer_processing_order', 'customer_completed_order' );
    if ( ! in_array( $email_id, $emails_bono, true ) ) {
        return $attachments;
    }

    foreach ( $order->get_items() as $item ) {
        $pdf_id = get_post_meta( $item->get_product_id(), 'producto_bono_pdf', true );
        if ( ! $pdf_id ) continue;

        $ruta = get_attached_file( $pdf_id );
        if ( $ruta && file_exists( $ruta ) && ! in_array( $ruta, $attachments, true ) ) {
            $attachments[] = $ruta;
        }
    }

    return $attachments;

}, 10, 4 );



/* =============================================
   Regalos: tarjetas regalo y tratamientos
   ============================================= */

/**
 * ¿El producto es una tarjeta regalo?
 */
function ilba_es_tarjeta_regalo( $product_id ) {
    return has_term( 'tarjetas-regalo', 'product_cat', $product_id );
}

/**
 * ¿Se está añadiendo un tratamiento como regalo?
 * (el formulario de la ficha de tratamiento manda es_regalo=1)
 */
function ilba_es_regalo_tratamiento() {
    return isset( $_POST['es_regalo'] ) && wp_unslash( $_POST['es_regalo'] ) === '1';
}

/**
 * Tipo de regalo de lo que se añade al carrito: 'tarjeta', 'tratamiento' o ''
 */
function ilba_tipo_regalo( $product_id ) {
    if ( ilba_es_tarjeta_regalo( $product_id ) ) {
        return 'tarjeta';
    }
    if ( ilba_es_regalo_tratamiento() ) {
        return 'tratamiento';
    }
    return '';
}

/**
 * Lee y limpia los datos de la destinataria del POST
 */
function ilba_regalo_datos_post() {
    return array(
        'nombre'      => isset( $_POST['regalo_nombre'] ) ? sanitize_text_field( wp_unslash( $_POST['regalo_nombre'] ) ) : '',
        'email'       => isset( $_POST['regalo_email'] ) ? sanitize_email( wp_unslash( $_POST['regalo_email'] ) ) : '',
        'dedicatoria' => isset( $_POST['regalo_dedicatoria'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['regalo_dedicatoria'] ) ), 0, 300 ) : '',
    );
}

/**
 * 1. Validar al añadir al carrito: nombre y email obligatorios
 *    (solo si es tarjeta regalo o tratamiento para regalar)
 */
add_filter( 'woocommerce_add_to_cart_validation', function( $passed, $product_id, $quantity ) {

    $tipo = ilba_tipo_regalo( $product_id );
    if ( $tipo === '' ) {
        return $passed;
    }

    $datos = ilba_regalo_datos_post();

    if ( $datos['nombre'] === '' || ! is_email( $datos['email'] ) ) {
        $que = ( $tipo === 'tarjeta' ) ? 'la tarjeta' : 'el regalo';
        wc_add_notice( sprintf( 'Indica el nombre y un email válido de la persona que recibe %s.', $que ), 'error' );
        return false;
    }

    return $passed;

}, 10, 3 );

/**
 * 2. Guardar los datos en la línea del carrito
 *    (con clave única: cada regalo es una línea aparte aunque se repitan datos)
 */
add_filter( 'woocommerce_add_cart_item_data', function( $cart_item_data, $product_id ) {

    $tipo = ilba_tipo_regalo( $product_id );

    if ( $tipo !== '' ) {
        $cart_item_data['ilba_regalo']      = ilba_regalo_datos_post();
        $cart_item_data['ilba_regalo_tipo'] = $tipo;
        $cart_item_data['ilba_regalo_key']  = md5( microtime() . wp_rand() );
    }

    return $cart_item_data;

}, 10, 2 );

/**
 * 3. Mostrarlos en carrito y checkout
 */
add_filter( 'woocommerce_get_item_data', function( $item_data, $cart_item ) {

    if ( empty( $cart_item['ilba_regalo'] ) ) {
        return $item_data;
    }

    $r = $cart_item['ilba_regalo'];

    if ( ( $cart_item['ilba_regalo_tipo'] ?? '' ) === 'tratamiento' ) {
        $item_data[] = array( 'key' => 'Regalo', 'value' => 'Sí' );
    }

    $item_data[] = array( 'key' => 'Para',  'value' => esc_html( $r['nombre'] ) );
    $item_data[] = array( 'key' => 'Email', 'value' => esc_html( $r['email'] ) );

    if ( $r['dedicatoria'] !== '' ) {
        $item_data[] = array( 'key' => 'Dedicatoria', 'value' => esc_html( $r['dedicatoria'] ) );
    }

    return $item_data;

}, 10, 2 );

/**
 * 4. Guardarlos en la línea del pedido (admin + emails)
 */
add_action( 'woocommerce_checkout_create_order_line_item', function( $item, $cart_item_key, $values, $order ) {

    if ( empty( $values['ilba_regalo'] ) ) {
        return;
    }

    $r    = $values['ilba_regalo'];
    $tipo = $values['ilba_regalo_tipo'] ?? 'tarjeta';

    $item->add_meta_data( 'Para', $r['nombre'], true );
    $item->add_meta_data( 'Email destinatario', $r['email'], true );

    if ( $r['dedicatoria'] !== '' ) {
        $item->add_meta_data( 'Dedicatoria', $r['dedicatoria'], true );
    }

    // Oculto (empieza por _): decide el texto del email a la destinataria
    $item->add_meta_data( '_regalo_tipo', $tipo, true );

}, 10, 4 );

/**
 * 5. Enviar el regalo a la destinataria cuando el pedido está pagado
 *    (una sola vez por línea, aunque el pedido cambie de estado)
 */
function ilba_enviar_tarjetas_regalo( $order_id ) {

    $order = wc_get_order( $order_id );
    if ( ! $order ) {
        return;
    }

    $comprador = trim( $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() );
    $de        = $comprador !== '' ? $comprador : 'Alguien especial';

    foreach ( $order->get_items() as $item ) {

        $email = $item->get_meta( 'Email destinatario' );
        if ( ! $email || $item->get_meta( '_regalo_enviado' ) ) {
            continue;
        }

        $nombre      = $item->get_meta( 'Para' );
        $dedicatoria = $item->get_meta( 'Dedicatoria' );
        $tipo        = $item->get_meta( '_regalo_tipo' ) ?: 'tarjeta';

        // PDF del producto (mismo campo que el bono)
        $adjuntos = array();
        $pdf_id   = get_post_meta( $item->get_product_id(), 'producto_bono_pdf', true );
        $ruta     = $pdf_id ? get_attached_file( $pdf_id ) : '';
        if ( $ruta && file_exists( $ruta ) ) {
            $adjuntos[] = $ruta;
        }

        if ( $tipo === 'tratamiento' ) {
            // Asunto con el nombre del producto: "Inés Uribe te ha regalado Bono 6 sesiones: Total Body Lift"
            $asunto  = sprintf( '%s te ha regalado %s', $de, $item->get_name() );
            $regalo  = 'el tratamiento <strong>' . esc_html( $item->get_name() ) . '</strong>';
            $canjear = '<p>Tienes el bono adjunto en este email. Para reservar tu cita, contacta con tu centro ILBA:</p>';
            $nota    = 'Bono de tratamiento';
        } else {
            $asunto  = sprintf( '%s te ha regalado una tarjeta regalo de ILBA', $de );
            $regalo  = 'una <strong>' . esc_html( $item->get_name() ) . '</strong>';
            $canjear = '<p>Tienes la tarjeta adjunta en este email. Para canjearla, contacta con tu centro ILBA y te asesoraremos para elegir el tratamiento que más te convenga:</p>';
            $nota    = 'Tarjeta regalo';
        }

        $mensaje  = '<p>Hola ' . esc_html( $nombre ) . ',</p>';
        $mensaje .= '<p>' . esc_html( $de ) . ' te ha regalado ' . $regalo . ' para disfrutar en ILBA.</p>';

        if ( $dedicatoria ) {
            $mensaje .= '<blockquote style="margin:1.5em 0;padding-left:1em;border-left:2px solid #1a1a1a;font-style:italic;">' . nl2br( esc_html( $dedicatoria ) ) . '</blockquote>';
        }

        $mensaje .= $canjear;
        $mensaje .= '<p>Bilbao · 94 439 50 41 · bilbao@ilbainternational.com<br>Donosti · 94 316 81 36 · donosti@ilbainternational.com</p>';

        $mailer  = WC()->mailer();
        $html    = $mailer->wrap_message( 'Tienes un regalo', $mensaje );
        $enviado = $mailer->send( $email, $asunto, $html, array( 'Content-Type: text/html; charset=UTF-8' ), $adjuntos );

        if ( $enviado ) {
            $item->update_meta_data( '_regalo_enviado', current_time( 'mysql' ) );
            $item->save();
            $order->add_order_note( sprintf( '%s enviado a %s (%s).', $nota, $nombre, $email ) );
        } else {
            $order->add_order_note( sprintf( 'ERROR: no se ha podido enviar el regalo a %s. Reenviar a mano.', $email ) );
        }
    }
}
add_action( 'woocommerce_order_status_processing', 'ilba_enviar_tarjetas_regalo' );
add_action( 'woocommerce_order_status_completed', 'ilba_enviar_tarjetas_regalo' );