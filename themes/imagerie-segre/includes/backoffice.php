<?php
/* Widget 'Coup d'oeil' avec tous les contenus */
function ntp_right_now_content_table_end()
{
	$args = array(
		'public' => true,
		'_builtin' => false
	);
	$output = 'objects';
	$operator = 'and';
	$post_types = get_post_types($args, $output, $operator);
	foreach ($post_types as $post_type) {
		$num_posts = wp_count_posts($post_type->name);
		$num = number_format_i18n($num_posts->publish);
		$text = _n($post_type->labels->name, $post_type->labels->name, intval($num_posts->publish));
		if (current_user_can('edit_posts')) {
			$cpt_name = $post_type->name;
		}
		echo '<li class="' . $cpt_name . '"><tr><a href="edit.php?post_type=' . $cpt_name . '"><td></td>' . $num . ' <td>' . $text . '</td></a></tr></li>';
	}
}
//Commenté lors de la réunion du 8 avril 2024
//add_action('dashboard_glance_items', 'ntp_right_now_content_table_end');
//Fin

/* Suppression des commentaires dans l'administration */
add_action('admin_menu', 'my_remove_menu_pages');

function my_remove_menu_pages()
{
	remove_menu_page('edit-comments.php');
}


/* Masquage des pages non souhaitées à l'éditeur */
function jp_exclude_pages_from_admin($query)
{
	if (!is_admin())
		return $query;

	global $pagenow, $post_type;

	if (!current_user_can('administrator') && is_admin() && $pagenow == 'edit.php' && $post_type == 'page')
		$query->query_vars['post__not_in'] = array(''); // Enter your page IDs here
}
add_filter('parse_query', 'jp_exclude_pages_from_admin');

// masquer les éléments indésirables dans le back office ( css inclus dans le footer de l'admin )
add_action('admin_footer', 'hide_elements');
function hide_elements()
{
	echo $html = <<<EOD
		<style>
			
		</style>
	EOD;
}

/* Modification du terme "Articles" en "Actualités" */
function change_post_menu_label()
{
	global $menu;
	global $submenu;
	if (current_user_can('edit_posts')) :
		$menu[5][0] = 'Actualités';
		$submenu['edit.php'][5][0] = 'Toutes les actualités';
		$submenu['edit.php'][10][0] = 'Ajouter';
	endif;
}
add_action('admin_menu', 'change_post_menu_label');

function change_post_object_label()
{
	global $wp_post_types;
	$labels = &$wp_post_types['post']->labels;
	$labels->name = 'Actualités';
	$labels->singular_name = 'Actualité';
	$labels->add_new = 'Ajouter une actualité';
	$labels->add_new_item = 'Ajouter une actualité';
	$labels->edit_item = 'Modifier une actualité';
	$labels->new_item = 'Toutes les actualités';
	$labels->view_item = 'Voir l\'actualité';
	$labels->search_items = 'Rechercher une actualité';
	$labels->not_found = 'Aucune actualité trouvée';
	$labels->not_found_in_trash = 'Aucune actualité trouvée dans la corbeille';
}
add_action('admin_menu', 'change_post_object_label');

/* Reorganisation des éléments du menu de l'administration */
function change_menu_order($menu_order)
{
	return array(
		'index.php',
		'edit.php',
		'edit.php?post_type=produit',
		'edit.php?post_type=page',
		'upload.php',
	);
}
add_filter('custom_menu_order', '__return_true');
add_filter('menu_order', 'change_menu_order');

/* Masquage de la version de Wordpress dans le head */
remove_action('wp_head', 'wp_generator');

/* Désactivation du retour d'erreur lors de la connexion non réussie */
function no_wordpress_errors()
{
	return 'Erreur de connexion';
}
add_filter('login_errors', 'no_wordpress_errors');

/* Désactivation du Windows Live Writer */
remove_action('wp_head', 'wlwmanifest_link');

/* Debug de la prévisualisation avec les custom fields */
// Commenté à la réunion du 8 avril 2024 : trouver une solution qui fonctionne
//add_filter('_wp_post_revision_fields', 'add_field_debug_preview');
function add_field_debug_preview($fields)
{
	$fields["debug_preview"] = "debug_preview";
	return $fields;
}

