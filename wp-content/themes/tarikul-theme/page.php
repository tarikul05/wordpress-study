<?php
/**
 * The template for displaying all pages
 *
 * @package Tarikul_Theme
 * @since 1.0.0
 */

get_header();
?>

<div class="container single-page">
    <?php
    while ( have_posts() ) :
        the_post();

        get_template_part( 'template-parts/content', 'page' );

        // If comments are open or we have at least one comment, load the comment template.
        if ( comments_open() || get_comments_number() ) :
            comments_template();
        endif;

    endwhile;
    ?>
</div>

<?php
get_footer();
