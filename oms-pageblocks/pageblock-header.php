<?php if ( get_field( 'header', get_pageblock_id() ) ) : ?>
    <header class="pageblock-header">
        <?php if ( get_field( 'pre_title', get_pageblock_id() ) ) : ?>
            <div class="pre-title">
                <p class="pre-title"><?php the_field( 'pre_title', get_pageblock_id() ); ?></p>
            </div>
        <?php endif; ?>
        <?php the_field( 'header', get_pageblock_id() ); ?>
    </header>
<?php endif; ?>
