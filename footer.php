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
<script>
(function () {

  function initCarousel(carousel) {
    const slides = carousel.querySelectorAll('.testimonial');
    const dotsBox = carousel.querySelector('.testimonial-dots');
    if (!slides.length || !dotsBox) return;

    let index = 0, timer;

    // Create dots once
    if (!dotsBox.children.length) {
      slides.forEach((_, i) => {
        const dot = document.createElement('button');
        dot.onclick = () => show(i);
        dotsBox.appendChild(dot);
      });
    }

    const dots = dotsBox.querySelectorAll('button');

    function show(i) {
      slides.forEach(s => s.classList.remove('active'));
      dots.forEach(d => d.classList.remove('active'));
      slides[i].classList.add('active');
      dots[i].classList.add('active');
      index = i;
    }

    function next() {
      show((index + 1) % slides.length);
    }

    show(0);

    timer = setInterval(next, 4000);

    carousel.addEventListener('mouseenter', () => clearInterval(timer));
    carousel.addEventListener('mouseleave', () => {
      timer = setInterval(next, 4000);
    });
  }

  // Init ONLY when visible
  function observeCarousels() {
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          initCarousel(entry.target);
          observer.unobserve(entry.target);
        }
      });
    });

    document.querySelectorAll('.testimonial-carousel').forEach(c => {
      observer.observe(c);
    });
  }

  // Run AFTER everything else
  if ('requestIdleCallback' in window) {
    requestIdleCallback(observeCarousels);
  } else {
    window.addEventListener('load', observeCarousels);
  }

})();
</script>
<?php wp_footer(); ?>

<div id="menu-blur"></div><!-- /menu-blur -->

</body>
</html>
