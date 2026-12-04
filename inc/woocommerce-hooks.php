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