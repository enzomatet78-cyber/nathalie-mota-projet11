<?php

// structure de contenu : le type "photo" et ses deux taxonomies
require_once get_template_directory() . '/inc/cpt-photo.php';

// filtres, tri et "charger plus" du catalogue
require_once get_template_directory() . '/inc/ajax-photos.php';


/**
 * Reglages de base du theme.
 */
function motaphoto_reglages() {

    // WordPress genere lui-meme la balise <title> de chaque page
    add_theme_support( 'title-tag' );

    // active les images mises en avant (on en aura besoin pour les photos)
    add_theme_support( 'post-thumbnails' );

    // deux emplacements de menu, a remplir depuis Apparence > Menus
    register_nav_menus( array(
        'menu_principal' => 'Menu principal',
        'menu_footer'    => 'Menu du footer',
    ) );

    // vignette carree de la grille : true = WordPress recadre au lieu de deformer
    add_image_size( 'photo-vignette', 700, 700, true );
}
add_action( 'after_setup_theme', 'motaphoto_reglages' );


/**
 * Renvoie la photo voisine dans le catalogue, triee par date de prise de vue.
 * Si on est au bout, on repart de l'autre extremite pour ne jamais bloquer.
 *
 * @param string $sens 'precedente' ou 'suivante'
 */
function motaphoto_photo_voisine( $sens ) {

    $voisine = ( $sens === 'precedente' ) ? get_previous_post() : get_next_post();

    if ( $voisine ) {
        return $voisine;
    }

    $bouclage = get_posts( array(
        'post_type'      => 'photo',
        'posts_per_page' => 1,
        'orderby'        => 'date',
        'order'          => ( $sens === 'precedente' ) ? 'DESC' : 'ASC',
        'exclude'        => array( get_the_ID() ),
    ) );

    return $bouclage ? $bouclage[0] : null;
}


/**
 * Chargement des styles et des scripts.
 */
function motaphoto_ressources() {

    // Google Fonts : seulement les graisses utilisees dans la maquette (green code)
    // Poppins 300 = les paragraphes, 500 = les filtres et les libelles du formulaire
    wp_enqueue_style(
        'motaphoto-polices',
        'https://fonts.googleapis.com/css2?family=Poppins:wght@300;500&family=Space+Mono:ital,wght@0,400;0,700;1,400;1,700&display=swap',
        array(),
        null
    );

    // filemtime = date de modification du fichier, ca force le navigateur
    // a recharger le CSS quand je le modifie au lieu de servir sa version en cache
    wp_enqueue_style(
        'motaphoto-style',
        get_stylesheet_uri(),
        array( 'motaphoto-polices' ),
        filemtime( get_template_directory() . '/style.css' )
    );

    wp_enqueue_script(
        'motaphoto-script',
        get_template_directory_uri() . '/assets/js/script.js',
        array(),
        filemtime( get_template_directory() . '/assets/js/script.js' ),
        true
    );

    // adresse d'admin-ajax et nonce, mis a disposition du JS
    wp_localize_script( 'motaphoto-script', 'motaphotoAjax', array(
        'url'   => admin_url( 'admin-ajax.php' ),
        'nonce' => wp_create_nonce( 'photos_nonce' ),
    ) );
}
add_action( 'wp_enqueue_scripts', 'motaphoto_ressources' );
