<?php
/**
 * The fallback of all templates. The blog archive page will always use this.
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
        /**
         * Hook: orbitmedia_before_content.
         *
         * @hooked page_title - 10
         */
        do_action( 'orbitmedia_before_content' );
        ?>

        <div class="entry">
            <?php echo get_content_by_id( get_option( 'page_for_posts' ) ); ?>
        </div>

        <a name="filter-top"></a>
        <div class="filter-wrapper">
            <div class="container-fluid">
                <div class="row">
                    <div class="filter"><?php echo do_shortcode('[facetwp facet="blog_categories"]'); ?></div>
                    <div class="filter search"><?php echo do_shortcode('[facetwp facet="blog_search"]'); ?></div>
                    <div class="filter reset"><button class="reset" onclick="FWP.reset()"><i class="fas fa-times-circle"></i> <?php _e( 'Reset Filters' ); ?></button></div><!-- /reset -->
                </div>
            </div>
        </div>

        <?php $classes = ['post', 'landing']; ?>
        <!-- WordPress Loop: Only happens if there are posts. -->
        <!-- WordPress Loop: Only happens if there are posts. -->
        <div class="posts-container row facetwp-template">
            <?php if ( have_posts() ) : ?>
                <?php while ( have_posts() ) : ?>
                    <?php the_post(); ?>
                    <?php get_template_part( 'partials/blog', 'content' ); ?>
                <?php endwhile; ?>
            <?php else : ?>
                <p><?php _e( 'Sorry, no posts match your search term. Please try another search.' ); ?></p>
            <?php endif; ?>
        </div><!-- /posts-container facetwp-template -->

        <?php echo facetwp_display( 'pager' ); ?>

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
