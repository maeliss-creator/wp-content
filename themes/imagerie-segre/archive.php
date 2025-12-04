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
		<div class="col-sm-12">
			<h1 class="titre-page">
				<?php if ( is_category() ) : ?>
					<?php single_cat_title(); ?>
				<?php elseif ( is_tag() ) : ?>
					<?php single_cat_title(); ?>
				<?php elseif ( is_year() ) : ?>
					<?php the_time('Y'); ?>
				<?php elseif ( is_month() ) : ?>
					<?php the_time('F Y'); ?>
				<?php elseif ( is_day() ) : ?>
					<?php the_time('j F Y'); ?>
				<?php endif; ?>
			</h1>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			<?php get_template_part('loop'); ?>
			<?php previous_posts_link(); ?>
			<?php next_posts_link(); ?>
		</div>
	</div>
</div>
<?php get_sidebar(); ?>
<?php get_footer(); ?>