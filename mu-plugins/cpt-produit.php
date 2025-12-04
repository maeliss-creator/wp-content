<?php
/* ------------------------------------------------------------------------------------------------
---------------------------------------------------------------------------------------------------

						ENREGISTREMENT DU CUSTOM POST TYPE - PRODUIT

---------------------------------------------------------------------------------------------------
------------------------------------------------------------------------------------------------ */

/* Ajout du catalogue produits */
add_action( 'init', 'codex_produits_init' );
function codex_produits_init() {
	$labels = array(
		'name'               => _x( 'Produits', 'post type general name', 'theme-welko' ),
		'singular_name'      => _x( 'Produit', 'post type singular name', 'theme-welko' ),
		'menu_name'          => _x( 'Produits', 'admin menu', 'theme-welko' ),
		'name_admin_bar'     => _x( 'Produit', 'add new on admin bar', 'theme-welko' ),
		'add_new'            => _x( 'Ajouter', 'produit', 'theme-welko' ),
		'add_new_item'       => __( 'Ajouter un nouveau produit', 'theme-welko' ),
		'new_item'           => __( 'Nouveau produit', 'theme-welko' ),
		'edit_item'          => __( 'Modifier le produit', 'theme-welko' ),
		'view_item'          => __( 'Voir le produit', 'theme-welko' ),
		'all_items'          => __( 'Tous les produits', 'theme-welko' ),
		'search_items'       => __( 'Chercher un produit', 'theme-welko' ),
		'parent_item_colon'  => __( 'Produit parent :', 'theme-welko' ),
		'not_found'          => __( 'Aucun produit trouvé.', 'theme-welko' ),
		'not_found_in_trash' => __( 'Aucun produit trouvé dans la corbeille.', 'theme-welko' )
	);
	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'menu_icon'          => 'dashicons-cart',
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => array( 'slug' => 'produit' ),
		'capability_type'    => 'post',
		'has_archive'        => false,
		'hierarchical'       => false,
		'menu_position'      => null,
		'supports'           => array( 'title', 'editor', 'author', 'revisions', 'thumbnail', 'excerpt', 'comments', 'page-attributes' )
	);
	register_post_type( 'produit', $args );
}
/* Ajout des messages pour les produits */
add_filter( 'post_updated_messages', 'codex_produit_updated_messages' );
function codex_produit_updated_messages( $messages ) {
	$post             = get_post();
	$post_type        = get_post_type( $post );
	$post_type_object = get_post_type_object( $post_type );
	$messages['produit'] = array(
		0	=> '',
		1	=> __( 'Produit mis à jour.', 'theme-welko' ),
		2	=> __( 'Produit mis à jour.', 'theme-welko' ),
		3	=> __( 'Produit supprimé.', 'theme-welko' ),
		4	=> __( 'Produit mis à jour.', 'theme-welko' ),
		5	=> isset( $_GET['revision'] ) ? sprintf( __( 'Produit mis à jour avec la révision du %s', 'theme-welko' ), wp_post_revision_title( (int) $_GET['revision'], false ) ) : false,
		6	=> __( 'Produit publié.', 'theme-welko' ),
		7	=> __( 'Produit enregistré.', 'theme-welko' ),
		8	=> __( 'Produit soumis.', 'theme-welko' ),
		9	=> sprintf(
			__( 'Publication du produit pour : <strong>%1$s</strong>.', 'theme-welko' ),
			date_i18n( __( 'j M Y @ G:i', 'theme-welko' ), strtotime( $post->post_date ) )
			),
		10	=> __( 'Brouillon du produit mis à jour.', 'theme-welko' )
	);
	if ( $post_type_object->publicly_queryable ) {
		$permalink = get_permalink( $post->ID );
		if($post_type=='produit'){
			$view_link = sprintf( ' <a href="%s">%s</a>', esc_url( $permalink ), __( 'Voir le produit', 'theme-welko' ) );
			$messages[ $post_type ][1] .= $view_link;
			$messages[ $post_type ][6] .= $view_link;
			$messages[ $post_type ][9] .= $view_link;

			$preview_permalink = add_query_arg( 'preview', 'true', $permalink );
			$preview_link = sprintf( ' <a target="_blank" href="%s">%s</a>', esc_url( $preview_permalink ), __( 'Prévisualiser le produit', 'theme-welko' ) );
			$messages[ $post_type ][8]  .= $preview_link;
			$messages[ $post_type ][10] .= $preview_link;
		}
	}
	return $messages;
}
/* Ajout des gammes de produits */
add_action( 'init', 'create_produit_taxonomies', 0 );
function create_produit_taxonomies() {
	$labels = array(
		'name'              => _x( 'Gammes', 'taxonomy general name' ),
		'singular_name'     => _x( 'Gamme', 'taxonomy singular name' ),
		'search_items'      => __( 'Rechercher les gammes' ),
		'all_items'         => __( 'Toutes les gammes' ),
		'parent_item'       => __( 'Gamme parente' ),
		'parent_item_colon' => __( 'Gamme parente :' ),
		'edit_item'         => __( 'Modifier la gamme' ),
		'update_item'       => __( 'Mettre à jour la gamme' ),
		'add_new_item'      => __( 'Ajouter une gamme' ),
		'new_item_name'     => __( 'Nom de la gamme' ),
		'menu_name'         => __( 'Gammes' ),
	);
	$args = array(
		'hierarchical'      => true,
		'labels'            => $labels,
		'show_ui'           => true,
		'show_admin_column' => true,
		'query_var'         => true,
		'rewrite'           => array( 'slug' => 'gamme' ),
	);
	register_taxonomy('gamme',array('produit'),$args);
}
/* Ajout de la colonne "Marque" dans l'admin pour les produits */
add_filter( 'manage_edit-produit_columns', 'my_edit_produit_columns' ) ;
function my_edit_produit_columns( $columns ) {
	$columns = array(
		'cb' => '<input type="checkbox" />',
		'title' => __( 'Nom' ),
		'marque' => __( 'Marque' ),
		'reference' => __( 'Référence' ),
		'gamme' => __( 'Gamme' ),
		'date' => __( 'Date' )
	);
	return $columns;
}
add_action( 'manage_produit_posts_custom_column', 'my_manage_produit_columns', 10, 2 );
function my_manage_produit_columns( $column, $post_id ) {
	global $post;
	switch($column){
		case 'marque' :
			$marque = get_post_meta( $post_id, 'marque', true );
			if ( empty( $marque ) )
				echo __( 'Non renseignée' );
			else
				printf( __( '%s' ), $marque );
		break;
		case 'reference' :
			$reference = get_post_meta( $post_id, 'reference', true );
			if ( empty( $reference ) )
				echo __( 'Non renseignée' );
			else
				printf( __( '%s' ), $reference );
		break;
		case 'gamme' :
			$terms = get_the_terms( $post_id, 'gamme' );
			if ( !empty( $terms ) ) {
				$out = array();
				foreach ( $terms as $term ) {
					$out[] = sprintf( '<a href="%s">%s</a>',
						esc_url( add_query_arg( array( 'post_type' => $post->post_type, 'gamme' => $term->slug ), 'edit.php' ) ),
						esc_html( sanitize_term_field( 'name', $term->name, $term->term_id, 'gamme', 'display' ) )
						);
				}
				echo join( ', ', $out );
			}else{
				_e( 'Non renseignée' );
			}
		break;
		default :
		break;
	}
}
?>