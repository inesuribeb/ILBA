<?php
/**
 * Component: Filtrado de tratamientos
 * Archivo: components/beauty-medical/archive/filtrado.php
 *
 * Args:
 * - categorias: [ 'slug' => [ ids ] ]
 * - cat_labels: [ 'slug' => 'Nombre' ]
 * - actual:     slug de la categoría activa ('' = todos)
 * - base_url:   URL del archivo de tratamientos
 */

$categorias = $args['categorias'] ?? array();
$cat_labels = $args['cat_labels'] ?? array();
$actual     = $args['actual'] ?? '';
$base_url   = $args['base_url'] ?? '';

if ( empty( $categorias ) ) {
    return;
}
?>

<nav class="tratamientos-filtrado" aria-label="Filtrar tratamientos por categoría">

    <button type="button" class="tratamientos-filtrado__close" aria-label="Cerrar filtros">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
        </svg>
    </button>

    <ul class="tratamientos-filtrado__lista">

        <li class="tratamientos-filtrado__item">
            <a href="<?php echo esc_url( add_query_arg( 'categoria', 'todos', $base_url ) ); ?>"
               class="tratamientos-filtrado__link<?php echo $actual === '' ? ' is-active' : ''; ?>"
               <?php echo $actual === '' ? 'aria-current="page"' : ''; ?>>
                Todos los tratamientos
            </a>
        </li>

        <?php foreach ( $categorias as $cat => $ids ) :
            $is_active = ( $cat === $actual );
        ?>
            <li class="tratamientos-filtrado__item">
                <a href="<?php echo esc_url( add_query_arg( 'categoria', $cat, $base_url ) ); ?>"
                   class="tratamientos-filtrado__link<?php echo $is_active ? ' is-active' : ''; ?>"
                   <?php echo $is_active ? 'aria-current="page"' : ''; ?>>
                    <?php echo esc_html( $cat_labels[ $cat ] ?? 'Otros tratamientos' ); ?>
                    <span class="tratamientos-filtrado__count"><?php echo count( $ids ); ?></span>
                </a>
            </li>
        <?php endforeach; ?>

    </ul>

</nav>