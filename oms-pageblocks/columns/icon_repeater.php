<div class="<?php echo get_pageblock_column_class(); ?>">

    <?php $icons = get_sub_field( 'icon_repeater', get_pageblock_id() ); ?>
    <?php if ( $icons ) :
        foreach ( $icons as $icon_row ) : ?>
            <div class="icon-row">
                <div class="icon-row--image">
                    <?php echo wp_get_attachment_image( $icon_row[ 'icon' ][ 'ID' ], 'thumbnail', FALSE, ['alt' => $icon_row[ 'icon' ][ 'name' ]] ); ?>
                </div><!-- /image -->
                <div class="icon-row--description">
                    <?php echo $icon_row[ 'description' ]; ?>
                </div><!-- /description -->
            </div><!-- /icon-row -->

        <?php
        endforeach;
    endif; ?>

</div><!-- /<?php echo get_pageblock_column_class(); ?> -->
