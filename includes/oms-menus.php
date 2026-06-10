<?php

// Add support for WordPress 3.0's custom menus.
add_action( 'init', 'orbitmedia_register_menus' );

/**
 * Register area for custom menu.
 */
function orbitmedia_register_menus() {
    register_nav_menu( 'primary-menu', __( 'Primary Menu', 'orbitmedia' ) );
    register_nav_menu( 'primary-menu-mobile', __( 'Primary Menu - Mobile', 'orbitmedia' ) );
    register_nav_menu( 'top-right-menu', __( 'Top Right Menu', 'orbitmedia' ) );
    register_nav_menu( 'footer-menu-one', __( 'Footer Menu One', 'orbitmedia' ) );
    register_nav_menu( 'footer-menu-two', __( 'Footer Menu Two', 'orbitmedia' ) );
    register_nav_menu( 'footer-menu-three', __( 'Footer Menu Three', 'orbitmedia' ) );
    register_nav_menu( 'footer-menu-four', __( 'Footer Menu Four', 'orbitmedia' ) );
    register_nav_menu( 'copyright-menu', __( 'Copyright Menu', 'orbitmedia' ) );
    register_nav_menu( 'how-to-menu', __( 'How-To Menu', 'orbitmedia' ) );
}

/**
 * If design has no tertiary menu, set filter to return FALSE.
 *
 * @author Mark Furrow <mark@orbitmedia.com>
 */
add_filter( 'display_tertiary', function () {
    return TRUE;
} );

/**
 * Add 'How To' and other menus for use by the OMS Menu Builder plugin.
 *
 * @author Mark Furrow <mark@orbitmedia.com>
 */
add_filter( 'secondary_nav_args', function ( $args ) {

    global $wp_query;

    // Bail and return default $args if class does not exist.
    if ( ! class_exists( 'OMS_Menu' ) ) {
        return $args;
    }

    $check_args = [];
    if ( is_archive() ) {
        $check_args = [
            'target' => 'object',
            'value'  => $wp_query->get_queried_object()->name,
        ];
    }

    $menus = [
        'primary-menu',
        'top-right-menu',
        'how-to-menu',
    ];

    $locations = get_nav_menu_locations(); //get all menu locations

    foreach ( $menus as $menu ) :

        $menu_obj = wp_get_nav_menu_object( $locations[ $menu ] );//get the menu object

        if ( is_object( $menu_obj ) ) :
            $menu_id = $menu_obj->term_id;

            if ( has_nav_menu( $menu ) && OMS_Menu()->is_in_menu( $menu_id, $check_args ) ) :
                return [
                    'theme_location'  => $menu, // Location of the Menu.
                    'container_id'    => 'secondary-menu',
                    'container_class' => 'col sub-menu',
                    'echo'            => FALSE, // Return menu as variable.
                    'depth'           => 1,
                    'menu_id'         => 'sub-menu',
                ];
            endif;
        endif;

    endforeach;

    return $args;
} );

/**
 * Add 'How To' and other menus for use by the OMS Menu Builder plugin.
 *
 * @author Mark Furrow <mark@orbitmedia.com>
 */
add_filter( 'tertiary_nav_args', function ( $args ) {

    global $wp_query;

    // Bail and return default $args if class does not exist.
    if ( ! class_exists( 'OMS_Menu' ) ) {
        return $args;
    }

    $check_args = [];
    if ( is_tax() ) :
        $check_args = [
            'target' => 'object',
            'value'  => $wp_query->get_queried_object()->taxonomy,
        ];
    elseif ( is_archive() ) :
        $check_args = [
            'target' => 'object',
            'value'  => $wp_query->get_queried_object()->name,
        ];
    endif;

    $menus = [
        'primary-menu',
        'top-right-menu',
        'how-to-menu',
    ];

    $locations = get_nav_menu_locations(); //get all menu locations

    foreach ( $menus as $menu ) :

        $menu_obj = wp_get_nav_menu_object( $locations[ $menu ] ); //get the menu object

        if ( is_object( $menu_obj ) ) :
            $menu_id = $menu_obj->term_id;

            if ( has_nav_menu( $menu ) && OMS_Menu()->is_in_menu( $menu_id, $check_args ) ) :
                return [
                    'theme_location'  => $menu, // Location of the Menu.
                    'container_id'    => 'left',
                    'container_class' => 'd-none d-lg-block col-md-2 left-menu',
                    'sub_sub_menu'    => TRUE, // Activate custom sub_menu function.
                    'echo'            => FALSE, // Return menu as variable.
                ];
            endif;
        endif;

    endforeach;

    return $args;
} );

/* ------------------------------------------------------------------------- *\
 * Menu Utility Functions
 * ------------------------------------------------------------------------- */

/**
 * Get secondary menu from OMS Menu Builder.
 *
 * @return null
 */
function get_secondary_menu() {
    if ( has_secondary_menu() ) :
        return OMS_Menu()->secondary_active;
    endif;
}

/**
 * Echo secondary menu from OMS Menu Builder.
 *
 * @return null
 */
function the_secondary_menu() {
    echo get_secondary_menu();
}

/**
 * Determine if secondary menu should display.
 *
 * @return bool
 */
function has_secondary_menu() {
    return ( class_exists( 'OMS_Menu' ) && OMS_Menu()->secondary_active );
}

