<?php

// Declare WooCommerce Support.
add_theme_support( 'woocommerce' );
add_theme_support( 'wc-product-gallery-zoom' );
add_theme_support( 'wc-product-gallery-lightbox' );
add_theme_support( 'wc-product-gallery-slider' );

// Setup a global var so we can edit in one place.
//$global_user_role_array_custom_packaging = get_field( 'custom_labeling', 'options' );
//$global_user_role_array_free_gift        = get_field( 'free_gift', 'options' );

$global_user_role_array_custom_packaging = [];
$global_user_role_array_free_gift = [];

if ( function_exists( 'get_field' ) ) {
    $global_user_role_array_custom_packaging = get_field( 'custom_labeling', 'options' );
    $global_user_role_array_free_gift = get_field( 'free_gift', 'options' );
}

/**
 * Reduce the strength requirement on the woocommerce password.
 * Strength Settings
 * 3 = Strong (default)
 * 2 = Medium
 * 1 = Weak
 * 0 = Very Weak / Anything
 */
function reduce_woocommerce_min_strength_requirement( $strength ) {
    return 2;
}

add_filter( 'woocommerce_min_password_strength', 'reduce_woocommerce_min_strength_requirement' );

/**
 * @snippet       Change No. of Thumbnails per Row @ Product Gallery | WooCommerce
 */
function orbitmedia_columns_product_gallery( $wrapper_classes ) {
    $columns              = 5;
    $wrapper_classes[ 2 ] = 'woocommerce-product-gallery--columns-' . absint( $columns );

    return $wrapper_classes;
}

add_filter( 'woocommerce_single_product_image_gallery_classes', 'orbitmedia_columns_product_gallery' );

// Run a handful of functions that are shared by multiple templates. If not run after template_redirect the if statements won't work.
function orbitmedia_template_actions() {
    remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 ); // Dequeue the WooCommerce sidebar - Category page.
    remove_action( 'woocommerce_archive_description', 'woocommerce_taxonomy_archive_description' ); // Dequeue the WooCommerce taxonomy description - Category page.
    remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 ); // Remove thes WooCommerce content wrapping divs - Category & Single.
    remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 ); // Removes the WooCommerce product result count - Catalog Page.
    remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 ); // Remove the WooCommerce sort by - Catalog page.
    // remove_action( 'woocommerce_after_shop_loop', 'woocommerce_pagination', 10 ); // Remove the WooCommerce pagination - Catalog page.
    remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 ); // Remove Add to Cart button - Catalog page.
    remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 ); // Remove default wrappers from Cateogry & Single Product pages.
    remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 ); // Dequeue the Excerpt on the Single Product page.
    //remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 ); // Remove the Breadcrumbs on the shop page.
    add_action( 'woocommerce_before_shop_loop', 'orbitmedia_wrap_shop_start', 14 ); // Wrapper - Category Page.

    if ( do_we_have_product_subcategories() === FALSE ) :
        add_action( 'woocommerce_before_shop_loop', 'woocommerce_get_sidebar', 15 ); // Sidebar (Facets) - Category Page.
    endif;

    add_action( 'woocommerce_after_shop_loop', 'orbitmedia_facetwp_pagination', 10 ); // FacetWP Pagination - Category page.

    add_action( 'woocommerce_before_shop_loop', 'orbitmedia_products_wrap_start', 19 ); // Output the starting wrappers - Category Page.
    add_action( 'woocommerce_after_shop_loop', 'orbitmedia_products_wrap_end', 15 ); // Add Products container ending wrappers - Category Page.
    add_action( 'woocommerce_after_shop_loop', 'orbitmedia_wrap_shop_end', 16 ); // Sidebar (Facets) - Category Page.


