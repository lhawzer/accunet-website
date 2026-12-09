<?php
/**
 * Template Name: Accunet Contact
 *
 * @package Accunet
 */

get_header();
?>
<main id="top">
  <section class="page-hero">
    <div class="wrap">
      <div class="crumbs"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> / Contact</div>
      <h1>Contact Us</h1>
      <p>Visit or call our office in Talomo, Davao City.</p>
    </div>
  </section>
  <!-- CONTACT -->
  <section id="contact">
    <div class="wrap">
      <div class="center reveal">
        <span class="kicker">Get In Touch</span>
        <h2>Visit or call our office</h2>
        <p class="sub">For project inquiries, equipment questions or partnerships, we'd be glad to hear from you.</p>
      </div>
      <div class="contact-grid">
        <div class="info reveal">
          <div class="info-row">
            <div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg></div>
            <div><h4>Address</h4><p><?php echo nl2br( esc_html( accunet_opt( 'address' ) ) ); ?></p>
              <a href="<?php echo esc_url( accunet_directions_url() ); ?>" target="_blank" rel="noopener"><small style="color:var(--cyan);font-weight:700">Get directions →</small></a></div>
          </div>
          <div class="info-row">
            <div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg></div>
            <div><h4>Phone</h4><a href="<?php echo esc_attr( accunet_tel_link() ); ?>"><?php echo esc_html( accunet_opt( 'phone' ) ); ?></a><small>Tap to call</small></div>
          </div>
          <div class="info-row">
            <div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></div>
            <div><h4>Office Hours</h4><p><?php echo esc_html( accunet_opt( 'hours' ) ); ?></p><small>Hours may change on public holidays, so please call ahead.</small></div>
          </div>
        </div>
        <div class="map reveal">
          <iframe title="Map showing Accunet Telecommunication Services in Talomo, Davao City" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
            src="<?php echo esc_url( accunet_map_embed_url() ); ?>"></iframe>
        </div>
      </div>
    </div>
  </section>
</main>

<?php
get_footer();
