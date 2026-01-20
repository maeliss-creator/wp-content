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
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <mask id="mask0_9268_2573" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="24" height="24">
                                <rect width="24" height="24" fill="#D9D9D9"/>
                                </mask>
                                <g mask="url(#mask0_9268_2573)">
                                <path d="M19.95 21C17.8667 21 15.8083 20.5458 13.775 19.6375C11.7417 18.7292 9.89167 17.4417 8.225 15.775C6.55833 14.1083 5.27083 12.2583 4.3625 10.225C3.45417 8.19167 3 6.13333 3 4.05C3 3.75 3.1 3.5 3.3 3.3C3.5 3.1 3.75 3 4.05 3H8.1C8.33333 3 8.54167 3.07917 8.725 3.2375C8.90833 3.39583 9.01667 3.58333 9.05 3.8L9.7 7.3C9.73333 7.56667 9.725 7.79167 9.675 7.975C9.625 8.15833 9.53333 8.31667 9.4 8.45L6.975 10.9C7.30833 11.5167 7.70417 12.1125 8.1625 12.6875C8.62083 13.2625 9.125 13.8167 9.675 14.35C10.1917 14.8667 10.7333 15.3458 11.3 15.7875C11.8667 16.2292 12.4667 16.6333 13.1 17L15.45 14.65C15.6 14.5 15.7958 14.3875 16.0375 14.3125C16.2792 14.2375 16.5167 14.2167 16.75 14.25L20.2 14.95C20.4333 15.0167 20.625 15.1375 20.775 15.3125C20.925 15.4875 21 15.6833 21 15.9V19.95C21 20.25 20.9 20.5 20.7 20.7C20.5 20.9 20.25 21 19.95 21ZM6.025 9L7.675 7.35L7.25 5H5.025C5.10833 5.68333 5.225 6.35833 5.375 7.025C5.525 7.69167 5.74167 8.35 6.025 9ZM14.975 17.95C15.625 18.2333 16.2875 18.4583 16.9625 18.625C17.6375 18.7917 18.3167 18.9 19 18.95V16.75L16.65 16.275L14.975 17.95Z" fill="#522251"/>
                                </g>
                            </svg>
                            <?php /* Tel */ the_field('telephone', 'option'); ?>
                        </a>
                    <?php endif; ?>
                    <?php if(get_field('fax', 'option'))  : ?>
                        <p class="d-flex flex-row gap-2 align-items-center mb-0 pb-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="16" viewBox="0 0 20 16" fill="none">
                                <path d="M0 16V11C0 10.1667 0.291667 9.45833 0.875 8.875C1.45833 8.29167 2.16667 8 3 8H4V0H16V8H17C17.8333 8 18.5417 8.29167 19.125 8.875C19.7083 9.45833 20 10.1667 20 11V16H0ZM6 8H14V2H6V8ZM2 14H18V11C18 10.7167 17.9042 10.4792 17.7125 10.2875C17.5208 10.0958 17.2833 10 17 10H3C2.71667 10 2.47917 10.0958 2.2875 10.2875C2.09583 10.4792 2 10.7167 2 11V14ZM16 13C16.2833 13 16.5208 12.9042 16.7125 12.7125C16.9042 12.5208 17 12.2833 17 12C17 11.7167 16.9042 11.4792 16.7125 11.2875C16.5208 11.0958 16.2833 11 16 11C15.7167 11 15.4792 11.0958 15.2875 11.2875C15.0958 11.4792 15 11.7167 15 12C15 12.2833 15.0958 12.5208 15.2875 12.7125C15.4792 12.9042 15.7167 13 16 13Z" fill="#002233"/>
                            </svg>
                            <?php /* Fax */ the_field('fax', 'option'); ?>
                        </p>
                    <?php endif; ?>
                    <?php if(get_field('adresse_mail', 'option'))  : ?>
                        <a href="mailto:<?= the_field('adresse_mail', 'option'); ?>" class="d-flex flex-row gap-2 pb-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="16" viewBox="0 0 20 16" fill="none">
                                <path d="M2 16C1.45 16 0.979167 15.8042 0.5875 15.4125C0.195833 15.0208 0 14.55 0 14V2C0 1.45 0.195833 0.979167 0.5875 0.5875C0.979167 0.195833 1.45 0 2 0H18C18.55 0 19.0208 0.195833 19.4125 0.5875C19.8042 0.979167 20 1.45 20 2V14C20 14.55 19.8042 15.0208 19.4125 15.4125C19.0208 15.8042 18.55 16 18 16H2ZM10 9L2 4V14H18V4L10 9ZM10 7L18 2H2L10 7ZM2 4V2V14V4Z" fill="#002233"/>
                            </svg>
                            <?php /* Adresse mail */ the_field('adresse_mail', 'option'); ?>
                        </a>
                    <?php endif; ?>
				</div>
                <?php /* RETIRÉ LE 20/01/2026
				<div class="col-md-6 col-lg-3">
                    <a href="#examens" class="fw-bold color-primary label">Examens</a>
                    <ul class="list-unstyled">
                        <li>
                            <a href="" class="d-block py-2">Radiodiagnostic</a>
                        </li>
                        <li>
                            <a href="" class="d-block py-2">Échographie</a>
                        </li>
                        <li>
                            <a href="" class="d-block py-2">Mammographie-sénologie</a>
                        </li>
                        <li>
                            <a href="" class="d-block py-2">Ostéodensitométrie</a>
                        </li>
                        <li>
                            <a href="" class="d-block py-2">Radiologie Dentaire</a>
                        </li>
                    </ul>
				</div>
                */ ?>
				<div class="col-md-6 col-lg-3">
                    <p class="fw-bold color-primary label">Infos pratiques</p>
                    <ul class="list-unstyled">
                        <li>
                            <a href="" class="d-block py-2">Nous trouver</a>
                        </li>
                        <li>
                            <a href="" class="d-block py-2">Notre centre</a>
                        </li>
                        <li>
                            <a href="" class="d-block py-2">Nos services</a>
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
