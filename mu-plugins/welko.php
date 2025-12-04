<?php
/*
Plugin Name: Welko
Description: Personnalisation de base de l'administration Wordpress
Version: 3.2
License: GPL
Author: Welko
Author URI: http://www.welko.fr/
*/

/* Modification du logo de login d'admin */
function my_login_logo()
{
?>
	<style type="text/css">
		body.login {
			background: #FFFF;
		}

		body.login div#login h1 a {
			background-image: url('https://www.welko.fr/static/wp/logo.svg');
			padding-bottom: 30px;
			width: 300px;
			height: 142px;
			background-size: 100%;
		}

		body.login .button-primary {
			float: right;
			border: none;
			background: #dd1531;
			box-shadow: none;
			text-shadow: none;
		}

		body.login .button-primary:hover,
		body.login .button-primary:active,
		body.login .button-primary:focus {
			background: #a30a1f;
			border: none;
			box-shadow: none;
			text-shadow: none;
		}

		body.login #login_error,
		body.login .message,
		body.login .success {
			border-left: 4px solid #dd1531;
		}

		body.login a,
		body.login #backtoblog a,
		body.login #nav a {
			color: #dd1531;
		}
	</style>
<?php
}
add_action( 'login_enqueue_scripts', 'my_login_logo' );

/* Modification du lien du logo */
function my_login_logo_url() {
    return "http://www.welko.fr";
}
add_filter( 'login_headerurl', 'my_login_logo_url' );

function my_login_logo_url_title() {
    return 'Voir le site de Welko';
}
add_filter( 'login_headertext', 'my_login_logo_url_title' );

/* Ajout des widgets Welko au tableau de bord */
add_action('wp_dashboard_setup', 'mycustom_dashboard_widgets');
function mycustom_dashboard_widgets() {
	global $wp_meta_boxes;
	wp_add_dashboard_widget('custom_help_widget', 'Création Welko', 'custom_dashboard_help');
}

function custom_dashboard_help()
{
	//$page = file_get_contents('widgetwp.html');
	$page =
		'<div style="background-color:padding: 20px;background-image: url(\'https://www.welko.fr/static/wp/deco_2023.svg\');background-position: bottom right;background-repeat: no-repeat;background-size: 280px;">
		<a href="http://www.welko.fr/" style="display:block" target="_blank"><img src="https://www.welko.fr/static/wp/logo.svg" alt="Welko Communication" title="Welko Communication" style="max-width:100%;height:auto;margin: auto;
		display: block;"></a>
		<br><br>
		<p style="color: #000;font-size: 1.2em;font-weight: 200;line-height: 1em;text-align: left;">Agence de communication &agrave; Angers</p>
		<div class="clearfix"></div>
		<style>
			.nav_social li{display: inline-block;height: 40px; margin: 10p 2px 0;position: relative;width: 40px;}
		
		</style>
		<ul class="nav nav_social">
			<li class="n_facebook">
			<a href="https://fr-fr.facebook.com/welko.communication/" target="_blank">
			<img src="https://www.welko.fr/static/wp/fb.svg" width="20px">
			</a><i></i>
			</li>
			<li class="n_instagram">
			<a href="https://www.instagram.com/welko_communication/" target="_blank">
			<img src="https://www.welko.fr/static/wp/insta.svg" width="20px">
			</a><i></i>
			</li>
			<li class="n_pinterest">
			<a href="https://www.pinterest.fr/welkocommunication/" target="_blank">
			<img src="https://www.welko.fr/static/wp/pin.svg" width="20px">
			</a><i></i>
			</li>
			<li class="n_linkedin">
			<a href="https://www.linkedin.com/company/welko-communication/?originalSubdomain=fr" target="_blank">
			<img src="https://www.welko.fr/static/wp/linkedin.svg" width="20px">
			</a><i></i>
			</li>
		</ul>
		<div style="clear:both;"><br></div>
		<div itemprop="address" itemscope itemtype="http://schema.org/PostalAddress" style="color:#000;"><span itemprop="streetAddress">2 rue Joseph Fourier</span><br><span itemprop="postalCode">49070</span>&nbsp;<span itemprop="addressLocality">Beaucouz&eacute;</span></div><span itemprop="telephone" style="color:#000;">02 41 48 75 78</span><br><span itemprop="email"><a href="mailto:contact@welko.fr" title="Contacter Welko Communication" style="color:#000;text-decoration:none;font-weight:700;">contact@welko.fr</a></span></div>';
	echo utf8_encode($page);
}

