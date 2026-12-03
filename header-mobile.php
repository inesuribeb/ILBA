<?php
/**
 * Header Mobile
 */

$secciones    = ilba_get_secciones_menu();
$contacto_url = get_permalink( get_page_by_path( 'contacto' ) );
$somos_url    = get_permalink( get_page_by_path( 'somos' ) );
$evento_url   = get_post_type_archive_link( 'eventos' );
$panel_tienda = function_exists( 'ilba_get_panel_tienda' ) ? ilba_get_panel_tienda() : null;
?>

<header class="header-mobile">
    <!-- <div class="header-mobile__logo">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="header-mobile__logo-link">
            ILBA
        </a>
    </div> -->
    <div class="header-mobile__logo">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="header-mobile__logo-link">
        <?php
        $logo_path = get_stylesheet_directory() . '/images/logo_ilba.svg';
        if ( file_exists( $logo_path ) ) {
            echo file_get_contents( $logo_path );
        }
        ?>
    </a>
</div>
    <div class="header-mobile__der">
        <?php if ( function_exists( 'WC' ) && WC()->cart ) : ?>
            <a href="#" class="header-mobile__carrito-btn" id="abrir-modal-carrito-mobile">
                <?php echo WC()->cart->get_cart_contents_count(); ?>
            </a>
        <?php endif; ?>
        <button class="header-mobile__menu-btn" aria-expanded="false">
            <span class="header-mobile__menu-label">Menú</span>
        </button>
    </div>
</header>

