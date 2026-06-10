<?php

// Enable post thumbnails.
add_theme_support( 'post-thumbnails' );
set_post_thumbnail_size( 600, 390, [ 'top', 'center' ] );

// Automagical Image Sizes for Responsive. These are used for WP Responsive Images.
add_image_size( 'mobile-phone-small', 600, 9999 ); // Bootstrap 4 breaks at 544, but we'll use 600 since that's what we default to.
add_image_size( 'tablet', 768, 9999 );
add_image_size( 'sm-desktop', 992, 9999 );
add_image_size( 'lg-desktop', 1200, 9999 );

// Feature specific image size definitions.
add_image_size( 'home-header-image', 1800, 1200, TRUE ); // Image size for home page hero
add_image_size( 'header-image', 1800, 575, TRUE ); // Image size for header output.
add_image_size( 'slideshow-image', 1800, 575, [ 'top', 'center' ] ); // Image size for OMS Slideshow - set to crop.
add_image_size( 'page-blocks', 730, 9999 ); // Image size for PageBlocks: 730 is the biggest they get on desktop.
add_image_size( 'card-page-blocks', 900, 600, TRUE ); // Image for card columns.
add_image_size( 'blog-landing', 600, 400, TRUE );
add_image_size( 'large-page-block', 1200, 800, TRUE ); // Image size for full width iamges.
add_image_size( 'sidebar', 750, 9999 ); // Image size for Sidebar.
add_image_size( 'menu-image', 210, 150, ['center', 'center'] ); //Image size for navigation

// Woocommerce
add_image_size( 'product-gallery', 600, 9999 ); // Gallery images large
add_image_size( 'woo-thumbs-4col', 278, 278 ); // Image size for Sidebar.


add_filter( 'wp_get_attachment_image_attributes', static function( $attr, $attachment, $size ) {
    if ( $size === 'card-page-blocks' ) {
        $attr['sizes'] = '(max-width: 767px) 100vw, 33vw';
    }
    if ( $size === 'blog-landing' ) {
        $attr['sizes'] = '(max-width: 767px) 100vw, 33vw';
    }
    if ( $size === 'product-gallery' ) {
        $attr['sizes'] = '(max-width: 767px) 100vw, 600px';
    }
    if ( $size === 'woocommerce_thumbnail' ) {
        $attr['sizes'] = '(max-width: 575px) 100vw, (max-width: 991px) 50vw, 33vw';
    }
    return $attr;

}, 25, 3 );
