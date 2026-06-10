<?php
defined( 'ABSPATH' ) || exit;

global $product;

if ( empty( $product ) || ! $product->is_visible() ) {
    return;
}

$product_id = $product->get_id();
$gallery    = $product->get_gallery_image_ids();
$hover_img  = $gallery[0] ?? '';
?>
<style>
button:not(.reset):not(.navbar-toggler),.woocommerce button:not(.reset):not(.navbar-toggler),{padding: 15px 5px !important; font-weight: 400 !important;}
.custom-product-card button.qty-btn.plus, .custom-product-card button.qty-btn.minus {height:42px !important;padding: 15px 5px !important}
</style>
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
			if ( wc_review_ratings_enabled() && $product->get_rating_count() > 0 ) {
				echo wc_get_rating_html( $product->get_average_rating() );
					
			}
			/*else{	
				$str = '<span class="product-reviews-star" style="font-size:14px;">';
				for ( $i = 1; $i <= 5; $i++ ) {	
						$str .= '<i class="fa-solid fa-star" style="color: #FFBC00"></i>';					
				}
				$str .= '</span>';
				echo $str;
			}	*/		
			?>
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
					return '('.$total_reviews.')';
				}
				
			});	
			if ( wc_review_ratings_enabled() && $product->get_rating_count() > 0 ) {
				?>	
			<span class="review-count">
				<?php echo do_shortcode('[available_size_reviews_count]'); ?>								
			</span>
			<?php
			}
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