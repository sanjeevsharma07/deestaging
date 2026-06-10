<?php
// Grab the repeater field content
if ( have_rows('counter', get_pageblock_id() ) ) :
    $column_count = "columns-". count( get_field('counter', get_pageblock_id() ) );
?>

<section id="pageblock_<?php echo get_pageblock_id(); ?>" class="<?php echo $classes." ".$column_count; ?>" <?php echo $bg_image; ?>>

    <?php the_pageblock_edit_link(); ?>

    <div class="pageblock__inner">

        <div class="container-fluid">
            <?php the_pageblock_header(); ?>

            <?php
                //Grab the counter content
                $column_markup = '<div class="row">';
                while ( have_rows('counter', get_pageblock_id() ) ) :
                    the_row();

                    $prefix             = get_sub_field('prefix');
                    $value              = get_sub_field('value');
                    $suffix             = get_sub_field('suffix');
                    $value_description  = get_sub_field('description');

                    $column_markup.= '<div class="counter pageblock__column" data-count="'. $value .'">';

                    $column_markup.= "<div class='counter_value'>";
                    if ( $prefix ) :
                        $column_markup .= '<span class="prefix">'. $prefix. '</span>';
                    endif;
                    $column_markup.= '<div class="value">0</div>';
                    if ( $suffix ) :
                        $column_markup.= '<span class="suffix">' .$suffix .'</span>';
                    endif;
                    $column_markup.= '</div>';
                    $column_markup.= '<p class="counter_description">'. $value_description .'</p>';

                    $column_markup.= '</div>';
                endwhile;
                $column_markup.= '</div></div>';
                echo $column_markup;

            ?>
        </div>
    </div> <!-- .container-fluid -->

</section> <!-- <?php echo $classes; ?> -->

<?php endif; ?>
