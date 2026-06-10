<?php

// OMS Nav Walker.
require_once 'includes/wp-bootstrap-navwalker.php';

// Menu Functions.
require_once 'includes/oms-menus.php';

// Post Meta / Author Info / Sharing.
require_once 'includes/oms-post-meta.php';

// Load More.
require_once 'includes/oms-pagination.php';

// Image sizes.
require_once 'includes/oms-image-sizes.php';

// Menu Walker
require_once 'class/OMS_Mega_Menu_Walker.php';

/**
 * Loads our custom classes.
 *
 * @see     http://wordpress.stackexchange.com/questions/70744/declaring-an-instance-of-class-included-in-parent-theme-from-child-theme-functio
 * @author  Orbit Media <wordpress@orbitmedia.com>
 * @author  Jimmy K. <jimmy@orbitmedia.com>
 * @package Orbitmedia
 */
$walker = NULL;

function orbitmedia_load_classes() {

    global $walker;

    $classes = [
        'Walker_Comment_Ext.php',
    ];

    foreach ( $classes as $class ) {
        locate_template( 'class/' . $class, TRUE, TRUE );
    }

    // Only instantiate these classes if not in WP admin.
    if ( ! is_admin() ) :
        $walker = new Walker_Comment_Ext();
    endif;
}

// First action hook available to themes.
add_action( 'after_setup_theme', 'orbitmedia_load_classes', 10 );

// Updates the Walker for the Mega Menu.
add_filter( 'megamenu_nav_menu_args', static function( $defaults ) {

    $defaults[ 'walker' ] = new OMS_Mega_Menu_Walker();
    return $defaults;
} );

// Declare Title Tag Support.
add_theme_support( 'title-tag' );

// Declare Logo Support.
add_theme_support( 'custom-logo' );

// Declare support for Feeds.
add_theme_support( 'automatic-feed-links' );

// Tells WordPress to load the editor style css to WYSIWYGs.
add_editor_style();

// Remove Donation Nag.
add_filter( 'remove_hube2_nag', '__return_true' );

// Declare default Content Width, because it makes WP happy.
if ( ! isset( $content_width ) ) :
    $content_width = 800;
endif;

// Adds in the ACF Options Page.
if ( function_exists( 'acf_add_options_page' ) ) {
    acf_add_options_page();
}

// Add Custom Background support. But it's hidden, so JK!
add_theme_support( 'custom-background' );

// Add Custom Header headers. (But not really).
add_theme_support( 'custom-header' );

/**
 * Removes items from the WP backend.
 */
function remove_menus() {
    remove_menu_page( 'link-manager.php' ); // Links.
}

add_action( 'admin_menu', 'remove_menus' );

/**
 * Tells WordPress to load the editor style css to WYSIWYGs.
 */
// function orbitmedia_add_editor_styles() {
//     add_editor_style( 'css/editor-style.css' );
//  add_editor_style( 'resources/css/default.css' );
// }

// add_action( 'admin_init', 'orbitmedia_add_editor_styles' );

/**
 * Part of the above code.
 *
 * @param array $buttons Adds our buttons to the Formats dropdown.
 *
 * @return mixed
 */
function orbitmedia_mce_buttons_2( $buttons ) {
    array_unshift( $buttons, 'styleselect' );

    return $buttons;
}

add_filter( 'mce_buttons_2', 'orbitmedia_mce_buttons_2' );

/**
 * Callback function to filter the MCE settings.
 *
 * @param array $init_array Style Formats.
 *
 * @return mixed
 */
function orbitmedia_mce_before_init_insert_formats( $init_array ) {

    $style_formats = [
        // Each array child is a format with it's own settings.
        [
            'title' => 'Button',
            'selector' => 'a',
            'classes' => 'btn-primary',
        ],
        [
            'title' => 'Button Secondary',
            'selector' => 'a',
            'classes' => 'btn-secondary',
        ],
        [
            'title' => 'Intro Text',
            'selector' => 'p',
            'classes' => 'intro-text',
        ],
        [
            'title' => 'Pre Title',
            'selector' => 'p',
            'classes' => 'pre-title',
        ],
        [
            'title' => 'Check Mark List',
            'selector' => 'ul,ol',
            'classes' => 'checklist',
        ],
    ];
    // Insert the array, JSON ENCODED, into 'style_formats'.
    $init_array[ 'style_formats' ] = wp_json_encode( $style_formats );

    return $init_array;

}

// Attach callback to 'tiny_mce_before_init'.
add_filter( 'tiny_mce_before_init', 'orbitmedia_mce_before_init_insert_formats' );

/**
 * Changes the redirection role's permission level.
 *
 * @return string
 */
function orbit_redirection_role() {
    return 'edit_posts';
}

// Redirection filter for Client Admin access.
add_filter( 'redirection_role', 'orbit_redirection_role' );

// Add WooSidebars support to Team Bios.
add_post_type_support( 'team_bio', 'woosidebars' );

/**
 * Initializes Orbitmedia's Widgets.
 */
function orbitmedia_slug_widgets_init() {
    if ( function_exists( 'register_sidebar' ) ) :

        register_sidebar( [
            'id' => 'sidebar-1',
            'name' => __( 'Default Sidebar' ),
            'description' => __( 'This is a global sidebar that would appear on all standard pages unless replaced. Don\'t put anything on here!', 'orbit' ),
            'before_widget' => '<!-- widget --><div id="%1$s" class="widget %2$s">',
            'after_widget' => '</div><!-- /widget -->',
            'before_title' => '<h3 class="title">',
            'after_title' => '</h3>',
        ] );

    endif;
}

// Some simple code for our widget-enabled sidebar.
add_action( 'widgets_init', 'orbitmedia_slug_widgets_init' );

/**
 * Outputs the header images.
 *
 * @return bool|string
 * @author Andi Ruggles <andi@orbitmedia.com>
 * @author Mark Furrow <mark@orbitmedia.com>
 */
function orbitmedia_header_image() {

    // Gets the current page/post ID outside the loop.
    if ( ! is_search() ) :
        if ( ! is_front_page() && is_home() ) :
            $record_id = get_option( 'page_for_posts' );
        else :
            $record_id = get_queried_object_id();

        endif;

        // Filter to allow further logic around $record_id.
        $record_id = apply_filters( 'orbitmedia_header_image_record_id', $record_id );
    endif;

    $image = get_field( 'header_image', $record_id );
    $pre_title = get_field( 'header_pre_title', $record_id );
    $title = get_field( 'header_title', $record_id );
    if ( is_tax( 'product_cat' ) && empty( $title ) ) {
        $term = get_queried_object();
        if ( $term && ! is_wp_error( $term ) ) {
            $title = $term->name;
        }
    }
    $content = get_field( 'header_content', $record_id );
    $buttons = get_field( 'header_buttons', $record_id );
    $vimeo = get_field( 'vimeo_video_id', $record_id );

    // Get and build page_nav_links HTML
    $page_nav_links = get_field('page_nav_links', $record_id);
    $nav_links_html = '';
 
    if (!empty($page_nav_links['show_links']) && $page_nav_links['show_links'] === true) {
        $nav_links_html .= '<div id="page-nav-links" class="page-nav-links"><ul class="page-nav-links-list">';
        foreach ($page_nav_links['links_list'] as $item) {
            if (!empty($item['link'])) {
                $link = $item['link'];
                $link_title = htmlspecialchars($link['title']);
                $url = htmlspecialchars($link['url']);
                $target = !empty($link['target']) ? ' target="' . htmlspecialchars($link['target']) . '"' : '';
                $nav_links_html .= "<li><a class='page-nav-url' href=\"$url\"$target>$link_title</a></li>";
            }
        }
        $nav_links_html .= '</ul></div><!-- /page-nav-links -->';
    }

    if ( isset( $record_id ) && ( ! empty( $image ) || isset( $vimeo ) ) ) {

        $pre_title = ( $pre_title ) ? '<div class="pre-title"><p class="pre-title"> ' . $pre_title . '</p></div><!-- /pre-title -->' : '';
        $title = ( $title ) ? '<div class="title"><h1>' . $title . '</h1></div><!-- /title -->' : '';
        $content = ( $content ) ? '<div class="content"><p class="intro-text">' . $content . '</p></div><!-- /content -->' : '';

        $button_container = '<div class="buttons">';

        /*if ( ! empty( $buttons ) ) :
            foreach ( $buttons as $button ) {
                $button_container .= '<a href="' . $button[ 'button_link' ] . '" class="' . $button[ 'button_type' ] . '">' . $button[ 'button_text' ] . '</a>';
            }
        endif;*/
		
		if ( ! empty( $buttons ) ) :
            foreach ( $buttons as $button ) {
				// Added custom_url field for subcategory page banner section to link the category url on button 
				// custom class to modify button position to center of the banner
				$button_target = !empty($button[ 'button_link' ]) ? $button[ 'button_link' ] : htmlspecialchars($button[ 'custom_url' ]);
				$button_itq_custom_class = !empty($button[ 'button_link' ]) ? '' : 'button_itq_custom_class';
                $button_container .= '<a href="' . $button_target . '" class="' . $button[ 'button_type' ].' '.$button_itq_custom_class. '">' . $button[ 'button_text' ] . '</a>';
            }
        endif;

        $button_container .= '</div><!-- /buttons -->';

        $bgImage = ! empty( $image ) ? 'background-image:url(' . wp_get_attachment_url( $image[ 'id' ] ) . ')' : '';

        $bgVideo = '';
        if ( $vimeo ) {
            $bgVideo = '
                <div class="videoBanner"><iframe src="https://player.vimeo.com/video/' . $vimeo . '?background=1&muted=1&autoplay=1&dnt=1&controls=0&loop=1&title=0&loop=1&title=0" width="640" height="360" frameborder="0" allow="autoplay; encrypted-media;"></iframe></div>
            ';
        }

        $header_image = '
        <div class="header-image" style="' . $bgImage . '">
            ' . $bgVideo . '
            <div class="header-image--content">
                <div class="row">
                    <div class="col-12 col-md-9 col-xl-7 content-wrap">
                        ' . $pre_title . '
                        ' . $title . '
                        ' . $content . '
                        ' . $button_container . '
                    </div><!-- /content-wrap -->
                </div><!-- /row -->
            </div><!-- /header-image--content -->
        </div><!-- header-image -->
        ' . $nav_links_html;

        // Filter allows for alternative header output.
        $header_image = apply_filters( 'orbitmedia_post_header_image', $header_image, $image );

        return $header_image;
    }

    return FALSE;
}

