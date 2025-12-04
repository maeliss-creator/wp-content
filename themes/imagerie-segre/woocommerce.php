<?php get_header(); ?>
<div class="container">
	<?php if(function_exists('yoast_breadcrumb')){ ?>
	<div class="row breadcrumbs">
		<div class="col-sm-12">
			<?php yoast_breadcrumb(); ?>
		</div>
	</div>
	<?php } ?>
	<div class="row">
		<div class="col-md-12">
			<?php woocommerce_content(); ?>
		</div>
	</div>
</div>
<?php get_footer(); ?>