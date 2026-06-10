<!-- FOOTER -->
<footer class="site-footer">
    <div class="footer-top">
        <div class="container-fluid">
            <div class="row">
                <div class="open-content-column footer-column">
                    <h5><?php echo get_field( 'footer_open_content_header', 'options' ); ?></h5>
                    <?php echo get_field( 'footer_open_content', 'options' ); ?>
                </div>
                <div class="menu-column footer-column">
                    <h5><?php echo get_field( 'footer_menu_header', 'options' ); ?></h5>
                    <?php wp_nav_menu( [
                        'theme_location'  => 'footer-menu',
                        'container_class' => '',
                        'container_id'    => 'footer-menu',
                        'depth'           => 1,
                    ] ); ?>
                </div>
                <div class="newsletter-column footer-column">
                    <h4><?php echo get_field( 'footer_newsletter_header', 'options' ); ?></h4>
                    <?php echo get_field( 'footer_newsletter_content', 'options' ); ?>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container-fluid">
            <div class="row">
                <div class="copyright">
                    <p class="blog-info">&copy; <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?></p>
                    <div class="copyright-menu">
                        <?php wp_nav_menu( [
                            'theme_location'  => 'copyright-menu',
                            'container_class' => '',
                            'container_id'    => 'copyright-menu',
                            'depth'           => 1,
                        ] ); ?>
                    </div>
                </div>
                <div class="social-media">
                    <?php if ( get_field( 'social_media', 'option' ) ) : ?>
                        <ul>
                            <?php while ( has_sub_field( 'social_media', 'option' ) ) : ?>
                                <li>
                                    <a href="<?php echo get_sub_field( 'link' ); ?>" target="_blank">
                                        <span aria-hidden="true"><?php echo get_sub_field( 'icon' ); ?></span>
                                        <span class="sr-only"><?php echo get_sub_field( 'name' ); ?></span>
                                    </a>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <div class="back-to-top">
        <p>
            <a href="#"><?php _e( 'Back to top', 'orbitmedia' ); ?></a>
        </p>
    </div>
</footer> <!-- /.site-footer -->

<?php wp_footer(); ?>

<div id="menu-blur"></div><!-- /menu-blur -->

</body>
</html>
