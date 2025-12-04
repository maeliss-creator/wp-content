	</main>
	<footer>
		<div class="container bg-primary color-white py-5">
			<div class="row">
                <div class="col-md-3">
                    <a href="<?php echo home_url(); ?>">
                        <img src="<?= get_template_directory_uri(  ); ?>/images/assets/logo.svg" alt="Centre médicale d'imagerie de Segré">
                    </a>
                </div>
				<div class="col-md-3">
                    <p>Contact</p>
					<p>
						<span><?php /* Adresse */ the_field('field_5d9733ec6dc2c', 'option'); ?></span><br>
						<span><?php /* CP */ the_field('field_5d9733f46dc2d', 'option'); ?></span>
						<span><?php /* Ville */ the_field('field_5d9733fa6dc2e', 'option'); ?></span><br>
					</p>
                    <a href="tel:"><?php /* Tel */ the_field('field_5d97341b6dc30', 'option'); ?></a>
                    <p>Fax</p>
                    <a href="mailto:">Adresse mail</a>
				</div>
				<div class="col-md-3">
                    <a href="#examens">Examens</a>
                    <ul>
                        <li>
                            <a href="">Radiodiagnostic</a>
                        </li>
                        <li>
                            <a href="">Échographie</a>
                        </li>
                    </ul>
					<a href="<?php the_permalink(); ?>" title="Nous contacter">Contact</a> | <a href="<?php the_permalink(8); ?>" title="Voir nos mentions légales">Mentions légales</a>
				</div>
				<div class="col-md-3">
                    <p>Infos pratiques</p>
                    <ul>
                        <li>
                            <a href="">Nous trouver</a>
                        </li>
                        <li>
                            <a href="">Notre centre</a>
                        </li>
                        <li>
                            <a href="">Nos services</a>
                        </li>
                    </ul>
				</div>
			</div>
            <div class="row">
                <div class="col-md-8 offset-md-3">
                    <ul class="list-unstyled d-flex flex-row justify-content-between">
                        <li>
                            <a href="">Prendre rendez-vous</a>
                        </li>
                        <li>
                            <a href="">Voir votre dossier patient</a>
                        </li>
                        <li>
                            <a href="">Professionnel de santé</a>
                        </li>
                    </ul>
                </div>
            </div>
            <hr class="bg-white my-4">
            <div class="row">
                <div class="col-12 d-flex flex-row gap-3 px-5">
                    <a href="">Mentions légales</a>
                    <a href="">Accessibilité</a>
                </div>
            </div>
		</div>
	</footer>
	<?php wp_footer(); ?>
	<script>
		/* AOS */
		AOS.init();
		
		/* AXEPTIO */
		window.axeptioSettings = {
			clientId: "XXXXX",
			cookiesVersion: "XXXXX",
		};

		(function(d, s) {
			var t = d.getElementsByTagName(s)[0],
				e = d.createElement(s);
			e.async = true;
			e.src = "//static.axept.io/sdk.js";
			t.parentNode.insertBefore(e, t);
		})(document, "script");
		/* FIN AXEPTIO */
	</script>
	<?php /*
	A la place de fancybox, wrapper les images dans un lien :
	<a class="lightbox img" data-fslightbox="gallery" href="img_url">
	</a>
	*/ ?>
</body>
</html>
