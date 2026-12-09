<?php
/**
 * Site header.
 *
 * @package Accunet
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#top"><?php esc_html_e( 'Skip to content', 'accunet' ); ?></a>

<header>
  <nav class="wrap nav" aria-label="<?php esc_attr_e( 'Main', 'accunet' ); ?>">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> home">
      <svg class="logo" viewBox="0 0 64 64" aria-hidden="true"><rect width="64" height="64" rx="14" fill="#123a63"/><path d="M32 16 L44 50 H38 L32 31 L26 50 H20 Z" fill="#ffb020"/><circle cx="32" cy="15" r="4" fill="#00c2d1"/><path d="M22 12a14 14 0 0 0 0 10M42 12a14 14 0 0 1 0 10" stroke="#00c2d1" stroke-width="2.5" fill="none" stroke-linecap="round"/></svg>
      <span>ACCUNET<small>Telecommunication Services</small></span>
    </a>
    <button class="burger" aria-label="<?php esc_attr_e( 'Open menu', 'accunet' ); ?>" aria-expanded="false" aria-controls="menu"><span></span><span></span><span></span></button>
    <?php
    wp_nav_menu(
        array(
            'theme_location' => 'primary',
            'container'      => false,
            'menu_class'     => 'menu',
            'menu_id'        => 'menu',
            'depth'          => 1,
            'fallback_cb'    => 'accunet_fallback_menu',
        )
    );
    ?>
  </nav>
</header>
