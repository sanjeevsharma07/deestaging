<?php
/**
 * Class extension for Walker_Nav_Menu.
 * Class Name: WP_Bootstrap_Navwalker
 * GitHub URI: https://github.com/twittem/wp-bootstrap-navwalker
 * Description: A custom WordPress nav walker class to implement the Bootstrap
 * 3 navigation style in a custom theme using the WordPress built in menu
 * manager. Version: 2.0.4 Author: Edward McIntyre - @twittem
 *
 * @author  Andi Ruggles <andi@orbitmedia.com> and Chris LaFrombois
 *          <chrisl@orbitmedia.com> License: GPL-2.0+ License URI:
 *          http://www.gnu.org/licenses/gpl-2.0.txt
 * @package Wordpress
 */

/**
 * Class WP_Bootstrap_Navwalker.
 */
class WP_Bootstrap_Navwalker extends Walker_Nav_Menu {

	/**
	 * Function to start the level of navigation.
	 *
	 * @see   Walker::start_lvl()
	 * @since 3.0.0
	 *
	 * @param string $output Passed by reference. Used to append additional
	 *                       content.
	 * @param int $depth     Depth of page. Used for padding.
	 * @param array $args    (optional) Arguments to pass to the navigation
	 *                       links.
	 */
	public function start_lvl( &$output, $depth = 0, $args = [] ) {
		$indent = str_repeat( "\t", $depth );
		$output .= "\n$indent<ul role=\"menu\" class=\"dropdown-menu\">\n";
	}

	/**
	 * Outputs each li menu element.
	 *
	 * @see   Walker::start_el().
	 * @since 3.0.0
	 *
	 * @param string $output Passed by reference. Used to append additional
	 *                       content.
	 * @param object $item   Menu item data object.
	 * @param int $depth     Depth of menu item. Used for padding and
	 *                       relationship.
	 * @param array $args    The wp_nav_menu arguments. Passes as an object.
	 * @param int $id        ID of the top level element.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = [], $id = 0 ) {
		$indent = ( $depth ) ? str_repeat( "\t", $depth ) : '';

		$classes   = empty( $item->classes ) ? [] : (array) $item->classes;
		$classes[] = 'menu-item-' . $item->ID;
		$classes[] = 'nav-item';

		$class_names = join( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item, $args ) );

		if ( $args->has_children ) {
			$class_names .= ' dropdown';
		}

		if ( in_array( 'current-menu-item', $classes, TRUE ) ) {
			$class_names .= ' active';
		}

		// Builds the string that outputs the classes on the <li>.
		$class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';

		// Builds the string that outputs the id on the <li>.
		// https://developer.wordpress.org/reference/hooks/nav_menu_item_id/ .
		$id = apply_filters( 'nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args, $depth );
		$id = $id ? ' id="' . esc_attr( $id ) . '"' : '';

		// The string that joins the indentation.
		$output .= $indent . '<li' . $id . $class_names . '>';

		// Builds the <a> tag attributes array based on each item object properties.
		$atts = [];
		$atts['title']  = ! empty( $item->title ) ? $item->title : '';
		$atts['target'] = ! empty( $item->target ) ? $item->target : '';
		$atts['rel']    = ! empty( $item->xfn ) ? $item->xfn : '';
		$atts['href']   = ! empty( $item->url ) ? $item->url : '';
		$atts['class']  = 'nav-link';

		// Filters the nav menu link attributes.
		// https://developer.wordpress.org/reference/hooks/nav_menu_link_attributes/ .
		$atts       = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args );

		$attributes = '';
		foreach ( $atts as $attr => $value ) :
			if ( ! empty( $value ) ) :
				$value      = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
				$attributes .= ' ' . $attr . '="' . $value . '"';
			endif;
		endforeach;

		// Content before the <a> element.
		$item_output = $args->before;

		/*
		 * FONT AWESOME ICONS.
		 * You can add a font awesome icon to your menu item. Simply put in the font awesome fa-icon text in the title
		 * attribute box for the menu and it will output!
		 */
		if ( ! empty( $item->attr_title ) ) :
			$item_output .= '<a' . $attributes . '><span class="fa ' . esc_attr( $item->attr_title ) . '"></span>&nbsp;';
		else :
			$item_output .= '<a' . $attributes . '>';
		endif;

