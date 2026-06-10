<?php
// Check if user has a specific role
$user_id = wp_get_current_user();
global $global_user_role_array_custom_packaging;

if (  array_intersect( $global_user_role_array_custom_packaging, $user_id->roles ) ) :
    ?>
    <?php do_action( 'wc_product_addon_end', $addon ); ?>

    <div class="clear"></div>
    </div><!-- /.wc-pao-addon-container -->
<?php endif; ?>
