<?php
add_action( 'wp_enqueue_scripts', function() {
    wp_enqueue_style(
        'parent-style',
        get_template_directory_uri() . '/style.css'
    );
     // Child theme — aquí están tus fonts y variables
     wp_enqueue_style(
        'child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array( 'parent-style' ),
        filemtime( get_stylesheet_directory() . '/style.css' )
    );
});

/**
 * Cargar CPTs
 */
require_once get_stylesheet_directory() . '/inc/cpt/_load-cpts.php';
require_once get_stylesheet_directory() . '/inc/acf/_load-acf.php';

require_once get_stylesheet_directory() . '/inc/config/secciones-menu.php';
require_once get_stylesheet_directory() . '/inc/config/panel-tienda.php';

require_once get_stylesheet_directory() . '/inc/enqueue.php';

require_once get_stylesheet_directory() . '/inc/form-handler-centros.php';
require_once get_stylesheet_directory() . '/inc/pr-form-handler.php';

// Hooks de WooCommerce (solo si WooCommerce está activo)
if ( class_exists( 'WooCommerce' ) ) {
    require_once get_stylesheet_directory() . '/inc/woocommerce-hooks.php';
}

add_filter( 'show_admin_bar', '__return_false' );


add_filter( 'body_class', function( $classes ) {
    if ( is_page() ) {
        $page = get_queried_object();
        if ( $page ) {
            $classes[] = 'page-' . $page->post_name;
            $classes[] = 'page-id-' . $page->ID;
        }
    }

    if ( is_singular( 'protocolos' ) ) {
        $classes[] = 'single-protocolos-dark';
    }

    // Black Friday hereda los estilos de Contacto (fondo, footer…)
    if ( is_page( 'black-friday' ) ) {
        $classes[] = 'page-contacto';
    }
    
    return $classes;
});


// --- Beauty & Medical: rewrites y permalink personalizado ---

function ilba_beauty_medical_rewrites() {
    $categorias = array( 'beauty', 'medical' );

    foreach ( $categorias as $cat ) {
        add_rewrite_rule(
            '^' . $cat . '/([^/]+)/?$',
            'index.php?post_type=beauty_medical&name=$matches[1]',
            'top'
        );
    }
}
add_action( 'init', 'ilba_beauty_medical_rewrites' );

function ilba_beauty_medical_permalink( $url, $post ) {
    if ( $post->post_type !== 'beauty_medical' ) return $url;

    $categoria = get_field( 'bm_categoria', $post->ID );

    if ( $categoria ) {
        return home_url( $categoria . '/' . $post->post_name . '/' );
    }

    return $url;
}
add_filter( 'post_type_link', 'ilba_beauty_medical_permalink', 10, 2 );


// --- CF7: opciones dinámicas ACF en formulario de protocolos ---

add_filter( 'wpcf7_form_elements', function( $html ) {
    if ( ! is_singular( 'protocolos' ) ) return $html;

    $preguntas = array();
    for ( $i = 1; $i <= 4; $i++ ) {
        $pregunta = get_field( 'pr_form_pregunta_' . $i );
        if ( $pregunta ) $preguntas[] = '<option value="' . esc_attr( $pregunta ) . '">' . esc_html( $pregunta ) . '</option>';
    }

    if ( empty( $preguntas ) ) return $html;

    $opciones = implode( '', $preguntas );

    $html = preg_replace(
        '/(<select[^>]*id="pr-form-select-momento"[^>]*>)(.*?)(<\/select>)/s',
        '$1<option value="" disabled selected>¿En qué momento estás?*</option>' . $opciones . '$3',
        $html
    );

    return $html;
});


// --- WooCommerce: templates personalizados ---

// function ilba_woo_templates( $template ) {
//     if ( ! function_exists( 'is_shop' ) ) return $template;

//     if ( is_shop() || is_product_category() || is_product_tag() ) {
//         $custom = get_stylesheet_directory() . '/woocommerce/archive-product.php';
//         if ( file_exists( $custom ) ) return $custom;
//     }
//     if ( is_product() ) {
//         $custom = get_stylesheet_directory() . '/woocommerce/single-product.php';
//         if ( file_exists( $custom ) ) return $custom;
//     }
//     return $template;
// }
// add_filter( 'template_include', 'ilba_woo_templates', 99 );
function ilba_woo_templates( $template ) {
    if ( ! function_exists( 'is_shop' ) ) return $template;

    if ( is_shop() || is_product_category() || is_product_tag() || is_tax( 'pack' ) ) {
        $custom = get_stylesheet_directory() . '/woocommerce/archive-product.php';
        if ( file_exists( $custom ) ) return $custom;
    }
    if ( is_product() ) {
        $custom = get_stylesheet_directory() . '/woocommerce/single-product.php';
        if ( file_exists( $custom ) ) return $custom;
    }
    return $template;
}
add_filter( 'template_include', 'ilba_woo_templates', 99 );

