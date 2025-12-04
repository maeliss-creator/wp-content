<?php

/*
*
* LOADMORE
*
*/
add_action('wp_ajax_loadmore', 'loadmore');
add_action('wp_ajax_nopriv_loadmore', 'loadmore');
function loadmore(){
	$taxonomy = $_POST['data_tax'];
	$posts_per_page = $_POST['posts_per_page'];
	$post_type = $_POST['post_type'];
	$post_not_in = $_POST['post_not_in'];
	$offset = $_POST['offset'];
	$cat = $_POST['cat'];
	$params = array(
		'post_type'        	 	=> $post_type,
		'posts_per_page'     	=> $posts_per_page,
		'offset'				=> $offset,
		'order_by'              => 'menu_order',
		'order'                 => 'ASC',
		'post_status'		 	=> array('publish')
	);
	$counter_args = array(
		'post_type'         	=> $post_type,
		'posts_per_page'    	=> -1,
		'post_status'		 	=> array('publish')
	);
	if ($cat != "0" && $taxonomy != "0") :
		$params['tax_query'][] = array(
			'relation'      => 'AND',
			array(
				'taxonomy'       => $taxonomy,
				'field'			 => 'term_id',
				'terms'     	 => $cat,
			)
		);
		$counter_args['tax_query'][] = array(
			'relation'      => 'AND',
			array(
				'taxonomy'       => $taxonomy,
				'field'			 => 'term_id',
				'terms'     	 => $cat,
			)
		);
	endif;
	if ($post_not_in != 0) :
		$params['post__not_in'] = explode(',', $post_not_in);
	endif;

	$wc_query = new WP_Query($params);
	if ($wc_query->have_posts()) :
		while ($wc_query->have_posts()) : $wc_query->the_post();
			include(get_template_directory() . '/template-parts/' . $post_type . '_loop.php');
		endwhile;
	endif;
	die();
}

/**
 * 
 * FILTRE
 * 
 */
add_action('wp_ajax_filtre', 'filtre');
add_action('wp_ajax_nopriv_filtre', 'filtre');
function filtre(){
	$cat = $_POST['cat'];
	$taxonomy = $_POST['taxonomy'];
	$post_type = $_POST['post_type'];
	$posts_per_page = $_POST['posts_per_page'];
	$params = array(
		'post_type'        	 => $post_type,
		'posts_per_page'     => $posts_per_page,
		'post_status'        => 'publish',
		'order_by'           => 'menu_order',
		'post_status'		 => array('publish')
	);
	$counter_args = array(
		'post_type'        	 => $post_type,
		'posts_per_page'     => -1,
		'post_status'		 => array('publish')
	);
	if ($cat != "0") :
		$params['tax_query'] = array(
			'relation'      => 'AND',
			array(
				'taxonomy'       => $taxonomy,
				'field'			 => 'term_id',
				'terms'     	 => $cat,
			)
		);
		$counter_args['tax_query'] = array(
			'relation'      => 'AND',
			array(
				'taxonomy'       => $taxonomy,
				'field'			 => 'term_id',
				'terms'     	 => $cat,
			)
		);
	endif;
	$counter = new WP_Query($counter_args);
	$nb_posts = $counter->post_count;
	$wc_query = new WP_Query($params);
	if ($wc_query->have_posts()) : ?>
		<div class="row" id="list">
			<?php while ($wc_query->have_posts()) : $wc_query->the_post();
				$postsID[] = get_the_ID();
				include(dirname(__FILE__) . '/../template-parts/' . $post_type . '_loop.php');
			endwhile; ?>
		</div>
		<?php if (count($postsID) < $nb_posts) : ?>
			<div id="loadmore_container" class="d-flex justify-content-center align-items-center">
				<div id="loadmore" data-posttype="<?= $post_type; ?>" data-number="<?= count($postsID) ?>" data-offset="<?= $posts_per_page; ?>" posts-per-page="<?= $posts_per_page; ?>" post-count="<?= $nb_posts; ?>" data-cat="<?= $cat; ?>" <?php if (isset($taxonomy) && $taxonomy != '') {
					echo 'data-tax="' . $taxonomy . '"';
				} ?>>
					Afficher plus
				</div>
			<?php endif; ?>
		<?php endif;
	wp_reset_postdata();
	die();
}


/**
 * 
 * Formulaire
 * 
 */
add_action('wp_ajax_formulaire', 'formulaire');
add_action('wp_ajax_nopriv_formulaire', 'formulaire');
function formulaire(){
	$honeypot = isset($_POST['uaZC75ZXbl']) ? $_POST['uaZC75ZXbl'] : false;
	if(!$honeypot) :

		$domain = 'egoistesensemble.fr';
		$company = 'Egoistes ensemble';
		$subject = 'Vous avez reçu un nouveau message de ' . $company;
		$to = 'nicolas.guillou@welko.fr';
		$sender = '<contact@egoistesensemble.fr>';

		$message = "
			<html>
				<body>
					<p>
						Bonjour,
						<br>
						<br>
						Vous avez reçu un message provenant du site " . $domain . ", voici son détail :
						<br>
						<br>";
						$ignoredKeys = ['action', 'formID', 'form_title', 'honeypot', 'check', 'uaZC75ZXbl'];
						foreach ($_POST as $key => $value) {
							if (!in_array($key, $ignoredKeys) && !(strpos($key, 'piece-jointe-') === 0) ) {
								$formattedKey = str_replace('_', ' ', $key);
								if (is_array($value)) {
									$message .= $formattedKey . " : ";
									foreach ($value as $element) {
										$message .= $element . ", ";
									}
									$message .= "<br><br>";
								}else{
									$message .= $formattedKey . " : " . $value . "<br><br>";
								}
								//On stock les informations de la demande pour l'enregistrement dans CFDB
								$datas_CFDB2[$key] = $value;
							}
						}
						$message .= "
						<br>
						<br>
						Ce message est automatique, n'y répondez pas
					</p>
				</body>
			</html>
		";

		if ( ! function_exists( 'wp_handle_upload' ) ) {
			require_once( ABSPATH . 'wp-admin/includes/file.php' );
		}
		$attachments = array();
		if (is_array($_FILES)) {
			foreach($_FILES as $index => $uploadedfile){
				$upload_override   = array( 'test_form' => false );
				$movefile          = wp_handle_upload( $uploadedfile, $upload_override );
				if( $movefile ) {
					echo "File is valid, and was successfully uploaded.\n";
					array_push($attachments, $movefile['file']);
					$link_pj = strstr($movefile['file'], $domain);
					$datas_CFDB2[$index] = $movefile['url'];
				} else {
					echo "Possible file upload attack!\n";
				}
			}
		}

		$headers[] = 'MIME-Version: 1.0';
		$headers[] = 'Content-type: text/html; charset=utf-8';
	
		// En-têtes additionnels
		$headers[] = 'From: ' . $company . ' ' . $sender;

		// Envoi
		$mail = wp_mail($to, $subject, $message, implode("\r\n", $headers), $attachments);
		$data = (object)  array(
			'title' 			=> $datas['form_title'],
			'posted_data'	 	=> $datas_CFDB2,
			'uploaded_files' 	=> false);
		require_once(ABSPATH . 'wp-content/plugins/contact-form-7-to-database-extension/CF7DBPlugin.php');
		$plugin = new CF7DBPlugin();
		$plugin->saveFormData($data);
	endif;
	die();
}?>