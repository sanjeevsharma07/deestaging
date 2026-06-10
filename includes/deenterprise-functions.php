<?php
/**
 * These ares specific functions for deenterprise. Mostly Woocommerce related.
 */

$user_id = wp_get_current_user();
global $global_user_role_array_free_gift;

// Only give gift if the user role is allowed.
if ( ( is_array( $global_user_role_array_free_gift ) && array_intersect( $global_user_role_array_free_gift, $user_id->roles ) ) || ! is_user_logged_in() ) :

    function deenterprises_add_gift_to_cart()  {
        // If we're not in the cart, let's bail right away. No need to do any of this business.
        if ( ! is_cart() && ! is_checkout() ) {
            return;
        }
        
        // Set the WC object to var.
        $CART = WC()->cart;

        // Get all the cart items
        $cart_items = $CART->get_cart();
        // Bool to test if all the cart items have a woo_discount key.
        $has_woo_discount = TRUE;

        // Loop through the cart items.
        foreach ( $cart_items as $cart_item ) {
            // If woo_discount key is empty, that means we have a product without the discount. This will give us the
            // correct total on the cart that is expected for the gift.
            if ( ! array_key_exists( 'woo_discount', $cart_item ) || empty( $cart_item['woo_discount'] ) ) :
                // Set the bool to False. Alex, this is for you.
                $has_woo_discount = FALSE;
                break;
            endif;
        }

        // Set up an empty var. Alex, this is also for you.
        $cart_subtotal = null;

        // If all the products in the cart have the woo_discount key.
        if ( $has_woo_discount ) :
            // Loop em.
            foreach ( $cart_items as $cart_item ) :
                $discounted_price = $cart_item['woo_discount']['discounted_price_total'];
                // We now add all the discounted totals together.
                $cart_subtotal += (int)$discounted_price;
            endforeach;
        else :
            // There is a normal product or no discounted products at all, so the subtotal is correct to pass for the gift.
            $cart_subtotal = $CART->get_subtotal();
        endif;

        // Subtract the discount total (coupons and what not). This may not be needed.
        $cart_subtotal -= (int)$CART->get_discount_total();

        //TESTING DATA

        /*oms_print_r( $cart_subtotal );
        oms_print_r( $CART );
        oms_print_r( $CART->get_cart() );
        die('get cart');*/


        // ACF Option fields
        $product_one = get_field( 'free_product_one', 'option' );
        $product_one_amount = get_field( 'free_product_one_value', 'option' );
        $product_two = get_field( 'free_product_two', 'option' );
        $product_two_amount = get_field( 'free_product_two_value', 'option' );
        $product_three = get_field( 'free_product_three', 'option' );
        $product_three_amount = get_field( 'free_product_three_value', 'option' );

        if ( $product_one_amount === '' ) {
            $product_one_amount = 250;
        }

        if ( $product_two_amount === '' ) {
            $product_two_amount = 550;
        }

        if ( $product_three_amount === '' ) {
            $product_three_amount = 1000;
        }


        // Set up variables to inject into the product that will be free.
        if ( $cart_subtotal >= $product_one_amount && $cart_subtotal < $product_two_amount ) :

            // Set  new properties for the free gift products.
            $cart_item_data[ 'free_gift' ] = TRUE;
            $cart_item_data[ 'free_gift_low' ] = TRUE;
            $cart_item_data[ 'free_gift_id' ] = $product_one;

            /**
             * product id, quantity, variation_id, variation, the cart item data
             */
            $CART->add_to_cart( $product_one, 1, 0, [], $cart_item_data );

            foreach ( $CART->get_cart() as $key => $value ) {

                if ( isset( $value[ 'free_gift_low' ] ) ) {
                    $CART->set_quantity( $key, 1 );
                }

                if ( isset ( $value[ 'free_gift_mid' ] ) || isset( $value[ 'free_gift_high' ] ) ) {
                    $CART->remove_cart_item( $value[ 'key' ] );
                }
            }

        // Add to the cart.
        elseif ( $cart_subtotal >= $product_two_amount && $cart_subtotal < $product_three_amount ) :
            // Set  new properties for the free gift products.
            $cart_item_data[ 'free_gift' ] = TRUE;
            $cart_item_data[ 'free_gift_mid' ] = TRUE;
            $cart_item_data[ 'free_gift_id' ] = $product_two;

            $CART->add_to_cart( $product_two, 1, 0, [], $cart_item_data );

            foreach ( $CART->get_cart() as $key => $value ) {
                if ( isset( $value[ 'free_gift_mid' ] ) ) {
                    $CART->set_quantity( $key, 1 );
                }

                if ( isset ( $value[ 'free_gift_low' ] ) || isset( $value[ 'free_gift_high' ] ) ) {
                    $CART->remove_cart_item( $value[ 'key' ] );
                }
            }

        elseif ( $cart_subtotal >= $product_three_amount ) :
            $cart_item_data[ 'free_gift' ] = TRUE;
            $cart_item_data[ 'free_gift_high' ] = TRUE;
            $cart_item_data[ 'free_gift_id' ] = $product_three;

            $CART->add_to_cart( $product_three, 1, 0, [], $cart_item_data );

            foreach ( $CART->get_cart() as $key => $value ) {
                if ( isset( $value[ 'free_gift_high' ] ) ) {
                    $CART->set_quantity( $key, 1 );
                }

                if ( isset ( $value[ 'free_gift_low' ] ) || isset( $value[ 'free_gift_mid' ] ) ) {
                    $CART->remove_cart_item( $value[ 'key' ] );
                }
            }
        elseif ( $cart_subtotal < $product_one_amount ) :
            deenterprises_remove_all_free_gifts_from_cart( $CART );
        endif;

        // Remove "free" product from reorder
        deenterprises_remove_reorder_free_product( $CART );
    }

    // Adjusts the free gift on the /cart URL once the AJAX runs
    add_action( 'template_redirect', 'deenterprises_add_gift_to_cart', 10 );
    /** Adjusts the free gift on the checkout page in the order review section. This is to make sure that browser
     * interruptions of the AJAX completion and skipping of the /cart URL to /checkout URL still updates the free gift.
    **/
    add_action( 'woocommerce_checkout_update_order_review', 'deenterprises_add_gift_to_cart', 10 );

    /*
     * Function to remove all gifts from the cart
     * @param $cart obj The current cart object.
     *
     */
    function deenterprises_remove_all_free_gifts_from_cart( $cart ) {
        foreach ( $cart->get_cart() as $key => $value ) {
            if ( isset ( $value[ 'free_gift' ] ) ) {
                $cart->remove_cart_item( $key );
            }
        }
    }

    /**
     * Function to remove the original free product from the cart to avoid double free products.
     *
     * @param $cart object the current cart object
     */
    function deenterprises_remove_reorder_free_product( $cart ) {
        foreach ( $cart->get_cart() as $key => $value ) {
            if ( ! isset ( $value[ 'free_gift' ] ) && strpos( $value[ 'data' ]->get_name(), 'FREE' ) !== FALSE ) {
                $cart->remove_cart_item( $key );
            }
        }
    }

    function deenterprises_before_calculate_totals( $cart_obj ) {

        if ( ! is_cart() ) {
            return;
        }

        if ( is_admin() && ! defined( 'DOING_AJAX' ) ) {
            return;
        }

        // Iterate through each cart item
        foreach ( $cart_obj->get_cart() as $key => $value ) {
            if ( isset( $value[ 'free_gift' ] ) ) {
                $value[ 'data' ]->set_sold_individually( TRUE );
            }
        }
    }

    add_action( 'woocommerce_before_calculate_totals', 'deenterprises_before_calculate_totals', 10 );

