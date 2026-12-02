<?php
/**
 * Single: Tratamiento
 */

get_header();

while ( have_posts() ) :
    the_post();
    ?>

    <main class="tratamiento">
        <?php get_template_part( 'components/tratamiento/intro-tratamiento', null, array( 'post_id' => get_the_ID() ) ); ?>
    </main>

    <?php
endwhile;

get_footer();