// 		if( is_product_category() ) :
// 			add_action( 'woocommerce_before_shop_loop', 'woocommerce_breadcrumb', 5 ); // Add the breadcrumbs back to the category pages in a different place.
// 		endif;

    if ( is_product() || is_product_category() || is_shop() ) :

        add_action( 'woocommerce_single_product_summary', 'orbitmedia_output_product_subtitle', 6 );
        add_action( 'woocommerce_single_product_summary', 'orbitmedia_output_free_gift', 35 ); // Adds free gift content into the summary div above the add to cart. content-single-product.php
        add_action( 'woocommerce_single_product_summary', 'orbitmedia_output_bulk_discount_products', 40 ); // Adds free gift content into the summary div above the add to cart. content-single-product.php
        add_action( 'woocommerce_single_product_summary', 'orbitmedia_output_product_description', 45 ); // Adds main content into the summary div below the add to cart. content-single-product.php

        remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 ); // Dequeue the tabs on the Single Product Page.
        remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 ); // Dequeue the Related Products on the Single Product page. (We use upsells).
        remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 ); // Dequeue the Upsells on the Related product page. (Necessary to move them to a later position).

        add_action( 'woocommerce_before_main_content', 'orbitmedia_woocommerce_wrapper_start', 10 ); // Output the Orbitmedia wrapping divs - Single Product pages.
        add_action( 'woocommerce_after_main_content', 'orbitmedia_related_upsell_products', 20 ); // Output related or upsell products.
        add_action( 'woocommerce_after_main_content', 'orbitmedia_woocommerce_wrapper_end', 10 ); // Add Ending wrappers to Single Product pages.
        add_action( 'woocommerce_after_main_content', 'orbitmedia_wrap_related', 15 ); // Enqueue the Related starting divs on the Single Product Page.
        add_action( 'woocommerce_after_main_content', 'orbitmedia_wrap_related_end', 25 ); // Enqueue the related ending divs on the Single Product Page.
        add_action( 'woocommerce_after_main_content', 'orbitmedia_output_reviews', 37 ); // Output the Product Reviews.
        add_action( 'woocommerce_after_main_content', 'orbitmedia_product_blocks', 80 ); // Output the Product Reviews.
    endif;

    if ( is_product_category() || is_product_tag() || is_shop() || is_product() || is_search() ) :
        add_filter( 'woocommerce_show_page_title', '__return_false' ); // Remove the title.

        if ( ! is_product() ) :
            //add_action('woocommerce_before_shop_loop','orbitmedia_output_shop_facets', 10); // Sidebar (Facets)
            // add_action( 'woocommerce_archive_description', 'orbitmedia_archive_description', 10 ); // Output the description - Category Page.
        endif;

        add_action( 'woocommerce_shop_loop_item_title', 'orbitmedia_wrap_product_content_start', 5 ); // Output the description - Category Page.
        add_action( 'woocommerce_after_shop_loop_item_title', 'orbitmedia_wrap_product_content_end', 15 ); // Output the description - Category Page.
        add_action( 'woocommerce_shop_loop_subcategory_title', 'orbitmedia_wrap_product_content_start', 5 ); // Output the description - Category Page.
        add_action( 'woocommerce_shop_loop_subcategory_title', 'orbitmedia_wrap_product_content_end', 15 ); // Output the description - Category Page.
    endif;

    if ( is_cart() || is_checkout() ) :
        remove_action( 'woocommerce_cart_collaterals', 'woocommerce_cross_sell_display' );
    endif;

}

add_action( 'template_redirect', 'orbitmedia_template_actions' );

function oms_woocommerce_single_variation() {
    echo 'test';
}

/**
 * Change number of products that are displayed per page (shop page)
 */
add_filter( 'loop_shop_per_page', 'new_loop_shop_per_page', 20 );

function new_loop_shop_per_page( $cols ) {
    // $cols contains the current number of products per page based on the value stored on Options -> Reading
    // Return the number of products you wanna show per page.
    $cols = 8;

    return $cols;
}

add_filter( 'woocommerce_gallery_image_size', static function () {
    return 'product-gallery';
} );

function orbitmedia_output_shop_facets() {

    echo '
    <div id="shop_facets_container">
        <div class="container-fluid">
            <div class="row">
    ';
    get_sidebar( 'facets' );
    echo '
            </div>
        </div>
    </div>';
}

// Output WooCommerce Reviews.
function orbitmedia_output_reviews() {
    echo '
    <div id="product-reviews">
        <div class="container-fluid">
            <div class="row">
    ';
    comments_template();
    echo '
            </div>
        </div>
    </div>';
}

// Output the Page Blocks.
function orbitmedia_product_blocks() {
    the_pageblocks();
}

// Outputs related products unless Upsell products are specified.
function orbitmedia_related_upsell_products() {
    global $product;

    if ( isset( $product ) && is_product() ) :
        $upsells = $product->get_upsell_ids();

        if ( count( $upsells ) > 0 ) :
            woocommerce_upsell_display();
        else :
            woocommerce_upsell_display();
            woocommerce_output_related_products();
        endif;

    endif;
}

// Output the Product Full Content.
function orbitmedia_output_product_description() {
    if ( ! empty( get_the_content() ) ) :
        echo '
        <h3 class="section-title">More Information</h3>
            <div id="information">
                    ';
        the_content();
        if ( ! empty( get_field( 'secondary_description' ) ) ) :
            echo '
                            <div id="secondary-description">
                                ' . get_field( 'secondary_description' ) . '
                            </div>';
        endif;
        echo '
            </div>';
    endif;
}

// Add a quantity label in front of the quantity box.
function orbitmedia_echo_qty_front_add_cart() {
    echo '<div class="qty">Quantity </div>';
}

add_action( 'woocommerce_before_add_to_cart_button', 'orbitmedia_echo_qty_front_add_cart' ); // Quantity label.

// Starting wrappers for the Facet controls. (Sort by, counts.)
function orbitmedia_wrap_facet_controls_start() {
    echo '<div id="facet-controls"><div class="container-fluid"><div class="row">';
}

// Ending wrappers for the Facets controls (Sort by, counts.)
function orbitmedia_wrap_facet_controls_end() {
    echo '</div></div></div>';
}

// Starting wrappers for the Shop/Category pages.
function orbitmedia_wrap_shop_start() {
    $sub_categories = do_we_have_product_subcategories();
    $ecom_layout    = 'layout--left';

    if ( $sub_categories == TRUE ) :
        $ecom_layout = 'layout';
    endif;

    echo '<div id="products-wrapper">
            <div class="row">
                <div class="container-fluid">
                    <div class="row ' . $ecom_layout . '">';
}