endif;

// Modify Yoast breadcrumb links for WooCommerce product category and single product pages
add_filter( 'wpseo_breadcrumb_links', function( $links ) {
    if ( is_product_category() || is_singular( 'product' ) ) {

        // Remove the 'Home' link
        if ( isset( $links[0]['text'] ) && strtolower( $links[0]['text'] ) === 'home' ) {
            array_shift( $links );
        }

        // On product category pages only
        if ( is_product_category() ) {
            // Remove 'Blog' link if exists
            $links = array_filter( $links, function( $link ) {
                return strtolower( $link['text'] ) !== 'blog';
            } );

            // Add Shop page link at the beginning
            $shop_page_id = wc_get_page_id( 'shop' );
            if ( $shop_page_id && $shop_page_id !== -1 ) {
                $shop_link = get_permalink( $shop_page_id );
                array_unshift( $links, [
                    'url'  => $shop_link,
                    'text' => get_the_title( $shop_page_id ),
                ] );
            }

            $links = array_values( $links ); // Reindex array
        }
    }

    return $links;
} );

// Output Yoast breadcrumbs on all WooCommerce pages except the Shop page
add_action( 'woocommerce_before_main_content', static function() {
    if ( function_exists( 'yoast_breadcrumb' ) && ! is_shop() ) {
        if ( is_product_category() ) {
            yoast_breadcrumb( '<div class="row"><div class="container-fluid"><div id="breadcrumbs">', '</div><!-- /breadcrumbs--></div><!-- /container-fluid --></div><!-- /row -->' );
        } elseif ( is_singular( 'product' ) ) {
            yoast_breadcrumb( '<div class="row"><div class="container-fluid"><div id="breadcrumbs">', '</div><!-- /breadcrumbs--></div><!-- /container-fluid --></div><!-- /row -->' );
        } elseif ( property_exists( get_queried_object(), 'term_id' ) ) {
            $tax_id = get_queried_object()->term_id;
            $term_children = get_term_children( $tax_id, 'product_cat' );
            if ( empty( $term_children ) ) {
                yoast_breadcrumb( '<div class="row"><div class="container-fluid"><div id="breadcrumbs">', '</div><!-- /breadcrumbs--></div><!-- /container-fluid --></div><!-- /row -->' );
            }
        } else {
            yoast_breadcrumb( '<div class="row"><div class="container-fluid"><div id="breadcrumbs">', '</div><!-- /breadcrumbs--></div><!-- /container-fluid --></div><!-- /row -->' );
        }
    }
}, 30 );