add_filter( 'orbitmedia_header_image_record_id', static function( $record_id ) {
    if ( is_product_taxonomy() ) {
        return 'product_cat_' . $record_id;
    }

    return $record_id;
} );

/**
 * Display the post content. Optionally allows post ID to be passed
 *
 * @param int $post_id ID of the post.
 *
 * @return string
 */
function get_content_by_id( $post_id = 0 ) {
    return apply_filters( 'the_content', get_post_field( 'post_content', $post_id ) );
}

/**
 * Outputs the Current Page Title
 *
 * @param string $id ID of the page to get the title for.
 *
 * @return string
 * @author Andi Ruggles <andi@orbitmedia.com>
 */
function page_title( $id = '' ) {

    if ( ! $id && ( class_exists( 'WooCommerce' ) && ! is_shop() ) ) :
        $record_id = get_queried_object_id(); // Gets the current page/post ID outside the loop.
    elseif ( class_exists( 'WooCommerce' ) && is_shop() ) :
        $record_id = get_option( 'woocommerce_shop_page_id' );
    else :
        $record_id = $id;
    endif;

    // Add additional conditions for finding $record_id.
    $record_id = apply_filters( 'orbitmedia_page_title_record_id', $record_id );

    $header = '<h1>' . get_the_title( $record_id ) . '</h1>';

    if ( is_search() ) :
        $header = 'Search Results'; // Search Results.
    elseif ( is_tax() ) :
        $header = '<h1>' . single_term_title( '', FALSE ) . '</h1>'; // Is this a taxonomy (a custom category) page?
    elseif ( is_archive() && ! is_date() && ! is_shop() ) :
        $header = '<h1>' . single_cat_title( '', FALSE ) . '</h1>'; // Blog Category Page.
    elseif ( is_archive() && is_date() && ! is_shop() ) :
        $header = '<h1>' . trim( single_month_title( ' ', FALSE ) ) . '</h1>'; // Blog Date Archive Page.
    else :

        $title = get_field( 'title', $record_id );

        if ( ! empty( $title ) ) :
            $header = '<h1>' . $title . '</h1>'; // If there's a title for pages, use that.
        endif;
    endif;

    // Final chance to manipulate the page_title output.
    $header = apply_filters( 'orbitmedia_page_title', $header );

    return $header;
}

add_action( 'orbitmedia_before_content', 'page_title', 10 );

function orbitmedia_dequeue_script() {
    wp_deregister_script( 'solarBox' );
    wp_dequeue_script( 'solarBox' );
    wp_deregister_script( 'oms_locations_styles' );
}

add_action( 'wp_print_scripts', 'orbitmedia_dequeue_script', 100 );

/**
 * Enqueue the Forms & Reports JS scripts
 *
 * @author Andi Ruggles <andi@orbitmedia.com>
 */
function orbitmedia_enqueue_scripts() {

    if ( ! is_admin() ) :

        // Nova Loader - To Lazy Load all images.
        wp_enqueue_script(
            'nova', get_stylesheet_directory_uri() . '/resources/js/min/jquery.nova.js',
            [ 'jquery' ],
            filemtime( get_stylesheet_directory() . '/resources/js/min/jquery.nova.js' ),
            TRUE
        );

        // Popper (required by Boostrap).
        wp_enqueue_script(
            'popper',
            '//cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js',
            [],
            FALSE,
            TRUE
        );

        // Bootstrap.
        wp_enqueue_script(
            'bootstrap',
            '//stackpath.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js',
            [ 'jquery', 'popper' ],
            FALSE,
            TRUE
        );

        // Simple Bootstrap Swipe plugin
//      wp_enqueue_script( 'bootstrap-swipe', get_stylesheet_directory_uri() . '/js/min/jquery.bcSwipe.min.js', [ 'jquery', 'bootstrap' ], '1', TRUE );

        // Floating Labels.
        wp_enqueue_script(
            'floating-labels',
            get_stylesheet_directory_uri() . '/resources/js/floating-labels.js',
            [ 'jquery' ],
            filemtime( get_stylesheet_directory() . '/resources/js/floating-labels.js' ),
            TRUE
        );

        // SolarBox.
        wp_enqueue_script(
            'solarBox-theme',
            get_stylesheet_directory_uri() . '/resources/js/min/jquery.solarBox.js',
            [ 'jquery' ],
            filemtime( get_stylesheet_directory() . '/resources/js/min/jquery.solarBox.js' ),
            TRUE
        );

        // Bootstrap Carousel Swipe.
        wp_enqueue_script(
            '',
            get_stylesheet_directory_uri() . '/resources/js/min/carousel-swipe.js',
            [ 'bootstrap' ],
            filemtime( get_stylesheet_directory() . '/resources/js/min/carousel-swipe.js' ),
            TRUE
        );

        wp_enqueue_script( 'selectWoo' );
        wp_enqueue_style( 'select2' );

        // Custom JS.
        wp_enqueue_script(
            'orbitJS',
            get_stylesheet_directory_uri() . '/resources/js/min/custom.js',
            [
                'jquery',
                'nova',
                'bootstrap',
                'solarBox-theme',
                'floating-labels',
                'selectWoo',
                'megamenu',
            ],
            filemtime( get_stylesheet_directory() . '/resources/js/min/custom.js' ),
            TRUE
        );

        // Bootstrap Fallbacks.
        // @todo Do we still need these???
//      wp_enqueue_script( 'html5shiv', '//oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js' );
        wp_script_add_data( 'html5shiv', 'conditional', 'lt IE 9' );

        wp_enqueue_script( 'respond', '//oss.maxcdn.com/respond/1.4.2/respond.min.js' );
        wp_script_add_data( 'respond', 'conditional', 'lt IE 9' );

        // Typekit
        wp_enqueue_style( 'typekit', '//use.typekit.net/sye0ezn.css' );
        // FA 5.
        wp_enqueue_style( 'font-awesome', '//use.fontawesome.com/releases/v5.1.0/css/all.css' );

        // Orbit CSS.
        wp_enqueue_style( 'style', get_stylesheet_directory_uri() . '/style.css' );
        wp_enqueue_style( 'layout', get_stylesheet_directory_uri() . '/resources/css/layout.css', [], filemtime( get_stylesheet_directory() . '/resources/css/layout.css' ), 'all' );
        wp_enqueue_style( 'default', get_stylesheet_directory_uri() . '/resources/css/default.css', [], filemtime( get_stylesheet_directory() . '/resources/css/default.css' ), 'all' );
        wp_enqueue_style( 'select2-bootstrap4', get_stylesheet_directory_uri() . '/resources/css/select2-bootstrap4.css', [], filemtime( get_stylesheet_directory() . '/resources/css/select2-bootstrap4.css' ), 'all' );
        wp_enqueue_style( 'support', get_stylesheet_directory_uri() . '/resources/css/support.css', [], filemtime( get_stylesheet_directory() . '/resources/css/support.css' ), 'all' );

    endif;
}

add_action( 'wp_enqueue_scripts', 'orbitmedia_enqueue_scripts' );

/**
 * Ensure Typekit is loading before outputting the script.
 *
 * @author Andi Ruggles <andi@orbitmedia.com>
 */
function oms_prefix_typekit_inline() {
    if ( wp_script_is( 'typekit', 'enqueued' ) ) :

        echo '<script type="text/javascript">try{Typekit.load();}catch(e){}</script>';
    endif;
}

add_action( 'wp_head', 'oms_prefix_typekit_inline' );

/**
 * WordPress scripts that we want to load with async.
 *
 * @param string $tag Tag to return.
 * @param string $handle Handle of WP scripts.
 *
 * @return mixed
 */
function add_async_attribute( $tag, $handle ) {
    $scripts_to_async = [ 'addThis' ];
    foreach ( $scripts_to_async as $async_script ) {
        if ( $async_script !== $handle ) {
            return $tag;
        }

        return str_replace( ' src', ' async="async" src', $tag );
    }

    return $tag;
}

add_filter( 'script_loader_tag', 'add_async_attribute', 10, 2 );

/**
 *  Trim excerpts by word count instead of letter count.
 *
 * @param string $excerpt Current excerpt.
 *
 * @return string
 * @author Andi Ruggles
 */
