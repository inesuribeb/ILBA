<?php
/**
 * Archivo — Tratamientos
 * Layout: filtrado plegable (15%) + grid
 * - Sin filtro: todos, agrupados por categoría (orden del campo ACF tr_categoria)
 * - Con ?categoria=slug: solo esa categoría, con su nombre en el h1
 * - Con ?categoria=todos: todos agrupados, con el filtrado abierto
 */

get_header();

$cat_field  = function_exists( 'acf_get_field' ) ? acf_get_field( 'field_tr_categoria' ) : null;
$cat_labels = ( $cat_field && ! empty( $cat_field['choices'] ) ) ? $cat_field['choices'] : array();
$cat_keys   = ilba_tratamiento_categorias_orden();

// $grupos:        agrupación por categoría principal (vista "Todos")
// $por_categoria: todos los tratamientos de cada categoría (vista filtrada y contadores)
$grupos        = array();
$por_categoria = array_fill_keys( $cat_keys, array() );

while ( have_posts() ) {
    the_post();
    $id = get_the_ID();

    // Agrupación por categoría principal
    $pos = ilba_tratamiento_posicion_categoria( $id, $cat_keys );
    $key = ( $pos !== PHP_INT_MAX ) ? $cat_keys[ $pos ] : 'otros';
    $grupos[ $key ][] = $id;

    // Pertenencia a cada categoría (vale para select simple o múltiple)
    $cats = array_intersect( array_filter( (array) get_post_meta( $id, 'tr_categoria', true ) ), $cat_keys );
    if ( empty( $cats ) ) {
        $por_categoria['otros'][] = $id;
    } else {
        foreach ( $cats as $c ) {
            $por_categoria[ $c ][] = $id;
        }
    }
}
rewind_posts();

$por_categoria = array_filter( $por_categoria ); // quita categorías vacías

// Filtro activo ('todos' o un slug no válido = sin filtro)
$actual = isset( $_GET['categoria'] ) ? sanitize_key( wp_unslash( $_GET['categoria'] ) ) : '';
if ( ! isset( $por_categoria[ $actual ] ) ) {
    $actual = '';
}

$titulo         = $actual ? ( $cat_labels[ $actual ] ?? 'Otros tratamientos' ) : 'Todos los tratamientos';
$filtro_abierto = isset( $_GET['categoria'] ); // abierto si se viene del filtro, incluido "Todos"
?>

<main class="tratamientos-archive">

    <div class="tratamientos-archive__wrapper<?php echo $filtro_abierto ? ' is-filtrado-open' : ''; ?>">

        <aside class="tratamientos-archive__filtrado-col" id="tratamientos-filtrado">
            <?php get_template_part( 'components/beauty-medical/archive/filtrado', null, array(
                'categorias' => $por_categoria,
                'cat_labels' => $cat_labels,
                'actual'     => $actual,
                'base_url'   => get_post_type_archive_link( 'tratamientos' ),
            ) ); ?>
        </aside>

        <div class="tratamientos-archive__main" id="tratamientos-todos">

            <header class="tratamientos-archive__header">
                <h1 class="tratamientos-archive__title"><?php echo esc_html( $titulo ); ?></h1>
                <button type="button" class="tratamientos-archive__filtrar" aria-expanded="<?php echo $filtro_abierto ? 'true' : 'false'; ?>" aria-controls="tratamientos-filtrado">
                    Filtrar
                </button>
            </header>

            <?php if ( $actual ) : ?>

                <?php // Vista filtrada: sin subtítulo, el nombre va en el h1 ?>
                <section class="tratamientos-archive__group" id="<?php echo esc_attr( $actual ); ?>">
                    <div class="tratamientos-archive__grid">
                        <?php foreach ( $por_categoria[ $actual ] as $id ) : ?>
                            <?php get_template_part( 'components/beauty-medical/components/tratamiento-card', null, array(
                                'post_id' => $id,
                            ) ); ?>
                        <?php endforeach; ?>
                    </div>
                </section>

            <?php elseif ( $grupos ) : ?>

                <?php // Vista "Todos": agrupados por categoría ?>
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