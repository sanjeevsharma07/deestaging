<?php global $classes; ?>
<div id="post-<?php the_ID(); ?>" <?php post_class( $classes ); ?>>
    <div class="the-excerpt post-excerpt-wrapper">
        <div class="post-meta">
			<?php if ( function_exists( 'has_post_thumbnail' ) && has_post_thumbnail() ) : ?>
                <div class="landing-featured-img featured-img">
                    <a href="<?php the_permalink(); ?>">
                        <div class="overlay">
                            <button class="view-article"><?php _e( 'Read Article' ); ?></button>
                        </div><!-- /overlay -->
						<?php the_post_thumbnail('blog-landing',['alt' => get_the_title()] ); ?>
                    </a>
                </div>
			<?php endif; ?>
        </div> <!-- /.post-meta -->
        <div class="post-content">
            <h3 class="post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
			<?php do_action( 'oms_post_meta_output' ); // Post/Page meta. ?>
        </div> <!-- /.post-content -->
    </div> <!-- /.post-excerpt-wrapper -->
</div> <!-- /.post -->
