<?php get_header(); ?>

<main class="page">

    <?php while ( have_posts() ) : the_post(); ?>

        <h1 class="page__titre"><?php the_title(); ?></h1>

        <div class="page__contenu">
            <?php the_content(); ?>
        </div>

    <?php endwhile; ?>

</main>

<?php get_footer(); ?>
