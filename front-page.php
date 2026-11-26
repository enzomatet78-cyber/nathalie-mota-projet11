<?php get_header(); ?>

<main>

    <?php
    // Le hero : la photo ou la cliente a coche "Photo de l'accueil" (champ SCF).
    $hero = get_posts( array(
        'post_type'      => 'photo',
        'posts_per_page' => 1,
        'meta_key'       => 'photo_accueil',
        'meta_value'     => '1',
    ) );

    // aucune photo cochee : on prend celle dont la date est la plus recente
    if ( ! $hero ) {
        $hero = get_posts( array( 'post_type' => 'photo', 'posts_per_page' => 1 ) );
    }

    if ( $hero ) : ?>
        <section class="hero">
            <?php echo get_the_post_thumbnail( $hero[0]->ID, 'full' ); ?>
            <h1 class="hero__titre">Photographe Event</h1>
        </section>
    <?php endif; ?>


    <section class="filtres">

        <div class="filtres__taxonomies">
            <?php
            // les listes sont construites a partir des taxonomies :
            // une nouvelle categorie apparait ici des qu'une photo publiee l'utilise
            $categories = get_terms( array( 'taxonomy' => 'categorie-photo' ) );
            $formats    = get_terms( array( 'taxonomy' => 'format-photo' ) );
            ?>

            <select id="filtre-categorie" aria-label="Catégories" autocomplete="off">
                <option value="">Catégories</option>
                <?php foreach ( $categories as $terme ) : ?>
                    <option value="<?php echo esc_attr( $terme->slug ); ?>"><?php echo esc_html( $terme->name ); ?></option>
                <?php endforeach; ?>
            </select>

            <select id="filtre-format" aria-label="Formats" autocomplete="off">
                <option value="">Formats</option>
                <?php foreach ( $formats as $terme ) : ?>
                    <option value="<?php echo esc_attr( $terme->slug ); ?>"><?php echo esc_html( $terme->name ); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <select id="filtre-tri" aria-label="Trier par" autocomplete="off">
            <option value="" disabled selected>Trier par</option>
            <option value="DESC">Plus récentes</option>
            <option value="ASC">Plus anciennes</option>
        </select>

    </section>


    <?php
    // Les 8 premieres photos sont rendues en PHP : pas d'appel Ajax au
    // chargement de la page, c'est le second point "green code" demande.
    $catalogue = new WP_Query( motaphoto_args_catalogue() );
    ?>

    <div class="grille-photos" id="grille-photos">
        <?php
        while ( $catalogue->have_posts() ) :
            $catalogue->the_post();
            get_template_part( 'template-parts/carte-photo' );
        endwhile;
        wp_reset_postdata();
        ?>
    </div>

    <p class="catalogue-message" id="catalogue-message" role="status"></p>

    <div class="charger-plus">
        <?php if ( $catalogue->max_num_pages > 1 ) : ?>
            <button class="bouton" id="charger-plus">Charger plus</button>
        <?php endif; ?>
    </div>

</main>

<?php get_footer(); ?>
