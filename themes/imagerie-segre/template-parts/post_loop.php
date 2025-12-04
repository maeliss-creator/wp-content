<div class="col-lg-4 mb-5 col-sm-6">
	<a class="new single" href="<?php the_permalink(); ?>" id="<?= get_the_ID(); ?>">
		<div class="img">
			<?php echo the_post_thumbnail("thumb_actu"); ?>
		</div>
		<div class="new_info">
			<h3 class='sep sepbleu'><?php echo excerpt(wp_strip_all_tags(get_the_title()), 15); ?></h3>
			<p class="text"><?php echo excerpt(wp_strip_all_tags(get_the_excerpt()), 50); ?></p>
			<div class="readmore">
				<p>+</p>
			</div>
		</div>
	</a>
</div>