function orbitmedia_improved_trim_excerpt( $excerpt ) {
    global $post; // Global $post var.

    $excerpt_length = 40; // The number of words to truncate to.
    $read_more_text = '<br /><br /><a class="read-more" href="' . get_permalink() . '">Read More &rsaquo;</a>'; // The read more text.

    // Check to see if there's a custom excerpt first.
    if ( has_excerpt() ) :
        $custom_excerpt = wp_filter_nohtml_kses( $post->post_excerpt );

        return $custom_excerpt;
    endif;

    if ( empty( $excerpt ) ) :
        $excerpt = wp_trim_words( strip_shortcodes( get_the_content() ), $excerpt_length, $read_more_text ); // Store the excerpt using wp_trim_words(). This will strip out ALL HTML tags.
    endif;

    return $excerpt;
}

remove_filter( 'get_the_excerpt', 'wp_trim_excerpt' ); // Remove the default excerpt filter..
add_filter( 'get_the_excerpt', 'orbitmedia_improved_trim_excerpt' ); // Use our excerpt filter instead..

/**
 *  Preps URL Path - Method for prepping the url path. Adds slash if no slash.
 *
 * @param string $url URL to format.
 *
 * @return string Formatted url path.
 * @author Jessica Larsen
 */
function orbitmedia_prep_url_path( $url ) {

    // Look for external link.
    $external_match = preg_match( '/^(http(s)?:\/\/|www\.)/', $url );

    // If there is an external link then only return the url.
    if ( $external_match ) :

        // If there is no http:// before the www then add it.
        $improper_external_match = preg_match( '/^(www\.)/', $url );

        if ( $improper_external_match ) :
            $url = 'http://' . $url;
        endif;

        return $url;

    // If the path doesn't start with a slash, then add a slash.
    elseif ( ! empty( $url ) && substr( $url, 0, 1 ) !== '/' ) :
        return '/' . $url;
    endif;

    return $url;
}

/**
 * Formats and outputs an image tag.
 *
 * @param int $image_id ID of image to be output.
 * @param string $alt Alt / Title name.
 * @param string $class Additional classes to add to the link.
 * @param string $style Image size to output.
 *
 * @return string Formatted image tag.
 * @author   Andi Ruggles <andi@orbitmedia.com>
 */
function orbitmedia_format_image( $image_id, $alt = '', $class = '', $style = 'full' ) {

    if ( empty( $alt ) ) :
        $alt = get_post_meta( $image_id, '_wp_attachment_image_alt', TRUE );
    endif;

    return wp_get_attachment_image( $image_id, $style, [ 'class' => $class, 'alt' => $alt ] );

}

/**
 *  Wraps html with the url, if exist.
 *
 * @param string $url URL path that html will link to.
 * @param string $html String that gets linked.
 * @param array|string $options Set options: ('target', 'suffix', 'class').
 *
 * @return string Formatted string with or without a link.
 * @author Jessica Larsen
 */
function orbitmedia_wrap_url( $url, $html, $options = [] ) {
    // If $url is not empty then wrap $html in a link.
    if ( ! empty( $url ) ) :
        $properties = '';

        // Target.
        if ( isset( $options[ 'target' ] ) ) :
            $properties .= ' target="' . $options[ 'target' ] . '" ';
        endif;

        // Class.
        if ( isset( $options[ 'class' ] ) ) :
            $properties .= ' class="' . $options[ 'class' ] . '" ';
        endif;

        // Suffix of link, sometimes an arrow.
        if ( isset( $options[ 'suffix' ] ) ) :
            $html = $html . $options[ 'suffix' ];
        endif;

        // SolarBox Gallery Title.
        if ( isset( $options[ 'solarboxGallery' ] ) ) :
            $properties .= ' data-solarbox="' . $options[ 'solarboxGallery' ] . '" ';
        endif;

        // SolarBox Gallery Caption.
        if ( isset( $options[ 'solarboxCaption' ] ) ) :
            $properties .= ' data-solartitle="' . $options[ 'solarboxCaption' ] . '" ';
        endif;

        return '<a href="' . $url . '" ' . $properties . '>' . $html . '</a>';
    endif;

    // If url is empty then return back the html.
    return $html;
}

// Puts the WYSIWYG editor on the page designated for posts. ( WP 4.2.2 removed it).
if ( ! function_exists( 'orbitmedia_fix_no_editor_on_posts_page' ) ) {

    /**
     * Add the wp-editor back into WordPress after it was removed in 4.2.2.
     *
     * @param object $post The WordPress post object.
     *
     * @return void
     */
    function orbitmedia_fix_no_editor_on_posts_page( $post ) {
        if ( $post->ID !== get_option( 'page_for_posts' ) ) {
            return;
        }

        remove_action( 'edit_form_after_title', '_wp_posts_page_notice' );
        add_post_type_support( 'page', 'editor' );
    }

    add_action( 'edit_form_after_title', 'orbitmedia_fix_no_editor_on_posts_page', 0 );
}

/**
 * Modify WordPress Media Gallery Output for Solarbox
 *
 * @param array $attr The shortcode attributes.
 *
 * @return string
 * @author Andi Ruggles <andi@orbitmedia.com>
 */
function orbitmedia_size_gallery( $attr ) {
    // Change size here - medium, large, full.
    $attr[ 'size' ] = 'thumbnail';

    return gallery_shortcode( $attr );
}

remove_shortcode( 'gallery' );
add_shortcode( 'gallery', 'orbitmedia_size_gallery' );

// Remove the inline gallery styles.
add_filter( 'use_default_gallery_style', '__return_false' );

/**
 * Adds SolarBox to attachment links.
 *
 * @param string $link Link for the photo.
 *
 * @return mixed
 * @author Andi Ruggles <andi@orbitmedia.com>
 */
function orbitmedia_add_gallery_id_rel( $link ) {
    return str_replace( '<a href', '<a data-solarbox="gallery" href', $link );
}

add_filter( 'wp_get_attachment_link', 'orbitmedia_add_gallery_id_rel' );

/**
 * Override the Related Video function b/c it's a little buggy.
 *
 * @param string $data Data to return.
 * @param string $url Video URL.
 *
 * @return mixed
 */
function orbitmedia_hide_youtube_related_videos( $data, $url ) {

    // Autoplay.
    $autoplay = strpos( $url, 'autoplay=1' ) !== FALSE ? '&autoplay=1' : '';

    // Setup the string to inject into the url.
    $str_to_add = apply_filters( 'hyrv_extra_querystring_parameters', '&amp;wmode=transparent' ) . '&amp;rel=0';

    // Regular oembed.
    if ( strpos( $data, 'feature=oembed' ) !== FALSE ) :
        $data = str_replace( 'feature=oembed', $str_to_add . $autoplay . '&amp;feature=oembed', $data );

    // Youtube playlist.
    elseif ( strpos( $data, 'list=' ) !== FALSE ) :
        $data = str_replace( 'list=', $str_to_add . $autoplay . '&amp;list=', $data );
    endif;

    // All Set.
    return $data;
}

// The Filter That Does the Work.
remove_filter( 'oembed_result', 'hide_youtube_related_videos' );
add_filter( 'oembed_result', 'orbitmedia_hide_youtube_related_videos', 20, 3 );

/**
 * Sets the Google Maps API key to the value in the Options section. Updates ACFs settings.
 */
function oms_acf_init() {
    $google_map_api_key = get_field( 'google_maps_api_key', 'option' );
    acf_update_setting( 'google_api_key', $google_map_api_key );
}

add_action( 'acf/init', 'oms_acf_init' );

/**
 * Sets the API key in ACF.
 *
 * @param array $api The $api array.
 *
 * @return mixed
 */
function oms_acf_google_map_api( $api ) {
    $google_map_api_key = get_field( 'google_maps_api_key', 'option' );
    $api[ 'key' ] = $google_map_api_key;

    return $api;
}

add_filter( 'acf/fields/google_map/api', 'oms_acf_google_map_api' );

function orbitmedia_wrapper_start() {

    if ( is_search() ) :
        $layout = get_layout_class( FALSE, FALSE );
    else :
        $layout = get_layout_class();
    endif;

    echo '
    <div id="interior">
        <div class="container-fluid">
            <div class="' . $layout . ' interior-content row">';
}

add_action( 'orbitmedia_template_wrapper_start', 'orbitmedia_wrapper_start', 10 );

function orbitmedia_wrapper_end() {
    echo '
            </div><!-- #interior -->
        </div><!-- .container-fluid -->
    </div><!-- .$layout.interior-content.row -->';
}

add_action( 'orbitmedia_template_wrapper_end', 'orbitmedia_wrapper_end', 10 );

function orbitmedia_output_blocks() {
    if ( class_exists( 'OMS_Pageblocks' ) ) :
        the_pageblocks();
    endif;
}

add_action( 'orbitmedia_template_wrapper_end', 'orbitmedia_output_blocks', 20 );

function orbitmedia_output_team_bios() {
    if ( class_exists( 'OMS_Team' ) ) :
        $posts = get_field( 'bios' );
        if ( $posts ) :
            foreach ( $posts as $post ) :
                echo oms_team_get_template_part( 'list/bio' );
            endforeach;
            wp_reset_postdata();
        endif;
    endif;
}

add_action( 'orbitmedia_after_content', 'orbitmedia_output_team_bios', 10 );

function orbitmedia_output_faqs() {
    if ( class_exists( 'OMS_FAQS' ) === TRUE ) :
        the_faqs();
    endif;
}

