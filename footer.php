<footer class="footer">
    <?php
    wp_nav_menu( array(
        'theme_location' => 'menu_footer',
        'container'      => false,
    ) );
    ?>
</footer>


<div class="modale" id="modale-contact" role="dialog" aria-modal="true" aria-label="Formulaire de contact">

    <!-- la croix est en dehors de la boite, sinon le bandeau la recouvre -->
    <button class="modale__fermer" id="fermer-modale" aria-label="Fermer">&times;</button>

    <div class="modale__boite">

        <!-- plus long que la boite expres : il est coupe des deux cotes, comme sur la maquette -->
        <p class="modale__bandeau" aria-hidden="true">
            <span>CONTACTCONTACTCONTACTCONTACTCONTACT</span>
            <span>CONTACTCONTACTCONTACTCONTACTCONTACT</span>
        </p>

        <?php
        // Le formulaire est gere par Contact Form 7 : la cliente peut modifier
        // les champs et le mail depuis Contact > Formulaires, sans toucher au code.
        echo do_shortcode( '[contact-form-7 id="15" title="Contact Nathalie Mota"]' );
        ?>

    </div>
</div>

<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Photo en plein écran">

    <button class="lightbox__fermer" id="lightbox-fermer" aria-label="Fermer">&times;</button>

    <button class="lightbox__nav lightbox__nav--precedente" id="lightbox-precedente">
        <svg class="fleche" viewBox="0 0 26 10" aria-hidden="true"><path d="M26 5H1M5 1L1 5l4 4"/></svg>
        Précédente
    </button>

    <figure class="lightbox__contenu">
        <img id="lightbox-image" src="" alt="">
        <figcaption class="lightbox__legende">
            <span id="lightbox-reference"></span>
            <span id="lightbox-categorie"></span>
        </figcaption>
    </figure>

    <button class="lightbox__nav lightbox__nav--suivante" id="lightbox-suivante">
        Suivante
        <svg class="fleche" viewBox="0 0 26 10" aria-hidden="true"><path d="M0 5h25M21 1l4 4-4 4"/></svg>
    </button>

</div>

<?php wp_footer(); ?>
</body>
</html>
