	</main>
	<footer class="bg-primary pt-5">
		<div class="container bg-white px-5 pt-5 pb-3 position-relative z-1">
			<div class="row">
                <div class="col-md-6 col-lg-3">
                    <a href="<?php echo home_url(); ?>">
                        <img src="<?= get_template_directory_uri(  ); ?>/assets/images/logo.svg" alt="Centre médicale d'imagerie de Segré">
                    </a>
                </div>
				<div class="col-md-6 col-lg-3 mb-4 mb-lg-0">
                    <p class="fw-bold color-primary label">Contact</p>
					<p>
						<?php /* Adresse */ the_field('adresse', 'option'); ?>
					</p>
                    <?php if(get_field('telephone', 'option'))  : ?>
                        <a href="tel:<?php /* Tel */ the_field('telephone', 'option'); ?>" class="d-flex flex-row gap-2 align-items-center color-primary pb-2">
                            <img src="<?= get_template_directory_uri(  ); ?>/assets/images/icon-phone.svg" alt="" aria-hidden="true">
                            <?php /* Tel */ the_field('telephone', 'option'); ?>
                        </a>
                    <?php endif; ?>
                    <?php if(get_field('fax', 'option'))  : ?>
                        <p class="d-flex flex-row gap-2 align-items-center mb-0 pb-2">
                            <img src="<?= get_template_directory_uri(  ); ?>/assets/images/icon-fax.svg" alt="" aria-hidden="true">
                            <?php /* Fax */ the_field('fax', 'option'); ?>
                        </p>
                    <?php endif; ?>
                    <?php if(get_field('adresse_mail', 'option'))  : ?>
                        <a href="mailto:<?= the_field('adresse_mail', 'option'); ?>" class="d-flex flex-row gap-2 pb-2">
                            <img src="<?= get_template_directory_uri(  ); ?>/assets/images/icon-mail.svg" alt="" aria-hidden="true">
                            <?php /* Adresse mail */ the_field('adresse_mail', 'option'); ?>
                        </a>
                    <?php endif; ?>
				</div>
				<div class="col-md-6 col-lg-3">
                    <p class="fw-bold color-primary label">Infos pratiques</p>
                    <ul class="list-unstyled">
                        <li>
                            <a href="#nous-trouver" class="d-block py-2">Nous trouver</a>
                        </li>
                        <li>
                            <a href="#notre-centre" class="d-block py-2">Notre centre</a>
                        </li>
                        <li>
                            <a href="#nos-tarifs" class="d-block py-2">Nos tarifs</a>
                        </li>
                    </ul>
				</div>
                <?php $acces = get_field('acces_rapides', '5'); if($acces): ?>
                    <div class="col-12 col-md-6 col-lg-3">
                        <ul class="list-unstyled d-flex flex-column justify-content-between my-0">
                            <li>
                                <a target="_block" href="<?= $acces['doctolib']['url']; ?>" class="d-flex flex-row gap-2 align-items-center py-2 color-accent label">
                                    <img src="<?= get_template_directory_uri(  ); ?>/assets/images/icon-rdv-neutral.svg" alt="" aria-hidden="true">
                                    Prendre rendez-vous
                                </a>
                            </li>
                            <li>
                                <a target="_blank" href="<?= $acces['dossier_patient']['url']; ?>" class="d-flex flex-row gap-2 align-items-center py-2 color-accent label">
                                    <img src="<?= get_template_directory_uri(  ); ?>/assets/images/icon-dossier-neutral.svg" alt="" aria-hidden="true">
                                    Voir votre dossier patient
                                </a>
                            </li>
                            <li>
                                <a target="_blank" href="<?= $acces['pro_sante']['url']; ?>" class="d-flex flex-row gap-2 align-items-center py-2 color-accent label">
                                    <img src="<?= get_template_directory_uri(  ); ?>/assets/images/icon-pro-neutral.svg" alt="" aria-hidden="true">
                                    Professionnel de santé
                                </a>
                            </li>
                        </ul>
                    </div>
                <?php endif; ?>
			</div>
            <hr class="bg-primary my-4">
            <div class="row">
                <div class="col-12 d-flex flex-column flex-md-row gap-4">
                    <p>Crédits photos : Objectif pro</p>
                    <a href="<?= get_permalink(75); ?>">Mentions légales</a>
                    <a href="<?= get_permalink(); ?>">Accessibilité : audit en cours</a>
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
            clientId: "6964d9ae0921a4fc5d5c83dc",
            cookiesVersion: "centre d'imagerie médicale de segré-fr",
            googleConsentMode: {
                default: {
                analytics_storage: "denied",
                ad_storage: "denied",
                ad_user_data: "denied",
                ad_personalization: "denied",
                wait_for_update: 500
                }
            }
        };
        
        (function(d, s) {
            var t = d.getElementsByTagName(s)[0], e = d.createElement(s);
            e.async = true; e.src = "//static.axept.io/sdk.js";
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