add_action( 'orbitmedia_after_content', 'orbitmedia_output_faqs', 20 );

add_action( 'acf/init', 'my_acf_init' );
function my_acf_init() {

    // check function exists
    if ( function_exists( 'acf_register_block' ) ) {

        // Register the OMS Gutenberg PageBlocks.
        acf_register_block( [
            'name' => 'oms_gutenberg_pageblock',
            'title' => __( 'Orbit Media Gutenberg Pageblock' ),
            'description' => __( 'Test conversion of pageblocks into gutenberg blocks.' ),
            'render_callback' => 'oms_gutenberg_pageblock_render_callback',
            'category' => 'layout',
            'icon' => 'tagcloud',
            'keywords' => [ 'block', 'orbit' ],
            'post_types' => [ 'post', 'page' ],
            'align' => FALSE,
        ] );
    }
}

function oms_gutenberg_pageblock_render_callback( $block ) {
    the_pageblocks( $block[ 'id' ] );
}

/**
 * Enqueue WordPress theme styles within Gutenberg.
 */
function orbitmedia_gutenberg_styles() {
    // Load the theme styles within Gutenberg.
    wp_enqueue_style( 'orbit-gutenberg', get_theme_file_uri( '/resources/css/gutenberg.css' ), FALSE );
    wp_enqueue_style( 'orbit-styleguide', get_theme_file_uri( '/resources/css/default.css' ), FALSE );
}

add_action( 'enqueue_block_editor_assets', 'orbitmedia_gutenberg_styles' );

/**
 * Register support for Gutenberg wide images in your theme
 */
function mytheme_setup() {
    add_theme_support( 'align-wide' );
}

add_action( 'after_setup_theme', 'mytheme_setup' );

/**
 * Disable all colors within Gutenberg.
 */
function tabor_gutenberg_disable_all_colors() {
    add_theme_support( 'editor-color-palette' );
    add_theme_support( 'disable-custom-colors' );
    add_theme_support( 'disable-custom-font-sizes' );
}

add_action( 'after_setup_theme', 'tabor_gutenberg_disable_all_colors' );

//* TN - Remove Query String from Static Resources
/*function remove_css_js_ver( $src ) {
    if ( strpos( $src, '?ver=' ) ) {
        $src = remove_query_arg( 'ver', $src );
    }

    return $src;
}

//add_filter( 'style_loader_src', 'remove_css_js_ver', 10, 2 );
add_filter( 'script_loader_src', 'remove_css_js_ver', 10, 2 );*/


function remove_css_js_ver_safe( $src, $handle ) {

    /**
     * Script handles that must NEVER have their version stripped.
     * WooCommerce payment gateways depend on versioned URLs for
     * cache-busting. Add any additional payment handles here.
     */
    $protected_handles = [
        // WooCommerce core checkout scripts
        'wc-checkout',
        'wc-cart',
        'wc-address-i18n',
        'wc-cart-fragments',
        'wc-single-product',
        'woocommerce',

        // Payment gateways — Stripe
        'stripe',
        'wc-stripe',
        'wc-stripe-upe',
        'wc-stripe-payment-request',
        'stripe-js',

        // Payment gateways — Square
        'wc-square',
        'square-js',

        // Payment gateways — PayPal / Braintree
        'wc-braintree',
        'ppcp-smart-button',
        'wc-paypal',

        // Payment gateways — Authorize.Net / general
        'wc-authorize-net',
        'wc-credit-card-form',

        // WooCommerce blocks (used by newer block-based checkout)
        'wc-blocks',
        'wc-blocks-checkout',
        'wc-blocks-registry',
        'wc-settings',

        // SelectWoo (used in checkout country/state dropdowns)
        'selectWoo',
        'select2',
    ];

    // Also protect any handle that contains these substrings
    $protected_substrings = [
        'wc-',
        'woo',
        'stripe',
        'square',
        'paypal',
        'braintree',
        'checkout',
        'payment',
    ];

    // Check exact handle matches
    if ( in_array( $handle, $protected_handles, true ) ) {
        return $src;
    }

    // Check substring matches in the handle
    foreach ( $protected_substrings as $substring ) {
        if ( false !== strpos( strtolower( $handle ), $substring ) ) {
            return $src;
        }
    }

    // Also protect URLs that point to payment/checkout domains
    $protected_url_fragments = [
        'stripe.com',
        'squareup.com',
        'paypal.com',
        'braintreegateway.com',
        'authorize.net',
        'js.stripe.com',
        'js.squarecdn.com',
    ];

    foreach ( $protected_url_fragments as $url_fragment ) {
        if ( false !== strpos( $src, $url_fragment ) ) {
            return $src;
        }
    }

    // Safe to strip version from all other scripts
    if ( strpos( $src, '?ver=' ) ) {
        $src = remove_query_arg( 'ver', $src );
    }

    return $src;
}

// Apply only to scripts (style filter remains commented out as before)
// add_filter( 'style_loader_src', 'remove_css_js_ver_safe', 10, 2 );
add_filter( 'script_loader_src', 'remove_css_js_ver_safe', 10, 2 );


// FacetWP
if ( class_exists( 'FacetWP' ) ) :
    require_once( 'includes/oms-facetwp.php' );
endif;

// WooCommerce
if ( class_exists( 'Woocommerce' ) ) :
    require_once( 'includes/oms-woocommerce.php' );
    // Deenterprise Specific WC functions
    require_once 'includes/deenterprise-functions.php';
endif;

// Search Functions
if ( function_exists( 'relevanssi_search' ) ) :
    require_once( 'includes/oms-search.php' );
endif;

/**
 * Changes the login error message
 */
function wordpress_errors() {
    return 'Your login information was not correct. Please try again.';
}

add_filter( 'login_errors', 'wordpress_errors' );

// UTILITY
function oms_print_r( $var ) {
    echo '<pre>' . print_r( $var, TRUE ) . '</pre>';
}

function _orbitmedia_print_r( $var ) {
    $current_user = get_current_user_id();
    if ( $current_user === 2 ) :
        echo '<pre>' . print_r( $var, TRUE ) . '</pre>';
    endif;
}

add_action( 'pre_get_posts', 'oms_blog_order' );

function oms_blog_order( $query ) {
    if ( ! is_admin() && $query->is_main_query() && $query->is_home() ) {
        $query->set( 'orderby', 'date' );
        $query->set( 'order', 'DESC' );
    }
}

// Pagination filters
add_filter( 'previous_posts_link_attributes', static function( $attr ) {
    $attr = 'class="button btn-primary" rel="previous"';

    return $attr;
} );

add_filter( 'next_posts_link_attributes', static function( $attr ) {
    $attr = 'class="button btn-primary" rel="next"';

    return $attr;
} );

/**
 * Adds classes to the body via conditions.
 *
 * @param $classes array of classes
 */
add_filter( 'body_class', static function( $classes ) {

    $current_user_roles = wp_get_current_user()->roles;

    if ( $current_user_roles && ! is_admin() ) :
        foreach ( $current_user_roles as $current_user_role ) :
            $classes[] = 'user-role-' . $current_user_role;
        endforeach;
    endif;

    return $classes;
} );

add_filter( 'wp_lazy_loading_enabled', '__return_false' );


add_action( 'admin_footer', function() {
    ?>
    <script>
        if (typeof commonL10n === 'undefined') {
            var commonL10n = {dismiss: 'Dismiss'};
        }
    </script>
    <?php
}, 100 );


function enqueue_font_awesome_kit() {
    wp_enqueue_script( 'font-awesome-kit', 'https://kit.fontawesome.com/2a6fea369d.js', array(), null, false );
    
    // Add crossorigin="anonymous" attribute
    add_filter( 'script_loader_tag', 'add_font_awesome_attributes', 10, 3 );
    function add_font_awesome_attributes( $tag, $handle, $src ) {
        if ( 'font-awesome-kit' === $handle ) {
            $tag = str_replace( ' src', ' crossorigin="anonymous" src', $tag );
        }
        return $tag;
    }
}
add_action( 'wp_enqueue_scripts', 'enqueue_font_awesome_kit' );

// Remove WooCommerce's default breadcrumb so only Yoast breadcrumbs are shown.
add_action( 'init', function() {
    remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
});





/*

add_action( 'woocommerce_checkout_update_order_review', function() {
    my_custom_log( '🔍 Hook fired: woocommerce_checkout_update_order_review' );
});

add_filter( 'woocommerce_update_cart_action_cart_updated', function( $updated ) {
    my_custom_log( '🔍 Filter hit: woocommerce_update_cart_action_cart_updated' );
    return $updated;
});

add_action( 'woocommerce_cart_updated', function() {
    my_custom_log( '🔍 Action fired: woocommerce_cart_updated' );
});

add_action( 'shutdown', function() {
    if ( is_admin() || ! defined( 'WOOCOMMERCE_CHECKOUT' ) ) {
        return;
    }

    $cart = WC()->cart->get_cart();
    foreach ( $cart as $key => $item ) {
        $product = wc_get_product( $item['product_id'] );
        $name = $product ? $product->get_name() : 'Unknown';
        my_custom_log( "🧺 Cart item: {$name} (ID: {$item['product_id']}), Qty: {$item['quantity']}" );
    }
});

add_action('woocommerce_before_calculate_totals', function( $cart ) {
    foreach ( $cart->get_cart() as $key => $item ) {
        if ( isset( $_POST['cart'][$key]['qty'] ) ) {
            $new_qty = $_POST['cart'][$key]['qty'];
            my_custom_log("🔄 Quantity change attempt detected: {$item['data']->get_name()} (ID: {$item['product_id']}), Old: {$item['quantity']}, New: {$new_qty}");
        }
    }
}, 5); // run early, before Woo might overwrite it

add_action('woocommerce_after_calculate_totals', function( $cart ) {
    foreach ( $cart->get_cart() as $key => $item ) {
        my_custom_log("✅ After calculate_totals: {$item['data']->get_name()} (ID: {$item['product_id']}), Qty: {$item['quantity']}");
    }
}, 100);


/**
 * Custom logger
 */
