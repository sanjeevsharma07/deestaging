<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=EDGE"/>
    <meta charset="<?php bloginfo( 'charset' ); ?>"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
    if ( ! function_exists( '_wp_render_title_tag' ) ) :
        function theme_slug_render_title() {
            ?>
            <title><?php wp_title( '|', TRUE, 'right' ); ?></title>
            <?php
        }
        add_action( 'wp_head', 'theme_slug_render_title' );
    endif;
    ?>
    <link rel="shortcut icon" href="<?php echo site_url(); ?>/wp-content/themes/orbit-media-bootstrap4/resources/favicons/favicon.ico"/>
    <link rel="profile" href="http://gmpg.org/xfn/11"/>
    <link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>"/>
    <?php
    if ( is_singular() && get_option( 'thread_comments' ) ) :
        wp_enqueue_script( 'comment-reply' );
    endif;
    wp_head();
    ?>
</head>
<body <?php body_class( is_page_template('template-free-gift.php') ? 'woocommerce' : '' ); ?>>

<?php if ( function_exists( 'gtm4wp_the_gtm_tag' ) ) gtm4wp_the_gtm_tag(); ?>

<script type="text/javascript">document.querySelector('body').classList.add('has_js');</script>

<!-- Skip link for Accessibility -->
<div id="skip" class="sr-only sr-only-focusable">
    <a href="<?php echo esc_url( wp_unslash( $_SERVER[ 'REQUEST_URI' ] ) ); ?>#content"><?php _e( 'Skip to Main Content', 'orbitmedia' ); ?></a>
</div>

<div id="searchform-mobile">
    <button class="close-search" ><span class="sr-only">Close Search Box</span></button>
    <div class="search-overlay"></div>
    <?php get_search_form(); ?>
</div> <!-- /#searchform-mobile -->

