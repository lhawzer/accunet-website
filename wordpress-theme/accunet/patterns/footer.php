<?php
/**
 * Title: Accunet footer
 * Slug: accunet/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: false
 */

$accunet_nav = array(
	'className'   => 'foot-nav',
	'overlayMenu' => 'never',
	'layout'      => array( 'type' => 'flex' ),
);
$accunet_ref = (int) get_option( 'accunet_nav_id' );
if ( $accunet_ref && get_post( $accunet_ref ) ) {
	$accunet_nav = array( 'ref' => $accunet_ref ) + $accunet_nav;
}
?>
<!-- wp:group {"className":"wrap foot"} -->
<div class="wp-block-group wrap foot"><!-- wp:navigation <?php echo wp_json_encode( $accunet_nav ); ?> /-->

<!-- wp:paragraph -->
<p><strong>Accunet Telecommunication Services</strong><br>Telecommunications Contractor · Talomo, Davao City</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="tel:+63843339035">(084) 333 9035</a> · © <span id="yr"><?php echo esc_html( gmdate( 'Y' ) ); ?></span> Accunet. All rights reserved.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"callbar"} -->
<div class="wp-block-group callbar"><!-- wp:buttons {"className":"callbar-btns"} -->
<div class="wp-block-buttons callbar-btns"><!-- wp:button {"className":"btn-primary"} -->
<div class="wp-block-button btn-primary"><a class="wp-block-button__link wp-element-button" href="tel:+63843339035">📞 Call Now</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"btn-ghost-dark","linkTarget":"_blank","rel":"noreferrer noopener"} -->
<div class="wp-block-button btn-ghost-dark"><a class="wp-block-button__link wp-element-button" href="https://www.google.com/maps/dir/?api=1&amp;destination=Accunet+Telecommunication+Services+Perkin+St+Solariega+Talomo+Davao+City" target="_blank" rel="noreferrer noopener">📍 Directions</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
