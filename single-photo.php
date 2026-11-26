<?php get_header(); ?>

<?php
while ( have_posts() ) :
    the_post();

    $reference  = get_field( 'reference' );
    $type       = get_field( 'type_photo' );
    $categories = get_the_terms( get_the_ID(), 'categorie-photo' );
    $formats    = get_the_terms( get_the_ID(), 'format-photo' );
    $categorie  = $categories ? $categories[0]->name : '';
    $format     = $formats ? $formats[0]->name : '';

    // espace insecable avant ! et ? : le signe ne part pas seul a la ligne
    $titre = str_replace( array( ' !', ' ?' ), array( "\u{00A0}!", "\u{00A0}?" ), get_post()->post_title );

    // le CSS s'en sert pour reduire le titre quand un mot ne tient pas dans la colonne
    $lettres = max( array_map( 'mb_strlen', explode( ' ', $titre ) ) );
    ?>

    <main class="photo-page">

        <section class="photo-detail">

            <div class="photo-detail__infos">
                <h1 class="photo-detail__titre" style="--lettres: <?php echo absint( $lettres ); ?>"><?php echo esc_html( $titre ); ?></h1>

                <ul class="photo-detail__liste">
                    <li>Référence : <?php echo esc_html( $reference ); ?></li>
                    <li>Catégorie : <?php echo esc_html( $categorie ); ?></li>
                    <li>Format : <?php echo esc_html( $format ); ?></li>
                    <li>Type : <?php echo esc_html( $type ); ?></li>
                    <li>Année : <?php echo esc_html( get_the_date( 'Y' ) ); ?></li>
                </ul>
            </div>

            <div class="photo-detail__image">
                <?php the_post_thumbnail( 'large' ); ?>
            </div>

        </section>


        <section class="photo-interactions">

            <div class="photo-interactions__contact">
                <p>Cette photo vous intéresse ?</p>
                <!-- data-ref est lu par le JS pour preremplir le champ de la modale -->
                <a href="#contact" class="bouton" data-ref="<?php echo esc_attr( $reference ); ?>">Contact</a>
            </div>

            <nav class="photo-interactions__nav">
                <?php
                $precedente = motaphoto_photo_voisine( 'precedente' );
                $suivante   = motaphoto_photo_voisine( 'suivante' );

                if ( $precedente ) : ?>
                    <a class="photo-nav" href="<?php echo esc_url( get_permalink( $precedente ) ); ?>" aria-label="Photo précédente">
                        <?php echo get_the_post_thumbnail( $precedente->ID, 'thumbnail', array( 'class' => 'photo-nav__miniature' ) ); ?>
                        <svg class="fleche" viewBox="0 0 26 10" aria-hidden="true"><path d="M26 5H1M5 1L1 5l4 4"/></svg>
                    </a>
                <?php endif;

                if ( $suivante ) : ?>
                    <a class="photo-nav" href="<?php echo esc_url( get_permalink( $suivante ) ); ?>" aria-label="Photo suivante">
                        <?php echo get_the_post_thumbnail( $suivante->ID, 'thumbnail', array( 'class' => 'photo-nav__miniature' ) ); ?>
                        <svg class="fleche" viewBox="0 0 26 10" aria-hidden="true"><path d="M0 5h25M21 1l4 4-4 4"/></svg>
                    </a>
                <?php endif; ?>
            </nav>

        </section>


        <?php
        // Deux photos de la meme categorie. On exclut la photo affichee, et on
        // prend les plus recentes plutot qu'un tirage au hasard : ORDER BY RAND()
        // oblige MySQL a trier toutes les photos de la categorie a chaque chargement.
        if ( $categorie ) :

            $apparentees = new WP_Query( array(
                'post_type'      => 'photo',
                'posts_per_page' => 2,
                'post__not_in'   => array( get_the_ID() ),
                'tax_query'      => array(
                    array(
                        'taxonomy' => 'categorie-photo',
                        'field'    => 'term_id',
                        'terms'    => $categories[0]->term_id,
                    ),
                ),
            ) );

            if ( $apparentees->have_posts() ) : ?>

                <section class="apparentees">
                    <h2 class="apparentees__titre">Vous aimerez aussi</h2>

                    <div class="grille-photos">
                        <?php
                        while ( $apparentees->have_posts() ) :
                            $apparentees->the_post();
                            get_template_part( 'template-parts/carte-photo' );
                        endwhile;
                        ?>
                    </div>
                </section>

            <?php endif;

            // on remet le post principal en place apres la boucle secondaire
            wp_reset_postdata();

        endif;
        ?>

    </main>

<?php endwhile; ?>

<?php get_footer(); ?>