		// The whole li/a element build.
		// String that contains the content before the title, the title of the link and the content after the text.
		$item_output .= $args->link_before . apply_filters( 'the_title', $item->title, $item->ID ) . $args->link_after;
		// Change the markup for the mobile menu toggle.
		$item_toggle_output = apply_filters( 'oms_menu_toggle_output', '<i class="far fa-angle-down open-section" data-toggle="dropdown"></i><i class="far fa-angle-up close-section" data-toggle="dropdown"></i>' );
		// If the menu item has children, close the anchor and add the caret, else just add the end the anchor.
		$item_output .= ( $args->has_children ) ? '</a>' . $item_toggle_output : '</a>';
		// Content after the closing <a>.
		$item_output .= $args->after;

		// The final build for each element.
		// https://developer.wordpress.org/reference/hooks/walker_nav_menu_start_el/ .
		$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );

	}

	/**
	 * Traverse elements to create list from elements.
	 * Display one element if the element does not have any children otherwise,
	 * display the element and its children. Will only traverse up to the max
	 * depth and no ignore elements under that depth.
	 * This method should not be called directly, use the walk() method
	 * instead.
	 *
	 * @see   Walker::start_el()
	 * @since 2.5.0
	 *
	 * @param object $element          Data object.
	 * @param array $children_elements List of elements to continue traversing.
	 * @param int $max_depth           Max depth to traverse.
	 * @param int $depth               Depth of current element.
	 * @param array $args              An array of passable arguments.
	 * @param string $output           Passed by reference. Used to append
	 *                                 additional content.
	 *
	 * @return null Null on failure with no changes to parameters.
	 */
	public function display_element( $element, &$children_elements, $max_depth, $depth, $args, &$output ) {

		if ( ! $element ) :
			return NULL;
		endif;

		$id_field = $this->db_fields['id'];

		// Display this element.
		if ( is_object( $args[0] ) ) :
			$args[0]->has_children = ! empty( $children_elements[ $element->$id_field ] );
		endif;

		parent::display_element( $element, $children_elements, $max_depth, $depth, $args, $output );
	}

	/**
	 * Menu Fallback
	 * =============
	 * If this function is assigned to the wp_nav_menu's fallback_cb variable
	 * and a menu has not been assigned to the theme location in the WordPress
	 * menu manager the function with display nothing to a non-logged in user,
	 * and will add a link to the WordPress menu manager if logged in as an
	 * admin.
	 *
	 * @param array $args passed from the wp_nav_menu function.
	 */
	public static function fallback( $args ) {
		if ( current_user_can( 'manage_options' ) ) :

			extract( $args );

			$fb_output = NULL;

			if ( $container ) :
				$fb_output = '<' . $container;

				if ( $container_id ) :
					$fb_output .= ' id="' . $container_id . '"';
				endif;

				if ( $container_class ) :
					$fb_output .= ' class="' . $container_class . '"';
				endif;

				$fb_output .= '>';
			endif;

			$fb_output .= '<ul';

			if ( $menu_id ) :
				$fb_output .= ' id="' . $menu_id . '"';
			endif;

			if ( $menu_class ) :
				$fb_output .= ' class="' . $menu_class . '"';
			endif;

			$fb_output .= '>';
			$fb_output .= '<li><a href="' . admin_url( 'nav-menus.php' ) . '">Add a menu</a></li>';
			$fb_output .= '</ul>';

			if ( $container ) :
				$fb_output .= '</' . $container . '>';
			endif;

			echo $fb_output;
		endif;
	}
}