// --- WooCommerce: cart y checkout ---

function ilba_woo_cart_checkout_templates( $template ) {
    if ( ! function_exists( 'is_cart' ) ) return $template;

    if ( is_cart() ) {
        $custom = get_stylesheet_directory() . '/woocommerce/cart/cart.php';
        if ( file_exists( $custom ) ) return $custom;
    }
    if ( is_checkout() ) {
        $custom = get_stylesheet_directory() . '/woocommerce/checkout/checkout.php';
        if ( file_exists( $custom ) ) return $custom;
    }
    return $template;
}
add_filter( 'template_include', 'ilba_woo_cart_checkout_templates', 99 );

// --- WooCommerce: actualizar fragmentos del carrito ---
// add_filter( 'woocommerce_add_to_cart_fragments', function( $fragments ) {


//     $fragments['a#abrir-modal-carrito'] = '<a href="#" class="header__nav-link header__nav-link--carrito" id="abrir-modal-carrito">Carrito [<span class="carrito-count">' . WC()->cart->get_cart_contents_count() . '</span>]</a>';
//     ob_start();
//     get_template_part( 'components/shop/modal/modal-carrito' );
//     $fragments['#modal-carrito'] = ob_get_clean();

//     return $fragments;
// } );
add_filter( 'woocommerce_add_to_cart_fragments', function( $fragments ) {

    $fragments['a#abrir-modal-carrito'] = '<a href="#" class="header__nav-link header__nav-link--carrito" id="abrir-modal-carrito">Carrito [<span class="carrito-count">' . WC()->cart->get_cart_contents_count() . '</span>]</a>';
    $fragments['a#abrir-modal-carrito-mobile'] = '<a href="#" class="header-mobile__carrito-btn" id="abrir-modal-carrito-mobile">' . WC()->cart->get_cart_contents_count() . '</a>';

    ob_start();
    get_template_part( 'components/shop/modal/modal-carrito' );
    $html = ob_get_clean();

    // Forzar que el modal siempre se renderice cerrado
    $html = str_replace( 'class="modal-carrito is-open"', 'class="modal-carrito"', $html );
    $html = str_replace( 'aria-hidden="false"', 'aria-hidden="true"', $html );

    $fragments['#modal-carrito'] = $html;

    return $fragments;
} );

// --- WooCommerce: quitar avisos de añadido/eliminado del carrito ---
add_filter( 'wc_add_to_cart_message_html', '__return_empty_string' );
remove_action( 'woocommerce_cart_item_removed', 'woocommerce_cart_item_removed_notice' );
add_filter( 'woocommerce_cart_item_removed_notice_type', '__return_empty_string' );


// function ilba_popup_global() {
//     get_template_part('parts/popup-global');
// }
// add_action('wp_footer', 'ilba_popup_global');

add_action( 'init', function() {
    register_taxonomy( 'pack', 'product', array(
        'label'             => 'Packs',
        'hierarchical'      => true,
        'public'            => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_nav_menus' => false,
        'show_in_rest'      => true,
        'rewrite'           => array( 'slug' => 'pack' ),
    ) );
});

add_action( 'init', function() {
    $packs = array(
        'Antimanchas'                         => 'antimanchas',
        'Rosácea y piel sensible'              => 'rosacea-y-piel-sensible',
        'Hidratación intensa y reparación'     => 'hidratacion-intensa-y-reparacion',
        'Acné activo'                          => 'acne-activo',
        'Reafirmación y firmeza'               => 'reafirmacion-y-firmeza',
        'Luminosidad y efecto glow'            => 'luminosidad-y-efecto-glow',
        'Piel grasa y poro dilatado'           => 'piel-grasa-y-poro-dilatado',
        'Primeras arrugas'                     => 'primeras-arrugas',
        'Post tratamiento médico-estético'     => 'post-tratamiento-medico-estetico',
        'Piel seca y nutrición intensa'        => 'piel-seca-y-nutricion-intensa',
        'Piel Madura'                          => 'piel-madura',
        'Piel apagada con textura irregular'   => 'piel-apagada-con-textura-irregular',
    );

    foreach ( $packs as $nombre => $slug ) {
        if ( ! term_exists( $slug, 'pack' ) ) {
            wp_insert_term( $nombre, 'pack', array( 'slug' => $slug ) );
        }
    }
}, 20 ); // después de register_taxonomy




// Lazito que sigue al cursor
add_action( 'wp_footer', function () {
	printf(
		'<img class="cursor-follower" src="%s" alt="" aria-hidden="true" width="32" height="32" decoding="async">',
        esc_url( get_stylesheet_directory_uri() . '/images/ilba_navidad_piruleta.webp' )

	);
} );