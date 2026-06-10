<?php

$OMS_SEARCH_SETTINGS=get_field( 'search_results_settings', 'option' );

// HTML5 Search form.
add_theme_support( 'html5', [ 'search-form' ] );

/**
 * Deindexes Yoast SEO noindex posts
 *
 * @param bool $do_not_index Should noindex nofollow posts be indexed.
 * @param int $post_id ID of the post.
 *
 * @return bool
 * @author Andi Ruggles <andi@orbitmedia.com>
 *
 */
function orbitmedia_rlv_yoast_noindex( $do_not_index, $post_id ) {
    $noindex=get_post_meta( $post_id, '_yoast_wpseo_meta-robots-noindex', TRUE );
    if ( $noindex === 1 ) {
        $do_not_index=TRUE;
    }

    return $do_not_index;
}

add_filter( 'relevanssi_do_not_index', 'orbitmedia_rlv_yoast_noindex', 10, 2 );

/**
 * Filters search results landing to display all results using
 * pre_get_posts.
 *
 * @param object $query the main query.
 *
 * @return object $query the main query.
 * @author Chris LaFrombois <chrisl@orbitmedia.com>
 * @author Mark Furrow <mark@orbitmedia.com>
 *
 */
function orbitmedia_search_results_landing( $query ) {

    // Return early if this is not the main query.
    if ( ! $query->is_main_query() ) {
        return $query;
    }

    if ( $query->is_search() && ! is_admin() ) :
        $query->set( 'posts_per_page', -1 );
    endif;

    return $query;
}

add_action( 'pre_get_posts', 'orbitmedia_search_results_landing' );

/**
 * Sets the array filters prior to relevanssi using them.
 * This is to limit to products only. pre_get_posts is too late.
 *
 * @param $array array Parameters that relevannsi uses to create query.
 *
 * @return array returns array.
 */
function oms_relevanssi_search_filters( $array ) {

    if ( ! is_main_query() ) :
        return;
    endif;

    if ( is_search() && ! is_admin() ) {
        $array[ 'post_type' ]='product';
    }

    return $array;
}

add_filter( 'relevanssi_search_filters', 'oms_relevanssi_search_filters' );

/**
 * Filters search results single post type landing to display limited results using
 * pre_get_posts.
 *
 * @param object $query the main query.
 *
 * @return object $query the main query.
 * @author Chris LaFrombois <chrisl@orbitmedia.com>
 * @author Mark Furrow <mark@orbitmedia.com>
 *
 */
function orbitmedia_search_results_single( $query ) {

    if ( ! is_admin() ) :
        // Return early if this is not the main query.
        if ( ! $query->is_main_query() ) {
            return $query;
        }

        $paged=get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1;

        if ( $query->is_search() && isset( $_GET[ 'post_type' ] ) ) :
            $query->set( 'posts_per_page', 24 );
            $query->set( 'paged', $paged );
        endif;

    endif;

    return $query;
}

// add_action( 'pre_get_posts', 'orbitmedia_search_results_single' );

/**
 * Fixes it so empty searches still hit the search results page.
 *
 * @param string $query Current search query.
 *
 * @return mixed
 * @author Andi Ruggles <andi@orbitmedia.com>
 *
 */
function orbitmedia_fix_empty_search( $query ) {
    global $wp_query;
    if ( ! is_admin() ) :
        if ( isset( $_GET[ 's' ] ) && empty( $_GET[ 's' ] ) ) { // Input var okay.
            $wp_query->is_search=TRUE;
        }
    endif;

    return $query;
}

add_action( 'pre_get_posts', 'orbitmedia_fix_empty_search' );

/**
 * Determine if Relevanssi should be killing the current WordPress query.
 *
 * @param bool $kill Should the current query be killed.
 * @param object $query The current WordPress query.
 *
 * @return bool
 */
function orbitmedia_rlv_fix_archive_kill( $kill, $query ) {
    if ( ! is_admin() ) :
        if ( empty( $query->query_vars[ 's' ] ) ) :
            $kill=FALSE;
        endif;
    endif;

    return $kill;
}

add_filter( 'relevanssi_prevent_default_request', 'orbitmedia_rlv_fix_archive_kill', 10, 2 );

function orbitmedia_rlv_relationship_content( $content, $post ) {
    // Fetching the post data by the relationship field
    $relationships=get_post_meta( $post->ID, 'page_blocks_join', TRUE );
    if ( ! is_array( $relationships ) ) {
        $relationships=[ $relationships ];
    }
    foreach ( $relationships as $related_post ) {
        $content.=" " . get_the_title( $related_post );
    }

    return $content;
}

add_filter( 'relevanssi_content_to_index', 'orbitmedia_rlv_relationship_content', 10, 2 );

// Index variation SKUs but return the parent product.
function orbitmedia_rlv_index_variation_skus( $content, $post ) {
    if ( $post->post_type == "product" ) {
        $args=array( 'post_parent'=>$post->ID, 'post_type'=>'product_variation', 'posts_per_page'=>-1 );
        $variations=get_posts( $args );
        if ( ! empty( $variations ) ) {
            foreach ( $variations as $variation ) {
                $sku=get_post_meta( $variation->ID, '_sku', true );
                $content.=" $sku";
            }
        }
    }

    return $content;
}