function my_custom_log( $msg ) {
    $log_file = WP_CONTENT_DIR . '/quantity-debug.log';
    $date = date( 'Y-m-d H:i:s' );
    file_put_contents( $log_file, "[{$date}] {$msg}\n", FILE_APPEND );
}


/**
* Auto-fill billing & shipping company name if left empty
* Custom company name added if customer do not filled up the company name, and it will take from first name and last name fields
* Fisrt Name : ITQ
* Last  Name : Developer
* Comany Name : ITQ Developer
* Date : 03-12-2025
* Author : Satyendra Kumar
*/

add_action( 'woocommerce_checkout_create_order', 'auto_fill_company_names_on_checkout', 10, 2 );
function auto_fill_company_names_on_checkout( $order, $data ) {

    // Billing
    if ( empty( $data['billing_company'] ) ) {
        $order->set_billing_company( trim( $data['billing_first_name'] . ' ' . $data['billing_last_name'] ) );
    }

    // Shipping
    if ( empty( $data['shipping_company'] ) ) {
        $order->set_shipping_company( trim( $data['shipping_first_name'] . ' ' . $data['shipping_last_name'] ) );
    }
}
	
add_action( 'woocommerce_customer_save_address', 'auto_fill_company_on_address_save', 10, 2 );
function auto_fill_company_on_address_save( $customer_id, $address_type ) {

    if ( $address_type === 'billing' ) {

        $first   = get_user_meta( $customer_id, 'billing_first_name', true );
        $last    = get_user_meta( $customer_id, 'billing_last_name', true );
        $company = get_user_meta( $customer_id, 'billing_company', true );

        if ( empty( $company ) ) {
            update_user_meta( $customer_id, 'billing_company', trim( $first . ' ' . $last ) );
        }
    }

    if ( $address_type === 'shipping' ) {

        $first   = get_user_meta( $customer_id, 'shipping_first_name', true );
        $last    = get_user_meta( $customer_id, 'shipping_last_name', true );
        $company = get_user_meta( $customer_id, 'shipping_company', true );

        if ( empty( $company ) ) {
            update_user_meta( $customer_id, 'shipping_company', trim( $first . ' ' . $last ) );
        }
    }
}

/* 18-02-2026 changes moved to live from staging website by ITQ Dev */

function custom_usp_header_area() {
    register_sidebar([
        'name'          => 'Custom Location Widget',
        'id'            => 'custom-location-widget',
        'before_widget' => '<div class="custom-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ]);
}
add_action('widgets_init', 'custom_usp_header_area');

function pdp_delivery_tab_content() {
    register_sidebar([
        'name'          => 'PDP Delivery Tab Content',
        'id'            => 'pdp-delivery-tab-content',
        'before_widget' => '<div class="pdp-custom-delivery-tab">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title-delivery">',
        'after_title'   => '</h3>',
    ]);
}
add_action('widgets_init', 'pdp_delivery_tab_content');

function scroll_usp_on_mobile(){
?>
<script>
document.addEventListener("DOMContentLoaded",function(){var m=matchMedia("(max-width:952px)");if(!m.matches)return;var i=document.querySelectorAll(".usp-item"),n=0;i.length&&(i[n].classList.add("active"),setInterval(function(){i[n].classList.remove("active"),n=(n+1)%i.length,i[n].classList.add("active")},3e3))});
</script>
<?php
}
add_action('wp_footer', 'scroll_usp_on_mobile');

function force_frontend_styles_for_admin() {
    if ( is_admin() ) {
        return; // Do NOT run in WP dashboard
    }
    wp_enqueue_style(
        'theme-style',
        get_stylesheet_uri(),
        array(),
        filemtime( get_stylesheet_directory() . '/style.css' )
    );

}
add_action( 'wp_enqueue_scripts', 'force_frontend_styles_for_admin', 20 );
if ( current_user_can( 'administrator' ) ) {
    add_filter( 'wt_cli_script_blocker_cache_fallback', '__return_false' );
}


/*Home page latest blog */
function add_latest_blogs_to_pageblocks() {
	echo do_shortcode('[featured_posts]');
}
add_action( 'wp_enqueue_scripts', 'deenti_fix_product_gallery_thumbnail_click', 99 );
function deenti_fix_product_gallery_thumbnail_click() {

    if ( ! is_product() ) {
        return;
    }

    // Enqueue a dummy script handle
    wp_register_script( 'deenti-gallery-fix', '', [], '1.0', true );
    wp_enqueue_script( 'deenti-gallery-fix' );

    // Inline JS
    wp_add_inline_script(
        'deenti-gallery-fix',
        "document.addEventListener('DOMContentLoaded', function () {

            const gallery = document.querySelector('.woocommerce-product-gallery');
            if (!gallery) return;

            const mainImageWrap = gallery.querySelector('.woocommerce-product-gallery__image');
            if (!mainImageWrap) return;

            const mainImg = mainImageWrap.querySelector('img');
            if (!mainImg) return;

            gallery.querySelectorAll('.woocommerce-product-gallery__thumbnails a').forEach(function (thumb) {

                thumb.addEventListener('click', function (e) {
                    e.preventDefault();

                    const thumbImg = this.querySelector('img');
                    if (!thumbImg) return;

                    const newSrc =
                        thumbImg.getAttribute('data-large_image') ||
                        thumbImg.getAttribute('data-src') ||
                        thumbImg.src;

                    // Update main image
                    mainImg.src = newSrc;
                    mainImg.removeAttribute('srcset');
                    mainImg.removeAttribute('sizes');

                    // Update zoom/lightbox data
                    mainImg.setAttribute('data-large_image', newSrc);

                    // Active class handling
                    gallery.querySelectorAll('.woocommerce-product-gallery__thumbnails a')
                        .forEach(el => el.classList.remove('active'));

                    this.classList.add('active');
                });

            });
        });
        "
    );
}

add_action( 'wp_enqueue_scripts', 'deenti_stable_mobile_swipe_gallery', 120 );
function deenti_stable_mobile_swipe_gallery() {

    if ( ! is_product() ) return;

    wp_register_script( 'deenti-mobile-swipe-stable', '', [], '1.2', true );
    wp_enqueue_script( 'deenti-mobile-swipe-stable' );

    wp_add_inline_script(
        'deenti-mobile-swipe-stable',
        "
        document.addEventListener('DOMContentLoaded', function () {

            if (window.innerWidth > 768) return;

            const gallery = document.querySelector('.woocommerce-product-gallery');
            if (!gallery) return;

            const imageWrap = gallery.querySelector('.woocommerce-product-gallery__image');
            const mainImg = imageWrap ? imageWrap.querySelector('img') : null;
            const thumbs = Array.from(
                gallery.querySelectorAll('.woocommerce-product-gallery__thumbnails a')
            );

            if (!mainImg || thumbs.length === 0) return;

            let startX = 0;
            let startY = 0;
            let isSwiping = false;
            let currentIndex = 0;

            function getCurrentIndex() {
                thumbs.forEach((t, i) => {
                    if (t.classList.contains('active')) currentIndex = i;
                });
            }

            function showImage(index) {
                if (index < 0 || index >= thumbs.length) return;

                const img = thumbs[index].querySelector('img');
                if (!img) return;

                const src = img.dataset.large_image || img.src;

                mainImg.style.transition = 'opacity .15s ease';
                mainImg.style.opacity = '0';

                setTimeout(() => {
                    mainImg.src = src;
                    mainImg.removeAttribute('srcset');
                    mainImg.removeAttribute('sizes');
                    mainImg.style.opacity = '1';
                }, 120);

                thumbs.forEach(t => t.classList.remove('active'));
                thumbs[index].classList.add('active');

                currentIndex = index;
            }

            imageWrap.style.touchAction = 'pan-y';

            imageWrap.addEventListener('pointerdown', e => {
                startX = e.clientX;
                startY = e.clientY;
                isSwiping = true;
                getCurrentIndex();
            });

            imageWrap.addEventListener('pointermove', e => {
                if (!isSwiping) return;

                const diffX = e.clientX - startX;
                const diffY = e.clientY - startY;

                if (Math.abs(diffX) > Math.abs(diffY)) {
                    e.preventDefault();
                }
            });

            imageWrap.addEventListener('pointerup', e => {
                if (!isSwiping) return;
                isSwiping = false;

                const diffX = e.clientX - startX;

                if (Math.abs(diffX) < 50) return;

                if (diffX < 0) {
                    showImage(currentIndex + 1); // swipe left
                } else {
                    showImage(currentIndex - 1); // swipe right
                }
            });

            imageWrap.addEventListener('pointercancel', () => {
                isSwiping = false;
            });

        });
        "
    );
}

/* Latest blog post on home page */

