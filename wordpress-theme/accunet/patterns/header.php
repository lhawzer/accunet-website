<?php
/**
 * Title: Accunet header
 * Slug: accunet/header
 * Categories: header
 * Block Types: core/template-part/header
 * Inserter: false
 */

$accunet_nav = array(
	'className'              => 'menu-nav',
	'overlayMenu'            => 'mobile',
	'overlayBackgroundColor' => 'navy',
	'overlayTextColor'       => 'white',
	'layout'                 => array(
		'type'           => 'flex',
		'justifyContent' => 'right',
	),
);
$accunet_ref = (int) get_option( 'accunet_nav_id' );
if ( $accunet_ref && get_post( $accunet_ref ) ) {
	$accunet_nav = array( 'ref' => $accunet_ref ) + $accunet_nav;
}
?>
<!-- wp:group {"className":"wrap nav"} -->
<div class="wp-block-group wrap nav"><!-- wp:html -->
<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand" aria-label="Accunet Telecommunication Services home"><svg class="logo" viewBox="0 0 64 64" aria-hidden="true"><rect width="64" height="64" rx="14" fill="#123a63"/><path d="M32 16 L44 50 H38 L32 31 L26 50 H20 Z" fill="#ffb020"/><circle cx="32" cy="15" r="4" fill="#00c2d1"/><path d="M22 12a14 14 0 0 0 0 10M42 12a14 14 0 0 1 0 10" stroke="#00c2d1" stroke-width="2.5" fill="none" stroke-linecap="round"/></svg><span>ACCUNET<small>Telecommunication Services</small></span></a>
<!-- /wp:html -->

<!-- wp:navigation <?php echo wp_json_encode( $accunet_nav ); ?> /--></div>
<!-- /wp:group -->