/* Modification du texte en footer de l'admin */
function remove_footer_admin(){
	echo 'Ce site est une réalisation de <a href="http://www.welko.fr" target="_blank">Welko Communication</a></p>';
}
add_filter('admin_footer_text', 'remove_footer_admin');

/* Suppression du logo dans la barre d'admin */
function remove_wp_logo($wp_admin_bar){
	$wp_admin_bar->remove_node('wp-logo');
}
add_action('admin_bar_menu', 'remove_wp_logo', 999);

/* Suppression des notifications pour les non-administrateurs */
add_action( 'admin_init', 'welko_hide_update_notifications_users' );
function welko_hide_update_notifications_users() {
	global $menu, $submenu;
	$user = wp_get_current_user();
	// ENTER HERE THE ONLY ALLOWED USERNAME
	$allowed = array('welko','developpeurasap','devasap');
	// HIDE WP, PLUGIN, THEME NOTIFICATIONS FOR ALL OTHER USERS
	if ( $user && isset( $user->user_login ) && ! in_array( $user->user_login, $allowed ) ) {
		add_filter( 'pre_site_transient_update_core', 'welko_disable_update_notifications' );
		add_filter( 'pre_site_transient_update_plugins', 'welko_disable_update_notifications' ); 
		add_filter( 'pre_site_transient_update_themes', 'welko_disable_update_notifications' );       
		// ALSO REMOVE THE RED UPDATE COUNTERS @ SIDEBAR MENU ITEMS
		// $menu[65][0] = 'Plugins up to date';
		// $submenu['index.php'][10][0] = 'Updates disabled';
		remove_submenu_page( 'index.php', 'update-core.php' );  
	}
}
function welko_disable_update_notifications() {
	global $wp_version;
	return (object) array( 'last_checked' => time(), 'version_checked' => $wp_version, );
}

/* Suppression du bouton "Ajouter une page" et des boutons de modification rapide de l'administration pour les non administrateurs */
function hide_buttons()
{
	global $current_screen;
	if($current_screen->post_type == 'page' && get_current_user_id() !=1)
	{
		echo '<style>a.page-title-action{display: none;}</style>';
	}
	if(get_current_user_id() !=1){
		echo '<style>.post-type-page a.page-title-action,.post-type-page .wp-list-table .row-actions,#wpseo-filter,.post-type-page #submitpost #major-publishing-actions #delete-action,.post-type-page #submitpost #major-publishing-actions #duplicate-action,#submitpost #misc-publishing-actions .misc-pub-section.yoast,#menu-pages a[href="post-new.php?post_type=page"],#acf-upgrade-notice,#wpseo-readability-filter,.acfml-not-migrated,#preview-action, .block-editor-block-settings-menu__popover .components-popover__content .components-dropdown-menu__menu .components-menu-group:nth-of-type(3) div button:first-child {display:none;}</style>';
	}
	echo '<style>.rank-math-seo-score{display:none;}</style>';
}
add_action('admin_head','hide_buttons');

