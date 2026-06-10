<?php
global $wp_query;

if ( have_posts() ) :
    ?>
    <div id="product-results-container" class="row results-container">
        <div class="results-header">
            <h1><?php echo __( 'You searched for: ' ) . $wp_query->query_vars[ 's' ]; ?></h1>
            <h3><?php // echo __( 'Products' ) . ' (' . $wp_query->post_count . ')'; ?></h3>
        </div><!-- .results-header -->
        <div class="product search-wrapper search-results-wrapper col">
            <div class="row">
                <ul class="products search-products">
                    <?php
                    while ( have_posts() ) : the_post();
                        get_template_part( 'partials/search/search', 'product' );
                    endwhile;
                    ?>
                </ul>
            </div>
        </div>
    </div>
<?php else : ?>
    <div id="product-results-container" class="row results-container no-results">
        <div class="results-header">
            <h1><?php echo __( 'You searched for: ' ) . $wp_query->query_vars[ 's' ]; ?></h1>
            <h4 style="text-align: center; margin-bottom: 100px">Your search returned no results. Please try and search
                again.</h4>
            <?php echo get_search_form(); ?>
        </div>
    </div>
<?php
endif;
