<?php
/**
 * Template Name: Accunet Our Works
 *
 * @package Accunet
 */

get_header();
?>
<main id="top">
  <section class="page-hero">
    <div class="wrap">
      <div class="crumbs"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> / Our Works</div>
      <h1>Our Works</h1>
      <p>Photos from our recent telecom projects across Mindanao: pole and tower installation, cell site work and civil works. Tap a photo to see it full size.</p>
    </div>
  </section>
  <section id="works" style="padding-top:12px">
    <div class="wrap">
      <div class="filters" role="group" aria-label="Filter projects">
        <button type="button" data-filter="all" aria-pressed="true">All projects</button>
        <button type="button" data-filter="pole" aria-pressed="false">Poles &amp; towers</button>
        <button type="button" data-filter="site" aria-pressed="false">Cell sites</button>
        <button type="button" data-filter="civil" aria-pressed="false">Civil works</button>
      </div>
      <ul class="gallery">
        <li data-cat="civil" class="wide">
          <button type="button" class="shot" data-full="<?php echo esc_url( get_theme_file_uri( 'assets/images/works/work-7.webp' ) ); ?>" data-w="1280" data-h="960" aria-label="View photo: Cell site foundation: column concrete pouring">
            <figure><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/works/work-7-sm.webp' ) ); ?>" width="480" height="360" alt="Cell site foundation: column concrete pouring, Tagum City" loading="lazy" decoding="async"><figcaption><strong>Cell site foundation: column concrete pouring</strong><span>Tagum City · 2020</span></figcaption></figure>
          </button>
        </li>
        <li data-cat="site">
          <button type="button" class="shot" data-full="<?php echo esc_url( get_theme_file_uri( 'assets/images/works/work-4.webp' ) ); ?>" data-w="641" data-h="854" aria-label="View photo: Rooftop cell site antenna installation">
            <figure><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/works/work-4-sm.webp' ) ); ?>" width="480" height="640" alt="Rooftop cell site antenna installation, Poblacion District, Davao City" loading="lazy" decoding="async"><figcaption><strong>Rooftop cell site antenna installation</strong><span>Poblacion District, Davao City · 2020</span></figcaption></figure>
          </button>
        </li>
        <li data-cat="pole">
          <button type="button" class="shot" data-full="<?php echo esc_url( get_theme_file_uri( 'assets/images/works/work-2.webp' ) ); ?>" data-w="368" data-h="553" aria-label="View photo: Tower section lift with our field crew">
            <figure><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/works/work-2.webp' ) ); ?>" width="368" height="553" alt="Tower section lift with our field crew, Davao City" loading="lazy" decoding="async"><figcaption><strong>Tower section lift with our field crew</strong><span>Davao City</span></figcaption></figure>
          </button>
        </li>
        <li data-cat="pole">
          <button type="button" class="shot" data-full="<?php echo esc_url( get_theme_file_uri( 'assets/images/works/work-8.webp' ) ); ?>" data-w="641" data-h="854" aria-label="View photo: 35 ft pole erection">
            <figure><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/works/work-8-sm.webp' ) ); ?>" width="480" height="640" alt="35 ft pole erection, Davao–Cotabato Road, Kabacan, Cotabato" loading="lazy" decoding="async"><figcaption><strong>35 ft pole erection</strong><span>Davao–Cotabato Road, Kabacan, Cotabato · 2020</span></figcaption></figure>
          </button>
        </li>
        <li data-cat="pole">
          <button type="button" class="shot" data-full="<?php echo esc_url( get_theme_file_uri( 'assets/images/works/work-1.webp' ) ); ?>" data-w="363" data-h="571" aria-label="View photo: Crane-assisted lift on site">
            <figure><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/works/work-1.webp' ) ); ?>" width="363" height="571" alt="Crane-assisted lift on site, Davao City" loading="lazy" decoding="async"><figcaption><strong>Crane-assisted lift on site</strong><span>Davao City</span></figcaption></figure>
          </button>
        </li>
        <li data-cat="site">
          <button type="button" class="shot" data-full="<?php echo esc_url( get_theme_file_uri( 'assets/images/works/work-6.webp' ) ); ?>" data-w="365" data-h="572" aria-label="View photo: Tower climber at the antenna mount">
            <figure><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/works/work-6.webp' ) ); ?>" width="365" height="572" alt="Tower climber at the antenna mount, Davao City" loading="lazy" decoding="async"><figcaption><strong>Tower climber at the antenna mount</strong><span>Davao City</span></figcaption></figure>
          </button>
        </li>
        <li data-cat="pole">
          <button type="button" class="shot" data-full="<?php echo esc_url( get_theme_file_uri( 'assets/images/works/work-5.webp' ) ); ?>" data-w="641" data-h="854" aria-label="View photo: Removal of a 25 ft lightweight pole">
            <figure><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/works/work-5-sm.webp' ) ); ?>" width="480" height="640" alt="Removal of a 25 ft lightweight pole, Davao–Cotabato Road, Kabacan, Cotabato" loading="lazy" decoding="async"><figcaption><strong>Removal of a 25 ft lightweight pole</strong><span>Davao–Cotabato Road, Kabacan, Cotabato · 2020</span></figcaption></figure>
          </button>
        </li>
        <li data-cat="pole" class="wide-sm">
          <button type="button" class="shot" data-full="<?php echo esc_url( get_theme_file_uri( 'assets/images/works/work-3.webp' ) ); ?>" data-w="364" data-h="569" aria-label="View photo: Rigging a pole section for lifting">
            <figure><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/works/work-3.webp' ) ); ?>" width="364" height="569" alt="Rigging a pole section for lifting, Davao City" loading="lazy" decoding="async"><figcaption><strong>Rigging a pole section for lifting</strong><span>Davao City</span></figcaption></figure>
          </button>
        </li>
      </ul>
    </div>
  </section>
  <section style="padding-top:0">
    <div class="wrap">
      <div class="cta-band reveal">
        <div><h2>Planning a telecom project?</h2><p>Call us to talk about scope, schedule and site requirements.</p></div>
        <div class="btns" style="margin-top:0">
          <a class="btn btn-primary" href="<?php echo esc_attr( accunet_tel_link() ); ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg> Call <?php echo esc_html( accunet_opt( 'phone' ) ); ?></a>
          <a class="btn btn-ghost" href="<?php echo esc_url( accunet_page_url( 'contact' ) ); ?>">Contact Us</a>
        </div>
      </div>
    </div>
  </section>
</main>

<dialog class="lb" id="lb" aria-label="Project photo viewer">
  <div class="lb-top"><span class="lb-count" id="lbCount"></span><button type="button" class="lb-btn" id="lbClose" aria-label="Close">&times;</button></div>
  <div class="lb-stage" id="lbStage">
    <button type="button" class="lb-btn lb-prev" id="lbPrev" aria-label="Previous photo">&#8249;</button>
    <img id="lbImg" alt="">
    <button type="button" class="lb-btn lb-next" id="lbNext" aria-label="Next photo">&#8250;</button>
  </div>
  <div class="lb-cap"><strong id="lbTitle"></strong><span id="lbLoc"></span></div>
</dialog>

<?php
get_footer();
