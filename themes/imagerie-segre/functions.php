<?php

/* Code obligatoire */
add_theme_support('title-tag');

if (is_singular() && comments_open() && get_option('thread_comments'))
	wp_enqueue_script('comment-reply');

if (!isset($content_width)) $content_width = 1920;

//Commenté lors de la réunion du 8 avril 2024
//add_theme_support('automatic-feed-links');
//add_theme_support('custom-header');
//add_theme_support('custom-background');
//Fin 

/* Fin du code obligatoire */

/* Chargement des styles et scripts persos */
function load_my_files()
{
	if (!is_admin() && $GLOBALS['pagenow'] !== 'wp-login.php') {
		wp_enqueue_style('bootstrap', get_stylesheet_directory_uri() . '/assets/css/bootstrap.min.css', array(),filemtime( get_template_directory(). '/assets/css/bootstrap.min.css'));
		wp_enqueue_style('aos', get_stylesheet_directory_uri() . '/assets/css/aos.css', array(), null);
		wp_enqueue_style('custom', get_stylesheet_directory_uri() . '/assets/css/custom.css', array(), null);
		wp_enqueue_style('main', get_stylesheet_directory_uri() . '/assets/css/main.css', array(), filemtime( get_template_directory(). '/assets/css/main.css'));
		wp_enqueue_style('swiper', get_stylesheet_directory_uri() . '/assets/js/swiper/swiper-bundle.min.css', array(), null);

		wp_deregister_script('jquery');
		wp_enqueue_script('aos', get_stylesheet_directory_uri() . '/assets/js/aos.js', array(), null, true);
		wp_enqueue_script('custom', get_stylesheet_directory_uri() . '/assets/js/custom.js', array(), filemtime( get_template_directory(). '/assets/js/custom.js'), true);
		wp_localize_script('custom', 'ajaxurl', admin_url('admin-ajax.php'));
		wp_enqueue_script('workaround', get_stylesheet_directory_uri() . '/assets/js/ie10-viewport-bug-workaround.js', array(), null, true);
		wp_enqueue_script('swiper', get_stylesheet_directory_uri() . '/assets/js/swiper/swiper-bundle.min.js', array(), null, true);
		wp_enqueue_script('fslightbox', get_stylesheet_directory_uri() . '/assets/js/fslightbox.js', array(), null, true);

		wp_enqueue_script('gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js', array(), null, true);
		wp_enqueue_script('gsap-scrolltrigger', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js', array(), null, true);
		wp_enqueue_script('animation', get_stylesheet_directory_uri() . '/assets/js/animation.js', array(), filemtime( get_template_directory(). '/assets/js/animation.js'), true);

	}
}
add_action('init', 'load_my_files');

/* Différer le chargement des css secondaires */
function custom_use_print_block_library($html, $handle)
{
	$handles = array('swiper', 'aos');
	if (in_array($handle, $handles)) {
		$html = str_replace('media=\'all\'', 'media=\'print\' onload="this.onload=null;this.media=\'all\'"', $html);
	}
	return $html;
}
add_filter('style_loader_tag', 'custom_use_print_block_library', 10, 2);

/* Modification de la taille de l'extrait des articles (pour la home) */
function excerpt($what, $limit)
{
	$excerpt = explode(' ', $what, $limit);
	if (count($excerpt) >= $limit) {
		array_pop($excerpt);
		$excerpt = implode(" ", $excerpt) . '...';
	} else {
		$excerpt = implode(" ", $excerpt);
	}
	$excerpt = preg_replace('`\[[^\]]*\]`', '', $excerpt);
	return $excerpt;
}

/* Ajout des formats d'images */
add_theme_support('post-thumbnails');
function square_thumbnail()
{
	add_image_size('thumb-carre-crop', 150, 150, true);
	add_image_size('thumb-carre', 170, 170);
	// Penser à déclarer les tailles d'images du single
	//add_image_size( 'photo_texte_actu', , , true );
	//add_image_size( 'main_actu', , , true );
}
add_action('after_setup_theme', 'square_thumbnail');

// Configuration SMTP - Nécessaire pour Infomaniak
add_action('phpmailer_init', function($phpmailer) {
    $phpmailer->isSMTP();
    $phpmailer->Host       = 'localhost';
    $phpmailer->SMTPAuth   = false;
    $phpmailer->Port       = 25;
});

/* ------------------------------------------------------------------------------------------------
---------------------------------------------------------------------------------------------------

						IMPORT DES FONCTIONNALITÉS SUPPLÉMENTAIRES

---------------------------------------------------------------------------------------------------
------------------------------------------------------------------------------------------------ */

include('includes/backoffice.php');
include('includes/ajax.php');
//include('includes/woocommerce.php');
//include('includes/gutenberg.php');

/* Suppression du css Gutenberg */
function smartwp_remove_wp_block_library_css()
{
	wp_dequeue_style('wp-block-library');
	wp_dequeue_style('wp-block-library-theme');
	wp_dequeue_style('wc-blocks-style'); // Remove WooCommerce block CSS
}
add_action('wp_enqueue_scripts', 'smartwp_remove_wp_block_library_css', 100);

/* Désactivation de Gütenberg */
/* A bien tester et remettre en place éventuellement (problème avec les CPT) ou gérer les blocks Gutenberg pour ACF */
// add_filter('use_block_editor_for_post', '__return_false', 5);



?>