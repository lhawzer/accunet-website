<?php
/**
 * Title: Home page (Accunet)
 * Slug: accunet/page-home
 * Categories: accunet
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1280
 * Description: Full home page layout. Insert it on an empty page that uses the Full-width sections template.
 */
?>
<!-- wp:group {"tagName":"section","className":"hero"} -->
<section class="wp-block-group hero"><!-- wp:group {"className":"wrap hero-grid"} -->
<div class="wp-block-group wrap hero-grid"><!-- wp:group -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Telecommunications Contractor · Davao City</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Reliable telecom field work, <em>surveyed right</em> from the start.</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"lead"} -->
<p class="lead">Accunet Telecommunication Services supports telecom projects across Mindanao with technical site surveys, coordinated field teams, careful survey documentation, and GPS tracking device supply.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"className":"btns"} -->
<div class="wp-block-buttons btns"><!-- wp:button {"className":"btn-primary btn-call"} -->
<div class="wp-block-button btn-primary btn-call"><a class="wp-block-button__link wp-element-button" href="tel:+63843339035">Call (084) 333 9035</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"btn-ghost"} -->
<div class="wp-block-button btn-ghost"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( accunet_page_url( 'services' ) ); ?>">Our Services</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
<!-- wp:group {"className":"hero-meta"} -->
<div class="wp-block-group hero-meta"><!-- wp:paragraph {"className":"meta-loc"} -->
<p class="meta-loc">Talomo, Davao City</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"meta-time"} -->
<p class="meta-time">Office opens 9:00 AM</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:html -->
<div class="hero-art" aria-hidden="true"><svg viewBox="0 0 480 420">
          <defs>
            <linearGradient id="hg1" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#1b4c7c"/><stop offset="1" stop-color="#0d2f52"/></linearGradient>
            <linearGradient id="hg2" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#00c2d1"/><stop offset="1" stop-color="#0090b8"/></linearGradient>
            <pattern id="grid" width="24" height="24" patternUnits="userSpaceOnUse"><path d="M24 0H0V24" fill="none" stroke="rgba(255,255,255,.07)"/></pattern>
          </defs>
          <rect x="10" y="20" width="460" height="380" rx="28" fill="url(#hg1)"/>
          <rect x="10" y="20" width="460" height="380" rx="28" fill="url(#grid)"/>
          <path d="M10 330 Q120 270 230 310 T470 290 V372 a28 28 0 0 1-28 28 H38 a28 28 0 0 1-28-28Z" fill="#0a2644"/>
          <path d="M10 350 Q160 310 300 345 T470 335 V372 a28 28 0 0 1-28 28 H38 a28 28 0 0 1-28-28Z" fill="#082039"/>
          <circle class="pulse" cx="240" cy="96" r="70" fill="none" stroke="#00c2d1" stroke-width="2"/>
          <circle class="pulse d2" cx="240" cy="96" r="70" fill="none" stroke="#00c2d1" stroke-width="2"/>
          <circle class="pulse d3" cx="240" cy="96" r="70" fill="none" stroke="#00c2d1" stroke-width="2"/>
          <g stroke="#ffb020" stroke-width="5" stroke-linecap="round" fill="none">
            <path d="M240 96 L196 330 M240 96 L284 330"/>
            <path d="M226 170 H254 M216 225 H264 M206 280 H274" stroke-width="4"/>
            <path d="M226 170 L264 225 M254 170 L216 225 M216 225 L274 280 M264 225 L206 280" stroke-width="3" opacity=".8"/>
          </g>
          <rect x="226" y="110" width="10" height="34" rx="3" fill="#e8eef5"/>
          <rect x="244" y="110" width="10" height="34" rx="3" fill="#e8eef5"/>
          <circle cx="240" cy="92" r="9" fill="#00c2d1"/>
          <circle cx="240" cy="92" r="4" fill="#fff"/>
          <g transform="translate(92 236)"><path d="M0 0c-13 0-22 9-22 21 0 16 22 37 22 37s22-21 22-37C22 9 13 0 0 0z" fill="url(#hg2)"/><circle cx="0" cy="20" r="8" fill="#fff"/></g>
          <g transform="translate(392 210)"><path d="M0 0c-13 0-22 9-22 21 0 16 22 37 22 37s22-21 22-37C22 9 13 0 0 0z" fill="#ffb020"/><circle cx="0" cy="20" r="8" fill="#fff"/></g>
          <path d="M92 262 C150 200 330 190 392 236" stroke="#7fe9f1" stroke-width="2" stroke-dasharray="6 8" fill="none"/>
          <g transform="translate(316 52)">
            <rect width="132" height="84" rx="12" fill="#fff"/>
            <rect x="14" y="14" width="60" height="8" rx="4" fill="#0b2a4a"/>
            <rect x="14" y="32" width="104" height="6" rx="3" fill="#d9e3ec"/>
            <rect x="14" y="46" width="84" height="6" rx="3" fill="#d9e3ec"/>
            <circle cx="104" cy="64" r="11" fill="#00c2d1"/>
            <path d="M98 64l4 4 8-8" stroke="#fff" stroke-width="2.6" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
            <rect x="14" y="60" width="50" height="6" rx="3" fill="#ffb020"/>
          </g>
        </svg></div>
