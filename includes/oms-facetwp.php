<?php
/**
 * FacetWP Accessibility File
*/
add_filter( 'facetwp_assets', function( $assets ) {
    $assets['accessibility.js'] = FACETWP_URL . '/assets/js/src/accessibility.js';
    return $assets;
});

/**
 * Add Labels to FacetWP for accessibility
*/
function fwp_add_facet_labels() {
?>
<script>
(function($) {
    $(document).on('facetwp-loaded', function() {
        $('.facetwp-facet').each(function() {
            var facet_name = $(this).attr('data-name');
            var facet_label = FWP.settings.labels[facet_name];

            // Add Labels for fields
            if ($('.facet-label[data-for="' + facet_name + '"]').length < 1) {
                $(this).before('<label for="' + facet_name + '" class="facet-label" data-for="' + facet_name + '"><span class="sr-only">' + facet_label + '</span></label>');
            }

            // Add ID to fields for labels
            var attr = $(this).find('select, input.facetwp-search').attr('id');
            if (!attr) {
                $('.facetwp-facet-' + facet_name + ' .facetwp-dropdown, .facetwp-facet-' + facet_name + ' input').attr('id', facet_name);
            }

        });
    });
})(jQuery);
</script>
<?php
}
add_action( 'wp_head', 'fwp_add_facet_labels', 100 );

/**
 * Sets the FacetWP cache length.
 *
 * @return int
 */
function fwp_cache_expiration() {
	return 86400; // One day.
}

add_filter( 'facetwp_cache_lifetime', 'fwp_cache_expiration' );

// Prevent FacetWP from loading it's Google Maps APIs.
add_filter( 'facetwp_proximity_load_js', function () {
	return FALSE;
} );

// Changes the label of the FacetWP Sort Option.
add_filter( 'facetwp_sort_html', function ( $html, $params ) {
    $html = '<label>Sort by: <select class="facetwp-sort-select">';
    foreach ( $params[ 'sort_options' ] as $key => $atts ) {
        $html .= '<option value="' . $key . '">' . $atts[ 'label' ] . '</option>';
    }
    $html .= '</select></label>';

    return $html;
}, 10, 2 );

// Modify the FacetWP Sort Options to include Sort By Price.
add_filter( 'facetwp_sort_options', function ( $options, $params ) {
    $options[ 'default' ][ 'label' ] = 'Select One';
    unset( $options[ 'date_asc' ] );
    unset( $options[ 'date_desc' ] );

    $options[ 'price_asc' ] = [
        'label'      => 'Price (Low to High)',
        'query_args' => [
            'orderby'  => 'meta_value_num',
            'meta_key' => '_price',
            'order'    => 'ASC',
        ],
    ];

    $options[ 'price_desc' ] = [
        'label'      => 'Price (High to Low)',
        'query_args' => [
            'orderby'  => 'meta_value_num',
            'meta_key' => '_price',
            'order'    => 'DESC',
        ],
    ];

    return $options;
}, 10, 2 );

/**
 * Custom FacetWP sorting option for "Featured"
 *
 * @author CoSpark <team@cospark.com>
 */
