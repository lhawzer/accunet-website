<?php
/**
 * Fallback for posts, archives and search.
 *
 * @package Accunet
 */

get_header();
?>
<main id="top">
  <section class="page-hero">
    <div class="wrap">
      <div class="crumbs"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'accunet' ); ?></a></div>
      <h1><?php echo is_singular() ? esc_html( get_the_title() ) : wp_kses_post( get_the_archive_title() ?: __( 'News', 'accunet' ) ); ?></h1>
    </div>
  </section>
  <section>
    <div class="wrap">
    <?php if ( is_singular() ) : ?>
      <?php while ( have_posts() ) : the_post(); ?>
        <div class="entry-content"><?php the_content(); ?></div>
      <?php endwhile; ?>
    <?php elseif ( have_posts() ) : ?>
      <div class="post-list">
      <?php while ( have_posts() ) : the_post(); ?>
        <article <?php post_class(); ?>>
          <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
          <p><?php echo esc_html( get_the_excerpt() ); ?></p>
        </article>
      <?php endwhile; ?>
      </div>
      <div class="center" style="margin-top:28px"><?php the_posts_pagination(); ?></div>
    <?php else : ?>
      <p class="center"><?php esc_html_e( 'Nothing here yet.', 'accunet' ); ?></p>
    <?php endif; ?>
    </div>
  </section>
</main>
<?php
get_footer();
