<?php
/**
 * Styles the actual searchform output by WordPress.
 *
 * @see <https://wphierarchy.com/> WordPress template hierarchy.
 */
?>

<?php $query = get_search_query(); ?>

<form role="search" method="get" class="searchform form-inline" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <div class="form-group">
        <label><span class="sr-only"><?php _e( 'Search for:' ); ?></span>
        <input class="form-control default" type="text" value="<?php echo ( empty( $query ) ) ? '' : $query; ?>"
                name="s" id="s" placeholder="<?php _e( 'Search Site' ); ?>"/></label>
        <span class="input-group-btn">
            <button class="btn search-go" type="submit">
                <i class="fa fa-search"></i>
                <span class="sr-only"> <?php _e( 'Search' ); ?> </span>
            </button>
        </span>
    </div>
</form>