add_filter( 'facetwp_facet_sort_options', function( $options ) {
    $options['featured_manual'] = [
        'label' => 'Featured',
        'query_args' => [
            'meta_query' => [],
            'orderby' => [
                'featured_clause' => 'DESC',
                'menu_order'      => 'ASC',
            ]
        ]
    ];

    return $options;
});
add_filter('facetwp_query_args', function($args, $class) {
    if (isset($_GET['fwp_sort_order']) && 'featured_manual' === $_GET['fwp_sort_order']) {
        $args['facetwp_featured_sort'] = true;
    }
    return $args;
}, 10, 2);
add_filter('posts_clauses', function($clauses, $wp_query) {
    if (! empty($wp_query->query_vars['facetwp_featured_sort'])) {
        global $wpdb;

        // Dynamically get the "featured" term_id from the product_visibility taxonomy
        $term_id = (int) $wpdb->get_var($wpdb->prepare("
            SELECT t.term_id
            FROM {$wpdb->terms} AS t
            INNER JOIN {$wpdb->term_taxonomy} AS tt ON t.term_id = tt.term_id
            WHERE t.slug = %s AND tt.taxonomy = 'product_visibility'
            LIMIT 1
        ", 'featured'));

        if ($term_id) {
            $posts_table = $wpdb->posts;
            $term_relationships = $wpdb->term_relationships;
            $term_taxonomy = $wpdb->term_taxonomy;

            $clauses['orderby'] = "
                (
                    SELECT 1
                    FROM {$term_relationships} AS tr
                    INNER JOIN {$term_taxonomy} AS tt
                      ON tr.term_taxonomy_id = tt.term_taxonomy_id
                    WHERE tr.object_id = {$posts_table}.ID
                      AND tt.taxonomy = 'product_visibility'
                      AND tt.term_id = {$term_id}
                    LIMIT 1
                ) DESC,
                {$posts_table}.menu_order ASC
            ";
        }
    }

    return $clauses;
}, 10, 2);


/**
 * Output the FacetWP Counts.
 *
 * @author Andi Ruggles <andi@orbitmedia.com>
 */
function orbitmedia_facetwp_counts() {
    echo '<div class="wrapper">';
    echo do_shortcode( '[facetwp counts="true"]' );
    echo '</div>';
}

add_filter( 'facetwp_result_count', function ( $output, $params ) {
    $output = 'Showing ' . $params[ 'lower' ] . '-' . $params[ 'upper' ] . ' of ' . $params[ 'total' ];

    return $output;
}, 10, 2 );

/**
 * Output the FacetWP Pagination.
 *
 * @author Andi Ruggles <andi@orbitmedia.com>
 */
function orbitmedia_facetwp_pagination() {
    //echo do_shortcode( '[facetwp pager="true"]' );
	
	echo do_shortcode( '[facetwp facet="my_custom_pagination"]' );
}

/**
 * Customizes the FacetWP display of Pagination
 *
 * @author Andi Ruggles <andi@orbitmedia.com>
 *
 * @param  html  $output html to be output
 * @param  array $params array of settings being passed into the function
 *
 * @return $output
 */
function orbitmedia_facetwp_pager_html( $output, $params ) {
    $output      = '';
    $page        = $params[ 'page' ];
    $total_pages = $params[ 'total_pages' ];

    // Previous Page.
    if ( $page > 1 ) {
        $output .= '<a class="facetwp-page previous btn-primary" data-page="' . ( $page - 1 ) . '"  rel="prev">Previous</a>';
    }

    // If it's the blog, only output the spacer div.
    if ( is_home() ) :

        $output .= '<span class="facetwp-page spacer"></span>';

    // Otherwise, output numbered pagination.
    else :

        for ( $i = 4; $i > 0; $i -- ) :
            if ( 0 < ( $page - $i ) ) :
                $output .= '<a class="facetwp-page" data-page="' . ( $page - $i ) . '">' . ( $page - $i ) . '</a>';
            endif;
        endfor;

        // Current page.
        $output .= '<a class="facetwp-page active" data-page="' . $page . '">' . $page . '</a>';

        for ( $i = 1; $i <= 4; $i ++ ) :
            if ( $total_pages >= ( $page + $i ) ) :
                $output .= '<a class="facetwp-page" data-page="' . ( $page + $i ) . '">' . ( $page + $i ) . '</a>';
            endif;
        endfor;

    endif;

    // Next Page.
    if ( $page < $total_pages && $total_pages > 1 ) :
        $output .= '<a class="facetwp-page next btn-primary" data-page="' . ( $page + 1 ) . '" rel="next">Next</a>';
    endif;

    return $output;
}

add_filter( 'facetwp_pager_html', 'orbitmedia_facetwp_pager_html', 10, 2 );


remove_filter( 'facetwp_shortcode_html', 'facetwp_shortcode_html' );

add_filter( 'facetwp_shortcode_html', static function( $output, $atts ) {
    if ( isset( $atts['template'] ) && $atts['template'] === 'blog_landing' ) {
        $output = str_replace( 'class="facetwp-template"', 'class="posts-container row facetwp-template"', $output );
    }
    return $output;
}, 10, 2 );

// Only show subcategories in the category facet
add_filter( 'facetwp_facet_render_args', function( $args ) {
    if ( 'subcategories' == $args['facet']['name'] && is_product_category() ) {
        $current_term = get_queried_object();
        if ( isset( $current_term->term_id ) ) {
            $args['values'] = array_filter( $args['values'], function( $val ) use ( $current_term ) {
                return $val['parent_id'] == $current_term->term_id;
            } );
        }
    }
    return $args;
});

function fwp_wrapper_open() {
    if ( ! is_singular() ): ?>
        <div class="products-wrapper">
            <div class="facet-sort-wrap">
                <?php echo facetwp_display( 'facet', 'sort_order' ); ?>
            </div>
            <div class="shop-filters-wrap">
                <div class="shop-filters">
                    <?php if ( function_exists( 'facetwp_display' ) ) : ?>
                        <div class="facetwp-filters">
                            <?php if ( ! is_product_category( ['tools-and-accessories	'] ) ): ?>
                                <!-- <div class="facet-sort-wrap">
                                    <h3>Sort</h3>
                                    <?php echo facetwp_display( 'facet', 'sort_order' ); ?>
                                </div>  -->

                                <?php if( is_shop() ): ?>
                                    <div class="facet-wrap">
                                        <h3>Category</h3>
                                        <div class="facetwp-facet facetwp-type-checkboxes" style="display: none;">
                                        <?php
                                        $args = array(
                                            'taxonomy'   => 'product_cat',
                                            'orderby'    => 'name',
                                            'hide_empty' => true, // Set to false if you want to show empty categories
                                            'parent'     => 0,     // Only get top-level categories
                                            'exclude'    => 6305,
                                        );

                                        $product_categories = get_terms($args);

                                        if (!empty($product_categories) && !is_wp_error($product_categories)) {
                                            echo '<ul class="product-categories">';
                                            foreach ($product_categories as $category) {
                                                $category_link = get_term_link($category);
                                                echo '<li>';
                                                echo '<a href="' . esc_url($category_link) . '">';
                                                echo esc_html($category->name) . ' (' . intval($category->count) . ')';
                                                echo '</a>';
                                                echo '</li>';
                                            }
                                            echo '</ul>';
                                        }
                                        ?>

                                        </div>
                                      


                                        <?php //echo facetwp_display( 'facet', 'category' ); ?>
                                    </div>
                                <?php endif; ?>

                                <?php if( is_tax('product_cat') ): ?>
                                    <div class="facet-wrap">
                                        <h3>Subcategories</h3>
                                        <?php echo facetwp_display( 'facet', 'subcategories' ); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="facet-wrap">
                                    <h3>Size</h3>
                                    <?php echo facetwp_display( 'facet', 'size' ); ?>
                                </div>
                                
                                <?php if ( is_product_category( ['acrylic-system'] ) ): ?>
                                    <div class="facet-wrap">
                                        <h3>Color</h3>
                                        <?php echo facetwp_display( 'facet', 'color' ); ?>
                                    </div>
                                    
                                    <div class="facet-wrap">
                                        <h3>Set Speed</h3>
                                        <?php echo facetwp_display( 'facet', 'set_speed' ); ?>
                                    </div>
                                    
                                    <div class="facet-wrap">
                                        <h3>Cover Level</h3>
                                        <?php echo facetwp_display( 'facet', 'cover_level' ); ?>
                                    </div>
                                    
                                    <div class="facet-wrap">
                                        <h3>Powder Collection</h3>
                                        <?php echo facetwp_display( 'facet', 'powder_collection' ); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ( is_product_category( ['dip-system'] ) ): ?>
                                    <div class="facet-wrap">
                                        <h3>Viscosity</h3>
                                        <?php echo facetwp_display( 'facet', 'viscosity' ); ?>
                                    </div>
                                    
                                    <div class="facet-wrap">
                                        <h3>Step #</h3>
                                        <?php echo facetwp_display( 'facet', 'step_' ); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ( is_product_category( ['bulk-pedicure'] ) ): ?>
                                    <div class="facet-wrap">
                                        <h3>Fragrance</h3>
                                        <?php echo facetwp_display( 'facet', 'fragrance' ); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ( is_product_category( ['base-and-top-coat'] ) ): ?>
                                    <div class="facet-wrap">
                                        <h3>Cure Type</h3>
                                        <?php echo facetwp_display( 'facet', 'cure_type' ); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="facet-wrap">
                                    <h3>Features</h3>
                                    <?php echo facetwp_display( 'facet', 'features' ); ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="facet-wrap">
                                <h3>Kit</h3>
                                <?php echo facetwp_display( 'facet', 'kit' ); ?>
                            </div>

                            <div class="facet-wrap">
                                <h3>New Arrivals</h3>
                                <?php echo facetwp_display( 'facet', 'new_arrivals' ); ?>
                            </div>

                            <div class="facet-wrap">
                                <?php echo facetwp_display( 'facet', 'reset' ); ?>
                            </div>
                            
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="facetwp-template-itq">
                <!-- <div class="facet-sort-wrap-placeholder">
                    <h3>Sort</h3>
                    <?php echo facetwp_display( 'facet', 'sort_order' ); ?>
                </div> -->

                <?php echo facetwp_display( 'selections' ); ?>

    <?php endif;
}
function fwp_wrapper_close() {
    if ( ! is_singular() ): 
        echo '
        </div><!-- end products-warpper -->
        </div><!-- end facetwp-template -->'; 
    endif;
}
add_action( 'woocommerce_before_shop_loop', 'fwp_wrapper_open', 5 );
add_action( 'woocommerce_after_shop_loop', 'fwp_wrapper_close', 15 );
add_action( 'woocommerce_no_products_found', 'fwp_wrapper_open', 5 );
add_action( 'woocommerce_no_products_found', 'fwp_wrapper_close', 15 );

add_action( 'wp_footer', function() {
    ?>
    <script>
    (function($) {
        function renderSortFacet() {
            if ($('#facet-sort-wrap-placeholder').length && $('#facet-sort-wrap-placeholder .facet-sort-wrap').length === 0) {
                let html = '<div class="facet-sort-wrap">';
                html += '<h3>Sort</h3>';
                html += FWP.settings.num_choices.sort_order; // Placeholder, see below
                html += '</div>';
                $('#facet-sort-wrap-placeholder').html(html);
                FWP.refresh();
            }
        }

        $(document).on('facetwp-loaded', function() {
            renderSortFacet();
        });
    })(jQuery);
    </script>
    <?php
});
    

//checkoutWC Custom header
add_action( 'cfw_before_header', function() {
	?>
        <header id="cfw-header" class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div id="cfw-logo-container">
                        <div class="cfw-logo">
                            <a title="DeEnterprises" href="<?=get_home_url()?>" class="logo">
                            </a>
                        </div>

                        <a href="<?=get_permalink( wc_get_page_id( 'shop' ) )?>">« Return to Store</a>
                    </div>
                </div>
            </div>
        </header>
	<?php
} );