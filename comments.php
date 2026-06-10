<div class="comment-count">
    <?php comments_number( 'No Comments', 'Comments (1)', 'Comments (%)' ); ?>
</div>

<div id="comments">
    <?php if ( get_comments_number() != 0 ) : ?>
        <ul class="comment-list">
            <?php wp_list_comments( ['walker' => new Walker_Comment_Ext(), 'reply_text' => 'Reply',] ); ?>
        </ul><!--.comment-list -->
    <?php endif; ?>
</div><!-- #comments -->
<?php
$cargs = [
    'comment_field'       => '<p class="comment-form-comment"><label for="comment">Message*</label><textarea id="comment" name="comment" cols="45" rows="8" aria-required="true"></textarea></p>',
    'title_reply'         => 'Leave a reply',
    'comment_notes_after' => '',
    'id_submit'           => 'comment-submit',
    'class_submit'        => 'comment-submit btn-primary button',
];
comment_form( $cargs );
?>