/* =====================================================
 Featured Post Selector (functions.php version)
===================================================== */

/* 1. Add Admin Menu */
add_action('admin_menu', function () {
    add_menu_page(
        'Home Featured Posts',
        'Featured Posts',
        'manage_options',
        'featured-post-selector',
        'fps_admin_page',
        'dashicons-star-filled',
        25
    );
});

/* 2. Admin Page UI */
function fps_admin_page() {

    $posts = get_posts([
        'post_type'   => 'post',
        'numberposts' => -1,
        'post_status' => 'publish'
    ]);

    $selected = get_option('fps_selected_posts', []);
    ?>
    <div class="wrap">
        <h1>Select Featured Blog Posts</h1>

        <form method="post">
            <?php wp_nonce_field('fps_save_posts'); ?>

            <table class="widefat striped">
                <thead>
                    <tr>
                        <th width="80">Select</th>
                        <th>Post Title</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($posts as $post): ?>
                        <tr>
                            <td>
                                <input type="checkbox"
                                       name="fps_posts[]"
                                       value="<?php echo $post->ID; ?>"
                                       <?php checked(in_array($post->ID, $selected)); ?>>
                            </td>
                            <td><?php echo esc_html($post->post_title); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <p>
                <input type="submit"
                       name="fps_save"
                       class="button button-primary"
                       value="Save Selected Posts">
            </p>
        </form>
    </div>
    <?php
}

/* 3. Save Selected Posts */
add_action('admin_init', function () {
    if (isset($_POST['fps_save'])) {
        check_admin_referer('fps_save_posts');
        $posts = isset($_POST['fps_posts']) ? array_map('intval', $_POST['fps_posts']) : [];
        update_option('fps_selected_posts', $posts);
    }
});

/* 4. Shortcode: [featured_posts] */
add_shortcode('featured_posts', function () {

    $selected = get_option('fps_selected_posts', []);
    if (empty($selected)) return '<p>No featured posts selected.</p>';

    $query = new WP_Query([
        'post__in' => $selected,
        'orderby'  => 'post__in'
    ]);

    ob_start();
    echo '<section class="pageblock columns-one bg-color bg-color-white latest-blogs-wrapper page-block">
			<header class="pageblock-header">
				<h2>Latest Blogs</h2> 
			</header>
		<div id="content" class="col main-content">			
			<div class="posts-container row facetwp-template itq-home-blog">';

				while ($query->have_posts()) {
					$query->the_post();
					
					?>
					
					<div id="post-<?php the_ID();?>" class="post landing post-<?php the_ID(); ?> type-post status-publish format-standard has-post-thumbnail hentry category-general-info category-tips-and-tricks">
					
						<div class="the-excerpt post-excerpt-wrapper">
							<div class="post-meta">
								<div class="landing-featured-img featured-img">
									<a href="<?php the_permalink(); ?>" title="<?php the_title(); ?>">
										<div class="overlay">
											<button class="view-article">Read Article</button>
										</div>
										<?php
											the_post_thumbnail('large');
										?>
									</a>					
								</div>
							</div>
							
							<div class="post-content">
								<h6 class="post-title">
									<a href="<?php the_permalink(); ?>" title="<?php the_title(); ?>"><?php
							$title = mb_strimwidth(the_title(), 0, 28, '...');
							?>
							</a>
								</h6>						
								<div class="post-excerpt"><?php echo wp_trim_words(get_the_excerpt(), 30); ?></div>
									<div class="post-meta">						
										<div class="post-date"> <span class="fa-calendar"></span> <?php echo get_the_date( 'M j, Y' ) ?></div>
										<span class="delimiter">/</span>						
										<?php
										$categories = get_the_category( $post_id );
										if ( ! empty( $categories ) ) {
											$categories = array_slice( $categories, 0, 2 );
											$cat_links = array();
											foreach ( $categories as $cat ) {
												$cat_links[] = '<a href="' . esc_url( $blogs_url ) . '?fwp_blog_categories=' . esc_attr( $cat->name ) . '" title="View all posts in ' . esc_attr( $cat->name ) . '">' . esc_html( $cat->name ) . '</a>';
											}
											?>
											<div class="post-categories">
											<?php echo implode( ', ', $cat_links );?>
											</div>
											<?php
										}	
										?>
									</div>					
								</div> 
							</div>
					</div>        
					<?php
				}
			?>
			</div>
		</div>
	</div>	
	<a class="view-all-blogs" href="/blog/" title="View All Blogs">View All Blogs</a>	
	</section>
	<?php	
    wp_reset_postdata();
    return ob_get_clean();
});

/**
* By ITQ Commerce 
* stoping default input type number incement and decerment functionality
* enabling with plus and minus button befor and after number input type field 
* Developer: Satyendra Kumar
* Code implemented on: 31-12-2025
*/


add_action('wp_footer', function () {
?>
<script>
(function(){
  function initQtyButtons(context = document) {
    context.querySelectorAll('.quantity').forEach(qty => {
      if (qty.querySelector('.qty-btn')) return;
      qty.insertAdjacentHTML(
        'afterbegin',
        '<button type="button" class="qty-btn minus" aria-label="Decrease quantity">−</button>'
      );
      qty.insertAdjacentHTML(
        'beforeend',
        '<button type="button" class="qty-btn plus" aria-label="Increase quantity">+</button>'
      );
    });
  }
  let pressTimer, repeatTimer, speed;
  function changeQty(btn) {
    const wrap = btn.closest('.quantity');
    const input = wrap.querySelector('input.qty');
    let step = parseFloat(input.step) || 1;
    let min  = parseFloat(input.min)  || 1;
    let max  = parseFloat(input.max)  || Infinity;
    let val  = parseFloat(input.value) || min;
    if (btn.classList.contains('plus')) {
      val = Math.min(val + step, max);
    } else {
      val = Math.max(val - step, min);
    }
    input.value = val;
    input.dispatchEvent(new Event('change', { bubbles: true }));
  }
  function startHold(btn) {
    speed = 200;
    changeQty(btn);
    pressTimer = setTimeout(() => {
      repeatTimer = setInterval(() => {
        changeQty(btn);
        speed = Math.max(60, speed - 15);
        clearInterval(repeatTimer);
        repeatTimer = setInterval(() => changeQty(btn), speed);
      }, speed);
    }, 200);
  }
  function stopHold() {
    clearTimeout(pressTimer);
    clearInterval(repeatTimer);
  }
  // INIT on page load
  initQtyButtons();
  // INIT on AJAX / pagination / infinite scroll
  document.addEventListener('facetwp-loaded', () => initQtyButtons());
  document.addEventListener('wc_fragments_loaded', () => initQtyButtons());
  document.addEventListener('ajaxComplete', () => initQtyButtons());

  // Pointer events (delegated – works for new elements)
  document.addEventListener('pointerdown', function(e){
    const btn = e.target.closest('.qty-btn');
    if (!btn) return;
    e.preventDefault();
    startHold(btn);
  });
  document.addEventListener('pointerup', stopHold);
  document.addEventListener('pointercancel', stopHold);
  document.addEventListener('pointerleave', stopHold);
})();
</script>
<?php
});

add_action( 'wp_footer', function () {
?>
<style>

.facet-wrap .facetwp-facet {display: block;}
.facet-wrap.is-closed .facetwp-facet {display: none !important;}
.facet-wrap h3 {cursor: pointer;user-select: none;}
.facet-wrap h3::after {transition: transform 0.25s ease;}
.facet-wrap.is-closed h3::after {transform: rotate(0deg);}
.facet-wrap:not(.is-closed) h3::after {transform: rotate(180deg);}
</style>
<script>
(function () {
    const MOBILE_BREAKPOINT = 768;
    function isFacetEmpty(facet) {
        return facet.querySelectorAll('.facetwp-checkbox, li').length === 0;
    }
    function initFacetAccordion() {
        const isMobile = window.innerWidth <= MOBILE_BREAKPOINT;
        document.querySelectorAll('.facet-wrap').forEach(function (wrap) {
            const title = wrap.querySelector('h3');
            const facet = wrap.querySelector('.facetwp-facet');
            if (!title || !facet) return;           
            if (isFacetEmpty(facet)) {
                wrap.style.display = 'none';
                return;
            } else {
                wrap.style.display = '';
            }
            const newTitle = title.cloneNode(true);
            title.replaceWith(newTitle);
            if (isMobile) {
                wrap.classList.add('is-closed');
                facet.style.display = 'none';
            } else {
                wrap.classList.remove('is-closed');
                facet.style.display = 'block';
            }            
            newTitle.addEventListener('click', function (e) {
                e.preventDefault();
                const isClosed = wrap.classList.toggle('is-closed');
                facet.style.display = isClosed ? 'none' : 'block';
            });
        });
    }
    window.addEventListener('load', initFacetAccordion);
    document.addEventListener('facetwp-loaded', initFacetAccordion);
})();
</script>
<style>
.facet-wrap.facet-category .facetwp-facet---{
    display: block !important;
}
</style>

<?php
});

/**
 * Always show coupon field on Cart & Checkout
 */