/* Assainissement des noms de fichiers (spécialement pour Safari) Sanitize filenames */
function wpc_sanitize_french_chars($filename) {
	$filemane = mb_convert_encoding($filename, "UTF-8");
	$char_not_clean = array('/À/','/Á/','/Â/','/Ã/','/Ä/','/Å/','/Ç/','/È/','/É/','/Ê/','/Ë/','/Ì/','/Í/','/Î/','/Ï/','/Ò/','/Ó/','/Ô/','/Õ/','/Ö/','/Ù/','/Ú/','/Û/','/Ü/','/Ý/','/à/','/á/','/â/','/ã/','/ä/','/å/','/ç/','/è/','/é/','/ê/','/ë/','/ì/','/í/','/î/','/ï/','/ð/','/ò/','/ó/','/ô/','/õ/','/ö/','/ù/','/ú/','/û/','/ü/','/ý/','/ÿ/', '/©/');
	$clean = array('a','a','a','a','a','a','a','c','e','e','e','e','i','i','i','i','o','o','o','o','o','u','u','u','u','y','a','a','a','a','a','a','c','e','e','e','e','i','i','i','i','o','o','o','o','o','o','u','u','u','u','y','y','copy');
	$friendly_filename = preg_replace($char_not_clean, $clean, $filename);
	$friendly_filename = utf8_decode($friendly_filename);
	$friendly_filename = preg_replace('/\?/', '', $friendly_filename);
	$friendly_filename = strtolower($friendly_filename);
	return $friendly_filename;
}
add_filter('sanitize_file_name', 'wpc_sanitize_french_chars', 10);

/* Possibilité de supprimer les paragraphes automatiques des WYSIWYG ACF */
function the_field_without_wpautop( $field_name ) {
	if(function_exists('the_field')):
		remove_filter('acf_the_content', 'wpautop');
		the_field( $field_name );
		add_filter('acf_the_content', 'wpautop');
	endif;
}

// MASQUAGE PANNEAU BIENVENUE DU DASHBORD
add_action( 'load-index.php', 'hide_welcome_panel' );
function hide_welcome_panel() {
	$user_id = get_current_user_id();
	if ( 1 == get_user_meta( $user_id, 'show_welcome_panel', true ) )
	update_user_meta( $user_id, 'show_welcome_panel', 0 );
}
remove_action('welcome_panel', 'wp_welcome_panel');
// MASQUAGE DES PANNEAUX DU DASHBORD ET AUTRES
//Suppression des élément du dashboard en css (soucis avec adminimize)
function removeMetaboxCss() {
    echo '<style type="text/css">
	#dashboard_quick_press,#dashboard_site_health,#loginlockdown_dashboard_widget{ display: none !important; }
	#dashboard_right_now{display: none !important;}
	#dashboard_activity{display: none !important;}
	#dashboard_recent_comments{display: none !important;}
	#dashboard_incoming_links{display: none !important;}
	#dashboard_plugins{display: none !important;}
	#dashboard_quick_press{display: none !important;}
	#dashboard_recent_drafts{display: none !important;}
	#dashboard_primary{display: none !important;}
	#dashboard_secondary{display: none !important;}
	#wordfence_activity_report_widget{display: none !important;}
	#wpseo-dashboard-overview{display: none !important;}
	#wpseo-wincher-dashboard-overview{display: none !important;}
	</style>';
}
add_action('admin_head','removeMetaboxCss');
function remove_thumbnail_box() {
	remove_meta_box('rank_math_metabox_content_ai', array('post','page','evenement'), 'side');
	remove_meta_box('rank_math_metabox_link_suggestions',  array('post','page','evenement'), 'side');
}
add_action('do_meta_boxes', 'remove_thumbnail_box');

//MASQUER VERSION WP
function my_footer_shh() {
	if(!current_user_can('manage_options')){
		remove_filter( 'update_footer', 'core_update_footer' );
	}
}
add_action( 'admin_menu', 'my_footer_shh' );

