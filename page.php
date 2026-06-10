<?php
/**
 * The single page template. Used for 'pages' and Custom Post types.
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

    <?php // the_tertiary_menu(); ?>

    <div id="content" class="col main-content">
        <a name="content"></a>

        <?php
        /**
         * Hook: orbitmedia_before_content.
         *
         * @hooked page_title - 10
         */
        do_action( 'orbitmedia_before_content' );
        ?>

        <div class="entry">

            <?php if ( have_posts() ) : ?>
                <?php while ( have_posts() ) : the_post(); ?>
                    <?php the_content(); ?>
                <?php endwhile; ?>
            <?php endif; ?>

        </div> <!-- .entry -->

        <?php
        /**
         * Hook: orbitmedia_after_content.
         *
         * @hooked orbitmedia_output_team_bios - 10
         * @hooked orbitmedia_output_faqs - 20
         */
        do_action( 'orbitmedia_after_content' );
        ?>

    </div> <!-- #content -->

    <?php get_sidebar(); ?>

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