function orbitmedia_output_product_subtitle() {
    if ( ! empty( get_field( 'subtitle' ) ) ) :
        echo '<div class="product-subtitle">' . get_field( 'subtitle' ) . '</div><!-- /product-subtitle -->';
    endif;
}

// Output the Product Full Content.
function orbitmedia_output_free_gift() {

    global $global_user_role_array_free_gift;
    $user_id = wp_get_current_user();

    $product_one = get_field( 'free_product_one', 'option' );
    $product_two = get_field( 'free_product_two', 'option' );
    $product_three = get_field( 'free_product_three', 'option' );

    $product_one_value = get_field( 'free_product_one_value', 'option' );
    $product_two_value = get_field( 'free_product_two_value', 'option' );
    $product_three_value = get_field( 'free_product_three_value', 'option' );

    $product_array = [
        [
            'product_id' => $product_one,
            'price' => $product_one_value,
        ],
        [
            'product_id' => $product_two,
            'price' => $product_two_value,
        ],
        [
            'product_id' => $product_three,
            'price' => $product_three_value,
        ],
    ];

    $product_output = '<ul>';

    foreach ( $product_array as $product ) {
        $product_output .=
            '<li>
                <span class="thumbnail">
                    ' . get_the_post_thumbnail( $product[ 'product_id' ], 'full' ) . '
                </span>
                <span class="meta">
                    ' . str_replace( 'FREE GIFT ', '', get_the_title( $product[ 'product_id' ] ) ) . '<br>
                    ' . __( 'Spend' ) . ' $' . $product[ 'price' ] . '.00
                </span>
            </li>';
    }

    $product_output .= '</ul>';

    if ( ( ! empty( $product_array ) && array_intersect( $global_user_role_array_free_gift, $user_id->roles ) ) || ! is_user_logged_in() ) :
        echo '
            <h3 class="section-title-default deenterprise-functions">' . __( 'Free Gift' ) . '</h3>
                <div id="free-gift-information">
                    ' . get_field( 'free_product_description', 'option' ) . '
                    <div class="free-gift-list">
                        ' . $product_output . '
                    </div>
            </div>';
    endif;
}

/**
 * Returns the other bulk products that the same discount applies to on a product detail page.
 *
 * @return string
 */