<!-- /wp:html -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","anchor":"services","className":"bg-white"} -->
<section id="services" class="wp-block-group bg-white"><!-- wp:group {"className":"wrap"} -->
<div class="wp-block-group wrap"><!-- wp:group {"className":"center reveal"} -->
<div class="wp-block-group center reveal"><!-- wp:paragraph {"className":"kicker"} -->
<p class="kicker">What We Do</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Our Services</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"sub"} -->
<p class="sub">Support for telecom projects in the field and in the back office.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"cards"} -->
<div class="wp-block-group cards"><!-- wp:group {"className":"card reveal"} -->
<div class="wp-block-group card reveal"><!-- wp:html -->
<div class="art" aria-hidden="true"><svg viewBox="0 0 320 200"><rect width="320" height="200" fill="#123a63"/><path d="M0 160 Q80 130 160 150 T320 140 V200 H0Z" fill="#0b2a4a"/><g stroke="#ffb020" stroke-width="4" stroke-linecap="round"><path d="M160 40 L136 160 M160 40 L184 160 M146 95 H174 M141 125 H179"/></g><circle cx="160" cy="38" r="6" fill="#00c2d1"/><circle cx="160" cy="38" r="26" fill="none" stroke="#00c2d1" stroke-width="2" opacity=".6"/><circle cx="160" cy="38" r="46" fill="none" stroke="#00c2d1" stroke-width="2" opacity=".3"/><g transform="translate(232 70)"><rect width="56" height="70" rx="8" fill="#fff"/><path d="M12 18h32M12 30h24M12 42h28" stroke="#c7d3de" stroke-width="4" stroke-linecap="round"/><circle cx="40" cy="56" r="8" fill="#00c2d1"/></g></svg></div>
<!-- /wp:html -->
<!-- wp:group {"className":"body"} -->
<div class="wp-block-group body"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Technical Site Surveys</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>On-site technical surveys that capture accurate measurements and site details for telecom builds and upgrades.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"more"} -->
<p class="more"><a href="<?php echo esc_url( accunet_page_url( 'services' ) ); ?>">Learn more →</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"card reveal"} -->
<div class="wp-block-group card reveal"><!-- wp:html -->
<div class="art" aria-hidden="true"><svg viewBox="0 0 320 200"><rect width="320" height="200" fill="#123a63"/><g fill="none" stroke="#7fe9f1" stroke-width="2" stroke-dasharray="5 6"><path d="M80 120 L160 70 L240 120 L80 120"/></g><g><circle cx="160" cy="70" r="22" fill="#ffb020"/><circle cx="80" cy="120" r="22" fill="#00c2d1"/><circle cx="240" cy="120" r="22" fill="#00c2d1"/></g><g fill="#0b2a4a"><circle cx="160" cy="64" r="7"/><path d="M147 82a13 10 0 0 1 26 0z"/><circle cx="80" cy="114" r="7"/><path d="M67 132a13 10 0 0 1 26 0z"/><circle cx="240" cy="114" r="7"/><path d="M227 132a13 10 0 0 1 26 0z"/></g><rect x="60" y="160" width="200" height="10" rx="5" fill="#0b2a4a"/><rect x="60" y="160" width="130" height="10" rx="5" fill="#ffb020"/></svg></div>
<!-- /wp:html -->
<!-- wp:group {"className":"body"} -->
<div class="wp-block-group body"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Field Team Coordination</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Field teams that are planned, scheduled and supervised so site work runs smoothly in Davao City, Cagayan de Oro and beyond.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"more"} -->
<p class="more"><a href="<?php echo esc_url( accunet_page_url( 'services' ) ); ?>">Learn more →</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"card reveal"} -->
<div class="wp-block-group card reveal"><!-- wp:html -->
<div class="art" aria-hidden="true"><svg viewBox="0 0 320 200"><rect width="320" height="200" fill="#123a63"/><rect x="70" y="30" width="180" height="120" rx="10" fill="#0b2a4a" stroke="#2a5c8c" stroke-width="2"/><rect x="84" y="46" width="70" height="8" rx="4" fill="#fff"/><path d="M84 70h150M84 86h120M84 102h136M84 118h90" stroke="#2f6496" stroke-width="6" stroke-linecap="round"/><circle cx="222" cy="128" r="26" fill="#00c2d1"/><path d="M210 128l8 8 16-16" stroke="#fff" stroke-width="5" fill="none" stroke-linecap="round" stroke-linejoin="round"/><rect x="140" y="150" width="40" height="12" fill="#2a5c8c"/><rect x="116" y="162" width="88" height="8" rx="4" fill="#2a5c8c"/></svg></div>
<!-- /wp:html -->
<!-- wp:group {"className":"body"} -->
<div class="wp-block-group body"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Survey Documentation &amp; Validation</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Back-office technical review of survey reports and documents, so the data delivered to clients is complete and correct.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"more"} -->
<p class="more"><a href="<?php echo esc_url( accunet_page_url( 'services' ) ); ?>">Learn more →</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"card reveal"} -->
<div class="wp-block-group card reveal"><!-- wp:html -->
<div class="art" aria-hidden="true"><svg viewBox="0 0 320 200"><rect width="320" height="200" fill="#123a63"/><g stroke="rgba(255,255,255,.08)"><path d="M0 50H320M0 100H320M0 150H320M80 0V200M160 0V200M240 0V200"/></g><path d="M40 160 C90 120 120 150 160 110 S250 60 280 50" stroke="#7fe9f1" stroke-width="3" fill="none" stroke-dasharray="7 7"/><g transform="translate(280 22)"><path d="M0 0c-12 0-20 8-20 19 0 15 20 33 20 33s20-18 20-33C20 8 12 0 0 0z" fill="#ffb020"/><circle cy="18" r="7" fill="#fff"/></g><g transform="translate(96 112)"><rect x="-30" y="-20" width="60" height="40" rx="10" fill="#e8eef5"/><rect x="-20" y="-10" width="40" height="20" rx="4" fill="#0b2a4a"/><circle cx="0" cy="0" r="4" fill="#00c2d1"/></g><circle cx="40" cy="160" r="6" fill="#00c2d1"/></svg></div>
<!-- /wp:html -->
<!-- wp:group {"className":"body"} -->
<div class="wp-block-group body"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">GPS Tracking Devices</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Supply of GPS tracking devices for fleet, asset and equipment monitoring. Contact us for availability.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"more"} -->
<p class="more"><a href="<?php echo esc_url( accunet_page_url( 'services' ) ); ?>">Learn more →</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section"} -->
<section class="wp-block-group"><!-- wp:group {"className":"wrap"} -->
<div class="wp-block-group wrap"><!-- wp:group {"className":"center reveal"} -->
<div class="wp-block-group center reveal"><!-- wp:paragraph {"className":"kicker"} -->
<p class="kicker">Why Accunet</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">A local partner for telecom projects</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"sub"} -->
<p class="sub">Based in Talomo, Davao City, and working on telecom projects across Mindanao.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"split"} -->
<div class="wp-block-group split"><!-- wp:group {"className":"tile reveal"} -->
<div class="wp-block-group tile reveal"><!-- wp:html -->
<div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><circle cx="17.5" cy="9" r="2.5"/><path d="M16 14.2a5 5 0 0 1 6 4.8"/></svg></div>
<!-- /wp:html -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Field-proven teams</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Coordinated teams carrying out technical surveys on the ground.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"tile reveal"} -->
<div class="wp-block-group tile reveal"><!-- wp:html -->
<div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><path d="M14 3v6h6M8 14l3 3 5-6"/></svg></div>
<!-- /wp:html -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Accurate documentation</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Every survey report is reviewed and validated before it reaches you.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"tile reveal"} -->
<div class="wp-block-group tile reveal"><!-- wp:html -->
<div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg></div>
<!-- /wp:html -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Mindanao coverage</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Davao City, Cagayan de Oro and other sites across Mindanao.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:buttons {"className":"btns is-centered reveal"} -->
<div class="wp-block-buttons btns is-centered reveal"><!-- wp:button {"className":"btn-ghost-dark"} -->
<div class="wp-block-button btn-ghost-dark"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( accunet_page_url( 'about' ) ); ?>">More about us →</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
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
<p>Call our office in Talomo, Davao City to talk about your sites and timeline.</p>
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