add_action('wp_footer', function () {
?>
<script>
(function(){
  function openCheckoutWCCoupon() {
    const container = document.querySelector('#cfw-cart-summary-coupons');
    if (!container) return;
    const toggleBtn = container.querySelector('.cfw-show-coupons-module');
    const slider    = container.querySelector('.slide-toggle > div[style]');
    const input     = container.querySelector('input[type="text"]');
    const applyBtn  = container.querySelector('button');
    // Force open slide
    if (slider) {
      slider.style.height = 'auto';
      slider.style.overflow = 'visible';
    }
    //  Trigger CheckoutWC logic ONCE (important)
    if (toggleBtn && !container.dataset.opened) {
      toggleBtn.click();
      container.dataset.opened = '1';
    }
    // Enable input + button
    if (input) input.removeAttribute('disabled');
    if (applyBtn) {
      applyBtn.removeAttribute('disabled');
      applyBtn.classList.remove('cfw-secondary-btn-inactive');
    }
    // Hide toggle text permanently
    if (toggleBtn) toggleBtn.style.display = 'none';
  }
  // Run immediately
  openCheckoutWCCoupon();
  // CheckoutWC redraws summary constantly → observe
  const observer = new MutationObserver(openCheckoutWCCoupon);
  observer.observe(document.body, { childList: true, subtree: true });
})();
</script>
<style>
.woocommerce-checkout .checkoutwc .cfw-coupon-wrap .form-row input[type=text]{ min-height:55px;}
.woocommerce-checkout .checkoutwc .cfw-secondary-btn:not(.cfw-primary-btn):not(.cfw-quantity-stepper-btn-minus):not(.cfw-quantity-stepper-btn-plus)[type="button"] { background:#2987c8 !important;}
</style>
<?php
});

// Remove default WooCommerce review stars on single product page
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10 );


// Inject link 'Buy more & Save more' INSIDE price HTML by Satyendra Kumar

add_filter( 'woocommerce_get_price_html', 'add_link_inside_price_html', 10, 2 );
function add_link_inside_price_html( $price, $product ) {
    // Only on single product page AND main product
    if ( ! is_product() || ! is_main_query() ) {
        return $price;
    }
    // Avoid loops (related, upsell, cross-sell)
    if ( wp_doing_ajax() || ! empty( wc_get_loop_prop( 'name' ) ) ) {
        return $price;
    }
    $link = '<span class="price-extra-link wdr-scroll-link">
                <a href="javascript:void(0)" 
               class="custom-price-link smooth-scroll" 
               data-scroll-target=".wdr_table_content_advance_con">
                    Buy more & Save more
                </a>
            </span>';
    return $price . $link;
}
add_action( 'wp_footer', 'wdr_price_link_scroll_logic' );
function wdr_price_link_scroll_logic() {
    ?>	
	<style>.custom-price-link {font-size:17px !important;text-decoration: none;	padding:14px 10px 11px 10px;border: 1px solid;top: -3px;position: relative;white-space:nowrap;}
	.custom-price-link:hover{text-decoration:none !important;}	
	</style>
	<script>
	document.addEventListener('DOMContentLoaded', function () {
		var target = document.querySelector('.wdr_table_content_advance_con');
		var links  = document.querySelectorAll('.wdr-scroll-link');
		var offset = 40;
		var activeClass = 'wdr-active';
		// Agar target nahi mila to links hide
		if (!target) {
			links.forEach(function (link) {
			  link.style.display = 'none';
			});
			return;
		}
		// Click par smooth scroll + class add
		links.forEach(function (link) {
			link.addEventListener('click', function (e) {
			  e.preventDefault();
			  // add class ONLY on click
			  target.classList.add(activeClass);
			  var position =
				target.getBoundingClientRect().top + window.pageYOffset - offset;
			  window.scrollTo({
				top: position,
				behavior: 'smooth'
			  });
			});
		});
		// Top par aane par class remove
		window.addEventListener('scroll', function () {
			if (window.pageYOffset === 0) {
			  target.classList.remove(activeClass);
			}
		});
	});
	</script>
    <?php
}


/* Blog page products listing ITQ */

add_action( 'add_meta_boxes', function() {
    add_meta_box(
        'blog_products',
        'Choose Related Products',
        'render_blog_products_box',
        'post',
        'side',
        'default'
    );
});

function render_blog_products_box( $post ) {

    wp_nonce_field( 'blog_products_save', 'blog_products_nonce' );

    $saved = (array) get_post_meta( $post->ID, '_blog_products', true );

    $products = get_posts([
        'post_type' => 'product',
        'posts_per_page' => -1,
        'orderby' => 'title',
        'order' => 'ASC'
    ]);

    echo '<div style="max-height:80px;overflow:auto;border:1px solid #ddd !important;color:#000; padding:8px;margin-bottom:15px;">Use shortcode <b>[blog_related_products]</b> inside the content to show the selected products </div>
			<div style="max-height:400px;overflow:auto;padding:8px;">';
			$counts = 0;
    foreach ( $products as $p ) {
		 if ( in_array( $p->ID, $saved ) ) {
			$counts++;
		}
        echo '<label style="display:block">';
        echo '<input type="checkbox" name="blog_products[]" value="'.$p->ID.'" '.checked(in_array($p->ID,$saved),true,false).'> ';
        echo esc_html($p->post_title);
        echo '</label>';
    }

    echo '</div><div style="max-height:80px;overflow:auto;border:1px solid #ddd !important;color:#000; padding:8px;margin-top:15px;">Total Selected Products: <b>('.$counts.')</b>  </div>';
}
add_action( 'init', function() {

    register_meta( 'post', '_blog_products', [
        'type' => 'array',
        'single' => true,
        'show_in_rest' => true,
        'auth_callback' => function() {
            return current_user_can('edit_posts');
        }
    ]);

});
add_action( 'save_post', function( $post_id ) {

    if ( get_post_type($post_id) !== 'post' ) return;

    if ( defined('DOING_AUTOSAVE') && DOING_AUTOSAVE ) return;
    if ( wp_is_post_revision( $post_id ) ) return;

    if ( ! isset($_POST['blog_products_nonce']) ) return;
    if ( ! wp_verify_nonce( $_POST['blog_products_nonce'], 'blog_products_save' ) ) return;

    update_post_meta(
        $post_id,
        '_blog_products',
        isset($_POST['blog_products']) ? array_map('intval', $_POST['blog_products']) : []
    );
});

add_shortcode('debug_products', function(){
    return '<pre>'.print_r( get_post_meta(get_the_ID(),'_blog_products',true), true ).'</pre>';
});

