<!-- post -->
<?php
    $type = get_post_type();
    $typeObj = get_post_type_object( $type );
    $typeLabel = esc_html( $typeObj->labels->singular_name );
?>
<div id="post-<?php echo $post->ID; ?>" class="post result result-post">
    <div class="post-content">
        <span class="post-type"><?php echo $typeLabel; ?></span>
        <h3 class="post-title">
            <a href="<?php echo get_permalink(); ?>"><?php echo the_title(); ?></a>
        </h3>
        <div class="excerpt"><?php the_excerpt(); ?></div>
    </div>
</div><!-- post -->