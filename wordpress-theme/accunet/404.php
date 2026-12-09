<?php
/**
 * Page not found.
 *
 * @package Accunet
 */

get_header();
?>
<main id="top">
  <section class="page-hero">
    <div class="wrap">
      <h1><?php esc_html_e( 'Page not found', 'accunet' ); ?></h1>
      <p><?php esc_html_e( 'The page you are looking for is not here.', 'accunet' ); ?></p>
    </div>
  </section>
  <section>
    <div class="wrap center">
      <a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to Home', 'accunet' ); ?></a>
    </div>
  </section>
</main>
<?php
get_footer();
