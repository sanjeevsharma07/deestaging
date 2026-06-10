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

                           /* $image_url = isset($image['sizes']['medium']) ? $image['sizes']['medium'] : $image['url']; 
                            $srcset = $image['sizes']['large'] . ' 1024w, ' . $image['sizes']['medium'] . ' 768w, ' . $image['sizes']['thumbnail'] . ' 150w';*/
							
							// $image_url = isset($image['sizes']['medium']) ? $image['sizes']['medium'] : $image['url']; 
							$image_url = $image['url'];//isset($image['sizes']['medium']) ? $image['sizes']['medium'] : $image['url']; 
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
                                    <!--img width="466" height="466" 
                                        src="<--?php echo esc_url($image_url); ?>" 
                                        srcset="<--?php echo esc_attr($srcset); ?>" 
                                        sizes="(max-width: 767px) 100vw, 33vw" 
                                        alt="<--?php echo esc_attr($image['alt']); ?>" 
                                        decoding="async" 
                                        fetchpriority="high" -->
										
										<img width="466" height="466" 
                                        src="<?php echo esc_url($image_url); ?>"                                        
                                        alt="<?php echo esc_attr($image['alt']); ?>" 
                                        decoding="async" 
                                        fetchpriority="high" class="itq-custom-img">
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
                                                        <li <?php wc_product_class( 'custom-product-card', $product ); ?>>

    <?php if ( $product->is_on_sale() ) : ?>
        <span class="custom-sale-badge">Sale!</span>
    <?php endif; ?>

    <a href="<?php the_permalink(); ?>" class="product-image-wrap" >
        <?php
        echo woocommerce_get_product_thumbnail();

        if ( $hover_img ) {
            echo wp_get_attachment_image(
                $hover_img,
                'woocommerce_thumbnail',
                false,
                [ 'class' => 'hover-image' ]
            );
        }
        ?>
    </a>

    <div class="product-info">

        <h2 class="woocommerce-loop-product__title">
		 <a href="<?php the_permalink(); ?>" title="<?php the_title(); ?>">	<?php the_title(); ?></a>
        </h2>
		<div class="product-rating-wrap">
			<?php  
			add_shortcode( 'available_size_reviews_count', function( $atts ) {
				global $product;

				if ( ! $product instanceof WC_Product ) {
					return '';
				}

				$ids = get_available_size_ids_itq( $product );

				if ( empty( $ids ) ) {
					return 0;
				}

				$total_reviews = 0;

				foreach ( $ids as $product_id ) {
					$count = get_comments_number( $product_id );
					$total_reviews += (int) $count;
				}
				if ( $total_reviews === 0 ) {
					return '';
				}else{
					return $total_reviews;
				}
				
			});	?>	
			<?php
			if ( wc_review_ratings_enabled() && $product->get_rating_count() > 0 ) {
				echo wc_get_rating_html( $product->get_average_rating(do_shortcode('[available_size_reviews_count]')) );
					
			}else{?>
				<div class="product-reviews">  
					<span class="product-reviews-star"></span>
				</div>
			<?php
			}			
			?>
			<span class="review-count">
				<?php echo '('. do_shortcode('[available_size_reviews_count]').')'; ?>								
			</span>
			<?php echo '<div class="product-reviews"> 
            <span class="product-reviews-star"></span> 
            <span class="product-reviews-count"></span>
        </div>';
			?>
		</div>		
        <span class="price">
            <?php echo $product->get_price_html(); ?>
        </span>

        <?php if ( $product->is_type( 'simple' ) ) : ?>

            <form class="cart custom-loop-cart"
                  action="<?php echo esc_url( $product->add_to_cart_url() ); ?>"
                  method="post"
                  enctype="multipart/form-data">

                <div class="qty-cart-wrap">

                    <?php
                    woocommerce_quantity_input( [
                        'min_value'   => 1,
                        'max_value'   => $product->get_max_purchase_quantity(),
                        'input_value'=> 1,
                    ], $product );
                    ?>

                    <button type="submit"
                            name="add-to-cart"
                            value="<?php echo esc_attr( $product_id ); ?>"
                            class="button add_to_cart_button">
                        ADD TO CART
                    </button>

                </div>

            </form>

        <?php else : ?>

            <?php woocommerce_template_loop_add_to_cart(); ?>

        <?php endif; ?>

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