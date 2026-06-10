<?php if ( have_rows( 'cta', get_pageblock_id() ) ) : ?>
    <?php while ( have_rows( 'cta', get_pageblock_id() ) ) : the_row(); ?>

    <section id="pageblock-<?php echo get_pageblock_id(); ?>"
             class="<?php echo $classes . ' ' . get_sub_field('cta_bg_color' ); ?> ">

		<?php the_pageblock_edit_link(); ?>
        <div class="pageblock-inner">
            <div class="container-fluid">
                    <div class="row">
                        <div class="cta">
							<?php $content = get_sub_field( 'cta_content' ); ?>
                            <div class="cta--content">
                                <?php echo $content; ?>
                            </div> <!-- /.cta--content -->
                        </div> <!-- /.cta -->
                    </div> <!-- .row -->
            </div> <!-- .container-fluid -->
        </div> <!-- /.pageblock__inner -->
    </section> <!-- <?php echo $classes; ?> -->
    <?php endwhile; ?>
<?php endif; ?>
