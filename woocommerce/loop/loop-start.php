<?php
/**
 * Product Loop Start
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/loop/loop-start.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://docs.woocommerce.com/document/template-structure/
 * @package     WooCommerce/Templates
 * @version     3.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Check if this taxonomy term has children, e.g. hands, body, feet, etc.
$tax_children = get_term_children( get_queried_object_id(), 'product_cat' );
$parent_cat = ( ! empty( $tax_children ) ) ? ' parent_cat' : '';
?>
<ul class="products product-loop loop-start-template<?php echo $parent_cat; ?>">
