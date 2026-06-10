<div class="<?php echo get_pageblock_column_class(); ?>">

    <?php $image = get_sub_field( 'image', get_pageblock_id() ); ?>

    <?php if ( $image ) :
        echo wp_get_attachment_image( $image[ 'ID' ], 'large-page-block', FALSE, ['alt' => $image[ 'name' ]] );
    endif; ?>

</div>