// MASQUAGE DES COLONNES INDESIRABLES DE L'ADMIN
function my_manage_columns($columns){
	if(!current_user_can('manage_options')){
		unset($columns['date']);
		unset($columns['author']);
	}
	unset($columns['categories']);
	unset($columns['tags']);
	unset($columns['comments']);
	unset($columns['wpfc_column_clear_cache']);
	return $columns;
}
function my_column_init() {
	add_filter( 'manage_posts_columns' , 'my_manage_columns' );
	add_filter( 'manage_pages_columns' , 'my_manage_columns' );
}
add_action('admin_init','my_column_init');
function remove_seo_admin_columns($columns){
	unset($columns['wpseo-links']);
	unset($columns['wpseo-score']);
	unset($columns['wpseo-score-readability']);
	unset($columns['wpseo-title']);
	unset($columns['wpseo-metadesc']);
	unset($columns['wpseo-focuskw']);
	unset($columns['wpseo-linked']);
	unset($columns['rank_math_seo_details']);
	unset($columns['rank_math_title']);
	unset($columns['rank_math_description']);
	return $columns;
}
add_filter('manage_edit-post_columns','remove_seo_admin_columns',10,1);
add_filter('manage_edit-page_columns','remove_seo_admin_columns',10,1);

// MASQUAGE DES ELEMENTS DE MENU
function custom_menu_page_removing(){
	if(!current_user_can('manage_options')){
    	remove_menu_page('tools.php');
    	remove_menu_page('wpcf7');
    	remove_submenu_page('edit.php','edit-tags.php?taxonomy=category');
		remove_submenu_page('edit.php','edit-tags.php?taxonomy=post_tag');
		remove_submenu_page('woocommerce','wc-status');
		remove_submenu_page('woocommerce','wc-addons');
    }
}
add_action( 'admin_menu', 'custom_menu_page_removing' );

// MASQUAGE DES ELEMENTS DE LA BARRE D'ADMIN
add_action( 'admin_bar_menu', 'remove_admin_bar', 999 );
function remove_admin_bar($wp_admin_bar){
	if(!current_user_can('manage_options')){
		$wp_admin_bar->remove_node('comments');
		$wp_admin_bar->remove_node('wpseo-menu');
		$wp_admin_bar->remove_node('new-page');
		$wp_admin_bar->remove_node('rank-math');
	}
}

// MASQUAGE DE L'AIDE
function hide_help() {
	if(!current_user_can('manage_options')){
		echo '<style type="text/css">#contextual-help-link-wrap { display: none !important; }</style>';
	}
}
add_action('admin_head','hide_help');

