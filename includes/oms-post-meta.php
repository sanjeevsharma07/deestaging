<?php
if ( ! function_exists( 'oms_hide_unneeded_profile_fields' ) ) :
    function oms_hide_unneeded_profile_fields( $contactmethods ) {

        unset( $contactmethods['aim'] );
        unset( $contactmethods['jabber'] );
        unset( $contactmethods['yim'] );
        unset( $contactmethods['googleplus'] );
        unset( $contactmethods['twitter'] );
        unset( $contactmethods['facebook'] );

        return $contactmethods;

    }

    add_filter( 'user_contactmethods', 'oms_hide_unneeded_profile_fields' );

endif;


/**
 * Outputs the addThis sharing buttons.
 *
 * @param string $pub_id Site specific AddThis id.
 * @param string $link   The current page URL.
 * @param string $title  Title of the page to pass to AddThis.
 * @param bool   $echo   Do we want this to echo out or just return.
 *
 * @return string HTML and JS.
 *                       Chris LaFrombois <chrisl@orbitmedia.com>
 */
function add_this_sharing( $pub_id = '', $link = '', $title = '', $echo = TRUE ) {

	wp_enqueue_script( 'addThis', '//s7.addthis.com/js/300/addthis_widget.js#pubid=' . $pub_id, 'jquery', FALSE, FALSE );

	$share = '
        <div class="addthis-toolbox" addthis:url="' . $link . '" addthis:title="' . $title . '">
            <div class="custom-images">
                <a class="addthis_button_facebook"><i class="fab fa-facebook-square facebook"></i></a>
                <a class="addthis_button_twitter"><i class="fab fa-twitter-square twitter"></i></a>
                <a class="addthis_button_linkedin"><i class="fab fa-linkedin linkedin"></i></a>
                <a class="addthis_button_pinterest_share" title="Send to Pinterest"><i class="fab fa-pinterest-square pinterest"></i></a>
                <a class="addthis_button_email"><i class="fas fa-envelope-square email"></i></a>
            </div>
        </div>
    ';

	return $share;
}

/**
 * Get only the first term of a post.
 *
 * @param string $taxonomy What taxonomy to fetch.
 * @param string $field    What field.
 *
 * @return array|bool|false|mixed|WP_Error
 */
function orbitmedia_first_term( $taxonomy, $field ) {
	$terms = get_the_terms( get_the_ID(), $taxonomy );

	if ( empty( $terms ) || is_wp_error( $terms ) ) {
		return FALSE;
	}

	// If there's only one term, use that.
	if ( 1 === count( $terms ) ) {
		$term = $terms;
	} else {
		$term = array_shift( $terms );
	}

	// Output.
	if ( $field && isset( $term->$field ) ) {
		return FALSE;
	} else {
		return $term;
	}
}

/**
 * Outputs the share this.
 *
 * @return string
 * @author Andi Ruggles <andi@orbitmedia.com>
 */
function oms_share() {
	if ( function_exists( 'add_this_sharing' ) ) :
		$share = '
        <div class="share-wrapper">
            <div class="share-title">
                <h3>Share This</h3>
            </div><!-- .shareTitle -->
            ' . add_this_sharing( '', get_permalink(), get_the_title() ) . '
            <div class="clearfix"></div>
        </div><!-- shareWrapper -->';

		echo $share;
	endif;

	return FALSE;
}

add_action( 'oms_share_output', 'oms_share' );

/**
 * Outputs the post/page author bio. Information is pulled from the WordPress user.
 *
 * @return string
 * @author Andi Ruggles <andi@orbitmedia.com>
 */
function oms_author_bio() {
	$author_id         = get_the_author_meta( 'ID' ); // Author ID.
	$author_image      = get_field( 'author_image', 'user_' . $author_id ); // Get image array.
	$author_image_html = '';

	if ( ! empty( $author_image ) ) :
		$author_image_html .= '
        <div class="author-image">
            ' . orbitmedia_format_image( $author_image[ 'id' ], get_the_author_meta( 'display_name', $author_id ), '', 'thumbnail' ) . '
        </div>
        ';
	endif;

	$bio = '
    <div class="author-bio">
        <div class="row">
            ' . $author_image_html . '
            <div class="author-info">
                <h5>' . get_the_author() . '</h5>
                ' . get_field( 'author_bio', 'user_' . $author_id ) . '
            </div><!-- .author-info -->
        </div>
    </div><!-- .author-bio -->
    ';

	echo $bio;

	return FALSE;
}

add_action( 'oms_author_output', 'oms_author_bio' );

/**
 * Formats the post/page meta.
 *
 * @author Andi Ruggles <andi@orbitmedia.com>
 */
function oms_post_meta() {

	$post_date     = '<div class="post-date"><span class="fa-calendar"></span> ' . get_the_time( 'F j, Y' ) . '</div>';
	// $post_author   = '<div class="post-author">By ' . oms_get_the_author_posts_link() . '</div>';
	$post_category = oms_get_the_categories( ', ' );

	$meta_arr = [ $post_date, $post_category ];

	$meta_html = '
        <div class="post-meta">
            ' . implode( '<span class="delimiter">/</span>', $meta_arr ) . '
        </div><!-- #postMeta -->
    ';

	echo $meta_html;
}

add_action( 'oms_post_meta_output', 'oms_post_meta' );

/**
 * Functions as a the_category that returns instead of prints.
 *
 * @param string $separator What to use as a separator.
 *
 * @return string
 * @author Andi Ruggles <andi@orbitmedia.com>
 */
function oms_get_the_categories( $separator ) {
	$categories = get_the_category();
	$output     = '';

	if ( ! empty( $categories ) ) :
		foreach ( $categories as $category ) :
			$output .= '<a href="' . get_the_permalink( get_option( 'page_for_posts' ) ) . '?fwp_blog_categories=' . $category->slug . '" title="' . esc_attr( sprintf( __( 'View all posts in %s', 'textdomain' ), $category->name ) ) . '">' . esc_html( $category->name ) . '</a>' . $separator;
		endforeach;

		$categories_html = '<div class="post-categories">' . trim( $output, $separator ) . '</div>';

		return $categories_html;

	endif;

	return FALSE;
}

/**
 * Gets the link to the author's posts in the loop.
 *
 * @return string
 * @author Andi Ruggles <andi@orbitmedia.com>
 */
function oms_get_the_author_posts_link() {
	$return = '<a href="' . get_author_posts_url( get_the_author_meta( 'ID' ), get_the_author_meta( 'user_nicename' ) ) . '">' . get_the_author() . '</a>';

	return $return;
}
