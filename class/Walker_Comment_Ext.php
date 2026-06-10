<?php

/**
 * HTML comment list class.
 *
 * @author Chris LaFrombois <chrisl@orbitmedia.com>
 * @uses   Walker
 * @since  2.7.0
 */
class Walker_Comment_Ext extends Walker_Comment {

    /**
     * Output a single comment.
     *
     * @access protected
     * @since  3.6.0
     * @see    wp_list_comments()
     * @param object $comment Comment to display.
     * @param int    $depth   Depth of comment.
     * @param array  $args    An array of arguments.
     */
    protected function comment( $comment, $depth, $args ) {

        if ( 'div' == $args[ 'style' ] ) {
            $tag       = 'div';
            $add_below = 'comment';
        } else {
            $tag       = 'li';
            $add_below = 'div-comment';
        }

        ?>

        <<?php echo $tag; ?> <?php comment_class( $this->has_children ? 'parent' : '' ); ?> id="comment-<?php comment_ID(); ?>">

        <?php if ( 'div' != $args[ 'style' ] ) : ?>
            <div id="div-comment-<?php comment_ID(); ?>" class="comment-body">
        <?php endif; ?>

        <div class="comment-wrap">

            <div class="comment-left-column">
                <?php echo get_avatar( $comment, 70 ); ?>
            </div><!-- .comment-left-column -->

            <div class="comment-right-column">

                <div class="comment-meta commentmetadata">
                    <span class="comment-author-name">
                        <span><?php printf( __( '<cite class="fn">%s</cite>' ), get_comment_author() ); ?></span> on
                    </span>
                    <span class="comment-date">
                        <?php printf( __( '%1$s' ), get_comment_date( 'n/j/y' ) ); ?>
                    </span>
                    <?php edit_comment_link( __( '(Edit)' ), '&nbsp;&nbsp;', '' ); ?>
                </div> <!-- .comment-meta.commentmetadata -->

                <?php if ( '0' == $comment->comment_approved ) : ?>
                    <em class="comment-awaiting-moderation"><?php _e( 'Your comment is awaiting moderation.' ) ?></em>
                    <br/>
                <?php endif; ?>

                <?php
                comment_text(
                    get_comment_id(), array_merge( $args,
                        [
                            'add_below' => $add_below,
                            'depth'     => $depth,
                            'max_depth' => $args[ 'max_depth' ],
                        ]
                    )
                );
                ?>

                <?php
                comment_reply_link( array_merge( $args, [
                    'add_below'  => $add_below,
                    'reply_text' => 'Reply',
                    'depth'      => $depth,
                    'max_depth'  => $args[ 'max_depth' ],
                    'before'     => '<div class="comment-reply">',
                    'after'      => '</div>',
                ] ) );
                ?>

            </div> <!-- .comment-right-column -->
        </div> <!-- .comment-wrap -->

        <?php if ( 'div' != $args[ 'style' ] ) : ?>
            </div> <!-- .comment-body -->
        <?php endif; ?>

        <?php
    } // End comment()
} // End Class
?>