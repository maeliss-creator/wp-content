<?php
/* ------------------------------------------------------------------------------------------------
---------------------------------------------------------------------------------------------------

						ENREGISTREMENT DU CUSTOM POST TYPE - EVENEMENT

---------------------------------------------------------------------------------------------------
------------------------------------------------------------------------------------------------ */

/* Ajout du catalogue événements */
add_action( 'init', 'codex_evenements_init' );
function codex_evenements_init() {
	$labels = array(
		'name'               => _x( 'Événements', 'post type general name', 'theme-welko' ),
		'singular_name'      => _x( 'Événement', 'post type singular name', 'theme-welko' ),
		'menu_name'          => _x( 'Événements', 'admin menu', 'theme-welko' ),
		'name_admin_bar'     => _x( 'Événement', 'add new on admin bar', 'theme-welko' ),
		'add_new'            => _x( 'Ajouter', 'événement', 'theme-welko' ),
		'add_new_item'       => __( 'Ajouter un nouvel événement', 'theme-welko' ),
		'new_item'           => __( 'Nouvel événement', 'theme-welko' ),
		'edit_item'          => __( 'Modifier l\'événement', 'theme-welko' ),
		'view_item'          => __( 'Voir l\'événement', 'theme-welko' ),
		'all_items'          => __( 'Tous les événements', 'theme-welko' ),
		'search_items'       => __( 'Chercher un événement', 'theme-welko' ),
		'parent_item_colon'  => __( 'Événement parent :', 'theme-welko' ),
		'not_found'          => __( 'Aucun événement trouvée.', 'theme-welko' ),
		'not_found_in_trash' => __( 'Aucun événement trouvée dans la corbeille.', 'theme-welko' )
	);
    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'menu_icon'          => 'dashicons-calendar',
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'evenement' ),
        'capability_type'    => 'post',
        'has_archive'        => false,
        'hierarchical'       => false,
        'menu_position'      => null,
        'supports'           => array( 'title', 'editor', 'author', 'revisions', 'thumbnail', 'excerpt', 'comments', 'page-attributes' )
    );
    register_post_type( 'evenement', $args );
}
/* Ajout des messages pour les événements */
add_filter( 'post_updated_messages', 'codex_evenement_updated_messages' );
function codex_evenement_updated_messages( $messages ) {
	$post             = get_post();
	$post_type        = get_post_type( $post );
	$post_type_object = get_post_type_object( $post_type );
	$messages['evenement'] = array(
		0	=> '',
		1	=> __( 'Événement mis à jour.', 'theme-welko' ),
		2	=> __( 'Événement mis à jour.', 'theme-welko' ),
		3	=> __( 'Événement supprimé.', 'theme-welko' ),
		4	=> __( 'Événement mis à jour.', 'theme-welko' ),
		5	=> isset( $_GET['revision'] ) ? sprintf( __( 'Événement mis à jour avec la révision du %s', 'theme-welko' ), wp_post_revision_title( (int) $_GET['revision'], false ) ) : false,
		6	=> __( 'Événement publié.', 'theme-welko' ),
		7	=> __( 'Événement enregistré.', 'theme-welko' ),
		8	=> __( 'Événement soumis.', 'theme-welko' ),
		9	=> sprintf(
			__( 'Publication de l\'événement pour : <strong>%1$s</strong>.', 'theme-welko' ),
			date_i18n( __( 'j M Y @ G:i', 'theme-welko' ), strtotime( $post->post_date ) )
			),
		10	=> __( 'Brouillon de l\'événement mis à jour.', 'theme-welko' )
	);
	if ( $post_type_object->publicly_queryable ) {
		$permalink = get_permalink( $post->ID );
		if($post_type=='evenement'){
			$view_link = sprintf( ' <a href="%s">%s</a>', esc_url( $permalink ), __( 'Voir l\'événement', 'theme-welko' ) );
			$messages[ $post_type ][1] .= $view_link;
			$messages[ $post_type ][6] .= $view_link;
			$messages[ $post_type ][9] .= $view_link;

			$preview_permalink = add_query_arg( 'preview', 'true', $permalink );
			$preview_link = sprintf( ' <a target="_blank" href="%s">%s</a>', esc_url( $preview_permalink ), __( 'Prévisualiser l\'événement', 'theme-welko' ) );
			$messages[ $post_type ][8]  .= $preview_link;
			$messages[ $post_type ][10] .= $preview_link;
		}
	}
	return $messages;
}
/* Ajout des catégories de événements */
add_action( 'init', 'create_evenement_taxonomies', 0 );
function create_evenement_taxonomies() {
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
	register_taxonomy('categorie',array('evenement'),$args);
}
/* Ajout de la colonne "Marque" dans l'admin pour les événements */
add_filter( 'manage_edit-evenement_columns', 'my_edit_evenement_columns' ) ;
function my_edit_evenement_columns( $columns ) {
	$columns = array(
		'cb' => '<input type="checkbox" />',
		'title' => __( 'Nom' ),
		'categorie' => __( 'Catégorie' ),
		'date' => __( 'Date' )
	);
	return $columns;
}
add_action( 'manage_evenement_posts_custom_column', 'my_manage_evenement_columns', 10, 2 );
function my_manage_evenement_columns( $column, $post_id ) {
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