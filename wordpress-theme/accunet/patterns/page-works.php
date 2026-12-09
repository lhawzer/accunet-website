<?php
/**
 * Title: Our Works page (Accunet)
 * Slug: accunet/page-works
 * Categories: accunet
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1280
 * Description: Full our works page layout. Insert it on an empty page that uses the Full-width sections template.
 */
?>
<!-- wp:group {"tagName":"section","className":"page-hero"} -->
<section class="wp-block-group page-hero"><!-- wp:group {"className":"wrap"} -->
<div class="wp-block-group wrap"><!-- wp:paragraph {"className":"crumbs"} -->
<p class="crumbs"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> / Our Works</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Our Works</h1>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Photos from our recent telecom projects across Mindanao: pole and tower installation, cell site work and civil works. Tap a photo to see it full size.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","anchor":"works","className":"bg-white pt-small"} -->
<section id="works" class="wp-block-group bg-white pt-small"><!-- wp:group {"className":"wrap"} -->
<div class="wp-block-group wrap"><!-- wp:html -->
<div class="filters" role="group" aria-label="Filter projects">
        <button type="button" data-filter="all" aria-pressed="true">All projects</button>
        <button type="button" data-filter="pole" aria-pressed="false">Poles &amp; towers</button>
        <button type="button" data-filter="site" aria-pressed="false">Cell sites</button>
        <button type="button" data-filter="civil" aria-pressed="false">Civil works</button>
      </div>
<!-- /wp:html -->
<!-- wp:group {"className":"gallery"} -->
<div class="wp-block-group gallery"><!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"cat-civil wide"} -->
<figure class="wp-block-image size-full cat-civil wide"><a href="<?php echo esc_url( get_theme_file_uri( 'assets/images/works/work-7.webp' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/works/work-7-sm.webp' ) ); ?>" alt="Cell site foundation: column concrete pouring, Tagum City"/></a><figcaption class="wp-element-caption"><strong>Cell site foundation: column concrete pouring</strong>Tagum City · 2020</figcaption></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"cat-site"} -->
<figure class="wp-block-image size-full cat-site"><a href="<?php echo esc_url( get_theme_file_uri( 'assets/images/works/work-4.webp' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/works/work-4-sm.webp' ) ); ?>" alt="Rooftop cell site antenna installation, Poblacion District, Davao City"/></a><figcaption class="wp-element-caption"><strong>Rooftop cell site antenna installation</strong>Poblacion District, Davao City · 2020</figcaption></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"cat-pole"} -->
<figure class="wp-block-image size-full cat-pole"><a href="<?php echo esc_url( get_theme_file_uri( 'assets/images/works/work-2.webp' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/works/work-2.webp' ) ); ?>" alt="Tower section lift with our field crew, Davao City"/></a><figcaption class="wp-element-caption"><strong>Tower section lift with our field crew</strong>Davao City</figcaption></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"cat-pole"} -->
<figure class="wp-block-image size-full cat-pole"><a href="<?php echo esc_url( get_theme_file_uri( 'assets/images/works/work-8.webp' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/works/work-8-sm.webp' ) ); ?>" alt="35 ft pole erection, Davao–Cotabato Road, Kabacan, Cotabato"/></a><figcaption class="wp-element-caption"><strong>35 ft pole erection</strong>Davao–Cotabato Road, Kabacan, Cotabato · 2020</figcaption></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"cat-pole"} -->
<figure class="wp-block-image size-full cat-pole"><a href="<?php echo esc_url( get_theme_file_uri( 'assets/images/works/work-1.webp' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/works/work-1.webp' ) ); ?>" alt="Crane-assisted lift on site, Davao City"/></a><figcaption class="wp-element-caption"><strong>Crane-assisted lift on site</strong>Davao City</figcaption></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"cat-site"} -->
<figure class="wp-block-image size-full cat-site"><a href="<?php echo esc_url( get_theme_file_uri( 'assets/images/works/work-6.webp' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/works/work-6.webp' ) ); ?>" alt="Tower climber at the antenna mount, Davao City"/></a><figcaption class="wp-element-caption"><strong>Tower climber at the antenna mount</strong>Davao City</figcaption></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"cat-pole"} -->
<figure class="wp-block-image size-full cat-pole"><a href="<?php echo esc_url( get_theme_file_uri( 'assets/images/works/work-5.webp' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/works/work-5-sm.webp' ) ); ?>" alt="Removal of a 25 ft lightweight pole, Davao–Cotabato Road, Kabacan, Cotabato"/></a><figcaption class="wp-element-caption"><strong>Removal of a 25 ft lightweight pole</strong>Davao–Cotabato Road, Kabacan, Cotabato · 2020</figcaption></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"cat-pole wide-sm"} -->
<figure class="wp-block-image size-full cat-pole wide-sm"><a href="<?php echo esc_url( get_theme_file_uri( 'assets/images/works/work-3.webp' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/works/work-3.webp' ) ); ?>" alt="Rigging a pole section for lifting, Davao City"/></a><figcaption class="wp-element-caption"><strong>Rigging a pole section for lifting</strong>Davao City</figcaption></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","className":"pt-0"} -->
<section class="wp-block-group pt-0"><!-- wp:group {"className":"wrap"} -->
<div class="wp-block-group wrap"><!-- wp:group {"className":"cta-band reveal"} -->
<div class="wp-block-group cta-band reveal"><!-- wp:group -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading">Planning a telecom project?</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Call us to talk about scope, schedule and site requirements.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:buttons {"className":"btns"} -->
<div class="wp-block-buttons btns"><!-- wp:button {"className":"btn-primary btn-call"} -->
<div class="wp-block-button btn-primary btn-call"><a class="wp-block-button__link wp-element-button" href="tel:+63843339035">Call (084) 333 9035</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"btn-ghost"} -->
<div class="wp-block-button btn-ghost"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( accunet_page_url( 'contact' ) ); ?>">Contact Us</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
