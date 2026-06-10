<div class="<?php echo get_pageblock_column_class(); ?>">

    <?php if ( $image ) :
        echo wp_get_attachment_image( $image[ 'ID' ], 'page-blocks', FALSE, ['alt' => $image[ 'name' ]] );
    endif; ?>

</div>
