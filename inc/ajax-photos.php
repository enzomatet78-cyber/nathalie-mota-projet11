<?php

/**
 * Construit les arguments de la requete du catalogue.
 * Sert a la fois au premier affichage (en PHP) et aux rechargements Ajax,
 * comme ca les deux ne peuvent pas diverger.
 */
function motaphoto_args_catalogue( $categorie = '', $format = '', $tri = 'DESC', $page = 1 ) {

    $args = array(
        'post_type'      => 'photo',
        'posts_per_page' => 8,
        'paged'          => $page,
        'orderby'        => 'date',
        'order'          => ( $tri === 'ASC' ) ? 'ASC' : 'DESC',
    );

    $filtres = array();

    if ( $categorie ) {
        $filtres[] = array(
            'taxonomy' => 'categorie-photo',
            'field'    => 'slug',
            'terms'    => $categorie,
        );
    }

    if ( $format ) {
        $filtres[] = array(
            'taxonomy' => 'format-photo',
            'field'    => 'slug',
            'terms'    => $format,
        );
    }

    // on n'ajoute tax_query que si un filtre est choisi
    if ( $filtres ) {
        $args['tax_query'] = $filtres;
    }

    return $args;
}


/**
 * Repond aux requetes Ajax du catalogue : changement de filtre, de tri,
 * ou clic sur "Charger plus".
 */
function motaphoto_ajax_photos() {

    // protege du CSRF. Le nonce dure 12 a 24 h : apres, WordPress repond 403
    check_ajax_referer( 'photos_nonce', 'nonce' );

    $page      = isset( $_POST['page'] ) ? absint( $_POST['page'] ) : 1;
    $categorie = isset( $_POST['categorie'] ) ? sanitize_text_field( $_POST['categorie'] ) : '';
    $format    = isset( $_POST['format'] ) ? sanitize_text_field( $_POST['format'] ) : '';
    $tri       = isset( $_POST['tri'] ) ? sanitize_text_field( $_POST['tri'] ) : 'DESC';

    $requete = new WP_Query( motaphoto_args_catalogue( $categorie, $format, $tri, $page ) );

    // on fabrique le HTML avec le meme template que le rendu PHP,
    // en le capturant dans un tampon de sortie au lieu de l'afficher
    ob_start();
    while ( $requete->have_posts() ) {
        $requete->the_post();
        get_template_part( 'template-parts/carte-photo' );
    }
    $html = ob_get_clean();
    wp_reset_postdata();

    wp_send_json( array(
        'html'  => $html,
        // dit au JS s'il faut garder le bouton "Charger plus"
        'reste' => $page < $requete->max_num_pages,
    ) );
}
add_action( 'wp_ajax_photos_catalogue', 'motaphoto_ajax_photos' );
add_action( 'wp_ajax_nopriv_photos_catalogue', 'motaphoto_ajax_photos' );
