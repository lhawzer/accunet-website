=== Accunet ===
Version: 1.0.0
Requires at least: 6.0
Requires PHP: 7.4
License: GPLv2 or later

WordPress theme for Accunet Telecommunication Services (Talomo, Davao City).
Same design as https://lhawzer.github.io/accunet-website/5-pages/

== Install ==
1. WordPress admin > Appearance > Themes > Add New Theme > Upload Theme.
2. Choose accunet-theme.zip, click Install Now, then Activate.

On activation the theme:
* creates the pages Home, About, Services, Our Works, Careers and Contact
  (pages that already exist with those slugs are kept),
* sets Home as the front page (Settings > Reading),
* builds the header menu and footer links (Appearance > Menus).

== Editing ==
* Phone, tap-to-call number, address, office hours and the Google Maps
  search: Appearance > Customize > Business Details.
* Menu: Appearance > Menus. Give an item the CSS class "cta" to show it as
  the amber button (turn on "CSS Classes" under Screen Options).
* Page text and photos live in the theme files:
    front-page.php                  Home
    templates/template-about.php    About
    templates/template-services.php Services
    templates/template-works.php    Our Works (photos in assets/images/works/)
    templates/template-careers.php  Careers
    templates/template-contact.php  Contact
* Any other page you add in the editor uses the same header, footer and
  styling (page.php).

== Before going live ==
The theme does not block search engines. While the site is a preview, tick
Settings > Reading > "Discourage search engines from indexing this site",
and untick it when the owner approves.