add_filter( 'relevanssi_content_to_index', 'orbitmedia_rlv_index_variation_skus', 10, 2 );

// Adds the Woocommerce body class to the search page. Without this, the products/categories would be missing necessary styles.
function orbitmedia_add_woocommerce_class_to_search( $classes ) {
    if ( class_exists( 'Woocommerce' ) && ! is_admin() && is_search() ) :
        $classes[]='woocommerce';
    endif;

    return $classes;
}

add_filter( 'body_class', 'orbitmedia_add_woocommerce_class_to_search' );

// Get the total results for each individual post type/taxonomy.
function orbitmedia_search_result_types( $hits ) {

    global $search_result_type_counts, $wp_query, $rlv_doing_this_already;

    if ( ! $rlv_doing_this_already && $wp_query->query_vars[ 'post_type' ] != 'any' ) :
        $copy_query=$wp_query;
        $copy_query->query_vars[ 'post_type' ]="any";
        $rlv_doing_this_already=TRUE;
        relevanssi_do_query( $copy_query );

        return $hits;
    endif;

    $types=[];
    if ( ! empty( $hits ) ) :
        foreach ( $hits[ 0 ] as $hit ) :
            if ( array_key_exists( $hit->post_type, $types ) ) :
                $types[ $hit->post_type ]++;
            else :
                $types[ $hit->post_type ]=1;
            endif;
        endforeach;
    endif;

    $search_result_type_counts=$types;

    return $hits;
}

// add_filter( 'relevanssi_hits_filter', 'orbitmedia_search_result_types' );

function orbitmedia_featured_post_taxonomy_types() {

    // Get post types/taxonomy weights from Relevanssi.
    $post_taxonomy_type_order=get_option( 'relevanssi_post_type_weights' );

    // Sort by heightest weight to lowest.
    arsort( $post_taxonomy_type_order );

    // Get only the post types/taxonomies with a weight of greater than (or equal to) 100.
    $filtered_highlighted_result_types=array_filter( $post_taxonomy_type_order, function( $x ) {
        return $x >= 100;
    } );

    // Strip 'taxonomy_term_' from in front of the taxonomy terms.
    $filtered_highlighted_result_types=array_combine(
        array_map(
            function( $k ) {
                return str_replace( 'taxonomy_term_', '', $k );
            },
            array_keys( $filtered_highlighted_result_types )
        ),
        array_values( $filtered_highlighted_result_types )
    );

    // Flip array for looping.
    $flipped=array_flip( $filtered_highlighted_result_types );

    return $flipped;
}

// Returns the singular or plural version of the post/taxonomy type, prepended by the total.
function orbitmedia_search_post_type_title( $type ) {
    $obj=get_post_type_object( $type );

    // If it's an object, then it's a post type. Otherwise, it's a taxonomy, probably.
    if ( ! is_object( $obj ) ) :
        $obj=get_taxonomy( $type );
    endif;

    // Singular type label.
    $singular=$obj->labels->singular_name;

    // Plural type label.
    $plural=$obj->labels->name;

    global $search_result_type_counts;

    // Return the singular or plural label depending on the number of results.
    $title=_n( $singular, $plural, $search_result_type_counts[ $type ], 'orbitmedia' );

    return $title;
}

function orbitmedia_other_result_count() {
    // Get the featured types.
    $featured_types=orbitmedia_featured_post_taxonomy_types();

    // Get the list of results by type.
    global $search_result_type_counts;

    // Flip the list of featured types, so it's type => value instead.
    $flipped=array_flip( $featured_types );

    // Get only the non-featured types from the list of results by type.
    $result=array_diff_key( $search_result_type_counts, $flipped );

    // Sum up the list of non-featured types.
    return array_sum( $result );
}

/**
 * Sets the post count limit before the view all button on the search landing page for featured posts.
 * This setting is updated using Options values
 *
 * @param $post_type string post type to pass to the limit.
 *
 * @return int returns the post count number.
 */
function orbitmedia_soft_limit_featured_types( $post_type='' ) {
    global $OMS_SEARCH_SETTINGS;

    if ( $post_type !== '' && array_key_exists( 'featured_results_limit_' . $post_type, $OMS_SEARCH_SETTINGS ) ) :
        return $OMS_SEARCH_SETTINGS[ 'featured_results_limit_' . $post_type ];
    else :
        return $OMS_SEARCH_SETTINGS[ 'featured_results_limit' ];
    endif;

    // THIS SHOULD NEVER GET HERE.
    return FALSE;
}

// Output the soft limit for non-featured post types.
function orbitmedia_soft_limit_other_types() {
    global $OMS_SEARCH_SETTINGS;

    return $OMS_SEARCH_SETTINGS[ 'search_results_limit' ];
}