// End Wrappers for the Shop/category pages.
function orbitmedia_wrap_shop_end() {
    echo '
                    </div><!-- row -->
                </div><!-- /container-fluid -->
            </div><!-- /row -->
        </div><!-- /#products-wrapper -->';
}

if ( ! function_exists( 'woocommerce_get_product_thumbnail' ) ) {
    /**
     * Add an additional div around the product thumbnail on category pages.
     *
     * @param string $size
     * @param int    $placeholder_width
     * @param int    $placeholder_height
     *
     * @author Andi Ruggles <andi@orbitmedia.com>
     */
    function orbitmedia_get_product_thumbnail( $size = 'shop_catalog', $placeholder_width = 0, $placeholder_height = 0 ) {
        global $post, $woocommerce, $product;
    
        $output = '<div class="product-image-wrapper">';
        $output .= '<div class="overlay">';
    
        if ($product->is_type('simple')) {
            $output .= '<form class="cart simple-product-cart" action="' . esc_url( $product->add_to_cart_url() ) . '" method="post" enctype="multipart/form-data">';
            $output .= woocommerce_quantity_input( array(
                'min_value'   => apply_filters( 'woocommerce_quantity_input_min', 1, $product ),
                'max_value'   => apply_filters( 'woocommerce_quantity_input_max', $product->get_max_purchase_quantity(), $product ),
                'input_value' => 1,
            ), $product, false );
            $output .= '<button type="submit" class="single_add_to_cart_button button alt simple-product-add-to-cart">' . esc_html( 'Add to Cart' ) . '</button>';
            $output .= '</form>';
            $output .= '<a href="' . esc_url(get_permalink($product->get_id())) . '" class="button product-details-button">Product Details <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="#ffffff" d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z"/></svg></a>';
        } elseif ($product->is_type('variable')) {
            $output .= '<a href="' . esc_url($product->add_to_cart_url()) . '" class="button">Choose Options</a>';
        } elseif ($product->is_type('bundle')) {
            $output .= '<a href="' . esc_url($product->add_to_cart_url()) . '" class="button choose-option-button">Choose Options</a>';
        } else {
            $output .= "This is another type of product.";
        }
    
        $output .= '</div><!--/overlay -->';
        $output .= woocommerce_get_product_thumbnail();
        $output .= '</div>';
    
        echo $output;
    }
}

remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10 );
add_action( 'woocommerce_before_shop_loop_item_title', 'orbitmedia_get_product_thumbnail', 10 );

// Starting wrappers for archive single product title/price wrapper.
function orbitmedia_wrap_product_content_start() {
    echo '<div class="product-content-wrapper">';
}

// Ending wrappers for archive single product title/price wrapper.
function orbitmedia_wrap_product_content_end() {
    echo '</div>';
}

/**
 * Pulls the Taxonomy description for the page content.
 *
 * @author Andi Ruggles <andi@orbitmedia.com>
 */
function orbitmedia_archive_description() {

    $content = '';
    if ( property_exists( get_queried_object(), 'term_id' ) ) :
        $tax_id        = get_queried_object()->term_id;
        $record_id     = 'product_cat_' . $tax_id;
        $content       = term_description( $tax_id );
        $term_children = get_term_children( $tax_id, 'product_cat' );
    endif;

    echo '<div class="row">
            <div class="container-fluid">';

   // if ( empty( $term_children ) ) :
        echo page_title();
   // endif;

    // Only output the cat description if it's set and it's the first page of results.
   // if ( $content !== '' && get_query_var( 'paged' ) === 0 ) :
        echo '
            <div class="term-description">
                ' . $content . '
            </div><!-- /term-description-->';
   // endif;

    echo '
        </div><!-- /container-fluid -->
    </div><!-- /row -->';
}

/**
 * Outputs the FacetWP Sort By select.
 *
 * @author Andi Ruggles <andi@orbitmedia.com>
 */
function orbitmedia_output_sortby() {
    echo '<div class="wrapper">';
    echo do_shortcode( '[facetwp sort="true"]' );
    echo '</div>';
}

/**
 * Outputs the Shop wrapping div.
 *
 * @author Andi Ruggles <andi@orbitmedia.com>
 */
function orbitmedia_products_wrap_start() {
    echo '<div class="orbit-woocommerce">';
}

/**
 * Ends the wrapping div.
 *
 * @author Andi Ruggles <andi@orbitmedia.com>
 */
function orbitmedia_products_wrap_end() {
    echo '</div>';
}

/**
 * Outputs the Bootstrap wrapping divs.
 *
 * @author Andi Ruggles <andi@orbitmedia.com>
 */
function orbitmedia_woocommerce_wrapper_start() {

    echo '
    <div class="container-fluid">
        <div class="layout interior-content">
            <div id="right">
                <div class="row">
                    <a name="content"></a>
                    <div id="content" class="main-content">';
}

/**
 * Outputs the closing Orbit custom template wrapping divs.
 *
 * @author Andi Ruggles <andi@orbitmedia.com>
 */
