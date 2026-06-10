<?php
/*
 * Template Name: Free Gift Template
 * Description: A custom template for promoting free gifts.
 */

get_header();
?>

<?php
$parent_term = get_term_by('slug', 'free-gift', 'product_cat');

if ($parent_term && !is_wp_error($parent_term)) :
    $child_terms = get_terms([
        'taxonomy'   => 'product_cat',
        'hide_empty' => false,
        'parent'     => $parent_term->term_id,
    ]);

    if (!empty($child_terms)) :
        foreach ($child_terms as $child) :
            ?>
            <div class="container-fluid free-gift-container">
                <div class="layout interior-content">
                  <div id="content" class="main-content">
                    <div class="products-wrapper">
                      <div class="facetwp-template" style="width: 100%">
                        <div id="products-wrapper">
                          <div class="row">
                            <div class="container-fluid">
                              <div class="orbit-woocommerce facetwp-template">
                                  
                                  <!-- Header -->
                                  <div class="free-gift-header">
                                      <h2><?php echo esc_html($child->name); ?></h2>
                                      <?php if (!empty($child->description)) : ?>
                                          <p><?php echo esc_html($child->description); ?></p>
                                      <?php endif; ?>
                                  </div>

                                  <!-- Product List -->
                                  <ul class="products product-loop loop-start-template free-gift-products">
                                      <?php
                                      $products = new WP_Query([
                                          'post_type'      => 'product',
                                          'posts_per_page' => -1,
                                          'tax_query'      => [
                                              [
                                                  'taxonomy' => 'product_cat',
                                                  'field'    => 'term_id',
                                                  'terms'    => $child->term_id,
                                              ],
                                          ],
                                      ]);

                                      if ($products->have_posts()) :
                                          while ($products->have_posts()) : $products->the_post();
                                              global $product;
                                              ?>
                                              <li <?php wc_product_class('', $product); ?>>
                                                  <div class="product--inner">
                                                      <div class="product-image-wrapper">
                                                          <?php echo get_the_post_thumbnail(get_the_ID(), 'woocommerce_thumbnail'); ?>
                                                      </div>

                                                      <div class="product-content-wrapper">
                                                          <span href="<?php the_permalink(); ?>">
                                                              <h2 class="woocommerce-loop-product__title"><?php the_title(); ?></h2>
                                                          </span>
                                                      </div>
                                                  </div>
                                              </li>
                                              <?php
                                          endwhile;
                                          wp_reset_postdata();
                                      else :
                                          ?>
                                          <li><p>No products found in this category.</p></li>
                                      <?php endif; ?>
                                  </ul>

                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
            <?php
        endforeach;
    endif;
endif;

get_footer();
