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

        if ( ! empty( $buttons ) ) :
            foreach ( $buttons as $button ) {
                $button_container .= '<a href="' . $button[ 'button_link' ] . '" class="' . $button[ 'button_type' ] . '">' . $button[ 'button_text' ] . '</a>';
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
function remove_css_js_ver( $src ) {
    if ( strpos( $src, '?ver=' ) ) {
        $src = remove_query_arg( 'ver', $src );
    }

    return $src;
}

//add_filter( 'style_loader_src', 'remove_css_js_ver', 10, 2 );
add_filter( 'script_loader_src', 'remove_css_js_ver', 10, 2 );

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