function orbitmedia_get_bulk_discount_products() {
    global $post;

    $terms = get_the_terms( $post, 'bulk_discount_group' );

    if ( empty( $terms ) ) :
        return FALSE;
    endif;

    $args = [
        'post_type' => 'product',
        'post__not_in' => [ $post->ID ],
        'tax_query' => [
            [
                'taxonomy' => 'bulk_discount_group',
                'field' => 'id',
                'terms' => $terms[ 0 ]->term_id,
            ],
        ],
    ];

    $bulk_products = get_posts( $args );

    $product_output = '';
    $output = '';

    if ( ! empty( $bulk_products ) ) :
        foreach ( $bulk_products as $bulk_product ) {

            $single_product = wc_get_product( $bulk_product->ID );
            $title = $single_product->get_name();
            $permalink = get_the_permalink( $bulk_product->ID );
            $sku = ! empty( $single_product->get_sku() ) ? ' / ' . $single_product->get_sku() : '';
            $size = ! empty( $single_product->get_attribute( 'size' ) ) ? ' / ' . $single_product->get_attribute( 'size' ) : '';

            $product_output .= '<li><a href="' . $permalink . '">' . $title . $sku . $size . '</a></li>';
        }

        $output .= '<div id="bulk-pricing"><h3 class="section-title">' . __( 'More Bulk Pricing Discount Info' ) . '</h3>
                <div id="bulk-pricing-discount-information">
                    <p>' . __( 'Other products that qualify for this discount:' ) . '</p>
                    <ul>';
        $output .= $product_output;
        $output .= '
                    </ul>
                </div><!-- bulk-pricing-discount-information -->
            </div><!-- /#bulk-pricing -->';

    endif;

    return $output;
}

/**
 * Echos out the return from the orbitmedia_get_bulk_discount_products() function.
 * This is @hooked woocommerce_single_product_summary - 40 - content-single-product.php
 */
function orbitmedia_output_bulk_discount_products() {
    echo orbitmedia_get_bulk_discount_products();
}

// register a bulk pricing group taxonomy
// Register Custom Taxonomy
function deenterprise_register_bulk_discount_group() {

    $labels = [
        'name' => _x( 'Bulk Discount Groups', 'Taxonomy General Name', 'text_domain' ),
        'singular_name' => _x( 'Bulk Discount Group', 'Taxonomy Singular Name', 'text_domain' ),
        'menu_name' => __( 'Bulk Discount Groups', 'text_domain' ),
        'all_items' => __( 'All Bulk Discount Groups', 'text_domain' ),
        'parent_item' => __( 'Parent Bulk Discount Group', 'text_domain' ),
        'parent_item_colon' => __( 'Parent Bulk Discount Group:', 'text_domain' ),
        'new_item_name' => __( 'New Bulk Discount Group', 'text_domain' ),
        'add_new_item' => __( 'Add New Bulk Discount Group', 'text_domain' ),
        'edit_item' => __( 'Edit Bulk Discount Group', 'text_domain' ),
        'update_item' => __( 'Update Bulk Discount Group', 'text_domain' ),
        'view_item' => __( 'View Bulk Discount Group', 'text_domain' ),
        'separate_items_with_commas' => __( 'Separate Bulk Discount Groups with commas', 'text_domain' ),
        'add_or_remove_items' => __( 'Add or remove Bulk Discount Groups', 'text_domain' ),
        'choose_from_most_used' => __( 'Choose from the most used', 'text_domain' ),
        'popular_items' => __( 'Popular Bulk Discount Groups', 'text_domain' ),
        'search_items' => __( 'Search Bulk Discount Groups', 'text_domain' ),
        'not_found' => __( 'Not Found', 'text_domain' ),
        'no_terms' => __( 'No Bulk Discount Groups', 'text_domain' ),
        'items_list' => __( 'Bulk Discount Groups list', 'text_domain' ),
        'items_list_navigation' => __( 'Bulk Discount Groups list navigation', 'text_domain' ),
    ];
    $args = [
        'labels' => $labels,
        'hierarchical' => TRUE,
        'public' => TRUE,
        'show_ui' => TRUE,
        'show_admin_column' => TRUE,
        'show_in_nav_menus' => TRUE,
        'show_tagcloud' => FALSE,
        'show_in_rest' => TRUE,
    ];
    register_taxonomy( 'bulk_discount_group', [ 'product' ], $args );

}

add_action( 'init', 'deenterprise_register_bulk_discount_group', 0 );

// Change default user role to salon customer
/**
 * Replace 'customer' role (WooCommerce use by default) with your own one.
 **/
