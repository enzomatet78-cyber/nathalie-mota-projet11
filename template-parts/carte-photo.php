<?php
/**
 * Une vignette de photo.
 *
 * Utilisee par la grille de l'accueil, la reponse Ajax et les photos apparentees.
 * A appeler dans une boucle, avec le post courant deja positionne.
 */

$reference = get_field( 'reference' );
$categories = get_the_terms( get_the_ID(), 'categorie-photo' );
$categorie = $categories ? $categories[0]->name : '';
?>

<article class="carte-photo">

    <?php the_post_thumbnail( 'photo-vignette' ); ?>

    <div class="carte-photo__survol">

        <!-- le lien couvre toute la vignette : un clic n'importe ou mene aux infos -->
        <a class="carte-photo__lien" href="<?php the_permalink(); ?>">
            <span class="screen-reader-text">Voir les informations de <?php the_title(); ?></span>
            <svg class="carte-photo__oeil" viewBox="0 0 46 32" width="46" height="32" aria-hidden="true">
                <path d="M2 16S10 2 23 2s21 14 21 14-8 14-21 14S2 16 2 16z" fill="none" stroke="#fff" stroke-width="2"/>
                <circle cx="23" cy="16" r="8.5" fill="none" stroke="#fff" stroke-width="2"/>
                <path d="M19 16a4 4 0 0 1 4-4" fill="none" stroke="#fff" stroke-width="2"/>
            </svg>
        </a>

        <button class="carte-photo__plein-ecran"
                <?php // "full" = le fichier d'origine, deja allege a 1920 px avant l'import ?>
                data-image="<?php echo esc_url( get_the_post_thumbnail_url( get_the_ID(), 'full' ) ); ?>"
                data-titre="<?php echo esc_attr( get_the_title() ); ?>"
                data-reference="<?php echo esc_attr( $reference ); ?>"
                data-categorie="<?php echo esc_attr( $categorie ); ?>"
                aria-label="Afficher en plein écran">
            <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true">
                <path d="M3 9V3h6M21 9V3h-6M3 15v6h6M21 15v6h-6" fill="none" stroke="#fff" stroke-width="1.5"/>
            </svg>
        </button>

        <span class="carte-photo__reference"><?php echo esc_html( $reference ); ?></span>
        <span class="carte-photo__categorie"><?php echo esc_html( $categorie ); ?></span>

    </div>

</article>
