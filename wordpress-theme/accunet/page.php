<?php
/**
 * Default page: for any new page you add in the WordPress editor.
 *
 * @package Accunet
 */

get_header();
?>
<main id="top">
<?php while ( have_posts() ) : the_post(); ?>
  <section class="page-hero">
    <div class="wrap">
      <div class="crumbs"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'accunet' ); ?></a> / <?php the_title(); ?></div>
      <h1><?php the_title(); ?></h1>
      <?php if ( has_excerpt() ) : ?><p><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
    </div>
  </section>
  <section>
    <div class="wrap">
      <div class="entry-content"><?php the_content(); ?></div>
    </div>
  </section>
<?php endwhile; ?>
</main>
<?php
get_footer();
