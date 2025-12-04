<?php
/* ------------------------------------------------------------------------------------------------
---------------------------------------------------------------------------------------------------

						ENREGISTREMENT DU CUSTOM POST TYPE - REALISATION

---------------------------------------------------------------------------------------------------
------------------------------------------------------------------------------------------------ */

/* Ajout du catalogue réalisations */
add_action( 'init', 'codex_realisations_init' );
function codex_realisations_init() {
	$labels = array(
		'name'               => _x( 'Réalisations', 'post type general name', 'theme-welko' ),
		'singular_name'      => _x( 'Réalisation', 'post type singular name', 'theme-welko' ),
		'menu_name'          => _x( 'Réalisations', 'admin menu', 'theme-welko' ),
		'name_admin_bar'     => _x( 'Réalisation', 'add new on admin bar', 'theme-welko' ),
		'add_new'            => _x( 'Ajouter', 'réalisation', 'theme-welko' ),
		'add_new_item'       => __( 'Ajouter une nouvelle réalisation', 'theme-welko' ),
		'new_item'           => __( 'Nouvelle réalisation', 'theme-welko' ),
		'edit_item'          => __( 'Modifier la réalisation', 'theme-welko' ),
		'view_item'          => __( 'Voir la réalisation', 'theme-welko' ),
		'all_items'          => __( 'Toutes les réalisations', 'theme-welko' ),
		'search_items'       => __( 'Chercher une réalisation', 'theme-welko' ),
		'parent_item_colon'  => __( 'Réalisation parente :', 'theme-welko' ),
		'not_found'          => __( 'Aucune réalisation trouvée.', 'theme-welko' ),
		'not_found_in_trash' => __( 'Aucune réalisation trouvée dans la corbeille.', 'theme-welko' )
	);
    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'menu_icon'          => 'dashicons-portfolio',
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'realisation' ),
        'capability_type'    => 'post',
        'has_archive'        => false,
        'hierarchical'       => false,
        'menu_position'      => null,
        'supports'           => array( 'title', 'editor', 'author', 'revisions', 'thumbnail', 'excerpt', 'comments', 'page-attributes' )
    );
    register_post_type( 'realisation', $args );
}
/* Ajout des messages pour les réalisations */
add_filter( 'post_updated_messages', 'codex_realisation_updated_messages' );
function codex_realisation_updated_messages( $messages ) {
	$post             = get_post();
	$post_type        = get_post_type( $post );
	$post_type_object = get_post_type_object( $post_type );
	$messages['realisation'] = array(
		0	=> '',
		1	=> __( 'Réalisation mise à jour.', 'theme-welko' ),
		2	=> __( 'Réalisation mise à jour.', 'theme-welko' ),
		3	=> __( 'Réalisation supprimée.', 'theme-welko' ),
		4	=> __( 'Réalisation mise à jour.', 'theme-welko' ),
		5	=> isset( $_GET['revision'] ) ? sprintf( __( 'Réalisation mise à jour avec la révision du %s', 'theme-welko' ), wp_post_revision_title( (int) $_GET['revision'], false ) ) : false,
		6	=> __( 'Réalisation publiée.', 'theme-welko' ),
		7	=> __( 'Réalisation enregistrée.', 'theme-welko' ),
		8	=> __( 'Réalisation soumise.', 'theme-welko' ),
		9	=> sprintf(
			__( 'Publication de la réalisation pour : <strong>%1$s</strong>.', 'theme-welko' ),
			date_i18n( __( 'j M Y @ G:i', 'theme-welko' ), strtotime( $post->post_date ) )
			),
		10	=> __( 'Brouillon de la réalisation mis à jour.', 'theme-welko' )
	);
	if ( $post_type_object->publicly_queryable ) {
		$permalink = get_permalink( $post->ID );
		if($post_type=='realisation'){
			$view_link = sprintf( ' <a href="%s">%s</a>', esc_url( $permalink ), __( 'Voir la réalisation', 'theme-welko' ) );
			$messages[ $post_type ][1] .= $view_link;
			$messages[ $post_type ][6] .= $view_link;
			$messages[ $post_type ][9] .= $view_link;

			$preview_permalink = add_query_arg( 'preview', 'true', $permalink );
			$preview_link = sprintf( ' <a target="_blank" href="%s">%s</a>', esc_url( $preview_permalink ), __( 'Prévisualiser la réalisation', 'theme-welko' ) );
			$messages[ $post_type ][8]  .= $preview_link;
			$messages[ $post_type ][10] .= $preview_link;
		}
	}
	return $messages;
}
/* Ajout des catégories de réalisations */
add_action( 'init', 'create_realisation_taxonomies', 0 );
function create_realisation_taxonomies() {
	$labels = array(
		'name'              => _x( 'Catégories', 'taxonomy general name' ),
		'singular_name'     => _x( 'Catégorie', 'taxonomy singular name' ),
		'search_items'      => __( 'Rechercher les catégories' ),
		'all_items'         => __( 'Toutes les catégories' ),
		'parent_item'       => __( 'Catégorie parente' ),
		'parent_item_colon' => __( 'Catégorie parente :' ),
		'edit_item'         => __( 'Modifier la catégorie' ),
		'update_item'       => __( 'Mettre à jour la catégorie' ),
		'add_new_item'      => __( 'Ajouter une catégorie' ),
		'new_item_name'     => __( 'Nom de la catégorie' ),
		'menu_name'         => __( 'Catégories' ),
	);
	$args = array(
		'hierarchical'      => true,
		'labels'            => $labels,
		'show_ui'           => true,
		'show_admin_column' => true,
		'query_var'         => true,
		'rewrite'           => array( 'slug' => 'categorie' ),
	);
	register_taxonomy('categorie',array('realisation'),$args);
}
/* Ajout de la colonne "Marque" dans l'admin pour les réalisations */
add_filter( 'manage_edit-realisation_columns', 'my_edit_realisation_columns' ) ;
function my_edit_realisation_columns( $columns ) {
	$columns = array(
		'cb' => '<input type="checkbox" />',
		'title' => __( 'Nom' ),
		'categorie' => __( 'Catégorie' ),
		'date' => __( 'Date' )
	);
	return $columns;
}
add_action( 'manage_realisation_posts_custom_column', 'my_manage_realisation_columns', 10, 2 );
function my_manage_realisation_columns( $column, $post_id ) {
	global $post;
	switch( $column ) {
		case 'categorie' :
            $terms = get_the_terms( $post_id, 'categorie' );
            if(!empty($terms)){
                $out = array();
                foreach($terms as $term){
                    $out[] = sprintf( '<a href="%s">%s</a>',
                        esc_url( add_query_arg( array( 'post_type' => $post->post_type, 'categorie' => $term->slug ), 'edit.php' ) ),
                        esc_html( sanitize_term_field( 'name', $term->name, $term->term_id, 'categorie', 'display' ) )
                        );
                }
                echo join( ', ', $out );
            }else {
                _e( 'Non renseigné' );
            }
		break;
		default :
		break;
	}
}
?>