<?php global $woocommerce; ?>
<header class="site-header" role="banner">
    <div class="site-header-top">
        <div class="container-fluid">
			<!--
			/* code block commented as per the requirement on design change ITQ */
            <div class="free-shipping">
                <i class="fas fa-truck"></i> Free Shipping for orders over $99!
            </div>
            <div class="phone">
                <i class="fas fa-phone-alt"></i> Call (800) 433-4630
            </div>
			-->

	        <?php wp_nav_menu( [
		        'theme_location' => 'top-right-menu',
		        'container'      => FALSE,
		        'menu_class'     => 'menu top-right-menu',
		        'fallback_cb'    => 'WP_Bootstrap_Navwalker::fallback',
		        'walker'         => new WP_Bootstrap_Navwalker(),
	        ] ); ?>
            <?php
            // If WooCommerce is enabled, output WooCommerce Header.
            if ( class_exists( 'WooCommerce' ) ) : ?>
                <ul id="ecommerce">
                    <?php if ( is_user_logged_in() ) { ?>
                        <li>
                            <a href="<?php echo get_permalink( get_option( 'woocommerce_myaccount_page_id' ) ); ?>" title="<?php _e( 'My Account', 'woothemes' ); ?>">
                                <i class="fas fa-user"></i> <span><?php _e( 'Account', 'woothemes' ); ?></span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo get_permalink( get_option( 'woocommerce_myaccount_page_id' ) ) . 'orders/'; ?>" title="<?php _e( 'Repeat Order', 'woothemes' ); ?>">
                                <i class="fas fa-sync-alt"></i> <span><?php _e( 'Repeat Order', 'woothemes' ); ?></span>
                            </a>
                        </li>
                    <?php } else { ?>
                        <li>
                            <a href="<?php echo get_permalink( get_option( 'woocommerce_myaccount_page_id' ) ); ?>" title="<?php _e( 'Login / Register', 'woothemes' ); ?>">
                                <i class="fas fa-user"></i> <span><?php _e( 'Login / Register', 'woothemes' ); ?></span>
                            </a>
                        </li>
                    <?php } ?>
                </ul>
            <?php endif; ?>
        </div> <!-- /.container-fluid -->
    </div> <!-- /.site-header__top -->

    <div class="site-header-bottom">
        <div class="container-fluid">
            <nav class="navbar navbar-expand-lg">
                <?php
                    // Logo
                    $custom_logo_id = get_theme_mod( 'custom_logo' );
                    $logo = wp_get_attachment_image_src( $custom_logo_id , 'full' );
                    if ( has_custom_logo() ) :
                ?>

                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="navbar-brand" rel="home"><img src="<?php echo esc_url( $logo[0] ); ?>" alt="<?php bloginfo( 'name' ); ?>"/></a>

                <?php endif; ?>

                <!-- <div class="navbar-toggle-container">
                    <button class="search button mobile">
                        <i class="fa-regular fa-magnifying-glass"></i>
                        <span class="sr-only"><?php //_e( 'Toggle Dropdown' ); ?></span>
                    </button>
                    <a class="cart cfw-side-cart-open-trigger cfw-side-cart-floating-button-anchor mobile" href="<?php //echo esc_url(wc_get_cart_url()); ?>" title="<?php //_e('View your shopping cart', 'woothemes'); ?>">
                        <?php //if (  wc()->cart->get_cart_contents_count() > 0  ) : ?>
                            <div class="cart--count">
                                <?php //echo wc()->cart->get_cart_contents_count(); ?>
                            </div>
                        <?php //endif; ?>
                        <i class="fa-regular fa-cart-shopping"></i>
                        <span class="sr-only"><?php //_e( 'Open Shopping Cart' ); ?></span>
                    </a>
                    <button class="navbar-toggler collapse-to-ex" type="button"
                            data-toggle="collapse" data-target="#primary-nav-mobile"
                            aria-controls="primary-nav-mobile" aria-expanded="false"
                            aria-label="<?php //_e( 'Toggle navigation', 'orbitmedia' ); ?>">
                        <span class="bar top"></span>
                        <span class="bar middle"></span>
                        <span class="bar bottom"></span>
                    </button>  /.navbar-toggler -->
                <!--</div> -->
                <div id="primary-nav" class="justify-content-md-end" style="display: flex !important;">
	                <?php wp_nav_menu( [
		                'theme_location' => 'primary-menu',
		                //'container'      => TRUE,
		                'container_id'   => 'primary-menu-container-mm',
		                'menu_class'     => 'menu navbar-nav',
		                'fallback_cb'    => 'WP_Bootstrap_Navwalker::fallback',
		                'walker'         => new WP_Bootstrap_Navwalker(),
	                ] ); ?>
                    <button class="search button desktop">
                        <i class="fa-regular fa-magnifying-glass"></i>
                        <span class="sr-only"><?php _e( 'Toggle Dropdown' ); ?></span>
                    </button>
                    <a class="cart cfw-side-cart-open-trigger cfw-side-cart-floating-button-anchor" href="<?php echo esc_url(wc_get_cart_url()); ?>" title="<?php _e('View your shopping cart', 'woothemes'); ?>">
                        <?php if (  wc()->cart->get_cart_contents_count() > 0  ) : ?>
                            <div class="cart--count">
                                <?php echo wc()->cart->get_cart_contents_count(); ?>
                            </div>
                        <?php endif; ?>
                        <i class="fa-regular fa-cart-shopping"></i>
                        <span class="sr-only"><?php _e( 'Open Shopping Cart' ); ?></span>
                    </a>
                    <button class="navbar-toggler collapse-to-ex" type="button"
                            data-toggle="collapse" data-target="#primary-nav-mobile"
                            aria-controls="primary-nav-mobile" aria-expanded="false"
                            aria-label="<?php _e( 'Toggle navigation', 'orbitmedia' ); ?>">
                        <span class="bar top"></span>
                        <span class="bar middle"></span>
                        <span class="bar bottom"></span>
                    </button>
                </div><!-- /#primary-nav -->
                <div id="primary-nav-mobile" class="collapse navbar-collapse">
                    <div id="searchform-mobile" class="">
                        <?php get_search_form(); ?>
                    </div> <!-- /#mobile-search -->
                    <?php wp_nav_menu( [
                        'theme_location' => 'primary-menu-mobile',
                        'container'      => FALSE,
                        'menu_class'     => 'menu navbar-nav',
                        'fallback_cb'    => 'WP_Bootstrap_Navwalker::fallback',
                        'walker'         => new WP_Bootstrap_Navwalker(),
                    ] ); ?>
                    <?php if ( is_user_logged_in() ) : ?>
                    <?php wp_nav_menu( [
                        'theme_location' => 'account-menu-mobile',
                        'container'      => FALSE,
                        'menu_class'     => 'menu account-menu-mobile navbar-nav d-block d-lg-none',
                        'fallback_cb'    => 'WP_Bootstrap_Navwalker::fallback',
                        'walker'         => new WP_Bootstrap_Navwalker(),
                    ] ); ?>
                    <?php endif; ?>
	                <?php wp_nav_menu( [
		                'theme_location' => 'top-right-menu',
		                'container'      => FALSE,
		                'menu_class'     => 'menu top-right-menu-mobile navbar-nav d-block d-lg-none',
		                'fallback_cb'    => 'WP_Bootstrap_Navwalker::fallback',
		                'walker'         => new WP_Bootstrap_Navwalker(),
	                ] ); ?>
                    <div class="phone-mobile">
                        <a href="tel:+18004334630" class="phone-mobile__button">
                            <i class="fas fa-phone-alt"></i> Call (800) 433-4630
                        </a>
                    </div>
                    <button type="button" class="d-block d-lg-none navbar-toggle-close" data-toggle="collapse" data-target="#primary-nav-mobile">
                        <i class="far fa-angle-up"></i> <?php _e( 'Close', 'orbitmedia' ); ?> <i class="far fa-angle-up"></i>
                    </button>
                </div> <!-- /#primary-nav-mobile -->
            </nav> <!-- /.navbar -->
        </div> <!-- /.container-fluid -->
        <div id="mega-menu-position">
            <div class="container-fluid"></div>
        </div>
    </div> <!-- /.site-header__bottom -->

</header> <!-- /.site-header -->
<?php
if ( is_active_sidebar('custom-location-widget') ) {
    dynamic_sidebar('custom-location-widget');
}
?>

<style>
.itqRowUPS{background:#0c3449;color:#fff;padding:16px 0;font-size:14px;height:50px;}
.usp-wrapper {display:flex;justify-content:space-between;align-items:center;max-width:1380px;margin:auto;overflow:hidden;}
.usp-item {white-space:nowrap;}
.usp-wrapper a.usp-item{color:#ffffff !important;text-decoration:none;}.usp-wrapper a.usp-item:hover{color:#fff;text-decoration:underline;}
@media (max-width: 952px) {
	.usp-wrapper {justify-content:center;position:relative;}
    .usp-item { display:none;width:100%;text-align:center;}
    .usp-item.active {display:block;}	.
}

</style>

<?php // get_template_part( 'partials/content', 'submenu' ); ?>

<?php echo orbitmedia_header_image(); ?>
