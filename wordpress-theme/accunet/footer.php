<?php
/**
 * Site footer.
 *
 * @package Accunet
 */
?>

<footer>
  <div class="wrap foot">
    <?php
    wp_nav_menu(
        array(
            'theme_location' => 'footer',
            'container'      => false,
            'menu_class'     => 'foot-links',
            'depth'          => 1,
            'fallback_cb'    => 'accunet_fallback_footer_menu',
        )
    );
    ?>
    <div><strong style="color:#fff">Accunet Telecommunication Services</strong><br>Telecommunications Contractor · Talomo, Davao City</div>
    <div><a href="<?php echo esc_attr( accunet_tel_link() ); ?>"><?php echo esc_html( accunet_opt( 'phone' ) ); ?></a> · © <span id="yr"><?php echo esc_html( gmdate( 'Y' ) ); ?></span> Accunet. All rights reserved.</div>
  </div>
</footer>

<div class="callbar">
  <a class="btn btn-primary" href="<?php echo esc_attr( accunet_tel_link() ); ?>">📞 <?php esc_html_e( 'Call Now', 'accunet' ); ?></a>
  <a class="btn btn-ghost" href="<?php echo esc_url( accunet_directions_url() ); ?>" target="_blank" rel="noopener">📍 <?php esc_html_e( 'Directions', 'accunet' ); ?></a>
</div>

<?php wp_footer(); ?>
</body>
</html>
