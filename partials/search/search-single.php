<?php
// Fetch the GET value
$query_type = $_GET[ 'post_type' ];

// Get all the returned search term post types
global $search_result_type_counts;

// Get all the featured post types.
$featured_types = orbitmedia_featured_post_taxonomy_types();

// Flip the array value and key for the featured types.
$featured_types_flip = array_flip( $featured_types );

// Compare the all the returned results with the featured types. This will leave us with non-featured post types.
$other_post_types = array_diff_key( $search_result_type_counts, $featured_types_flip );

// Empty var to hold the 'other' posts.
$other_posts = [];

// Build a new array based on the index keys.
foreach ( $other_post_types as $key => $other_post_type ) {
    $other_posts[] = $key;
}

// Let's do this!
if ( have_posts() ) :

    // If the query string for type does not equal 'other', that means we have a featured post type.
    if ( $query_type !== 'other' ) :

        // Get the title for the post/taxonomy type.
        $title = orbitmedia_search_post_type_title( $query_type );

        echo '<div id="' . $query_type . '-results-container" class="row results-container">';

        echo '<div class="results-header">';
        echo '<h3>' . $title . ' (' . $search_result_type_counts[ $query_type ] . ')</h3>';
        echo '</div><!-- .results-header -->';

        echo '<div class="' . $query_type . '-search-wrapper search-results-wrapper col">';
        echo '<div class="row">';

        if ( $query_type === 'product' ) :
            echo '<ul class="products search-products">';
        endif;


        while ( have_posts() ) : the_post();
            if ( locate_template( ['partials/search/search-' . $query_type . '.php'] ) !== '' ) :
                // yep, load the type specific page template.
                get_template_part( 'partials/search/search', $query_type );
            else :
                // nope, load the default content (basic page).
                get_template_part( 'partials/search/search', 'page' );
            endif;
        endwhile;

        if ( $query_type === 'product' ) :
            echo '</ul><!-- /products -->';
        endif;

        echo '</div><!-- /row -->';

        echo '</div><!-- /search-results-wrapper -->';

        echo '</div><!-- /#' . $query_type . '-->';

    else :

        // All post types / taxonomies not listed above, ordered by relevance.
        $other_count = orbitmedia_other_result_count();

        if ( ! empty( $other_count ) ) :

            echo '<div id="other-results-container" class="row results-container">';

            echo '<div class="results-header">';
            echo '<h3>Other (' . $other_count . ')</h3>';
            echo '</div>';

            while ( have_posts() ) : the_post();
                $type = get_post_type();

                // If they array key does not exist, then output by relevance rather than post type.
                if ( in_array( $type, $other_posts, FALSE ) ) :

                    if ( locate_template( ['partials/search/search-' . $type . '.php'] ) !== '' ) :
                        // yep, load the type specific page template.
                        get_template_part( 'partials/search/search', $type );
                    else :
                        // nope, load the default content (basic page).
                        get_template_part( 'partials/search/search', 'page' );
                    endif;
                endif;
            endwhile;

            echo '</div><!-- /#other-results-container -->';
        endif;
    endif;

    echo facetwp_display( 'pager' );

    echo '<div class="pagination search-pagination">';
    echo '<div class="nav-previous">' . get_previous_posts_link( 'Previous' ) . '</div>';
    echo '<div class="nav-next">' . get_next_posts_link( 'Next' ) . '</div>';
    echo '</div><!-- /pagination -->';

endif;