<?php
	echo '<div class="image '.get_pageblock_column_class().'">';


	if(array_key_exists('vimeo',$args) && $args['vimeo'] != ''){
		echo '<div class="vimeoIframe"><iframe src="https://player.vimeo.com/video/'.$args['vimeo'].'" width="640" height="360" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe></div>';
	}

	echo '</div>';
?>