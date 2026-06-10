<?php
/**
 * The 404 error page.
 *
 * @see <https://wphierarchy.com/> WordPress template hierarchy.
 */
?>

<?php get_header(); ?>

<?php 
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
        $record_id = get_field( '404_not_found', 'option' );
        echo page_title( $record_id );
        ?>

        <div class="entry">
            <?php echo get_content_by_id( $record_id ); ?>
        </div>

    </div>

<?php 
/**
 * Hook: orbitmedia_template_wrapper_end.
 *
 * @hooked orbitmedia_wrapper_end - 10
 * @hooked orbitmedia_output_blocks - 20
 */
do_action( 'orbitmedia_template_wrapper_end' ); 
?>

<?php
get_footer();
