<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="header">

    <a class="header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
        <?php bloginfo( 'name' ); ?>
    </a>

    <!-- aria-expanded dit si le menu est ouvert : le CSS s'en sert pour dessiner la croix -->
    <button class="header__burger" id="burger" aria-label="Menu" aria-expanded="false" aria-controls="menu-principal">
        <span></span>
        <span></span>
        <span></span>
    </button>

    <nav class="header__menu" id="menu-principal">
        <?php
        wp_nav_menu( array(
            'theme_location' => 'menu_principal',
            'container'      => false,
        ) );
        ?>
    </nav>

</header>