<!-- Menú: capa única -->
<div class="header-mobile__menu" aria-hidden="true">

    <!-- Contenido cambiante -->
    <div class="header-mobile__contenido">

        <!-- Panel 1: secciones + imagen -->
        <div class="header-mobile__panel-1 is-active">
            <div class="header-mobile__panel-scroll">
                <nav class="header-mobile__nav">

                    <div class="header-mobile__nav-item">
                        <button class="header-mobile__nav-btn" data-seccion="tienda">
                            Tienda
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </button>
                    </div>

                    <?php foreach ( $secciones as $key => $seccion ) :
                        // Somos no aparece en el panel 1, solo en el bottom
                        if ( $key === 'somos' ) continue;
                    ?>
                        <div class="header-mobile__nav-item">
                            <button class="header-mobile__nav-btn" data-seccion="<?php echo esc_attr( $key ); ?>">
                                <?php echo esc_html( $seccion['titulo'] ); ?>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                </svg>
                            </button>
                        </div>
                    <?php endforeach; ?>

                </nav>

                <div class="header-mobile__imagen">
                    <?php foreach ( $secciones as $key => $seccion ) :
                        if ( $key === 'somos' ) continue;
                    ?>
                        <img src="<?php echo esc_url( $seccion['imagen'] ); ?>"
                             alt="<?php echo esc_attr( $seccion['titulo'] ); ?>"
                             class="header-mobile__imagen-item"
                             data-seccion="<?php echo esc_attr( $key ); ?>">
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Panel 2: Tienda -->
        <?php if ( $panel_tienda ) : ?>
            <div class="header-mobile__panel-2" data-panel-2="tienda">
                <div class="header-mobile__panel-2-header">
                    <button class="header-mobile__back-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                        </svg>
                        Tienda
                    </button>
                </div>
                <div class="header-mobile__panel-scroll">
                    <nav class="header-mobile__nav">
                        <div class="header-mobile__nav-item">
                            <a href="<?php echo esc_url( $panel_tienda['tienda_url'] ); ?>" class="header-mobile__nav-btn">
                                Comprar todo
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                </svg>
                            </a>
                        </div>
                        <?php if ( ! empty( $panel_tienda['tipo_piel_items'] ) ) : ?>
                            <div class="header-mobile__nav-item header-mobile__nav-item--titulo">
                                <span class="header-mobile__nav-label">Por necesidad</span>
                            </div>
                            <?php foreach ( $panel_tienda['tipo_piel_items'] as $item ) : ?>
                                <div class="header-mobile__nav-item">
                                    <a href="<?php echo esc_url( $item['url'] ); ?>" class="header-mobile__nav-link">
                                        <?php echo esc_html( $item['titulo'] ); ?>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </nav>
                </div>
            </div>
        <?php endif; ?>

        <!-- Paneles 2: uno por sección -->
        <?php foreach ( $secciones as $key => $seccion ) : ?>
            <div class="header-mobile__panel-2" data-panel-2="<?php echo esc_attr( $key ); ?>">
                <div class="header-mobile__panel-2-header">
                    <button class="header-mobile__back-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                        </svg>
                        <?php echo esc_html( $seccion['titulo'] ); ?>
                    </button>
                </div>
                <div class="header-mobile__panel-scroll">

                    <?php if ( isset( $seccion['tipo'] ) && $seccion['tipo'] === 'regala' ) : ?>

                        <?php // Regala: lista simple de enlaces (sin cards) ?>
                        <nav class="header-mobile__nav">
                            <?php foreach ( $seccion['cards'] as $card ) : ?>
                                <div class="header-mobile__nav-item">
                                    <a href="<?php echo esc_url( $card['url'] ); ?>" class="header-mobile__nav-link">
                                        <?php echo esc_html( $card['titulo'] ); ?>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </nav>

                    <?php elseif ( isset( $seccion['tipo'] ) && $seccion['tipo'] === 'wellness' ) : ?>

                        <?php // Si tiene label_url (somos), mostrar como primer enlace ?>
                        <?php if ( ! empty( $seccion['label_url'] ) ) : ?>
                            <div class="header-mobile__nav-item">
                                <a href="<?php echo esc_url( $seccion['label_url'] ); ?>" class="header-mobile__nav-link header-mobile__nav-link--titulo">
                                    <?php echo esc_html( $seccion['label'] ); ?>
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                    </svg>
                                </a>
                            </div>
                        <?php endif; ?>

                        <?php foreach ( $seccion['protocolos'] as $item ) : ?>
                            <div class="header-mobile__nav-item">
                                <a href="<?php echo esc_url( $item['url'] ); ?>" class="header-mobile__nav-link">
                                    <?php // Prefijo "Protocolo" solo si NO tiene label_url (solo para wellness real) ?>
                                    <?php if ( empty( $seccion['label_url'] ) ) : ?>Protocolo <?php endif; ?>
                                    <?php echo esc_html( $item['titulo'] ); ?>
                                </a>
                            </div>
                        <?php endforeach; ?>

                    <?php elseif ( isset( $seccion['filas'] ) ) : ?>
                        <?php foreach ( $seccion['filas'] as $fila ) : ?>
                            <?php foreach ( $fila as $columna ) : ?>
                                <div class="header-mobile__aparatos-grupo">
                                    <div class="header-mobile__nav-item header-mobile__nav-item--titulo">
                                        <a href="<?php echo esc_url( $columna['url'] ); ?>" class="header-mobile__nav-link header-mobile__nav-link--titulo">
                                            <?php echo esc_html( $columna['titulo'] ); ?>
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                            </svg>
                                        </a>
                                    </div>
                                    <?php foreach ( $columna['items'] as $item ) : ?>
                                        <div class="header-mobile__nav-item header-mobile__nav-item--aparato">
                                            <a href="<?php echo esc_url( $item['url'] ); ?>" class="header-mobile__nav-link">
                                                <?php echo esc_html( $item['titulo'] ); ?>
                                            </a>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php endforeach; ?>

                    <?php else : ?>
                        <?php foreach ( $seccion['columnas'] as $columna ) : ?>
                            <div class="header-mobile__aparatos-grupo">
                                <div class="header-mobile__nav-item header-mobile__nav-item--titulo">
                                    <a href="<?php echo esc_url( $columna['url'] ); ?>" class="header-mobile__nav-link header-mobile__nav-link--titulo">
                                        <?php echo esc_html( $columna['titulo'] ); ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                        </svg>
                                    </a>
                                </div>
                                <?php foreach ( $columna['items'] as $item ) : ?>
                                    <div class="header-mobile__nav-item header-mobile__nav-item--aparato">
                                        <a href="<?php echo esc_url( $item['url'] ); ?>" class="header-mobile__nav-link">
                                            <?php echo esc_html( $item['titulo'] ); ?>
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                </div>
            </div>
        <?php endforeach; ?>

    </div>

    <!-- Bottom fijo -->
    <div class="header-mobile__bottom">
        <a href="<?php echo esc_url( $contacto_url ); ?>" class="header-mobile__bottom-link">Contáctanos</a>
        <a href="<?php echo esc_url( $evento_url ); ?>" class="header-mobile__bottom-link">Eventos</a>
        <button class="header-mobile__bottom-link header-mobile__bottom-btn" data-seccion="somos">Somos</button>
    </div>

</div>