add_shortcode( 'blog_related_products', function() {

    if ( ! is_singular( 'post' ) ) return '';

    $ids = (array) get_post_meta( get_the_ID(), '_blog_products', true );
    if ( empty( $ids ) ) return '';

    $q = new WP_Query([
        'post_type'      => 'product',
        'post__in'       => $ids,
        'orderby'        => 'post__in',
        'posts_per_page' => -1
    ]);

    if ( ! $q->have_posts() ) return '';

    ob_start();
    ?>
    <div class="blog-related-products">
        <h3></h3>
        <div class="products-grid">
            <?php while ( $q->have_posts() ) : $q->the_post(); 
                $product_id = get_the_ID();
                $product    = wc_get_product( $product_id );

                $main_image_id  = $product->get_image_id();
                $gallery_ids    = $product->get_gallery_image_ids();
                $hover_image_id = ! empty( $gallery_ids ) ? $gallery_ids[0] : $main_image_id;

                $rating_count = $product->get_rating_count();
                $review_count = $product->get_review_count();
                $average      = $product->get_average_rating();
            ?>
                <div class="product-item">
					<?php if ( $product->is_on_sale() ) : ?>
						<span class="custom-sale-badge">Sale</span>
					<?php endif; ?>
                    <a href="<?php echo esc_url( get_permalink( $product_id ) ); ?>" class="product-image">
                        <span class="img-wrap">
                            <?php echo wp_get_attachment_image( $main_image_id, 'medium', false, ['class' => 'img-main'] ); ?>
                            <?php if ( $hover_image_id && $hover_image_id !== $main_image_id ) : ?>
                                <?php echo wp_get_attachment_image( $hover_image_id, 'medium', false, ['class' => 'img-hover'] ); ?>
                            <?php endif; ?>
                        </span>
                        <h4><?php echo esc_html( get_the_title( $product_id ) ); ?></h4>
                    </a>

                    <!-- Ratings -->                    
					<div class="blog-prod-info-new">
					<?php if ( $rating_count > 0 ) : ?>
						<div class="rating">
							<div class="stars" data-rating="<?php echo esc_attr( $average ); ?>">
								<?php
								for ( $i = 1; $i <= 5; $i++ ) {
									if ( $average >= $i ) {
										echo '<span class="star full">★</span>';
									} elseif ( $average >= ( $i - 0.5 ) ) {
										echo '<span class="star half">★</span>';
									} else {
										echo '<span class="star empty">☆</span>';
									}
								}
								?>
								<?php  
								add_shortcode( 'available_size_reviews_count', function( $atts ) {
									global $product;

									if ( ! $product instanceof WC_Product ) {
										return '';
									}

									$ids = get_available_size_ids_itq( $product );

									if ( empty( $ids ) ) {
										return 0;
									}

									$total_reviews = 0;

									foreach ( $ids as $product_id ) {
										$count = get_comments_number( $product_id );
										$total_reviews += (int) $count;
									}

									return $total_reviews;
								});	?>	
								<span class="review-count">
									(<?php echo do_shortcode('[available_size_reviews_count]'); ?>)									
								</span>
							</div>
							
						</div>
					<?php endif; ?>

                    <!-- Price (handles sale automatically) -->
                    <div class="price">
                        <?php echo $product->get_price_html(); ?>
                    </div>

                    <a class="button shop-now" href="<?php echo esc_url( get_permalink( $product_id ) ); ?>">
                        Shop Now
                    </a>
					</div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
    <?php

    wp_reset_postdata();
    return ob_get_clean();
});
// Helper: combine ratings for products with same base title by Satyendra Kumar
function get_available_size_ids_itq( $product ) {
	$title = str_replace( ' - ', ' – ', $product->get_name() );
	$parts = explode( '–', $title );
	if ( count( $parts ) < 2 ) return [];
	$base_name = trim( $parts[0] );	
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

function itq_custom_checkoutwc_css() {
    if ( ! is_checkout() || is_order_received_page() ) {
        return;
    }

    $css = '
	body.checkoutwc .cfw-continue-to-shipping-btn,
    body.checkoutwc .cfw-secondary-btn:not(.cfw-primary-btn):not(.cfw-quantity-stepper-btn-minus):not(.cfw-quantity-stepper-btn-plus)[type="button"] {
        background: #2987C8 !important;
    }
    body.checkoutwc .cfw-continue-to-shipping-btn:hover {
        background: #2987C8 !important;
    }';
    // This is CheckoutWC's real main stylesheet handle
    wp_add_inline_style( 'checkoutwc', $css );
}
add_action( 'wp_enqueue_scripts', 'itq_custom_checkoutwc_css', 20 );

function itq_force_checkoutwc_button_color() {
    if ( ! is_checkout() || is_order_received_page() ) {
        return;
    }
	if ( ! wc_shipping_enabled() ) {
		return;
	}
	if ( ! is_cart() ) {
		return;
	}

    ?>
    <script>
        (function() {
            function applyStyles() {
                document.querySelectorAll(
                    '.woocommerce-checkout .cfw-continue-to-shipping-btn, ' +
                    '.woocommerce-checkout .checkoutwc ' +
                    '.cfw-secondary-btn:not(.cfw-primary-btn):not(.cfw-quantity-stepper-btn-minus):not(.cfw-quantity-stepper-btn-plus)[type="button"]'
                ).forEach(function(btn) {
                    btn.style.setProperty('background', '#2987C8', 'important');
                });
				document.querySelectorAll(
                    '.cfw-cart-table .cart-item-row .cfw-cart-item-description .cfw-cart-item-title'
                ).forEach(function(el) {
                    el.style.setProperty('line-height', '24px', 'important');
                });
            }
            // Initial apply
            applyStyles();
            // Re-apply on CheckoutWC re-render
            document.addEventListener('cfw_updated_checkout', applyStyles);
            document.addEventListener('DOMContentLoaded', applyStyles);
        })();
    </script>
    <?php
}
add_action( 'wp_footer', 'itq_force_checkoutwc_button_color', 999 );

/* integrate accordion in footer contact links by satyendra */
add_action('wp_footer', function () {
    ?>
    <script>
	document.addEventListener('DOMContentLoaded', function () {
	const headings = document.querySelectorAll('.menu-column.footer-column h5');
	headings.forEach(h5 => {
	h5.addEventListener('click', function () {
	const column = this.closest('.footer-column');
	column.classList.toggle('active');
	});
	});
	});    
    </script>	
    <?php
});
/**
// code ends here by satyendra
*/

/* PDP tab accodion mobile */
add_action('wp_footer', function(){
?>
	<script>
		const tabs = document.querySelectorAll(".tab");
		const tabContents = document.querySelectorAll(".tab-content");

		tabs.forEach(tab => {
		tab.addEventListener("click", () => {
		  tabs.forEach(t => t.classList.remove("active"));
		  tabContents.forEach(c => c.classList.remove("active"));

		  tab.classList.add("active");
		  document.getElementById(tab.dataset.tab).classList.add("active");
		});
		});
		const headers = document.querySelectorAll(".accordion-header");

		headers.forEach(header => {
		header.addEventListener("click", () => {
		  headers.forEach(h => {
			if (h !== header) {
			  h.classList.remove("active");
			  h.nextElementSibling.classList.remove("active");
			}
		  });

		  header.classList.toggle("active");
		  header.nextElementSibling.classList.toggle("active");
		});
		});
	</script>
<?php
});


/* filter mobile */

add_action('wp_footer', function () {
    ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const filtersWrap = document.querySelector('.shop-filters-wrap');

  if (filtersWrap && !filtersWrap.querySelector('.shop-filters-close')) {
    filtersWrap.insertAdjacentHTML(
      'afterbegin',
      '<button type="button" class="shop-filters-close">x</button>'
    );
  }

  document.addEventListener('click', (e) => {
    if (
      e.target.closest('#mobile-filter-toggle') ||
      e.target.closest('.shop-filters-close') ||
      e.target.closest('.facetwp-checkbox')
    ) {
      filtersWrap?.classList.toggle('active');
    }
  });
});




document.addEventListener('DOMContentLoaded', function () {
  const target = document.querySelector('.woocommerce .products-wrapper .facet-sort-wrap');

  if (target) {
    target.insertAdjacentHTML(
      'afterbegin',
      '<div id="mobile-filter-toggle" class="mobile-filter-btn"><i class="fa fa-filter"></i> <span>Filter</span></div>'
    );
  }
});
</script>
    <?php
});

add_action('wp_footer', function () {
?>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const entry = document.querySelector(".layout.interior-content .entry");
    const wrapper = document.querySelector(".layout.interior-content");

    if (entry && entry.textContent.trim().length === 0) {
        wrapper.remove(); // completely removes the section from DOM
    }
});

</script>
<?php	
});

/* mobile login/register button by satyendra 15-04-2026 */
add_action('wp_footer', function () {
?>
<script>
document.addEventListener("DOMContentLoaded", function () {
    var isLoggedIn = <?php echo is_user_logged_in() ? 'true' : 'false'; ?>;
    if (!isLoggedIn) return;
    function forceUpdate() {
        var isMobile = window.matchMedia("(max-width: 768px)").matches;
        if (!isMobile) return;
        var links = document.querySelectorAll('.menu-item-255472 a.nav-link');
        links.forEach(function(link) {
            if (link.textContent.trim().includes('Login')) {
                link.textContent = 'Account';
            }
        });
    }
    // Run multiple times (handles re-render)
    setInterval(forceUpdate, 500);
});
</script>
<?php
});


function deenti_nocache_woo_pages() {
    if (
        function_exists( 'is_checkout' ) && is_checkout() ||
        function_exists( 'is_cart' ) && is_cart() ||
        function_exists( 'is_account_page' ) && is_account_page()
    ) {
        // Tells caching plugins (WP Rocket, W3TC, LiteSpeed, etc.)
        // not to cache this page response.
        if ( ! headers_sent() ) {
            header( 'Cache-Control: no-store, no-cache, must-revalidate, max-age=0' );
            header( 'Pragma: no-cache' );
        }

        // WP Rocket specific
        if ( ! defined( 'DONOTCACHEPAGE' ) ) {
            define( 'DONOTCACHEPAGE', true );
        }

        // W3 Total Cache specific
        if ( ! defined( 'DONOTMINIFY' ) ) {
            define( 'DONOTMINIFY', true );
        }

        // WP Super Cache specific
        if ( ! defined( 'WPSC_SERVE_DISABLED' ) ) {
            define( 'WPSC_SERVE_DISABLED', true );
        }
    }
}
add_action( 'template_redirect', 'deenti_nocache_woo_pages', 1 );


add_action('wp_footer', function() {
    if (is_page() || is_single()) : // or target specific page
?>
<script>
jQuery(function($) {
    var $grid = $('.wpb_image_grid_ul');

    if ($grid.length && typeof $grid.isotope === 'function') {
        
        // Re-layout when images finish loading
        $grid.imagesLoaded(function() {
            $grid.isotope('layout');
        });

        // Also for Nova lazy loader
        $(document).on('novaLazyLoaded', function() {
            $grid.isotope('layout');
        });

        // Safety fallback
        setTimeout(function() {
            $grid.isotope('layout');
        }, 1200);
    }
});
</script>
<?php
    endif;
}, 999);

function custom_funnelkit_checkout_css() {
    // Load CSS on ALL pages first (for testing)
    wp_enqueue_style(
        'custom-checkout-css',
        get_stylesheet_directory_uri() . '/custom-checkout.css',
        [],
        time()
    );
}
add_action('wp_enqueue_scripts', 'custom_funnelkit_checkout_css');


add_action('woocommerce_review_order_before_submit', function () {
    ?>
    <div style="margin-top:15px;">
        <p class="form-row">
            <label class="checkbox">
                <input type="checkbox"
                       name="kl_sms_consent_checkbox"
                       id="kl_sms_consent_checkbox"
                       value="1">
                Sign me up to receive SMS updates and news
                <span class="optional">(optional)</span>
            </label>
        </p>

        <small style="text-align: left;    display: block;">
            By checking this box and entering your phone number above, you consent to receive marketing text messages (such as promotion codes and cart reminders) from DeEnterprises at the number provided, including messages sent by autodialer. Consent is not a condition of any purchase. Message and data rates may apply. Message frequency varies. You can unsubscribe at any time by replying STOP or clicking the unsubscribe link (where available) in one of our messages. View our Privacy Policy https://www.deenterprises.com/privacy-policy/ and Terms of Service https://www.deenterprises.com/privacy-policy/
        </small>
    </div>
    <?php
});
