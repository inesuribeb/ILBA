<?php
/**
 * Component: Filtrado de tratamientos
 * Archivo: components/beauty-medical/archive/filtrado.php
 */

$grupos     = $args['grupos'] ?? array();
$cat_labels = $args['cat_labels'] ?? array();

if ( empty( $grupos ) ) {
    return;
}
?>

<nav class="tratamientos-filtrado" aria-label="Categorías de tratamientos">

    <ul class="tratamientos-filtrado__lista">

        <li class="tratamientos-filtrado__item">
            <a href="#tratamientos-todos" class="tratamientos-filtrado__link is-active">
                Todos los tratamientos
            </a>
        </li>

        <?php foreach ( $grupos as $cat => $ids ) : ?>
            <li class="tratamientos-filtrado__item">
                <a href="#<?php echo esc_attr( $cat ); ?>" class="tratamientos-filtrado__link">
                    <?php echo esc_html( $cat_labels[ $cat ] ?? 'Otros tratamientos' ); ?>
                    <span class="tratamientos-filtrado__count"><?php echo count( $ids ); ?></span>
                </a>
            </li>
        <?php endforeach; ?>

    </ul>

</nav>