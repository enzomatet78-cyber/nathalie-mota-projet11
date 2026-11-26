<?php

/**
 * Le type de contenu "photo".
 *
 * On ne detourne pas les articles : la cliente a dit qu'elle voulait
 * peut-etre un blog plus tard, il faut donc que les deux restent separes.
 */
function motaphoto_cpt_photo() {

    $etiquettes = array(
        'name'          => 'Photos',
        'singular_name' => 'Photo',
        'add_new'       => 'Ajouter une photo',
        'add_new_item'  => 'Ajouter une photo',
        'new_item'      => 'Nouvelle photo',
        'view_item'     => 'Voir la photo',
        'edit_item'     => 'Modifier la photo',
        'all_items'     => 'Toutes les photos',
        'search_items'  => 'Rechercher une photo',
        'not_found'     => 'Aucune photo trouvée',
    );

    register_post_type( 'photo', array(
        'labels'       => $etiquettes,
        'public'       => true,
        'menu_icon'    => 'dashicons-camera',
        'menu_position' => 5,
        // titre + image mise en avant : une photo n'a pas de contenu redige
        'supports'     => array( 'title', 'thumbnail' ),
        'has_archive'  => false,
        'rewrite'      => array( 'slug' => 'photo' ),
        // rend les photos lisibles par l'API REST. Le theme ne s'en sert pas :
        // le catalogue passe par admin-ajax
        'show_in_rest' => true,
    ) );
}
add_action( 'init', 'motaphoto_cpt_photo' );


/**
 * Les deux taxonomies : categorie et format.
 *
 * Ce sont bien des taxonomies et pas des listes ecrites en dur, parce que
 * la cliente veut pouvoir en ajouter depuis l'administration.
 */
function motaphoto_taxonomies() {

    register_taxonomy( 'categorie-photo', 'photo', array(
        'labels'       => array(
            'name'          => 'Catégories',
            'singular_name' => 'Catégorie',
            'add_new_item'  => 'Ajouter une catégorie',
        ),
        'public'       => true,
        // hierarchical = true pour avoir des cases a cocher plutot qu'un champ libre :
        // ca limite les doublons du type "mariage" / "Mariage"
        'hierarchical' => true,
        'show_in_rest' => true,
        'rewrite'      => array( 'slug' => 'categorie' ),
    ) );

    register_taxonomy( 'format-photo', 'photo', array(
        'labels'       => array(
            'name'          => 'Formats',
            'singular_name' => 'Format',
            'add_new_item'  => 'Ajouter un format',
        ),
        'public'       => true,
        'hierarchical' => true,
        'show_in_rest' => true,
        'rewrite'      => array( 'slug' => 'format' ),
    ) );
}
add_action( 'init', 'motaphoto_taxonomies' );


/**
 * Rappel dans l'encadre "Publier" : la date de publication est la date de prise de vue.
 */
function motaphoto_rappel_date( $post ) {

    if ( $post->post_type !== 'photo' ) {
        return;
    }

    echo '<p class="misc-pub-section"><strong>Date de prise de vue :</strong> modifiez la date de publication ci-dessus.</p>';
}
add_action( 'post_submitbox_misc_actions', 'motaphoto_rappel_date' );
