<?php if ( has_secondary_menu() ) : ?>
    <div class="secondary-nav">
        <div class="container-fluid">
            <div class="row">
				<?php the_secondary_menu(); ?>
            </div> <!-- /.row -->
        </div> <!-- /.container-fluid -->
    </div> <!-- /.secondary-nav -->
<?php endif; ?>
