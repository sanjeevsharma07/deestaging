<?php

function is_blog () {
    return ( is_archive() || is_author() || is_category() || is_home() || is_single() || is_tag()) && 'post' == get_post_type();
}

/**
 * Numbered Pagination.
 *
 * @return string paginated links.
 */
function oms_numbered_pagination() {
	global $wp_query;

	$big        = 999999999; // Need an integer that's ridiculously high.
	$translated = __( 'Page' );

	$args = [
		'base'               => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
		'format'             => '?paged=%#%',
		'current'            => max( 1, get_query_var( 'paged' ) ),
		'total'              => $wp_query->max_num_pages,
		'before_page_number' => '<span class="screen-reader-text">' . $translated . ' </span>',
		'prev_next'          => TRUE,
		'prev_text'          => __( 'Previous' ),
		'next_text'          => __( 'Next' ),
	];

	return paginate_links( $args );

}

/**
 * Adds the pipes after/before prev and next.
 * This is the function that gets echoed to the page - it uses oms_numbered_pagination as the haystack.
 *
 * @return string $output Previous and Next pagination.
 */
function oms_pagination() {

	$needle  = [ 'Previous</a>', '<a class="next', ];
	$replace = [ 'Previous</a> <span class="pipe">|</span>', '<span class="pipe">|</span> <a class="next', ];
	$output  = '';

	$output .= str_replace( $needle, $replace, oms_numbered_pagination() );

	return $output;
}

/**
 * Returns results to the blog more AJAX call via a WP Query.
 *
 * @author Mike Biel <mike@orbitmedia.com>
 * @return void
 */
function orbitmedia_ajax_load_more() {
	global $classes;
	check_ajax_referer( 'orbitmedia-load-more-nonce', 'nonce' );

	$args = isset( $_POST[ 'query' ] ) ? $_POST[ 'query' ] : [];

	$args[ 'post_type' ]   = isset( $args[ 'post_type' ] ) ? $args[ 'post_type' ] : 'post';
	$args[ 'paged' ]       = $_POST[ 'page' ];
	$args[ 'post_status' ] = 'publish';
	$args[ 'needs_nav' ]   = $_POST[ 'needs_nav' ];
	ob_start();

	$loop      = new WP_Query( $args );
	$classes   = [ 'post' ];
	$last_call = FALSE;

	if ( $loop->have_posts() ) :
		while ( $loop->have_posts() ) : $loop->the_post();
			get_template_part( 'modules/blog', 'content' );
		endwhile;
	endif;
	wp_reset_postdata();

	$data = ob_get_clean();
	$data .= '<div class="post-listing-nav">';
	if ( $args[ 'needs_nav' ] === 'true' && $args[ 'paged' ] < $loop->max_num_pages ) :
		$data .= '<span class="load-more"> Click to Load More </span>';
	endif;

	if ( $args[ 'paged' ] >= $loop->max_num_pages ) :
		$last_call = TRUE;
	endif;

	$data .= '</div>';

	wp_send_json( [ 'success' => TRUE, 'last_call' => $last_call, 'data' => $data ] );
}

// Registering Ajax load / no privilege event on ajax callback.
add_action( 'wp_ajax_orbitmedia_ajax_load_more', 'orbitmedia_ajax_load_more' );
add_action( 'wp_ajax_nopriv_orbitmedia_ajax_load_more', 'orbitmedia_ajax_load_more' );

/**
 * Enqueue autoscroll/button javascript and pass in the load more ACF options variable into the javascript.
 *
 * @author Mike Biel <mike@orbitmedia.com>
 * @return void
 */
function orbitmedia_load_more_js() {
    // Prevent initialization if not blog page
    if( !is_blog() ) return;
    // Stop loading if the setting isn't load more button/infinite scroll.
    if ( in_array( get_field( 'blog_post_pagination_type', 'option' ), [
            'load_more',
            'infinite_scroll',
        ], TRUE ) === FALSE
    ) :
        return;
    endif;


	global $wp_query;

	$args = [
		'nonce' => wp_create_nonce( 'orbitmedia-load-more-nonce' ),
		'url'   => admin_url( 'admin-ajax.php' ),
		'query' => $wp_query->query,
		'type'  => get_field( 'blog_post_pagination_type', 'option' ),
	];

	wp_enqueue_script( 'oms-load-more', get_stylesheet_directory_uri() . '/resources/js/min/load-more.js', [ 'jquery' ], '1.0', TRUE );
	wp_localize_script( 'oms-load-more', 'omsloadmore', $args );

}

// Adding Blog Load more enqueue scripts.
add_action( 'wp_enqueue_scripts', 'orbitmedia_load_more_js' );


function facetwp_pager_html( $output, $params ) {
    $output = '';
    $page = $params['page'];
    $total_pages = $params['total_pages'];

    if ( $page > 1 ) :
        $output .= '<a class="facetwp-page" data-page="' . ($page - 1) . '" rel="prev">Previous</a>';
    endif;

    if ( $page < $total_pages && $total_pages > 1 ) :
        $output .= '<a class="facetwp-page" data-page="' . ($page + 1) . '" rel="next">Next</a>';
    endif;

    return $output;
}

add_filter( 'facetwp_pager_html', 'facetwp_pager_html', 10, 2 );
