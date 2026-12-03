<?php
/**
 * Archivo — Tratamientos
 * Layout de 2 columnas: filtrado (15%) + grupos por categoría
 */

get_header();

$cat_field  = function_exists( 'acf_get_field' ) ? acf_get_field( 'field_tr_categoria' ) : null;
$cat_labels = ( $cat_field && ! empty( $cat_field['choices'] ) ) ? $cat_field['choices'] : array();
$cat_keys   = ilba_tratamiento_categorias_orden();

$grupos = array();
while ( have_posts() ) {
    the_post();
    $pos = ilba_tratamiento_posicion_categoria( get_the_ID(), $cat_keys );
    $key = ( $pos !== PHP_INT_MAX ) ? $cat_keys[ $pos ] : 'otros';
    $grupos[ $key ][] = get_the_ID();
}
rewind_posts();
?>

<main class="tratamientos-archive">

    <div class="tratamientos-archive__wrapper">

        <aside class="tratamientos-archive__filtrado-col">
            <?php get_template_part( 'components/beauty-medical/archive/filtrado', null, array(
                'grupos'     => $grupos,
                'cat_labels' => $cat_labels,
            ) ); ?>
        </aside>

        <div class="tratamientos-archive__main" id="tratamientos-todos">

            <header class="tratamientos-archive__header">
                <h1 class="tratamientos-archive__title">
                    <button class="tratamientos-archive__filtro-trigger" aria-expanded="false" aria-label="Mostrar filtros">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                    </button>
                    Todos los tratamientos
                </h1>
            </header>

            <?php if ( $grupos ) : ?>

                <?php foreach ( $grupos as $cat => $ids ) : ?>
                    <section class="tratamientos-archive__group" id="<?php echo esc_attr( $cat ); ?>">

                        <h2 class="tratamientos-archive__group-title">
                            <?php echo esc_html( $cat_labels[ $cat ] ?? 'Otros tratamientos' ); ?>
                        </h2>

                        <div class="tratamientos-archive__grid">
                            <?php foreach ( $ids as $id ) : ?>
                                <?php get_template_part( 'components/beauty-medical/components/tratamiento-card', null, array(
                                    'post_id' => $id,
                                ) ); ?>
                            <?php endforeach; ?>
                        </div>

                    </section>
                <?php endforeach; ?>

            <?php else : ?>
                <p class="tratamientos-archive__empty">No hay tratamientos disponibles.</p>
            <?php endif; ?>

        </div>

    </div>

</main>

<?php get_footer(); ?>