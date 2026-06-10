<?php
/**
 * Styles the search results page.
 *
 * @see <https://wphierarchy.com/> WordPress template hierarchy.
 */
?>

<?php get_header(); ?>

<?php
global $wp_query;

/**
 * Hook: orbitmedia_template_wrapper_start.
 *
 * @hooked orbitmedia_wrapper_start - 10
 */
do_action( 'orbitmedia_template_wrapper_start' );
?>

    <div id="content" class="col main-content">
        <a name="content"></a>
        <?php
        if ( ! isset( $_GET[ 'post_type' ] ) && ! isset( $_GET[ 'taxonomy' ] ) ) :
            get_template_part( 'partials/search/search', 'landing' );
        else :
            get_template_part( 'partials/search/search', 'single' );
        endif;
        ?>
    </div><!-- #content -->
<?php
/**
 * Hook: orbitmedia_template_wrapper_end.
 *
 * @hooked orbitmedia_wrapper_end - 10
 * @hooked orbitmedia_output_blocks - 20
 */
do_action( 'orbitmedia_template_wrapper_end' );
?>

<?php get_footer(); ?>