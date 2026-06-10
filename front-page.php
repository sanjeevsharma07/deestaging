<?php
/**
 * The home page of the website.
 * @see <https://wphierarchy.com/> WordPress template hierarchy.
 */
?>

<?php get_header(); ?>

<!-- Carousel
================================================== -->
<a name="content"></a>

<?php
    $content = get_the_content('','', get_queried_object_id() );

    if ( $content !== '' ) :
    ?>
<div id="home-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col home-content-area">
				<?php
				if ( have_posts() ) :
					while ( have_posts() ) : the_post();
						the_content();
					endwhile;
				endif;
				?>
            </div> <!-- /.home-content-area -->
        </div> <!-- /.row -->
    </div> <!-- /.container-fluid -->
</div> <!-- /#home-content -->
<?php endif; ?>
<?php the_pageblocks(); ?>
<?php add_latest_blogs_to_pageblocks(); ?>
<style>
.blog .post .post-excerpt-wrapper {
    -webkit-box-shadow: 0 10px 50px -30px rgba(0, 0, 0, 0.5);
    box-shadow: 0 10px 50px -30px rgba(0, 0, 0, 0.5);
    -webkit-transition: all .3s ease;
    transition: all .3s ease;
}
</style>
<?php get_footer(); ?>
