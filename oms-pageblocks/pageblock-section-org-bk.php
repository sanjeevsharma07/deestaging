<?php
    $pbId = get_pageblock_id();
    
    $acf_flexible_content = get_field('columns', $pbId);
    $acf_cards_slider = get_field('card_slider', $pbId);
    $layout = get_field('layout', $pbId);
    $card_column_class = "";

    if($layout == 'card_slider'):
        $card_column_class = "pageblock--card_slider";
    endif;

    if($layout == 'product_grid'):
        $product_grid_class = "woocommerce";
    endif;

?>
<section id="pageblock-<?php echo $pbId; ?>"
         class="<?php echo $classes . ($card_column_class ? ' ' . $card_column_class : '') . ($product_grid_class ? ' ' . $product_grid_class : ''); ?>" <?php echo $bg_image; ?>>

    <?php the_pageblock_edit_link(); ?>

    <div class="pageblock-inner">

        <div class="container-fluid">
            <?php the_pageblock_header(); ?>
            <div class="row">

                <?php
                    if('full_width_video' == get_field('layout', $pbId)){
                        echo '<div class="vimeoIframe"><iframe src="https://player.vimeo.com/video/'.get_field('full_width_video_vimeo_id', $pbId).'?byline=0&title=0&portrait=0" width="640" height="360" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe></div>';
                    }elseif($layout == 'card_slider'){
                        foreach ($acf_cards_slider as $card): 
                            $image = $card['image'];
                            $title = $card['title'];
                            $content = $card['content'];
                            $link_type = $card['link_type'];

                            $image_url = isset($image['sizes']['medium']) ? $image['sizes']['medium'] : $image['url']; 
                            $srcset = $image['sizes']['large'] . ' 1024w, ' . $image['sizes']['medium'] . ' 768w, ' . $image['sizes']['thumbnail'] . ' 150w';

                            if ( $link_type === 'post' ) :
                                $link = $card['link'];
                            elseif ( $link_type === 'url' ) :
                                $link = $card['manual_url'];
                            endif;
                        ?>
                        <div class="pageblock-column card col-12 col-md-4"> 
                            <div class="card--inner">
                                <div class="card--image">
                                    <img width="466" height="466" 
                                        src="<?php echo esc_url($image_url); ?>" 
                                        srcset="<?php echo esc_attr($srcset); ?>" 
                                        sizes="(max-width: 767px) 100vw, 33vw" 
                                        alt="<?php echo esc_attr($image['alt']); ?>" 
                                        decoding="async" 
                                        fetchpriority="high">
                                </div>
                                <div class="card--content">
                                    <h3><?php echo esc_html($title); ?></h3>
                                    <div class="card--description">
                                        <?php echo wp_kses_post($content); ?>
                                    </div>

                                    <a href="<?php echo $link; ?>" class="card--link">Shop Now</a>
                                </div>
                        </div>

                            <h3 class="card--title card-bottom-title"><?php echo $title; ?></h3>
                        </div>
                        <?php endforeach; 
                    }elseif($layout == 'product_grid'){
                        $product_grid = get_field($layout, $pbId);
                        $product_ids = $product_grid['products'];
                        $shop_button = $product_grid['button'];
                        ?>
                        <div id="products-wrapper">
                            <div class="row">
                                <div class="container-fluid">
                                    <div class="row layout--left">
                                        <div class="orbit-woocommerce facetwp-template">
                                            <ul class="products product-loop loop-start-template">
                                                <?php
                                                foreach ($product_ids as $index => $product_id) {
                                                    $product = wc_get_product($product_id);
                                                    if (!$product) continue;

                                                    $post_object = get_post($product_id);
                                                    setup_postdata($GLOBALS['post'] =& $post_object);

                                                    if ($product->is_type('simple')) {
                                                        ?>
                                                        <!-- SIMPLE PRODUCT HTML -->
                                                        <li <?php wc_product_class('', $product); ?>>
                                                            <div class="product--inner">
                                                                <div class="product-image-wrapper">
                                                                    <div class="overlay">
                                                                        <form class="cart simple-product-cart" action="?add-to-cart=<?php echo esc_attr($product_id); ?>" method="post" enctype="multipart/form-data">
                                                                            <div class="quantity">
                                                                                <input type="number" name="quantity" value="1" class="input-text qty text" min="1" step="1">
                                                                            </div>
                                                                            <button type="submit" class="single_add_to_cart_button button alt simple-product-add-to-cart">
                                                                                Add to Cart
                                                                            </button>
                                                                        </form>
                                                                        <a href="<?php echo esc_url(get_permalink($product_id)); ?>" class="button product-details-button">
                                                                            Product Details
                                                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                                                                <path fill="#ffffff" d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z"/>
                                                                            </svg>
                                                                        </a>
                                                                    </div>
                                                                    <?php echo $product->get_image(); ?>
                                                                </div>
                                                                <div class="product-content-wrapper">
                                                                    <a href="<?php the_permalink(); ?>"><h2 class="woocommerce-loop-product__title"><?php the_title(); ?></h2></a>
                                                                    <span class="price"><?php echo $product->get_price_html(); ?></span>
                                                                    <a href="?add-to-cart=<?php echo esc_attr($product_id); ?>" data-quantity="1" class="button product_type_simple add_to_cart_button ajax_add_to_cart" data-product_id="<?php echo esc_attr($product_id); ?>">
                                                                        Add to cart
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </li>
                                                        <?php
                                                    } elseif ($product->is_type('variable')) {
                                                        ?>
                                                        <!-- VARIABLE PRODUCT HTML -->
                                                        <li <?php wc_product_class('', $product); ?>>
                                                            <div class="product--inner">
                                                                <div class="product-image-wrapper">
                                                                    <div class="overlay">
                                                                        <a href="<?php echo esc_url(get_permalink($product_id)); ?>" class="button">Choose Options</a>
                                                                    </div>
                                                                    <?php echo $product->get_image(); ?>
                                                                </div>
                                                                <div class="product-content-wrapper">
                                                                    <a href="<?php the_permalink(); ?>"><h2 class="woocommerce-loop-product__title"><?php the_title(); ?></h2></a>
                                                                    <span class="price"><?php echo $product->get_price_html(); ?></span>
                                                                    <a href="<?php echo esc_url(get_permalink($product_id)); ?>" class="button product_type_variable add_to_cart_button">
                                                                        Select options
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </li>
                                                        <?php
                                                    }
                                                }
                                                wp_reset_postdata();
                                                ?>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <?php
                                if (!empty($shop_button) && !empty($shop_button['url'])) {
                                    $button_url = esc_url($shop_button['url']);
                                    $button_title = esc_html($shop_button['title'] ?? 'Shop');
                                    $button_target = $shop_button['target'] ? esc_attr($shop_button['target']) : '_self';
                                    ?>
                                    <a class="button btn-primary" href="<?php echo $button_url; ?>" target="<?php echo $button_target; ?>">
                                        <?php echo $button_title; ?>
                                    </a>
                                    <?php
                                }
                                ?>
                            </div>
                        </div>

                        <?php

                    }elseif($layout == 'faqs'){
                        $faqBlock = get_field('faqs', $pbId);
                        if ($faqBlock) :
                                $title = $faqBlock['title'];
                                $subtitle = $faqBlock['subtitle'];
                                $description = $faqBlock['description'];
                                $faqs = $faqBlock['faqs'];
                        ?>

                        <div class="col-lg-12 faq-section">
                            <?php if ($title): ?>
                                <h2><?php echo esc_html($title); ?></h2>
                            <?php endif; ?>

                            <?php if ($subtitle): ?>
                                <div class="subtitle">
                                    <h3><?php echo esc_html($subtitle); ?></h3>
                                </div>
                            <?php endif; ?>

                            <?php if ($description): ?>
                                <div class="faq-description"><?php echo wp_kses_post($description); ?></div>
                            <?php endif; ?>

                            <?php if (!empty($faqs)): ?>
                                <div class="faq-list">
                                    <?php foreach ($faqs as $faq): ?>
                                        <div class="faq-item">
                                            <h4 class="faq-question" aria-expanded="false">
                                                <?php echo esc_html($faq['question']); ?>
                                            </h4>
                                            
                                            <div class="faq-answer">
                                                <?php echo wp_kses_post($faq['answer']); ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                        </div>
                        <?php
                        endif;
                    }else{
                        the_pageblock_columns();
                    }
                ?>

            </div> <!-- .row -->
        </div> <!-- .container-fluid -->

    </div> <!-- /.pageblock__inner -->

</section> <!-- <?php echo $classes; ?> -->
<!-- pageblock-section.php -->