add_filter( 'woocommerce_new_customer_data', 'wc_assign_custom_role', 10, 1 );

function wc_assign_custom_role( $args ) {
    $args[ 'role' ] = 'salon_customer';

    return $args;
}

// Changes last bulk discount to a + instead of 9999
add_filter( 'woo_discount_rules_table_content_condition_html', static function( $condition, $value ) {

    $condition = str_replace( '- 9999', '+', $condition );

    return $condition;

}, 10, 4 );

// Filters out the text after the bulk discount price.
add_filter( 'woo_discount_rules_table_content_discount_html', static function( $discount, $discount_type, $to_discount, $value ) {
    return $to_discount;
}, 10, 4 );

// Removes totals box from Product Add-On plugin
add_action( 'init', static function() {
    if ( is_singular( 'product' ) ) :
        remove_action( 'woocommerce-product-addons_end', [ $GLOBALS[ 'WC_Product_Addons_Display' ], 'totals' ], 10 );
    endif;
} );

add_filter( 'woocommerce_order_item_name', static function( $product_permalink, $item, $is_visible ) {
    return $item->get_name();
}, 10, 3 );

/**
 * Exclude products from a particular category on the shop page
 */
function de_products_pre_get_posts_query( $q ) {

    $tax_query = (array) $q->get( 'tax_query' );

    $tax_query[] = array(
           'taxonomy' => 'product_cat',
           'field' => 'slug',
           'terms' => array( 'free-gifts' ), // Don't display products in the clothing category on the shop page.
           'operator' => 'NOT IN'
    );


    $q->set( 'tax_query', $tax_query );
    $q->set( 'posts_per_page', 24 );
    // $q->set( 'orderby', 'title' );
    // $q->set( 'order', 'ASC' );

}
add_action( 'woocommerce_product_query', 'de_products_pre_get_posts_query' );  

// add_filter( 'pre_get_posts', 'oms_woocommerce_product_query' );
// function oms_woocommerce_product_query( $query ) {
//     if ( ! is_admin() && $query->is_main_query() && ( is_post_type_archive( 'product' ) || is_product_taxonomy() ) ) :
//         $query->set( 'posts_per_page', 24 );
//         $query->set( 'tax_query', [
//             [
//                 'taxonomy' => 'product_cat',
//                 'field' => 'slug',
//                 'terms' => [ 'free-gifts' ],
//                 'operator' => 'NOT IN',
//             ],
//         ] );
//     endif;

//     if ( $query->is_main_query() && is_shop() ) {
//         $query->set( 'orderby', 'title' );
//         $query->set( 'order', 'ASC' );
//     }
// }

// Woocommerce pagination filter
add_filter( 'woocommerce_pagination_args', static function( $array ) {

    $array[ 'prev_text' ] = '<i class="fas fa-angle-left"></i>';
    $array[ 'next_text' ] = '<i class="fas fa-angle-right"></i>';
    $array[ 'mid_size' ] = 2;
    $array[ 'end_size' ] = 2;

    return $array;
} );

if ( ! function_exists( 'oms_woocommerce_template_loop_category_link_open' ) ) {
    /**
     * Insert the inner div inside the category anchor.
     */
    function oms_woocommerce_template_loop_category_link_open_inner() {
        echo '<div class="product_cat_inner">';
    }
}

add_action( 'woocommerce_before_subcategory', 'oms_woocommerce_template_loop_category_link_open_inner', 20 );

if ( ! function_exists( 'oms_woocommerce_template_loop_category_link_close' ) ) {
    /**
     * Insert the closing inner div inside the category anchor.
     */
    function oms_woocommerce_template_loop_category_link_close_inner() {
        echo '</div><!-- /product_cat_inner -->';
    }
}

add_action( 'woocommerce_after_subcategory', 'oms_woocommerce_template_loop_category_link_close_inner', 8 );

// Removes "Product" from the breadcrumb path on single products using the URL.
// https://gist.github.com/amboutwe/4b7a2f01366399281a53c355c5b78801#gistcomment-2596043
// add_filter( 'wpseo_breadcrumb_single_link', 'wpseo_remove_breadcrumb_link', 10, 2 );
function wpseo_remove_breadcrumb_link( $link_output, $links ) {
    $page_src = $links[ 'url' ];
    $last_word = basename( $page_src );
    $text_to_remove = 'shop';

    if ( $last_word == $text_to_remove ) {
        $link_output = '';
    }

    return $link_output;
}

