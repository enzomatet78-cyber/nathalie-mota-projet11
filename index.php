<?php get_header(); ?>

<?php
// template de repli : pages de categorie, de format et resultats de recherche
?>
<main class="page">

    <?php if ( is_tax() ) : ?>
        <h1 class="page__titre"><?php single_term_title(); ?></h1>
    <?php elseif ( is_search() ) : ?>
        <h1 class="page__titre">Recherche</h1>
    <?php endif; ?>

    <?php if ( ! have_posts() ) : ?>
        <p>Aucun résultat.</p>
    <?php endif; ?>

    <div class="<?php echo is_singular() ? 'page__contenu' : 'grille-photos'; ?>">
        <?php
        while ( have_posts() ) :
            the_post();

            if ( get_post_type() === 'photo' ) :
                get_template_part( 'template-parts/carte-photo' );
            elseif ( is_singular() ) :
                the_content();
            else : ?>
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            <?php endif;

        endwhile;
        ?>
    </div>

</main>

<?php get_footer(); ?>
