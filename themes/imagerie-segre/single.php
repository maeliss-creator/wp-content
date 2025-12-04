<?php get_header(); ?>
<div id="contenu">
	<div class="head">
		<img src="https://picsum.photos/1920/485" width="" height="" alt="">
	</div>
	<div class="container mt_low">
		<div class="row">
			<div class="col-12">
				<h1>
					<?php the_title(); ?>
				</h1>
			</div>
		</div>
		<div class="shadow row bg_white z-10 relative">
			<div class="img_principale pb-3">
				<?php the_post_thumbnail('main_actu'); ?>
			</div>
			<div class="col-lg-10 offset-lg-1 bg_white">
				<div class="row">
					<?php if (have_rows('contenu')) : ?>
						<?php while (have_rows('contenu')) : the_row(); ?>
							<?php if (get_row_layout() == 'texte_en_gras') : ?>
								<div class="col-12">
									<div class="texte_gras">
										<p>
											<?php the_sub_field('texte'); ?>
										</p>
									</div>
								</div>
							<?php elseif (get_row_layout() == 'texte_en_majuscule') : ?>
								<div class="col-12">
									<div class="texte_majuscule">
										<p>
											<?php the_sub_field('texte'); ?>
										</p>
									</div>
								</div>
							<?php elseif (get_row_layout() == 'separation') : ?>
								<div class="col-12">
									<div class="sepa"></div>
								</div>
							<?php elseif (get_row_layout() == 'sous-titre') : ?>
								<div class="col-12" data-aos="fade-right" data-aos-duration="700" data-aos-offset="00">
									<div class="sous_titre">
										<h2 class="ttu"><?php the_sub_field('sous-titre'); ?></h2>
									</div>
								</div>
							<?php elseif (get_row_layout() == 'texte') : ?>
								<div class="col-12">
									<div class="texte">
										<?php the_sub_field('texte'); ?>
									</div>
								</div>
							<?php elseif (get_row_layout() == 'texte__photo') :
								$text = get_sub_field('texte');
								$image = get_sub_field('photo');
								$desc = get_sub_field('description'); ?>
								<div class="col-lg-7 mt-5" data-aos="fade-right" data-aos-duration="700" data-aos-offset="00">
									<div class="texte">
										<?= $text; ?>
									</div>
								</div>
								<div class="col-lg-5 mt-5" data-aos="fade-left" data-aos-duration="700" data-aos-offset="00">
									<?= wp_get_attachment_image($image['ID'], 'photo_texte_actu'); ?>
									<?php if ($desc) : ?>
										<p class="picture_sub_title"><?= $desc; ?></p>
									<?php endif; ?>
								</div>
							<?php elseif (get_row_layout() == 'citation') : ?>
								<div class="citation col-12" data-aos="fade-in" data-aos-duration="700" data-aos-offset="00">
									<div class="quote">
										<img src="<?= get_template_directory_uri() ?>/images/quote_open.svg" width="63" height="65" alt="" loading="lazy">
										<p><?php the_sub_field('citation'); ?></p>
										<img src="<?= get_template_directory_uri() ?>/images/quote_close.svg" width="37" height="39" alt="" loading="lazy">
									</div>
								</div>
							<?php elseif (get_row_layout() == 'video') : ?>
								<div class="col-lg-10 my-5 offset-lg-1">
									<div class="embed-container">
										<?php the_sub_field('video'); ?>
									</div>
								</div>
							<?php endif; ?>
						<?php endwhile; ?>
					<?php endif; ?>
					<div class="col-12 share">
						<div class="sepa sepa_rsx">
						</div>
						<div class="rsx_actu">
							<a href="https://twitter.com/intent/tweet?url=<?php the_permalink() ?>&text=" target="_blank" rel="">
								<img src="<?= get_template_directory_uri() ?>/images/tweet.svg" loading="lazy" width="25" height="20" alt="">
							</a>
							<a href="https://www.facebook.com/sharer/sharer.php?u=<?php the_permalink() ?>" target="_blank" rel="">
								<img src="<?= get_template_directory_uri() ?>/images/facebook.svg" loading="lazy" width="14" height="25" alt="">
							</a>
							<a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php the_permalink() ?>" target="_blank" rel="">
								<img src="<?= get_template_directory_uri() ?>/images/linkedin.svg" loading="lazy" width="25" height="25" alt="">
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php get_footer(); ?>