function orbitmedia_woocommerce_wrapper_end() {
    echo '              
                    </div><!-- /main-content -->
                </div><!-- row -->
            </div><!-- /#right -->
        </div><!-- /layout interior-content -->
    </div><!-- /container-fluid -->
    ';
}

/**
 * Outputs the starting wrapping divs around related products.
 *
 * @author Andi Ruggles <andi@orbitmedia.com>
 */
function orbitmedia_wrap_related() {
    if ( is_product() ) :
        echo '
            <div id="related-products">
                <div class="container-fluid">
                    <hr />
                    <div class="row">
                        <div class="wrapper">';
    endif;
}

/**
 * Outputs the ending wrapping divs around related products.
 *
 * @author Andi Ruggles <andi@orbitmedia.com>
 */
function orbitmedia_wrap_related_end() {
    if ( is_product() ) :
        echo '
                        </div><!-- /wrapper -->
                    </div><!-- /row -->
                </div><!-- /container-fluid-->
            </div><!-- /related-products -->';
    endif;
}

// Removes the WooCommerce attributes from the product name on the cart in order to display it underneath the title instead.
add_filter( 'woocommerce_is_attribute_in_product_name', '__return_false' );

/**
 * Removes the attribute from the product title, in the cart.
 *
 * @return string
 */
function remove_variation_from_product_title( $title, $cart_item, $cart_item_key ) {
    $_product          = $cart_item[ 'data' ];
    $product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );

    if ( is_checkout() ) {
        return sprintf( '%s', $_product->get_title() );
    }

    if ( $_product->is_type( 'variation' ) ) {
        if ( ! $product_permalink ) {
            return $_product->get_title();
        } else {
            return sprintf( '<a href="%s">%s</a>', esc_url( $product_permalink ), $_product->get_title() );
        }
    }

    return $title;
}

add_filter( 'woocommerce_cart_item_name', 'remove_variation_from_product_title', 10, 3 );

/**
 * Show cart contents / total Ajax
 */

function woocommerce_header_add_to_cart_fragment( $fragments ) {
    global $woocommerce;

    ob_start();

    ?>
    <a class="cart-contents" href="<?php echo esc_url( wc_get_cart_url() ); ?>"
       title="<?php _e( 'View your shopping cart', 'woothemes' ); ?>"><i
                class="fas fa-shopping-cart"></i> <?php echo sprintf( _n( '%d item', '%d items', $woocommerce->cart->cart_contents_count, 'woothemes' ), $woocommerce->cart->cart_contents_count ); ?>
        - <?php echo $woocommerce->cart->get_cart_total(); ?></a>
    <?php
    $fragments[ 'a.cart-contents' ] = ob_get_clean();

    return $fragments;
}

add_filter( 'woocommerce_add_to_cart_fragments', 'woocommerce_header_add_to_cart_fragment' );

function do_we_have_product_subcategories() {
    global $wp_query;

    if ( is_product_category() ) :

        $current_page = get_queried_object();
        $children     = get_term_children( $current_page->term_id, 'product_cat' );

        if ( empty( $children ) ) :
            return FALSE;
        else :
            return TRUE;
        endif;

    endif;
}

if ( ! function_exists( 'loop_columns' ) ) :

    function loop_columns( $columns ) {

        // First make sure this is a product with a product category,
        // and if not, just send back whatever came without changing it.
        if ( ! is_product_category() ) {
            return $columns;
        }

        if ( do_we_have_product_subcategories() || is_product() ) :
            return 4;
        else :
            return 3;
        endif;
    }

endif;

add_filter( 'loop_shop_columns', 'loop_columns' );

function move_variation_price() {
    remove_action( 'woocommerce_single_variation', 'woocommerce_single_variation', 10 );
    add_action( 'woocommerce_after_add_to_cart_quantity', 'woocommerce_single_variation', 10 );
}

add_action( 'woocommerce_before_add_to_cart_form', 'move_variation_price' );

/* Customize Product Categories Labels */
add_filter( 'woocommerce_taxonomy_args_product_cat', 'custom_wc_taxonomy_args_product_cat' );
function custom_wc_taxonomy_args_product_cat( $args ) {
    $args[ 'label' ]  = __( 'Product Categories', 'woocommerce' );
    $args[ 'labels' ] = [
        'name'              => __( 'Product Categories', 'woocommerce' ),
        'singular_name'     => __( 'Product Category', 'woocommerce' ),
        'menu_name'         => _x( 'Categories', 'Admin menu name', 'woocommerce' ),
        'search_items'      => __( 'Search Product Categories', 'woocommerce' ),
        'all_items'         => __( 'All Product Categories', 'woocommerce' ),
        'parent_item'       => __( 'Parent Product Category', 'woocommerce' ),
        'parent_item_colon' => __( 'Parent Product Category:', 'woocommerce' ),
        'edit_item'         => __( 'Edit Product Category', 'woocommerce' ),
        'update_item'       => __( 'Update Product Category', 'woocommerce' ),
        'add_new_item'      => __( 'Add New Product Category', 'woocommerce' ),
        'new_item_name'     => __( 'New Product Category Name', 'woocommerce' ),
    ];

    return $args;
}

