<?php
/**
 * Discount table
 *
 * This template can be overridden by copying it to yourtheme/advanced_woo_discount_rules/discount_table.php.
 *
 * HOWEVER, on occasion Discount rules will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 */
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if ( ! empty( $ranges ) && ! empty( $woocommerce ) ) :
    if ( $ranges[ 'layout' ][ 'type' ] === 'advanced' ) :

        $i = 0;
        $existing_rule_id = 0;
        $tag_opened = false;

        /* This have been added from v2.3.9 */
        if ( ! did_action( 'advanced_woo_discount_rules_before_display_discount_bar' ) ) {
            do_action( 'advanced_woo_discount_rules_before_display_discount_bar' );
            ?>
            <style>
                .awdr_discount_bar {
                    padding: 10px;
                    margin-bottom: 10px;
                    border-radius: 4px;
                }
            </style>
            <?php
        }
        foreach ( $ranges as $key => $badge_settings ) :
            if ( $key !== 'layout' ) :
                $current_rule_id = isset( $badge_settings[ 'rule_id' ] ) ?? $badge_settings[ 'rule_id' ];
                $badge_bg_color = ! empty( $badge_settings[ 'badge_bg_color' ] ) ? $badge_settings[ 'badge_bg_color' ] : false;
                $badge_text_color = ! empty( $badge_settings[ 'badge_text_color' ] ) ? $badge_settings[ 'badge_text_color' ] : false;
                $badge_text = ! empty( $badge_settings[ 'badge_text' ] ) ? htmlspecialchars_decode( $badge_settings[ 'badge_text' ] ) : false;

                if ( $current_rule_id !== $existing_rule_id ) :
                    $tag_opened = true;
                    if ( $existing_rule_id !== 0 ) : ?>
                        </div>
                        <?php
                    endif;
                    $existing_rule_id = $current_rule_id;
                    ?>

                    <div class="awdr_discount_bar awdr_row_<?php echo esc_attr( $i ); ?>" style="<?php if ( $badge_bg_color ) {
                        echo "background-color:" . esc_attr( $badge_bg_color ) . ';';
                    }
                    if ( $badge_text_color ) {
                        echo "color:" . esc_attr( $badge_text_color ) . ';';
                    } ?>">
                    <?php endif; ?>
                <div class="awdr_discount_bar_content">
                    <?php echo $badge_text; ?>
                </div>
                <?php
                $i++;
            endif;
        endforeach;
        if ( $tag_opened ) : ?>
            </div>
        <?php
        endif;
    elseif ( $ranges[ 'layout' ][ 'type' ] === 'default' ) :

        if ( isset( $ranges[ 'layout' ][ 'bulk_variant_table' ] ) && $ranges[ 'layout' ][ 'bulk_variant_table' ] === "default_variant_empty" ) :
            ?>

            <div class="awdr-bulk-customizable-table"></div><?php
        else :

            $tbl_discount_text = $base::$config->getConfig( 'table_discount_column_name', 'Discount' );
            $tbl_range_text = $base::$config->getConfig( 'table_range_column_name', 'Range' );
            ?>

            <div class="wdr_table_content_advance_con">
                <div class="wdr_table_content_advance_item section-title">
                    <h3 class="section-title-default discount-table-advance-template"><?php _e( 'Bulk Pricing Discount' ); ?></h3>
                </div>

                <div class="wdr_table_content_advance_table_container">
                    <div class="wdr_table_content_advance_item header">
                        <span class="qty"><?php echo $tbl_range_text; ?></span> <span class="pricing"><?php echo $tbl_discount_text; ?></span>
                    </div>


                    <?php foreach ( $ranges as $range ) :

                        $cart_discount_text = '';
                        $discount_type_value = isset( $range[ 'discount_value' ] ) ? $range[ 'discount_value' ] : 0;

                        if ( ! isset( $range[ 'discount_value' ] ) ) :
                            continue;
                        endif;

                        ?>
                        <div class="wdr_table_content_advance_item wdr_row">
                            <?php
                            /**
                             * Discount value
                             */
                            if ( isset( $range[ 'discount_method' ] ) && $range[ 'discount_method' ] === 'cart' ) :
                                $cart_discount_text = __( ' (in cart)', 'woo-discount-rules' );
                            endif;

                            $discount_type = isset( $range[ 'discount_type' ] ) ? $range[ 'discount_type' ] : 0;

                            if ( $discount_type === "flat" ) :
                                $discount_value = $woocommerce->formatPrice( $discount_type_value );
                                $discount_value .= __( ' flat', 'woo-discount-rules' );
                                $discount_value .= ! empty( $cart_discount_text ) ? $cart_discount_text : '';
                            elseif ( $discount_type === "percentage" ) :
                                $discount_value = $range[ 'discount_value' ];
                                $discount_value .= '%';
                                $discount_value .= ! empty( $cart_discount_text ) ? $cart_discount_text : '';
                            else :
                                $discount_value = $woocommerce->formatPrice( $discount_type_value );
                            endif;

                            if ( isset( $range[ 'discount_method' ] ) && $range[ 'discount_method' ] !== 'cart' ) :
                                $discounted_price_for_customizer = $woocommerce->formatPrice( isset( $range[ 'discounted_price' ] ) ? $range[ 'discounted_price' ] : 0 );
                            else :
                                $discounted_price_for_customizer = $discount_value;
                            endif;

                            /**
                             * Discount Range
                             */
                            if ( ! isset( $range[ 'discount_method' ] ) && $range[ 'discount_method' ] === 'set' ) {
                                $for_text = '';
                            } else {
                                $for_text = ' +';
                            }

                            $discount_range = '';

                            // If from and to are both set.
                            if ( isset( $range[ 'from' ], $range[ 'to' ] ) && ! empty( $range[ 'from' ] ) && ! empty( $range[ 'to' ] ) ) :
                                // if from and to are the same, there is a limit
                                if ( $range[ 'from' ] === $range[ 'to' ] ) :
                                    $discount_range = $range[ 'from' ];
                                elseif ( $range['to'] === 9999 ) :
                                    $discount_range = $range['from'] . '+';
                                else :
                                    // From and to are different!
                                    $discount_range = $range[ 'from' ] . ' - ' . $range[ 'to' ];
                                endif;
                            // If from is not empty but to is empty.
                            elseif ( isset( $range[ 'from' ], $range[ 'to' ] ) && ! empty( $range[ 'from' ] ) && empty( $range[ 'to' ] ) ) :
                                $discount_range = $range[ 'from' ] . $for_text;
                            // If from is empty but to is not
                            elseif ( isset( $range[ 'from' ], $range[ 'to' ] ) && empty( $range[ 'from' ] ) && ! empty( $range[ 'to' ] ) ) :
                                $discount_range = '0 - ' . $range[ 'to' ];
                            endif;
                            ?>


                            <?php
                            /**
                             * Table Data <td>'s
                             */
                            $j = 1;

                            $tbl_discount = $base::$config->getConfig('customize_bulk_table_discount', 2);
                            $tbl_range = $base::$config->getConfig('customize_bulk_table_range', 1);

                            $table_sort_by_columns = array(
                                'tbl_discount' => $tbl_discount,
                                'tbl_range' => $tbl_range,
                            );

                            asort( $table_sort_by_columns );

                            foreach ( $table_sort_by_columns as $column => $order ) :
                                if ( $column === 'tbl_discount' ) : ?>
                                <div class="wdr_bulk_table_td wdr_bulk_table_discount">
                                    <?php echo $discounted_price_for_customizer; ?>
                                </div>
                                <?php else : ?>
                                    <div class="wdr_bulk_table_td wdr_bulk_range">
                                        <?php echo esc_html( $discount_range ); ?>
                                    </div>
                                <?php endif;
                                $j++;
                            endforeach; ?>
                        </div>
                    <?php
                    endforeach;
                    ?>
                </div><!-- /wdr_table_content_advance_table_container -->

                <?php if ( ! empty ( orbitmedia_get_bulk_discount_products() ) ) : ?>
                    <div class="wdr_table_content_adv_anchor">
                        <a href="#bulk-pricing"  class="scroll"><?php _e( 'See what other products qualify for this same discount' ); ?></a>
                    </div>
                <?php endif; ?>
            </div><!-- /wdr_table_content_advance_con -->

        <?php
        endif;
    endif;
endif;