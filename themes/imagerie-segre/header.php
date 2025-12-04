<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" <?php language_attributes(); ?>>
<head <?php language_attributes(); ?>>
	<meta charset="<?php bloginfo('charset'); ?>">
	<link rel="pingback" href="<?php bloginfo('pingback_url'); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=5.0, user-scalable=yes">
	<link rel="stylesheet" type="text/css" media="all" href="<?php bloginfo( 'stylesheet_url' ); ?>" />	
	<!-- AXEPTIO -->
	
	<!-- GOOGLE ANALYTICS + GOOGLE TAG MANAGER -->
	<script>
		function launchGoogleAnalytics(){
			var code_g = 'G-XXXXXXXXXX';
			var code_gtm = 'GTM-XXXXXXX';

			if(code_g!='' && code_g!='G-XXXXXXXXXX'){
				var el = document.createElement('script');
				el.setAttribute('type', 'text/javascript');
				el.setAttribute('async', true);
				el.setAttribute('src', 'https://www.googletagmanager.com/gtag/js?id='+code_g);
				document.body.append(el);

				window.dataLayer = window.dataLayer || [];
				function gtag(){dataLayer.push(arguments);}
				gtag('js', new Date());
				gtag('config', code_g, {
					'cookie_expires': 365 * 24 * 60 * 60,
					'anonymize_ip': true,
				});
			}
			
			if(code_gtm!='' && code_gtm!='GTM-XXXXXXX'){
				(function(w,d,s,l,i){
					w[l]=w[l]||[];w[l].push({
						'gtm.start':new Date().getTime(),event:'gtm.js'
					});
					var f=d.getElementsByTagName(s)[0],	j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';
					j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
				})(window,document,'script','dataLayer',code_gtm);
			}
		}
		void 0 === window._axcb && (window._axcb = []);
		window._axcb.push(function(axeptio) {
			axeptio.on("cookies:complete", function(choices) {
				if(choices.google_analytics) {
					launchGoogleAnalytics();
				}
			});
		});
	</script>
	<!-- END GOOGLE ANALYTICS + GOOGLE TAG MANAGER -->

	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
	<header class="bg-secondary" role="banner">
		<div class="container">
			<nav class="row" aria-label="Menu principal" role="navigation">
				<div class="col-6 col-lg-3 position-relative">
					<a href="#" title="Accueil" class="position-absolute top-0 start-0 z-2">
						<img src="<?= get_template_directory_uri(); ?>/assets/images/logo.svg" alt="" />
					</a>
				</div>
				<div class="col-6 col-lg-9 d-flex align-items-center justify-content-end order-4 py-3">
					<button class="d-lg-none"id="burger" aria-label="Main Menu">
						<svg width="50" height="50" viewBox="0 0 100 100">
							<path class="line line1" d="M 20,29.000046 H 80.000231 C 80.000231,29.000046 94.498839,28.817352 94.532987,66.711331 94.543142,77.980673 90.966081,81.670246 85.259173,81.668997 79.552261,81.667751 75.000211,74.999942 75.000211,74.999942 L 25.000021,25.000058" />
							<path class="line line2" d="M 20,50 H 80" />
							<path class="line line3" d="M 20,70.999954 H 80.000231 C 80.000231,70.999954 94.498839,71.182648 94.532987,33.288669 94.543142,22.019327 90.966081,18.329754 85.259173,18.331003 79.552261,18.332249 75.000211,25.000058 75.000211,25.000058 L 25.000021,74.999942" />
						</svg>
					</button>
					<ul class="list-unstyled p-0 m-0 d-flex flex-row align-items-center gap-5">
						<li>
							<a href="#examens" class="d-block color-primary py-3">Examens</a>
						</li>
						<li>
							<a href="#nous-trouver" class="d-block color-primary py-2">Nous trouver</a>
						</li>
						<li>
							<a href="#notre-centre" class="d-block color-primary py-2">Notre centre</a>
						</li>
						<li>
							<a href="#nos-services" class="d-block color-primary py-2">Nos services</a>
						</li>
						<li>
							<a href="" class="btn btn--primary">Prendre rendez-vous</a>
						</li>
					</ul>
				</div>
			</nav>

		</div>
	</header>
	<main>
