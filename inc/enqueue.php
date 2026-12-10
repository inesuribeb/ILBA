<?php
/**
 * Enqueue de estilos y scripts
 */

function ilba_enqueue_assets() {

    $dir = get_stylesheet_directory();
    $uri = get_stylesheet_directory_uri();


    // --- Global ---
wp_enqueue_style( 'ilba-banner-fijo', $uri . '/css/global/banner-fijo.css', array(), filemtime( $dir . '/css/global/banner-fijo.css' ) );
wp_enqueue_script( 'ilba-banner-fijo', $uri . '/js/global/banner-fijo.js', array(), filemtime( $dir . '/js/global/banner-fijo.js' ), true );
wp_enqueue_style( 'ilba-cursor-follower',  $uri . '/css/global/cursor-follower.css', array(), filemtime( $dir . '/css/global/cursor-follower.css' ) );
wp_enqueue_script( 'ilba-cursor-follower', $uri . '/js/global/cursor-follower.js',   array(), filemtime( $dir . '/js/global/cursor-follower.js' ),   true );

    // --- Header y footer (todas las páginas) ---
    wp_enqueue_style( 'ilba-header',        $uri . '/css/header/header.css',        array(), filemtime( $dir . '/css/header/header.css' ) );
    wp_enqueue_style( 'ilba-header-mobile', $uri . '/css/header/header-mobile.css', array(), filemtime( $dir . '/css/header/header-mobile.css' ) );
    wp_enqueue_style( 'ilba-header-panel',  $uri . '/css/header/header-panel.css',  array(), filemtime( $dir . '/css/header/header-panel.css' ) );
    wp_enqueue_style( 'ilba-header-regala', $uri . '/css/header/header-regala.css', array( 'ilba-header-panel' ), filemtime( $dir . '/css/header/header-regala.css' ) );
    wp_enqueue_style( 'ilba-modal-carrito', $uri . '/css/shop/modal/modal-carrito.css', array(), filemtime( $dir . '/css/shop/modal/modal-carrito.css' ) );
    wp_enqueue_script( 'ilba-modal-carrito', $uri . '/js/shop/modal/modal-carrito.js', array( 'jquery' ), filemtime( $dir . '/js/shop/modal/modal-carrito.js' ), true );
    wp_enqueue_style( 'ilba-footer',        $uri . '/css/footer/footer.css',        array(), filemtime( $dir . '/css/footer/footer.css' ) );
    wp_enqueue_script( 'ilba-header',        $uri . '/js/header/header.js',        array(), filemtime( $dir . '/js/header/header.js' ),        true );
    wp_enqueue_script( 'ilba-header-mobile', $uri . '/js/header/header-mobile.js', array(), filemtime( $dir . '/js/header/header-mobile.js' ), true );

        // --- Popup global (todas las páginas) ---
    wp_enqueue_style( 'ilba-popup-global',  $uri . '/css/popup/popup-global.css', array(), filemtime( $dir . '/css/popup/popup-global.css' ) );
    wp_enqueue_script( 'ilba-popup-global', $uri . '/js/popup/popup-global.js',   array(), filemtime( $dir . '/js/popup/popup-global.js' ),   true );
    

    // --- Home ---
    if ( is_front_page() ) {
        wp_enqueue_style( 'ilba-hero',               $uri . '/css/home/hero.css',               array(), filemtime( $dir . '/css/home/hero.css' ) );
        wp_enqueue_style( 'ilba-nuestros-servicios', $uri . '/css/home/nuestros-servicios.css', array(), filemtime( $dir . '/css/home/nuestros-servicios.css' ) );
        wp_enqueue_style( 'ilba-nuestra-clinica',    $uri . '/css/home/section-clinica.css',    array(), filemtime( $dir . '/css/home/section-clinica.css' ) );
        wp_enqueue_style( 'ilba-conocenos',          $uri . '/css/home/section-conocenos.css',  array(), filemtime( $dir . '/css/home/section-conocenos.css' ) );
        wp_enqueue_style( 'ilba-marcas',             $uri . '/css/home/section-marcas.css',     array(), filemtime( $dir . '/css/home/section-marcas.css' ) );
        wp_enqueue_style( 'ilba-img-video',          $uri . '/css/home/section-img-video.css',  array(), filemtime( $dir . '/css/home/section-img-video.css' ) );
        wp_enqueue_style( 'ilba-nuestra-coleccion',          $uri . '/css/home/section-nuestra-coleccion.css',  array(), filemtime( $dir . '/css/home/section-nuestra-coleccion.css' ) );
        wp_enqueue_style( 'ilba-nuestras-clinicas',          $uri . '/css/home/section-nuestras-clinicas.css',  array(), filemtime( $dir . '/css/home/section-nuestras-clinicas.css' ) );
        wp_enqueue_style( 'ilba-portada-promo', $uri . '/css/home/portada-promo.css', array(), filemtime( $dir . '/css/home/portada-promo.css' ) );

        wp_enqueue_script( 'ilba-sticky-tag',      $uri . '/js/home/sticky-tag.js',      array(), filemtime( $dir . '/js/home/sticky-tag.js' ),      true );
        wp_enqueue_script( 'ilba-cards-servicios', $uri . '/js/home/cards-servicios.js', array(), filemtime( $dir . '/js/home/cards-servicios.js' ), true );
        wp_enqueue_script( 'ilba-cards-coleccion', $uri . '/js/home/cards-coleccion.js', array(), filemtime( $dir . '/js/home/cards-coleccion.js' ), true );
        wp_enqueue_script( 'ilba-nav-tienda',      $uri . '/js/home/function-nav-tienda.js', array(), filemtime( $dir . '/js/home/function-nav-tienda.js' ), true );
    }

     // --- Tratamientos (archivo) ---
     if ( is_post_type_archive( 'tratamientos' ) ) {
        wp_enqueue_style( 'ilba-tratamiento-card', $uri . '/css/beauty-medical/components/tratamiento-card-2.css', array(), filemtime( $dir . '/css/beauty-medical/components/tratamiento-card-2.css' ) );
        wp_enqueue_style( 'ilba-tratamientos', $uri . '/css/tratamientos/tratamientos.css', array(), filemtime( $dir . '/css/tratamientos/tratamientos.css' ) );
        wp_enqueue_script( 'ilba-tratamientos', $uri . '/js/tratamientos/tratamientos.js', array(), filemtime( $dir . '/js/tratamientos/tratamientos.js' ), true );
    }

    if ( is_singular( 'tratamientos' ) ) {
        wp_enqueue_style( 'ilba-intro-tratamiento', $uri . '/css/tratamiento/intro-tratamiento.css', array(), filemtime( $dir . '/css/tratamiento/intro-tratamiento.css' ) );
        wp_enqueue_script( 'ilba-intro-tratamiento', $uri . '/js/tratamiento/intro-tratamiento.js', array( 'jquery', 'ilba-modal-carrito' ), filemtime( $dir . '/js/tratamiento/intro-tratamiento.js' ), true );    
    }

    // --- Tarjeta regalo (página) ---
    if ( is_page( 'tarjeta-regalo' ) ) {
        wp_enqueue_style( 'ilba-intro-tratamiento', $uri . '/css/tratamiento/intro-tratamiento.css', array(), filemtime( $dir . '/css/tratamiento/intro-tratamiento.css' ) );
    
        wp_enqueue_style( 'ilba-tarjeta-regalo', $uri . '/css/tarjeta-regalo/tarjeta-regalo.css', array( 'ilba-intro-tratamiento' ), filemtime( $dir . '/css/tarjeta-regalo/tarjeta-regalo.css' ) );
        wp_enqueue_script( 'ilba-tarjeta-regalo', $uri . '/js/tarjeta-regalo/tarjeta-regalo.js', array(), filemtime( $dir . '/js/tarjeta-regalo/tarjeta-regalo.js' ), true );
    }

    // --- Beauty & Medical ---
    if ( is_singular( 'beauty_medical' ) ) {
        wp_enqueue_style( 'ilba-bm-hero',        $uri . '/css/beauty-medical/hero.css',        array(), filemtime( $dir . '/css/beauty-medical/hero.css' ) );
        wp_enqueue_style( 'ilba-bm-info',        $uri . '/css/beauty-medical/info.css',        array(), filemtime( $dir . '/css/beauty-medical/info.css' ) );
        wp_enqueue_style( 'ilba-bm-tratamientos', $uri . '/css/beauty-medical/tratamientos.css', array(), filemtime( $dir . '/css/beauty-medical/tratamientos.css' ) );
        wp_enqueue_style( 'ilba-bm-tratamientos-grid', $uri . '/css/beauty-medical/tratamiento-grid.css', array(), filemtime( $dir . '/css/beauty-medical/tratamiento-grid.css' ) );
        
        wp_enqueue_style( 'ilba-bm-tratamiento-card', $uri . '/css/beauty-medical/components/tratamiento-card-2.css', array( 'ilba-bm-tratamientos-grid' ), filemtime( $dir . '/css/beauty-medical/components/tratamiento-card-2.css' ) );
      
        wp_enqueue_script( 'ilba-bm-sticky-img', $uri . '/js/beauty-medical/sticky-img.js', array(), filemtime( $dir . '/js/beauty-medical/sticky-img.js' ), true );
    }

    // --- Servicios ---
    if ( is_singular( 'servicios' ) ) {
        wp_enqueue_style( 'ilba-sv-layout',      $uri . '/css/servicios/layout.css',      array(), filemtime( $dir . '/css/servicios/layout.css' ) );
        wp_enqueue_style( 'ilba-sv-hero',        $uri . '/css/servicios/hero.css',        array(), filemtime( $dir . '/css/servicios/hero.css' ) );
        wp_enqueue_style( 'ilba-sv-info',        $uri . '/css/servicios/info.css',        array(), filemtime( $dir . '/css/servicios/info.css' ) );
        wp_enqueue_style( 'ilba-sv-tratamientos', $uri . '/css/servicios/tratamientos.css', array(), filemtime( $dir . '/css/servicios/tratamientos.css' ) );
        wp_enqueue_style( 'ilba-sv-equipo', $uri . '/css/servicios/equipo-medico.css', array(), filemtime( $dir . '/css/servicios/equipo-medico.css' ) );
        wp_enqueue_style( 'ilba-sv-contacto',    $uri . '/css/servicios/contacto.css',    array(), filemtime( $dir . '/css/servicios/contacto.css' ) );

        wp_enqueue_script( 'ilba-sv-acordeones',  $uri . '/js/servicios/acordeones.js',  array(), filemtime( $dir . '/js/servicios/acordeones.js' ),  true );
        wp_enqueue_script( 'ilba-sv-scrollspy',   $uri . '/js/servicios/scrollspy.js',   array(), filemtime( $dir . '/js/servicios/scrollspy.js' ),   true );
        wp_enqueue_script( 'ilba-sv-contacto',    $uri . '/js/servicios/contacto.js',    array(), filemtime( $dir . '/js/servicios/contacto.js' ),    true );
        wp_enqueue_script( 'ilba-sv-tratamientos', $uri . '/js/servicios/tratamientos.js', array(), filemtime( $dir . '/js/servicios/tratamientos.js' ), true );
    }

    // --- Protocolos ---
    if ( is_singular( 'protocolos' ) ) {
        wp_enqueue_style( 'ilba-pr-layout',     $uri . '/css/protocolos/layout.css',     array(), filemtime( $dir . '/css/protocolos/layout.css' ) );
        wp_enqueue_style( 'ilba-pr-hero',       $uri . '/css/protocolos/hero.css',       array(), filemtime( $dir . '/css/protocolos/hero.css' ) );
        wp_enqueue_style( 'ilba-pr-info',       $uri . '/css/protocolos/info.css',       array(), filemtime( $dir . '/css/protocolos/info.css' ) );
        wp_enqueue_style( 'ilba-pr-queincluye', $uri . '/css/protocolos/que-incluye.css', array(), filemtime( $dir . '/css/protocolos/que-incluye.css' ) );
        wp_enqueue_style( 'ilba-pr-formulario', $uri . '/css/protocolos/formulario.css', array(), filemtime( $dir . '/css/protocolos/formulario.css' ) );

        wp_enqueue_script( 'ilba-pr-desplegable', $uri . '/js/protocolos/desplegable.js', array(), filemtime( $dir . '/js/protocolos/desplegable.js' ), true );
        wp_enqueue_script( 'ilba-pr-formulario', $uri . '/js/protocolos/formulario.js',   array(), filemtime( $dir . '/js/protocolos/formulario.js' ),   true );
        wp_localize_script( 'ilba-pr-formulario', 'ilba_ajax', array( 'url' => admin_url( 'admin-ajax.php' ) ) );

    }

    // --- Aparatología ---
    if ( is_singular( 'aparatologia' ) ) {
        wp_enqueue_style( 'ilba-ap-hero',        $uri . '/css/aparatologia/hero.css',        array(), filemtime( $dir . '/css/aparatologia/hero.css' ) );
        wp_enqueue_style( 'ilba-ap-descripcion', $uri . '/css/aparatologia/descripcion.css', array(), filemtime( $dir . '/css/aparatologia/descripcion.css' ) );
        wp_enqueue_style( 'ilba-ap-relacionados', $uri . '/css/aparatologia/relacionados.css', array(), filemtime( $dir . '/css/aparatologia/relacionados.css' ) );

        wp_enqueue_script( 'ilba-ap-acordeones', $uri . '/js/aparatologia/acordeones.js', array(), filemtime( $dir . '/js/aparatologia/acordeones.js' ), true );
    }

    // --- Somos ---
    if ( is_page( 'somos' ) ) {
        wp_enqueue_style( 'ilba-somos-hero',    $uri . '/css/somos/hero.css',    array(), filemtime( $dir . '/css/somos/hero.css' ) );
        wp_enqueue_style( 'ilba-somos-intro',   $uri . '/css/somos/intro.css',   array(), filemtime( $dir . '/css/somos/intro.css' ) );
        wp_enqueue_style( 'ilba-somos-equipo',  $uri . '/css/somos/equipo.css',  array(), filemtime( $dir . '/css/somos/equipo.css' ) );
        wp_enqueue_style( 'ilba-somos-clinica', $uri . '/css/somos/clinica.css', array(), filemtime( $dir . '/css/somos/clinica.css' ) );
        wp_enqueue_style( 'ilba-somos-prensa',  $uri . '/css/somos/prensa.css',  array(), filemtime( $dir . '/css/somos/prensa.css' ) );
        wp_enqueue_style( 'ilba-nuestras-clinicas-somos',          $uri . '/css/somos/section-nuestras-clinicas-2.css',  array(), filemtime( $dir . '/css/somos/section-nuestras-clinicas-2.css' ) );

        wp_enqueue_script( 'ilba-somos-vermas', $uri . '/js/somos/somos.js', array(), filemtime( $dir . '/js/somos/somos.js' ), true );
    }

    // --- Contacto ---
    // if ( is_page( 'contacto' ) ) {
    //     wp_enqueue_style( 'ilba-ct-contacto', $uri . '/css/contacto/contacto.css', array(), filemtime( $dir . '/css/contacto/contacto.css' ) );
    //     wp_enqueue_style( 'ilba-ct-intro',    $uri . '/css/contacto/intro.css',    array(), filemtime( $dir . '/css/contacto/intro.css' ) );
    //     wp_enqueue_style( 'ilba-ct-form',     $uri . '/css/contacto/form.css',     array(), filemtime( $dir . '/css/contacto/form.css' ) );

    //     wp_enqueue_script( 'ilba-ct-contactform', $uri . '/js/contacto/contactform.js', array(), filemtime( $dir . '/js/contacto/contactform.js' ), true );
    // }

    if ( is_page( array( 'contacto', 'black-friday' ) ) ) {
        wp_enqueue_style( 'ilba-ct-contacto', $uri . '/css/contacto/contacto.css', array(), filemtime( $dir . '/css/contacto/contacto.css' ) );
        wp_enqueue_style( 'ilba-ct-intro',    $uri . '/css/contacto/intro.css',    array(), filemtime( $dir . '/css/contacto/intro.css' ) );
        wp_enqueue_style( 'ilba-ct-form',     $uri . '/css/contacto/form.css',     array(), filemtime( $dir . '/css/contacto/form.css' ) );

        wp_enqueue_script( 'ilba-ct-contactform', $uri . '/js/contacto/contactform.js', array(), filemtime( $dir . '/js/contacto/contactform.js' ), true );
    }

    // --- Eventos (single) ---
    if ( is_singular( 'eventos' ) ) {
        wp_enqueue_style( 'ilba-ev-layout',   $uri . '/css/eventos/layout.css',   array(), filemtime( $dir . '/css/eventos/layout.css' ) );
        wp_enqueue_style( 'ilba-ev-hero',     $uri . '/css/eventos/hero.css',     array(), filemtime( $dir . '/css/eventos/hero.css' ) );
        wp_enqueue_style( 'ilba-ev-modal',    $uri . '/css/eventos/modal.css',    array(), filemtime( $dir . '/css/eventos/modal.css' ) );
        wp_enqueue_style( 'ilba-ev-intro',    $uri . '/css/eventos/intro.css',    array(), filemtime( $dir . '/css/eventos/intro.css' ) );
        wp_enqueue_style( 'ilba-ev-seccion2', $uri . '/css/eventos/seccion2.css', array(), filemtime( $dir . '/css/eventos/seccion2.css' ) );
        wp_enqueue_script( 'ilba-ev-modal', $uri . '/js/eventos/modal.js', array(), filemtime( $dir . '/js/eventos/modal.js' ), true );

    }

    // --- Archivo eventos ---
    if ( is_post_type_archive( 'eventos' ) ) {
        wp_enqueue_style( 'ilba-page-eventos', $uri . '/css/eventos/eventos.css', array(), filemtime( $dir . '/css/eventos/eventos.css' ) );

    }

    // --- Archives grids ---
    if ( is_post_type_archive( 'protocolos' ) || is_post_type_archive( 'servicios' ) || is_post_type_archive( 'aparatologia' ) ) {
        wp_enqueue_style( 'ilba-archive-grids', $uri . '/css/archives/archive-grids.css', array(), filemtime( $dir . '/css/archives/archive-grids.css' ) );
    }

    // --- 404 ---
    if ( is_404() ) {
        wp_enqueue_style( 'ilba-404', $uri . '/css/404/404.css', array(), filemtime( $dir . '/css/404/404.css' ) );
    }

    // --- Páginas legales ---
    if ( is_page( array( 'privacidad', 'legal', 'cookies' ) ) ) {
        wp_enqueue_style( 'ilba-legal', $uri . '/css/legal/legal.css', array(), filemtime( $dir . '/css/legal/legal.css' ) );
    }

    // --- Centros (single) ---
if ( is_singular( 'centro' ) ) {
    wp_enqueue_style( 'ilba-ce-portada',    $uri . '/css/centros/portada.css',    array(), filemtime( $dir . '/css/centros/portada.css' ) );
    wp_enqueue_style( 'ilba-ce-servicios',  $uri . '/css/centros/servicios.css',  array(), filemtime( $dir . '/css/centros/servicios.css' ) );
    wp_enqueue_style( 'ilba-ce-clinica',    $uri . '/css/centros/clinica.css',    array(), filemtime( $dir . '/css/centros/clinica.css' ) );
    wp_enqueue_style( 'ilba-ce-formulario', $uri . '/css/centros/formulario.css', array(), filemtime( $dir . '/css/centros/formulario.css' ) );
    wp_enqueue_style( 'ilba-ce-modal', $uri . '/css/centros/modal-info.css', array(), filemtime( $dir . '/css/centros/modal-info.css' ) );
    wp_enqueue_script( 'ilba-ce-modal', $uri . '/js/centros/modal-info.js', array(), filemtime( $dir . '/js/centros/modal-info.js' ), true );
    
    wp_enqueue_script( 'ilba-ce-portada', $uri . '/js/centros/portada.js', array(), filemtime( $dir . '/js/centros/portada.js' ), true );
    wp_enqueue_script( 'ilba-ce-sticky-services', $uri . '/js/centros/sticky-services.js', array(), filemtime( $dir . '/js/centros/sticky-services.js' ), true );
    wp_enqueue_script( 'ilba-ce-formulario', $uri . '/js/centros/formulario.js', array(), filemtime( $dir . '/js/centros/formulario.js' ), true );
    
    wp_localize_script( 'ilba-ce-formulario', 'ilba_ajax', array( 'url' => admin_url( 'admin-ajax.php' ) ) );

}


    if ( function_exists( 'is_shop' ) ) {

        
        // --- Tienda (archivo) ---
        if ( is_shop() || is_product_category() || is_product_tag() || is_tax( 'pack' ) ) {
            wp_enqueue_style( 'ilba-shop-archive', $uri . '/css/shop/archive/archive.css', array(), filemtime( $dir . '/css/shop/archive/archive.css' ) );
            wp_enqueue_style( 'ilba-shop-card', $uri . '/css/shop/archive/card.css', array(), filemtime( $dir . '/css/shop/archive/card.css' ) );
            wp_enqueue_style( 'ilba-shop-filter', $uri . '/css/shop/archive/filtrado.css', array(), filemtime( $dir . '/css/shop/archive/filtrado.css' ) );
            wp_enqueue_script( 'ilba-shop-vista',  $uri . '/js/shop/archive/vista.js',     array(), filemtime( $dir . '/js/shop/archive/vista.js' ), true );
            wp_enqueue_script( 'ilba-shop-filter-js',  $uri . '/js/shop/archive/filter.js',     array(), filemtime( $dir . '/js/shop/archive/filter.js' ), true );
        }
    

        // --- Tienda (single product) ---
if ( is_product() ) {
    wp_enqueue_style( 'ilba-shop-single',        $uri . '/css/shop/single/single.css',       array(), filemtime( $dir . '/css/shop/single/single.css' ) );
    wp_enqueue_style( 'ilba-shop-intro',         $uri . '/css/shop/single/intro.css',        array(), filemtime( $dir . '/css/shop/single/intro.css' ) );
    wp_enqueue_style( 'ilba-shop-carousel',      $uri . '/css/shop/single/carousel.css',     array(), filemtime( $dir . '/css/shop/single/carousel.css' ) );
    wp_enqueue_style( 'ilba-shop-descripcion',   $uri . '/css/shop/single/descripcion.css',  array(), filemtime( $dir . '/css/shop/single/descripcion.css' ) );
    wp_enqueue_style( 'ilba-shop-details',       $uri . '/css/shop/single/details.css',      array(), filemtime( $dir . '/css/shop/single/details.css' ) );
    wp_enqueue_style( 'ilba-shop-relacionados',  $uri . '/css/shop/single/relacionados.css', array(), filemtime( $dir . '/css/shop/single/relacionados.css' ) );
    wp_enqueue_style( 'ilba-shop-card',         $uri . '/css/shop/archive/card.css',         array(),                      filemtime( $dir . '/css/shop/archive/card.css' ) );
    wp_enqueue_script( 'ilba-shop-details-js',   $uri . '/js/shop/single/details.js',        array(), filemtime( $dir . '/js/shop/single/details.js' ), true );
    wp_enqueue_script( 'ilba-shop-carousel-js', $uri . '/js/shop/single/carousel.js', array(), filemtime( $dir . '/js/shop/single/carousel.js' ), true );
}

// --- Checkout ---
if ( is_checkout() ) {
    wp_enqueue_style( 'ilba-shop-checkout', $uri . '/css/shop/checkout/checkout.css', array(), filemtime( $dir . '/css/shop/checkout/checkout.css' ) );
}

// --- Cart ---
if ( is_cart() ) {
    wp_enqueue_style( 'ilba-shop-cart', $uri . '/css/shop/cart/cart.css', array(), filemtime( $dir . '/css/shop/cart/cart.css' ) );
}
    
    }
}


add_action( 'wp_enqueue_scripts', 'ilba_enqueue_assets' );