<?php
/**
 * The template for displaying product category thumbnails within loops
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-product_cat.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 2.6.1
 *
 *
 * @OMS CHANGES
 *      Deleted do_action('woocommerce_shop_loop_subcategory_title')
 *
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<li <?php wc_product_cat_class( '', $category ); ?>>
    <?php
    /**
     * woocommerce_before_subcategory hook.
     *
     * @hooked woocommerce_template_loop_category_link_open - 10
     * @hooked oms_woocommerce_template_loop_category_link_open_inner - 20
     */
    do_action( 'woocommerce_before_subcategory', $category );

    /**
     * woocommerce_before_subcategory_title hook.
     *
     * @hooked woocommerce_subcategory_thumbnail - 10
     */
    ?>

    <div class="category-image-wrap">
        <div class="overlay">
            <button class="view-category button"><?php _e( 'View Products' ); ?></button>
        </div><!-- /overlay -->
        <?php do_action( 'woocommerce_before_subcategory_title', $category ); ?>
    </div><!-- /category-image-wrap -->

    <?php
    /**
     * woocommerce_shop_loop_subcategory_title hook.
     *
     * @hooked woocommerce_template_loop_category_title - 10
     */
    // do_action( 'woocommerce_shop_loop_subcategory_title', $category );
    ?>
    <!-- category meta data -->
    <div class="category-content">
        <h3 class="category-content--title"><?php echo $category->name; ?></h3>
        <div class="category-content--excerpt"><p><?php echo get_field( 'product_term_excerpt', 'product_cat_' . $category->term_id ); ?></p></div>
    </div><!-- /category-content -->

    <?php

    /**
     * woocommerce_after_subcategory_title hook.
     */
    do_action( 'woocommerce_after_subcategory_title', $category );

    /**
     * woocommerce_after_subcategory hook.
     *
     * @hooked oms_woocommerce_template_loop_category_link_close_inner - 8
     * @hooked woocommerce_template_loop_category_link_close - 10
     */
    do_action( 'woocommerce_after_subcategory', $category );
    ?>
</li>