add_action('edit_form_after_title', 'add_input_debug_preview');
function add_input_debug_preview()
{
	echo '<input type="hidden" name="debug_preview" value="debug_preview">';
}

/* Copier/Coller en texte brut */
add_filter('tiny_mce_before_init', 'ag_tinymce_paste_as_text');
function ag_tinymce_paste_as_text($init)
{
	$init['paste_as_text'] = true;
	return $init;
}

function posttype_admin_css()
{
	global $post_type;
	$post_types = array(
		'astuce',
		'evenement',
		'produit',
		'realisation',
		'post',
		'page',
	);
	if (in_array($post_type, $post_types)) {
		echo '<style type="text/css">#post-preview, #view-post-btn{display: none;}</style>';
	}
}
add_action('admin_head-post-new.php', 'posttype_admin_css');
add_action('admin_head-post.php', 'posttype_admin_css');

/* Suppression de la vérification de l'email de l'adminsitrateur */
add_filter('admin_email_check_interval', '__return_false');

/* Ajout des couleurs dans l'éditeur de contenu */
add_filter('acf/fields/wysiwyg/toolbars', 'my_toolbars');
function my_toolbars($toolbars)
{
	$toolbars['Basic'] = array();
	$toolbars['Basic'][1] = array('bold', 'italic', 'underline', 'bullist', 'numlist', 'alignleft', 'aligncenter', 'alignright', 'alignjustify', 'subscript', 'superscript', 'forecolor', 'undo', 'redo', 'link', 'unlink', 'fullscreen');
	return $toolbars;
}
/*
* Customize the default color palette for TinyMce editor
*/
function wpr_custom_color_tinymce($options)
{
	$options['textcolor_map'] = json_encode(
		array(
			'000000', 'main',
			'fbba00', 'Secondary',
			'00a68d', 'Text',
			'ffffff', 'white',
			'717170', 'Normal'
		)
	);
	return $options;
}
add_filter('tiny_mce_before_init', 'wpr_custom_color_tinymce');

// Exposant & Indice pour Editor WYSIWYG (ACF)
function customToolbars($toolbars)
{
	// add to basic toolbar configuration
	array_unshift($toolbars['Basic'][1], 'subscript', 'superscript');

	// add to full toolbar configuration
	array_unshift($toolbars['Full'][1], 'subscript', 'superscript');
	return $toolbars;
}
add_filter('acf/fields/wysiwyg/toolbars', 'customToolbars');


//Conflit avec Adminimize, trouver une solution qui fonctionne

// Rendre obligatoire l'image mise en avant (notamment pour Rank Math/balises meta) pour les post types inscrits dans l'Array $post_types
add_action('save_post', 'f711_option_thumbnail', 10, 1);
function f711_option_thumbnail($post_id)
{
	if (get_post_type($post_id) != "post" || (!isset($post_id)) || (isset($_REQUEST['action']) && ($_REQUEST['action'] == 'trash' || $_REQUEST['action'] == 'untrash')) || (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || (wp_is_post_revision($post_id) || wp_is_post_autosave($post_id))) {
		return;
	} else {
		// Déclaration des post types ayant une image mise en avant obligatoire
		$post_types = array('post');
		if (!has_post_thumbnail($post_id) && in_array(get_post_type($post_id), $post_types)) {
			set_transient("post_not_ok", "not_ok");
			// Suppression pour ne pas boucler indéfiniment
			remove_action('save_post', 'f711_option_thumbnail');
			// Mise en brouillon automatique du post
			wp_update_post(array('ID' => $post_id, 'post_status' => 'draft'));
			// Remise en place de l'action
			add_action('save_post', 'f711_option_thumbnail');
		} else {
			delete_transient("post_not_ok");
		}
	}
}
function showAdminMessages()
{
	if (get_transient("post_not_ok") == "not_ok") {
		showMessage("Merci de mettre une image mise en avant. Sans cela, votre publication sera automatiquement mise en brouillon.", false);
		delete_transient("post_not_ok");
	}
}
add_action('admin_notices', 'showAdminMessages');
function showMessage($message, $errormsg = false)
{
	if ($errormsg) {
		echo '<div id="message" class="error">';
	} else {
		echo '<div id="message" class="notice notice-warning is-dismissible rank-math-notice is-dismissible wp-helpers-notice">';
	}
	echo "<p><strong>$message</strong></p></div>";
}

?>