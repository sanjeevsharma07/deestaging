<?php
if ( class_exists( 'OMS_Team' ) ) :
	$posts = get_field( 'bios' );
	if ( $posts ) :
		foreach ( $posts as $post ) :
			echo oms_team_get_template_part( 'list/bio' );
		endforeach;
		wp_reset_postdata();
	endif;
endif;
?>