/* Customize Product Tags Labels */
add_filter( 'woocommerce_taxonomy_args_product_tag', 'custom_wc_taxonomy_args_product_tag' );
function custom_wc_taxonomy_args_product_tag( $args ) {
    $args[ 'label' ]  = __( 'Product Tags', 'woocommerce' );
    $args[ 'labels' ] = [
        'name'              => __( 'Product Tags', 'woocommerce' ),
        'singular_name'     => __( 'Product Tag', 'woocommerce' ),
        'menu_name'         => _x( 'Tags', 'Admin menu name', 'woocommerce' ),
        'search_items'      => __( 'Search Product Tags', 'woocommerce' ),
        'all_items'         => __( 'All Product Tags', 'woocommerce' ),
        'parent_item'       => __( 'Parent Product Tag', 'woocommerce' ),
        'parent_item_colon' => __( 'Parent Product Tag:', 'woocommerce' ),
        'edit_item'         => __( 'Edit Product Tag', 'woocommerce' ),
        'update_item'       => __( 'Update Product Tag', 'woocommerce' ),
        'add_new_item'      => __( 'Add New Product Tag', 'woocommerce' ),
        'new_item_name'     => __( 'New Product Tag Name', 'woocommerce' ),
    ];

    return $args;
}

// Register add to cart action
function wnc_add_cart_button() {
    add_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_add_to_cart', 10 );
}

add_action( 'after_setup_theme', 'wnc_add_cart_button' );

// Set media query for 767px
add_filter( 'woocommerce_style_smallscreen_breakpoint', static function() {
    return '767px';
});

// Adds a wrapping element around the "{product(s)} have been added to your cart" text.
add_filter( 'wc_add_to_cart_message_html', static function( $message ) {
    $message = str_replace( '</a>', '</a><div class="woocommerce-message--text">', $message ) . '</div>';
    return $message;
});

