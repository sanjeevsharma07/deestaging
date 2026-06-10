<div class="<?php echo get_pageblock_column_class(); ?> col-12 col-md-4">

    <?php
    $image   = get_sub_field( 'image', get_pageblock_id() );
    $title   = get_sub_field( 'title', get_pageblock_id() );
    $content = get_sub_field( 'text', get_pageblock_id() );
    $link_type = get_sub_field( 'link_type', get_pageblock_id() );

    if ( $link_type === 'post' ) :
        $link = get_sub_field( 'link', get_pageblock_id() );
    elseif ( $link_type === 'url' ) :
        $link = get_sub_field( 'manual_url', get_pageblock_id() );
    endif;

    ?>

    <?php if ( $image ) : ?>
        <?php if ( $link_type !== 'none' ) : ?>
            <a class="card--inner" href="<?php echo $link; ?>">
        <?php else : ?>
            <div class="card--inner no-link">
        <?php endif; ?>
                <div class="card--image">
                    <?php echo wp_get_attachment_image( $image[ 'ID' ], 'card-page-blocks', FALSE, ['alt' => $image[ 'name' ]] ); ?>
                </div><!-- /card--image -->

                <div class="card--content">
                    <h3 class="card--title"><?php echo $title; ?></h3>
                    <?php echo $content; ?>
                </div><!-- /card--content -->
        <?php if ( $link_type === 'none' ) : ?>
            </div><!-- /card-inner -->
        <?php else : ?>
            </a><!-- /card-inner -->
        <?php endif; ?>
    <?php endif; ?>
</div><!-- /<?php echo get_pageblock_column_class(); ?> -->