//Change parent category columns to 3.
add_filter( 'loop_shop_columns', static function( $columns ) {

    // Check if this taxonomy term has children, e.g. hands, body, feet, etc.
    $tax_children = get_term_children( get_queried_object_id(), 'product_cat' );

    if ( ! empty( $tax_children ) ) {
        return 3;
    }

    return $columns;
} );

add_filter('advanced_woo_discount_rules_get_banner_position_events', static function( $banner_hooks ) {
    $banner_hooks[] = [ 'woocommerce_single_product_summary' => __('Woocommerce Single Product Summary', 'woo-discount-rules') ];
    return $banner_hooks;
}, 21, 1 );

// Adds Bulk Pricing product data to the front end. Woo Bulk Pricing does not output to the front end.
// add_action( 'woocommerce_single_product_summary', 'orbitmedia_output_bulk_discount_pricing', 21 );

function orbitmedia_output_bulk_discount_pricing() {

    $output = '';
    $product_id = get_queried_object_id();
    $product = wc_get_product( $product_id );
    $pricing_rule_meta = get_post_meta( $product_id, '_pricing_rules' );

    if ( ! empty( $pricing_rule_meta ) ) {
        // Get the bulk pricing rules data
        $pricing_rule_pluck = wp_list_pluck( $pricing_rule_meta[ 0 ], 'rules', TRUE );

        //  Bulk pricing doesn't contain the 0 - whatever amount, so we'll add it here.
        $first_row = [
            'from' => 0,
            'to' => $pricing_rule_pluck[ 0 ][ 1 ][ 'from' ] - 1,
            'type' => $pricing_rule_pluck[ 0 ][ 1 ][ 'type' ],
            'amount' => $product->get_price(),
        ];

        // Empty var to hold the markup.
        $discount_rows = '';
        // Iterator for posterity.
        $i = 0;

        // Since the pluck starts at an index of 1, we can add the first row to the 0 index spot.
        $pricing_rule_pluck[ 0 ][ 0 ] = $first_row;

        // Sort this little guy.
        ksort( $pricing_rule_pluck[ 0 ] );

        // set the only - 0 - index to a new variable. This is unnecessary, but for readability, here we are.
        $pricing_rules = $pricing_rule_pluck[ 0 ];

        // need to determine the last array element.
        $last_bulk_price = end( $pricing_rules );

        // Loop through the rules.
        foreach ( $pricing_rules as $key => $pricing_rule ) :
            $amount = $pricing_rule[ 'amount' ];
            $from = $pricing_rule[ 'from' ] . ' - ';
            $to = $pricing_rule[ 'to' ];

            if ( $pricing_rule === $last_bulk_price ) :
                $to = '';
                $from = $pricing_rule[ 'from' ] . '+';
            endif;

            $discount_rows .= '
                    <div class="wdr_table_content_advance_item wdr_row' . $i . '">
                        <span class="qty">' . $from . $to . '</span><!-- /qty -->
                        <span class="woocommerce-Price-amount amount"><span class="woocommerce-Price-currencySymbol">$</span>' . $amount . '</span>
                    </div>';

            $i++;

        endforeach;

        $output .= '
            <div class="wdr_table_content_advance_con">
                <div class="wdr_table_content_advance_item section-title">
                    <h3 class="section-title-default discount-table-advance-template">' . __( 'Bulk Pricing Discount' ) . '</h3>
                </div><!-- /section-title -->
                <div class="wdr_table_content_advance_table_container">
                    <div class="wdr_table_content_advance_item header">
                        <span class="qty">' . __( 'Quantity' ) . '</span> <span class="pricing">' . __( 'Price' ) . '</span>
                    </div><!-- /wdr_table_content_advance_item header -->
                    ' . $discount_rows . '
                </div><!-- /wdr_table_content_advance_table_container -->
            </div><!-- /wdr_table_content_advance_con -->';

    }

    echo $output;

}

add_filter( 'woocommerce_cross_sells_total', static function( $limit ) {
    return 2;
} );

// One Click Reorder Overrides
add_filter( 'cng_added_to_cart_msg', static function( $success ) {
    return __( 'Your previous order items have been added to the cart.' );
} );