// Added url in product title with hook
remove_action( 'woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10 );
add_action( 'woocommerce_shop_loop_item_title', 'custom_shop_loop_item_title', 10 );
function custom_shop_loop_item_title() {
    echo '<a href="' . get_permalink() . '"><h2 class="woocommerce-loop-product__title">' . get_the_title() . '</h2></a>';
}

remove_action( 'woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open', 10 );

add_action('woocommerce_single_product_summary', 'display_product_features', 21);
function display_product_features() {
    $features = get_field('features');
    
    if (empty($features)) return;

    echo '<div class="product-features-wrapper">';
    echo '<ul class="features-list">';

    foreach ($features as $feature) {
        $icon_html = $feature['icon']; // Raw HTML containing <i> tag
        $description = esc_html($feature['description']);

        echo '<li class="feature-item">';
        
        // Output raw HTML (unescaped)
        if ($icon_html) {
            echo wp_kses($icon_html, array(
                'i' => array(
                    'class' => array(),
                    'aria-hidden' => array()
                )
            ));
        }
        
        if ($description) {
            echo '<span>' . $description . '</span>';
        }
        
        echo '</li>';
    }

    echo '</ul></div>';
}

/**
 * Display product SKU before price (with conditional check)
 */
add_action('woocommerce_single_product_summary', 'display_product_sku_before_price', 9);
function display_product_sku_before_price() {
    global $product;    
    $sku = $product->get_sku();
    
    if ($sku) {
        echo '<div class="product-sku"><span class="product-sku-title">SKU:</span> <span class="product-sku-value">' . esc_html($sku) . '</span></div>';
        echo '<div class="product-reviews">
            <span class="product-reviews-star"></span> 
            <span class="product-reviews-count"></span>
        </div>';
    }
}

/**
* Take the similar matching name of product and extrated with their variant from its name last two word from a sentance 
* Custom parameter restriction 's' not authorise so it take another option into query args 
* product Name : Dark Pink Acrylic Powder – LBS 
* Date : 03-12-2025
* Author : Satyendra Kumar
*/ 

function wc_query_title_like( $where, $wp_query ) {
    global $wpdb;
    if ( $title = $wp_query->get( 'title_like' ) ) {
        $title = $wpdb->esc_like( $title );
        $where .= $wpdb->prepare(" AND {$wpdb->posts}.post_title LIKE %s ", "%{$title}%");
    }
    return $where;
}
add_filter( 'posts_where', 'wc_query_title_like', 10, 2 );

/* ITQ */

add_action( 'woocommerce_before_add_to_cart_form', 'show_available_sizes_links', 10 );
function show_available_sizes_links() {
    global $product;

    if ( ! $product instanceof WC_Product || $product->is_type( 'variable' ) ) return;

    $title = $product->get_name();

    // Normalize any hyphen to en dash
    $title = str_replace( ' - ', ' – ', $title );

    $parts = explode( '–', $title );
    if ( count( $parts ) < 2 ) return;

    $base_name = trim( $parts[0] );
/*
    $args = [
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        's'              => $base_name,
        'fields'         => 'ids',
        'tax_query'      => [
            [
                'taxonomy' => 'product_visibility',
                'field'    => 'name',
                'terms'    => ['exclude-from-catalog', 'exclude-from-search'],
                'operator' => 'NOT IN',
            ],
        ],
    ];
    */
	$args = [
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'title_like'     => $base_name, // our custom parameter
		'tax_query'      => [
			[
				'taxonomy' => 'product_visibility',
				'field'    => 'name',
				'terms'    => ['exclude-from-catalog', 'exclude-from-search'],
				'operator' => 'NOT IN',
			],
		],
	];
	
    $query = new WP_Query( $args );
    if ( ! $query->have_posts() ) return;

    $size_links = [];

    foreach ( $query->posts as $product_id ) {
        $other_product = wc_get_product( $product_id );
        $other_title = str_replace( ' - ', ' – ', $other_product->get_name() );

        // Match products that start with same base name + en dash
        if ( strpos( $other_title, $base_name . ' – ' ) !== 0 ) continue;

        $size = trim( str_replace( $base_name . ' –', '', $other_title ) );

        if ( preg_match( '/^([\d\.]+)/', $size, $matches ) ) {
            $numeric_size = floatval( $matches[1] );
        } else {
            $numeric_size = PHP_INT_MAX;
        }

        $size_links[] = [
            'id'           => $product_id,
            'size'         => $size,
            'numeric_size' => $numeric_size,
            'is_current'   => $product_id === $product->get_id(),
        ];
    }

   // usort( $size_links, fn($a, $b) => $a['numeric_size'] <=> $b['numeric_size'] );
	usort($size_links, function($a, $b) {
		$x = isset($a['numeric_size']) ? floatval($a['numeric_size']) : 0;
		$y = isset($b['numeric_size']) ? floatval($b['numeric_size']) : 0;
		return $x <=> $y;
	});
	

    echo '<div class="available-sizes" style="margin-bottom: 1em;"><strong>Available Sizes:</strong> ';

    foreach ( $size_links as $item ) {
        if ( $item['is_current'] ) {
            echo '<span style="margin-right: 10px; font-weight: bold;">' . esc_html( $item['size'] ) . '</span>';
        } else {
            echo '<a href="' . esc_url( get_permalink( $item['id'] ) ) . '" style="margin-right: 10px;">' . esc_html( $item['size'] ) . '</a>';
        }
    }

    echo '</div>';

    wp_reset_postdata();
}

/**
 * Display ACF field after Add to Cart form
 */
// add_action('woocommerce_after_add_to_cart_form', 'display_bulk_pricing_table');
function display_bulk_pricing_table() {
    $product_id = get_the_ID();
    $pricing_rules = get_post_meta($product_id, '_pricing_rules', true);

    if (!empty($pricing_rules)) {
        ?>
            <div class="bulk-pricing-section">
                <h2 class="bulk-pricing">BULK PRICING DISCOUNT</h2>
                <table class="bulk-pricing-table">
                    <thead class="bulk-pricing-thead">
                        <tr>
                            <th>Quantity</th>
                            <th>Discount</th>
                        </tr>
                    </thead>
                    <tbody class="bulk-pricing-tbody">
                        <?php 
                        foreach ($pricing_rules as $set) {
                            foreach ($set['rules'] as $rule) {
                                ?>
                                <tr>
                                    <td class="bulk-quantity-range">
                                        <?php echo esc_html($rule['from']); ?>
                                        <?php if (!empty($rule['to'])) { ?>
                                            - <?php echo esc_html($rule['to']); ?>
                                        <?php }; ?>
                                    </td>
                                    <td class="bulk-discounted-price">
                                        <?php if ($rule['type'] === 'price_discount') { ?>
                                            $<?php echo esc_html($rule['amount']); ?>
                                        <?php } else { ?>
                                            $<?php echo esc_html($rule['amount']); ?>
                                        <?php } ?>
                                    </td>
                                </tr>
                                <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        <?php
    }
}

add_action('woocommerce_after_single_product', 'display_acf_content_after_product');
function display_acf_content_after_product() {
    global $product;
    $product_ingredients = get_field('ingredients', $product->get_id());
    $product_highlights = get_field('highlights', $product->get_id());
        ?>
        <div class="single-product-tabs">
            <ul class="tabs-nav">
                <li><a href="#tab-1">Spec Sheet</a></li>
                <li><a href="#tab-2">Ingredients</a></li>
                <li><a href="#tab-3">How to Use</a></li>
                <?php if(!empty($product_highlights)) { ?>
                    <li><a href="#tab-5">Highlights</a></li>
                <?php } ?>
                <li><a href="#tab-4">Reviews</a></li>
				<li><a href="#tab-6">Delivery</a></li>
            </ul>
            <div class="tabs-stage">
                <div id="tab-1">
                    <div class="content">
                        <?php if ($product_attributes = $product->get_attributes()) { ?>
                            <div class="product-attributes">
                                <ul class="attributes-list">
                                    <?php foreach ($product_attributes as $attribute) { 
                                        $name = $attribute->get_name();
                                        $label = wc_attribute_label($name);
                                        $values = array();
                                        
                                        if ($attribute->is_taxonomy()) {
                                            $terms = wc_get_product_terms($product->get_id(), $name, array('fields' => 'names'));
                                            $values = $terms;
                                        } else {
                                            $values = $attribute->get_options();
                                            $values = array_map('esc_html', $values);
                                        }
                                        
                                        if (!empty($values)) { ?>
                                            <li class="attribute-item">
                                                <span class="attribute-label"><?php echo esc_html($label); ?>:</span>
                                                <span class="attribute-value">
                                                    <?php echo apply_filters('woocommerce_attribute', 
                                                        wpautop(wptexturize(implode(', ', $values))), 
                                                        $attribute, 
                                                        $values
                                                    ); ?>
                                                </span>
                                            </li>
                                        <?php }
                                    } ?>
                                </ul>
                            </div>
                        <?php } ?>
                    </div>
                </div>
                <div id="tab-2">
                    <div class="content">
                        <div class="ingredients-grid">
                            <?php foreach ($product_ingredients as $ingredient) { ?>
                                <div class="ingredient-item">
                                    <?php if (!empty($ingredient['image'])) { ?>
                                        <div class="ingredient-image">
                                            <img src="<?php echo esc_url($ingredient['image']['url']); ?>" 
                                                alt="<?php echo esc_attr($ingredient['image']['alt']); ?>" 
                                                width="<?php echo esc_attr($ingredient['image']['width']); ?>" 
                                                height="<?php echo esc_attr($ingredient['image']['height']); ?>">
                                        </div>
                                    <?php } ?>
                                    
                                    <div class="ingredient-content">
                                        <?php if (!empty($ingredient['title'])) { ?>
                                            <?php if (!empty($ingredient['link'])) { ?>
                                                <h3><a href="<?php echo esc_url($ingredient['link']); ?>"><?php echo esc_html($ingredient['title']); ?></a></h3>
                                            <?php } else { ?>
                                                <h3><?php echo esc_html($ingredient['title']); ?></h3>
                                            <?php } ?>
                                        <?php } ?>
                                        
                                        <?php if (!empty($ingredient['description'])) { ?>
                                            <p><?php echo esc_html($ingredient['description']); ?></p>
                                        <?php } ?>
                                    </div>
                                    
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                
                <div id="tab-3">
                    <div class="content">
                        <?php if ($product_description = get_post_field('post_content', $product->get_id())) { ?>
                            <div class="product-description">
                                <?php echo apply_filters('the_content', $product_description); ?>
                            </div>
                        <?php } ?>
                    </div>
                </div>
                
                <?php
                
                // Shortcode for reviews with related product IDs
                add_shortcode( 'available_size_reviews', function( $atts ) {
                    global $product;

                    if ( ! $product instanceof WC_Product ) {
                        return '';
                    }

                    $ids = get_available_size_ids( $product );

                    if ( empty( $ids ) ) {
                        return '';
                    }

                    return do_shortcode(
                        '[cusrev_all_reviews products="' . esc_attr( implode(',', $ids) ) . '" sort="DESC" sort_by="date" show_summary_bar="false" show_media="false" per_page="3" show_replies="true" add_review="true"]'
                    );
                });

                function get_available_size_ids( $product ) {
                    $title = str_replace( ' - ', ' – ', $product->get_name() );
                    $parts = explode( '–', $title );
                    if ( count( $parts ) < 2 ) return [];

                    $base_name = trim( $parts[0] );

					/*
					// commented by Satyendra as reviews does showing to the pdp
					// 02-04-2026
					*/
					/*
					
                    $args = [
                        'post_type'      => 'product',
                        'post_status'    => 'publish',
                        'posts_per_page' => -1,
                        's'              => $base_name,
                        'fields'         => 'ids',
                        'tax_query'      => [[
                            'taxonomy' => 'product_visibility',
                            'field'    => 'name',
                            'terms'    => ['exclude-from-catalog', 'exclude-from-search'],
                            'operator' => 'NOT IN',
                        ]],
                    ];*/
					
					$args = [
                        'post_type'      => 'product',
                        'post_status'    => 'publish',
                        'posts_per_page' => -1,
                        'title_like'     => $base_name, // our custom parameter
                        'fields'         => 'ids',
                        'tax_query'      => [[
                            'taxonomy' => 'product_visibility',
                            'field'    => 'name',
                            'terms'    => ['exclude-from-catalog', 'exclude-from-search'],
                            'operator' => 'NOT IN',
                        ]],
                    ];

                    $query = new WP_Query( $args );
                    if ( ! $query->have_posts() ) return [];

                    $product_ids = [];

                    foreach ( $query->posts as $pid ) {
                        $other = wc_get_product( $pid );
                        $other_title = str_replace( ' - ', ' – ', $other->get_name() );

                        if ( strpos( $other_title, $base_name . ' – ' ) !== 0 ) continue;

                        $product_ids[] = $pid;
                    }

                    return $product_ids;
                }

                ?>
                <div id="tab-4">
                    <div class="content">
                        <?php echo do_shortcode('[available_size_reviews]'); ?>
                    </div>
                </div>

                <?php if(!empty($product_highlights)) { ?>
                    <div id="tab-5">
                        <div class="content">
                           <div class="highlights">
                              <?php echo $product_highlights; ?>
                           </div>
                        </div>
                    </div>
                <?php } ?>
				<div id="tab-6">
                    <div class="content">	
						<?php
						if ( is_active_sidebar('pdp-delivery-tab-content') ) {
							dynamic_sidebar('pdp-delivery-tab-content');
						}
						?>                        
                    </div>
                </div>
				
            </div>
            </div>
			
			<div class="accordion tab-mobile">
			  <div class="accordion-item">
				<button class="accordion-header active">Spec Sheet </button>
				<div class="accordion-content active">				  
				  <?php if ($product_attributes = $product->get_attributes()) { ?>
                            <div class="product-attributes">
                                <ul class="attributes-list">
                                    <?php foreach ($product_attributes as $attribute) { 
                                        $name = $attribute->get_name();
                                        $label = wc_attribute_label($name);
                                        $values = array();
                                        
                                        if ($attribute->is_taxonomy()) {
                                            $terms = wc_get_product_terms($product->get_id(), $name, array('fields' => 'names'));
                                            $values = $terms;
                                        } else {
                                            $values = $attribute->get_options();
                                            $values = array_map('esc_html', $values);
                                        }
                                        
                                        if (!empty($values)) { ?>
                                            <li class="attribute-item">
                                                <span class="attribute-label"><?php echo esc_html($label); ?>:</span>
                                                <span class="attribute-value">
                                                    <?php echo apply_filters('woocommerce_attribute', 
                                                        wpautop(wptexturize(implode(', ', $values))), 
                                                        $attribute, 
                                                        $values
                                                    ); ?>
                                                </span>
                                            </li>
                                        <?php }
                                    } ?>
                                </ul>
                            </div>
                        <?php } ?>
				</div>
			  </div>
			  <div class="accordion-item">
				<button class="accordion-header">Ingredients</button>
				<div class="accordion-content">
					<div class="ingredients-grid">
				  <?php foreach ($product_ingredients as $ingredient) { ?>
					<div class="ingredient-item">
						<?php if (!empty($ingredient['image'])) { ?>
							<div class="ingredient-image">
								<img src="<?php echo esc_url($ingredient['image']['url']); ?>" 
									alt="<?php echo esc_attr($ingredient['image']['alt']); ?>" 
									width="<?php echo esc_attr($ingredient['image']['width']); ?>" 
									height="<?php echo esc_attr($ingredient['image']['height']); ?>">
							</div>
						<?php } ?>						
						<div class="ingredient-content">
							<?php if (!empty($ingredient['title'])) { ?>
								<?php if (!empty($ingredient['link'])) { ?>
									<h3><a href="<?php echo esc_url($ingredient['link']); ?>"><?php echo esc_html($ingredient['title']); ?></a></h3>
								<?php } else { ?>
									<h3><?php echo esc_html($ingredient['title']); ?></h3>
								<?php } ?>
							<?php } ?>
							
							<?php if (!empty($ingredient['description'])) { ?>
								<p><?php echo esc_html($ingredient['description']); ?></p>
							<?php } ?>
						</div>						
					</div>
					<?php } ?>
					</div>
				</div>
			  </div>

			  <div class="accordion-item">
				<button class="accordion-header">How to Use</button>
				<div class="accordion-content">
					<?php if ($product_description = get_post_field('post_content', $product->get_id())) { ?>
						<div class="product-description">
							<?php echo apply_filters('the_content', $product_description); ?>
						</div>
					<?php } ?>
				</div>
			  </div>
				<?php if(!empty($product_highlights)) { ?>
				<div class="accordion-item">
					<button class="accordion-header">Highlights</button>
					<div class="accordion-content">					  					
						<?php echo $product_highlights; ?>
					</div>
				</div>
				<?php } ?>
			  <div class="accordion-item">
				<button class="accordion-header">Reviews</button>
				<div class="accordion-content">
				  <?php echo do_shortcode('[available_size_reviews]'); ?>
				</div>
			  </div>
			  <div class="accordion-item">
				<button class="accordion-header">Delivery</button>
				<div class="accordion-content">
				  <?php
					if ( is_active_sidebar('pdp-delivery-tab-content') ) {
						dynamic_sidebar('pdp-delivery-tab-content');
					}
					?>  
				</div>
			  </div>
			  
			</div>
			
			
        <?php
}

add_action('woocommerce_after_add_to_cart_form', 'display_acf_fields_after_pricing_table', 20);
function display_acf_fields_after_pricing_table() {
    $product_free_gift = get_field( 'product_free_gift', 'options' );
    
    $image_url = $product_free_gift['image']['url'] ?? '';
    $image_alt = $product_free_gift['image']['alt'] ?? '';
    $text = $product_free_gift['text'] ?? '';
    $link_url = $product_free_gift['link']['url'] ?? '#';
    $link_title = $product_free_gift['link']['title'] ?? 'Click here to learn more';
    $link_target = $product_free_gift['link']['target'] ? ' target="' . esc_attr($product_free_gift['link']['target']) . '"' : '';
        
    if ($product_free_gift && !empty($product_free_gift['text'])) { ?>
        <div class="free-gift">
            <div class="card--image">
                <img width="466" height="466" src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($image_alt); ?>" />
            </div>
            <div class="card--content">
                <p><?php echo esc_html($text); ?></p>
                <a href="<?php echo esc_url($link_url); ?>"<?php echo $link_target; ?>>
                    <?php echo esc_html($link_title); ?>
                </a>
            </div>
        </div>
    <?php
    } 
}

