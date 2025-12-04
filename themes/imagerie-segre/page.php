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
			<?php if (have_posts()) : ?>
				<?php while (have_posts()) : the_post(); ?>
					<h1 class="titre-page"><?php the_title(); ?></h1>
					<div class="post-content">
						<?php the_content(); ?>
					</div>
				<?php endwhile; ?>
			<?php endif; ?>
		</div>
	</div>
</div>
<?php get_footer(); ?>