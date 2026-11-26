<?php get_header(); ?>

<main class="page">

    <h1 class="page__titre">Erreur 404</h1>

    <div class="page__contenu">
        <p>La page que vous cherchez n'existe pas ou a été déplacée.</p>
        <p><a class="bouton" href="<?php echo esc_url( home_url( '/' ) ); ?>">Retour à l'accueil</a></p>
    </div>

</main>

<?php get_footer(); ?>