/**
 * Get tertiary menu from OMS Menu Builder.
 *
 * @return null
 */
function get_tertiary_menu() {
    if ( has_tertiary_menu() ) :
        return OMS_Menu()->tertiary_active;
    endif;
}

/**
 * Echo tertiary menu from OMS Menu Builder.
 *
 * @return null
 */
function the_tertiary_menu() {
    echo get_tertiary_menu();
}

/**
 * Determine if tertiary menu should display.
 *
 * @return bool
 */
function has_tertiary_menu() {
    return ( class_exists( 'OMS_Menu' ) && OMS_Menu()->tertiary_active );
}

/**
 * Return appropriate layout class, based on availability of sidenav and sidebar.
 *
 * @param string $sidenav
 * @param string $sidebar
 *
 * @return string
 */
function get_layout_class( $sidenav = '', $sidebar = '' ) {

    // If $sidebar equals an empty string, check whether sidebar has been assigned.
    $sidebar_id = ( ! empty( $sidebar ) ) ? esc_attr( $sidebar ) : 'sidebar-1';
    if ( $sidebar === '' ) :
        $display_sidebar = is_active_sidebar( $sidebar_id );
    elseif ( $sidebar ) :
        $display_sidebar = TRUE;
    else :
        $display_sidebar = FALSE;
    endif;

    /* Set active menu variable for testing layout conditions.
     *
     * If both secondary and tertiary menus are initialized for use,
     * reference tertiary menu, otherwise default to secondary menu
     */
    if ( $sidenav === FALSE ) :
        $active_left_menu = FALSE;
    elseif ( class_exists( 'OMS_Menu' ) && OMS_Menu()->has_secondary_and_tertiary() ) :
        $active_left_menu = TRUE;
    elseif ( class_exists( 'OMS_Menu' ) && ( OMS_Menu()->has_secondary() && ! OMS_Menu()->show_tertiary() ) ) :
        $active_left_menu = TRUE;
    elseif ( class_exists( 'OMS_Menu' ) && ( OMS_Menu()->has_tertiary() && OMS_Menu()->show_tertiary() ) ) :
        $active_left_menu = TRUE;
    else :
        $active_left_menu = FALSE;
    endif;

    // Determine the appropriate layout class to return.
    if ( ! $display_sidebar && ! $active_left_menu ) :
        return 'layout';
    elseif ( ! $display_sidebar && $active_left_menu ) :
        return 'layout--left';
    elseif ( $display_sidebar && ! $active_left_menu ) :
        return 'layout--right';
    else :
        return 'layout--left-right';
    endif;

}

/*
 * This filter fixes an issue where the blog page is highlighted as a menu item
 * for archives/singles of other post types.
 */
add_action('nav_menu_css_class', 'add_current_nav_class', 10, 2 );
/**
 * Function to filter the nav menu classes.
 *
 * @param $classes array The array of menu item classes
 * @param $item object The menu item object.
 *
 * @return array
 */
function add_current_nav_class($classes, $item) {

    // Getting the current post details
    global $post;
    // Make sure we're not on a single blog post before running the code...
    if ( ! is_singular( 'post' ) && is_object( $post ) ) {
        // Getting the post type of the current post
        $current_post_type = get_post_type_object(get_post_type($post->ID));
        $current_post_type_slug = '';

        if ( is_array( $current_post_type->rewrite ) && array_key_exists( 'slug', $current_post_type->rewrite ) ) :
            $current_post_type_slug = $current_post_type->rewrite['slug'];
        endif;
        // Getting the URL of the menu item
        $menu_slug = strtolower(trim($item->url));
        // If the menu item URL contains the current post types slug add the current-menu-item class
        if ( $current_post_type_slug !== '' && strpos($menu_slug,$current_post_type_slug) !== false) {
            $classes[] = 'current-menu-parent';
        }
        // as we are not on a single blog post, stop blog menu from highlighting
        else {
            $classes = array_diff( $classes, array( 'current_page_parent' ) );
        }
    }
    // Return the corrected set of classes to be added to the menu item
    return $classes;
}

/**
 * Max MegaMenu nav menu item filter. This attempts to do the same as the
 * add_current_nav_class() function / nav_menu_css_class filter.
 */
add_filter( 'megamenu_nav_menu_css_class', static function ( $classes ) {
    // The original classes return array
    $return = [];

    // First we remove all the `mega-` prefixes and put them into the return array.
    foreach ( $classes as $class ) {
        $return[] = str_replace( 'mega-', '', $class );
    }

    // Now, we return all the original classes that include the mega- prefix
    foreach ( $classes as $class ) {
        $return[] = $class;
    }

    // If this is a post type archive for team_bio or location OR is a singular team bio or location
    if ( ! is_post_type_archive( ['team_bio', 'location'] ) || is_singular( ['team_bio', 'location'] ) ) {
        // adds current_page_parent/mega- if it's the post type archive or singular
        $return = array_diff( $return, ['current_page_parent', 'mega-current_page_parent'] );
    }

    if ( is_singular( ['team_bio', 'location'] ) ) {
        // If the li item class has the class, add all the other classes to show it's a child page.
        if ( array_intersect( $return, ['mega-menu-item-object-team_bio'] ) ) {
            $return[] = 'current_page_parent mega-current_page_parent current-page-item current-menu-item mega-current-menu-item mega-current-page-item';
        }
    }

    return $return;
}, 99 );