//////// PAGE OPTIONS DU SITE ////////
function welko_add_options_page(){
	if( function_exists('acf_add_options_page') && function_exists('acf_add_options_sub_page') && function_exists('acf_add_local_field_group') ) {
		// Page principale
		acf_add_options_page(array(
			'page_title'    => 'Options',
			'menu_title'    => 'Options',
			'menu_slug'     => 'options-generales',
			'capability'    => 'edit_posts',
			'redirect'      => true
		));
		// Première sous-page
		acf_add_options_sub_page(array(
			'page_title'    => 'Mentions légales',
			'menu_title'    => 'Mentions légales',
			'parent_slug'   => 'options-generales',
		));
		// Deuxième sous-page
		acf_add_options_sub_page(array(
			'page_title'    => 'Réseaux Sociaux',
			'menu_title'    => 'Réseaux Sociaux',
			'parent_slug'   => 'options-generales',
		));

		acf_add_local_field_group(array(
			'key' => 'group_5d9721568bc2d',
			'title' => 'Options générales',
			'fields' => array(
				array(
					'key' => 'field_5d9734620f308',
					'label' => 'Propriétaire',
					'name' => '',
					'type' => 'tab',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '',
						'class' => '',
						'id' => '',
					),
					'placement' => 'left',
					'endpoint' => 0,
				),
				array(
					'key' => 'field_5d97217d19fe1',
					'label' => 'URL Site',
					'name' => 'url_site',
					'type' => 'url',
					'instructions' => '',
					'required' => 1,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '',
						'class' => '',
						'id' => '',
					),
					'default_value' => '',
					'placeholder' => '',
				),
				array(
					'key' => 'field_5d97284d86e4c',
					'label' => 'Nom de la société',
					'name' => 'nom_de_la_societe',
					'type' => 'text',
					'instructions' => '',
					'required' => 1,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '25',
						'class' => '',
						'id' => '',
					),
					'default_value' => '',
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
					'maxlength' => '',
				),
				array(
					'key' => 'field_5d97288086e4d',
					'label' => 'Capital',
					'name' => 'capital',
					'type' => 'text',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '25',
						'class' => '',
						'id' => '',
					),
					'default_value' => '',
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
					'maxlength' => '',
				),
				array(
					'key' => 'field_5d97289986e4e',
					'label' => 'SIRET',
					'name' => 'siret',
					'type' => 'text',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '25',
						'class' => '',
						'id' => '',
					),
					'default_value' => '',
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
					'maxlength' => '',
				),
				array(
					'key' => 'field_5d9728aa6dc2b',
					'label' => 'N° TVA',
					'name' => 'n_tva',
					'type' => 'text',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '25',
						'class' => '',
						'id' => '',
					),
					'default_value' => '',
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
					'maxlength' => '',
				),
				array(
					'key' => 'field_5d9733ec6dc2c',
					'label' => 'Adresse',
					'name' => 'adresse',
					'type' => 'text',
					'instructions' => '',
					'required' => 1,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '33',
						'class' => '',
						'id' => '',
					),
					'default_value' => '',
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
					'maxlength' => '',
				),
				array(
					'key' => 'field_5d9733f46dc2d',
					'label' => 'Code postal',
					'name' => 'code_postal',
					'type' => 'text',
					'instructions' => '',
					'required' => 1,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '33',
						'class' => '',
						'id' => '',
					),
					'default_value' => '',
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
					'maxlength' => '',
				),
				array(
					'key' => 'field_5d9733fa6dc2e',
					'label' => 'Ville',
					'name' => 'ville',
					'type' => 'text',
					'instructions' => '',
					'required' => 1,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '33',
						'class' => '',
						'id' => '',
					),
					'default_value' => '',
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
					'maxlength' => '',
				),
				array(
					'key' => 'field_5d9734046dc2f',
					'label' => 'Responsable de publication',
					'name' => 'responsable_de_publication',
					'type' => 'text',
					'instructions' => '',
					'required' => 1,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '33',
						'class' => '',
						'id' => '',
					),
					'default_value' => '',
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
					'maxlength' => '',
				),
				array(
					'key' => 'field_5d9734316dc31',
					'label' => 'Email',
					'name' => 'email',
					'type' => 'email',
					'instructions' => '',
					'required' => 1,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '33',
						'class' => '',
						'id' => '',
					),
					'default_value' => '',
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
				),
				array(
					'key' => 'field_5d97341b6dc30',
					'label' => 'Téléphone',
					'name' => 'telephone',
					'type' => 'text',
					'instructions' => '',
					'required' => 1,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '33',
						'class' => '',
						'id' => '',
					),
					'default_value' => '',
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
					'maxlength' => '',
				),
				array(
					'key' => 'field_5da4371a9a8bc',
					'label' => 'Webmaster',
					'name' => 'webmaster',
					'type' => 'text',
					'instructions' => '',
					'required' => 1,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '50',
						'class' => '',
						'id' => '',
					),
					'default_value' => '',
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
					'maxlength' => '',
				),
				array(
					'key' => 'field_5da4372e9a8bd',
					'label' => 'Webmaster (Email)',
					'name' => 'webmaster_email',
					'type' => 'email',
					'instructions' => '',
					'required' => 1,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '50',
						'class' => '',
						'id' => '',
					),
					'default_value' => '',
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
				),
				array(
					'key' => 'field_5da4373d9a8be',
					'label' => 'Délégué à la protection des données',
					'name' => 'delegue_a_la_protection_des_donnees',
					'type' => 'text',
					'instructions' => '',
					'required' => 1,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '50',
						'class' => '',
						'id' => '',
					),
					'default_value' => '',
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
					'maxlength' => '',
				),
				array(
					'key' => 'field_5da4374e9a8bf',
					'label' => 'Délégué à la protection des données (Email)',
					'name' => 'delegue_a_la_protection_des_donnees_email',
					'type' => 'email',
					'instructions' => '',
					'required' => 1,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '50',
						'class' => '',
						'id' => '',
					),
					'default_value' => '',
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
				),
				array(
					'key' => 'field_5d97348e0f309',
					'label' => 'Développement du site',
					'name' => '',
					'type' => 'tab',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '',
						'class' => '',
						'id' => '',
					),
					'placement' => 'left',
					'endpoint' => 0,
				),
				array(
					'key' => 'field_5d9735bbeedcb',
					'label' => 'Nom de la société',
					'name' => 'nom_de_la_societe_dev',
					'type' => 'text',
					'instructions' => '',
					'required' => 1,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '25',
						'class' => '',
						'id' => '',
					),
					'default_value' => 'Agence de communication Welko',
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
					'maxlength' => '',
				),
				array(
					'key' => 'field_5d9735cdeedcc',
					'label' => 'Adresse',
					'name' => 'adresse_dev',
					'type' => 'text',
					'instructions' => '',
					'required' => 1,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '25',
						'class' => '',
						'id' => '',
					),
					'default_value' => '9, rue Vaucanson',
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
					'maxlength' => '',
				),
				array(
					'key' => 'field_5d9735d5eedcd',
					'label' => 'Code postal',
					'name' => 'code_postal_dev',
					'type' => 'text',
					'instructions' => '',
					'required' => 1,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '25',
						'class' => '',
						'id' => '',
					),
					'default_value' => '49100',
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
					'maxlength' => '',
				),
				array(
					'key' => 'field_5d9735e1eedce',
					'label' => 'Ville',
					'name' => 'ville_dev',
					'type' => 'text',
					'instructions' => '',
					'required' => 1,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '25',
						'class' => '',
						'id' => '',
					),
					'default_value' => 'Angers',
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
					'maxlength' => '',
				),
				array(
					'key' => 'field_5d9735fceedcf',
					'label' => 'Email',
					'name' => 'email_dev',
					'type' => 'email',
					'instructions' => '',
					'required' => 1,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '50',
						'class' => '',
						'id' => '',
					),
					'default_value' => 'contact@welko.fr',
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
				),
				array(
					'key' => 'field_5d973687eedd6',
					'label' => 'Téléphone',
					'name' => 'telephone_dev',
					'type' => 'text',
					'instructions' => '',
					'required' => 1,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '25',
						'class' => '',
						'id' => '',
					),
					'default_value' => '0241487578',
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
				),
				array(
					'key' => 'field_5d973687eedd8',
					'label' => 'Site web',
					'name' => 'siteweb_dev',
					'type' => 'text',
					'instructions' => '',
					'required' => 1,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '25',
						'class' => '',
						'id' => '',
					),
					'default_value' => 'https://www.welko.fr/',
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
					'maxlength' => '',
				),
				array(
					'key' => 'field_5d97226819fe4',
					'label' => 'Hébergeur',
					'name' => '',
					'type' => 'tab',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '33',
						'class' => '',
						'id' => '',
					),
					'placement' => 'left',
					'endpoint' => 0,
				),
				array(
					'key' => 'field_5d973661eedd0',
					'label' => 'Nom de la société',
					'name' => 'nom_de_la_societe_heb',
					'type' => 'text',
					'instructions' => '',
					'required' => 1,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '25',
						'class' => '',
						'id' => '',
					),
					'default_value' => 'INFOMANIAK NETWORK SA',
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
					'maxlength' => '',
				),
				array(
					'key' => 'field_5d973665eedd1',
					'label' => 'Adresse',
					'name' => 'adresse_heb',
					'type' => 'text',
					'instructions' => '',
					'required' => 1,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '25',
						'class' => '',
						'id' => '',
					),
					'default_value' => 'Rue Eugène-Marziano 25,',
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
					'maxlength' => '',
				),
				array(
					'key' => 'field_5d97366aeedd2',
					'label' => 'Code postal',
					'name' => 'code_postal_heb',
					'type' => 'text',
					'instructions' => '',
					'required' => 1,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '25',
						'class' => '',
						'id' => '',
					),
					'default_value' => '1227',
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
					'maxlength' => '',
				),
				array(
					'key' => 'field_5d973674eedd4',
					'label' => 'Ville',
					'name' => 'ville_heb',
					'type' => 'text',
					'instructions' => '',
					'required' => 1,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '25',
						'class' => '',
						'id' => '',
					),
					'default_value' => 'Les Acacias / Genève SUISSE',
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
					'maxlength' => '',
				),
				array(
					'key' => 'field_5d9736b8eedd7',
					'label' => 'Téléphone',
					'name' => 'telephone_heb',
					'type' => 'text',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '',
						'class' => '',
						'id' => '',
					),
					'default_value' => '+41228203544',
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
					'maxlength' => '',
				),
			),
			'location' => array(
				array(
					array(
						'param' => 'options_page',
						'operator' => '==',
						'value' => 'acf-options-mentions-legales',
					),
				),
			),
			'menu_order' => 0,
			'position' => 'acf_after_title',
			'style' => 'default',
			'label_placement' => 'top',
			'instruction_placement' => 'label',
			'hide_on_screen' => array(
				0 => 'permalink',
				1 => 'the_content',
				2 => 'excerpt',
				3 => 'discussion',
				4 => 'comments',
				5 => 'revisions',
				6 => 'slug',
				7 => 'author',
				8 => 'format',
				9 => 'page_attributes',
				10 => 'featured_image',
				11 => 'categories',
				12 => 'tags',
				13 => 'send-trackbacks',
			),
			'active' => true,
			'description' => '',
		));
		
		acf_add_local_field_group(array(
			'key' => 'group_5da442f373e6e',
			'title' => 'Réseaux sociaux',
			'fields' => array(
				array(
					'key' => 'field_5da44419bcf42',
					'label' => 'Facebook',
					'name' => 'facebook',
					'type' => 'true_false',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '10',
						'class' => '',
						'id' => '',
					),
					'message' => '',
					'default_value' => 0,
					'ui' => 1,
					'ui_on_text' => '',
					'ui_off_text' => '',
				),
				array(
					'key' => 'field_5da4447005a55',
					'label' => 'Twitter',
					'name' => 'twitter',
					'type' => 'true_false',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '10',
						'class' => '',
						'id' => '',
					),
					'message' => '',
					'default_value' => 0,
					'ui' => 1,
					'ui_on_text' => '',
					'ui_off_text' => '',
				),
				array(
					'key' => 'field_5da444b6226f1',
					'label' => 'Linkedin',
					'name' => 'linkedin',
					'type' => 'true_false',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '10',
						'class' => '',
						'id' => '',
					),
					'message' => '',
					'default_value' => 0,
					'ui' => 1,
					'ui_on_text' => '',
					'ui_off_text' => '',
				),
				array(
					'key' => 'field_5da444c7226f2',
					'label' => 'Instagram',
					'name' => 'instagram',
					'type' => 'true_false',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '10',
						'class' => '',
						'id' => '',
					),
					'message' => '',
					'default_value' => 0,
					'ui' => 1,
					'ui_on_text' => '',
					'ui_off_text' => '',
				),
				array(
					'key' => 'field_5da444d2226f3',
					'label' => 'Youtube',
					'name' => 'youtube',
					'type' => 'true_false',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '10',
						'class' => '',
						'id' => '',
					),
					'message' => '',
					'default_value' => 0,
					'ui' => 1,
					'ui_on_text' => '',
					'ui_off_text' => '',
				),
				array(
					'key' => 'field_5da444da226f4',
					'label' => 'Pinterest',
					'name' => 'pinterest',
					'type' => 'true_false',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '10',
						'class' => '',
						'id' => '',
					),
					'message' => '',
					'default_value' => 0,
					'ui' => 1,
					'ui_on_text' => '',
					'ui_off_text' => '',
				),
				array(
					'key' => 'field_5da44304bcf3c',
					'label' => 'Page Facebook',
					'name' => 'page_facebook',
					'type' => 'url',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => array(
						array(
							array(
								'field' => 'field_5da44419bcf42',
								'operator' => '==',
								'value' => '1',
							),
						),
					),
					'wrapper' => array(
						'width' => '',
						'class' => '',
						'id' => '',
					),
					'default_value' => '',
					'placeholder' => '',
				),
				array(
					'key' => 'field_5da4433fbcf3d',
					'label' => 'Page Twitter',
					'name' => 'page_twitter',
					'type' => 'url',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => array(
						array(
							array(
								'field' => 'field_5da4447005a55',
								'operator' => '==',
								'value' => '1',
							),
						),
					),
					'wrapper' => array(
						'width' => '',
						'class' => '',
						'id' => '',
					),
					'default_value' => '',
					'placeholder' => '',
				),
				array(
					'key' => 'field_5da44348bcf3e',
					'label' => 'Page Linkedin',
					'name' => 'page_linkedin',
					'type' => 'url',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => array(
						array(
							array(
								'field' => 'field_5da444b6226f1',
								'operator' => '==',
								'value' => '1',
							),
						),
					),
					'wrapper' => array(
						'width' => '',
						'class' => '',
						'id' => '',
					),
					'default_value' => '',
					'placeholder' => '',
				),
				array(
					'key' => 'field_5da4435fbcf3f',
					'label' => 'Page Instagram',
					'name' => 'page_instagram',
					'type' => 'url',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => array(
						array(
							array(
								'field' => 'field_5da444c7226f2',
								'operator' => '==',
								'value' => '1',
							),
						),
					),
					'wrapper' => array(
						'width' => '',
						'class' => '',
						'id' => '',
					),
					'default_value' => '',
					'placeholder' => '',
				),
				array(
					'key' => 'field_5da443e1bcf40',
					'label' => 'Page Youtube',
					'name' => 'page_youtube',
					'type' => 'url',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => array(
						array(
							array(
								'field' => 'field_5da444d2226f3',
								'operator' => '==',
								'value' => '1',
							),
						),
					),
					'wrapper' => array(
						'width' => '',
						'class' => '',
						'id' => '',
					),
					'default_value' => '',
					'placeholder' => '',
				),
				array(
					'key' => 'field_5da443f0bcf41',
					'label' => 'Page Pinterest',
					'name' => 'page_pinterest',
					'type' => 'url',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => array(
						array(
							array(
								'field' => 'field_5da444da226f4',
								'operator' => '==',
								'value' => '1',
							),
						),
					),
					'wrapper' => array(
						'width' => '',
						'class' => '',
						'id' => '',
					),
					'default_value' => '',
					'placeholder' => '',
				),
			),
			'location' => array(
				array(
					array(
						'param' => 'options_page',
						'operator' => '==',
						'value' => 'acf-options-reseaux-sociaux',
					),
				),
			),
			'menu_order' => 0,
			'position' => 'acf_after_title',
			'style' => 'default',
			'label_placement' => 'top',
			'instruction_placement' => 'label',
			'hide_on_screen' => array(
				0 => 'permalink',
				1 => 'the_content',
				2 => 'excerpt',
				3 => 'discussion',
				4 => 'comments',
				5 => 'revisions',
				6 => 'slug',
				7 => 'author',
				8 => 'format',
				9 => 'page_attributes',
				10 => 'featured_image',
				11 => 'categories',
				12 => 'tags',
				13 => 'send-trackbacks',
			),
			'active' => true,
			'description' => '',
		));
	}
}
add_action('acf/init', 'welko_add_options_page');
//////// FIN PAGE OPTIONS DU SITE ////////

// Licence ACF Pro
define('ACF_PRO_LICENSE','b3JkZXJfaWQ9NDMyNDh8dHlwZT1kZXZlbG9wZXJ8ZGF0ZT0yMDE0LTEwLTMwIDE1OjMyOjQw');
?>
