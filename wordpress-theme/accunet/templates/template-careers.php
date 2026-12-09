<?php
/**
 * Template Name: Accunet Careers
 *
 * @package Accunet
 */

get_header();
?>
<main id="top">
  <section class="page-hero">
    <div class="wrap">
      <div class="crumbs"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> / Careers</div>
      <h1>Careers at Accunet</h1>
      <p>Build your telecom career with a local contractor in Davao City.</p>
    </div>
  </section>
  <section>
    <div class="wrap">
      <div class="center reveal">
        <span class="kicker">Join Our Team</span>
        <h2>Roles we hire for</h2>
        <p class="sub">Openings change from time to time. These are the kinds of roles we usually look for.</p>
      </div>
      <div class="split">
        <div class="tile reveal"><div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><path d="M14 3v6h6M8 14l3 3 5-6"/></svg></div><h3>Technical Survey Reviewer</h3><p>Back-office review and validation of survey reports and documents.</p></div>
        <div class="tile reveal"><div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><circle cx="17.5" cy="9" r="2.5"/><path d="M16 14.2a5 5 0 0 1 6 4.8"/></svg></div><h3>Field Team Staff</h3><p>On-site work as part of our coordinated survey teams.</p></div>
        <div class="tile reveal"><div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg></div><h3>How to apply</h3><p>Call our office at <a href="<?php echo esc_attr( accunet_tel_link() ); ?>" style="color:var(--navy);font-weight:700"><?php echo esc_html( accunet_opt( 'phone' ) ); ?></a> to ask about current openings.</p></div>
      </div>
    </div>
  </section>

  <!-- CAREERS -->
  <section id="careers" style="padding-top:0">
    <div class="wrap">
      <div class="careers reveal">
        <div>
          <span class="kicker">Careers</span>
          <h2>Build your telecom career with Accunet</h2>
          <p>We hire from time to time for field and back-office roles, such as technical survey reviewers and field team staff. Call our office to ask about current openings.</p>
        </div>
        <div class="btns">
          <a class="btn btn-primary" href="<?php echo esc_attr( accunet_tel_link() ); ?>">Ask About Openings</a>
        </div>
      </div>
    </div>
  </section>
</main>

<?php
get_footer();
