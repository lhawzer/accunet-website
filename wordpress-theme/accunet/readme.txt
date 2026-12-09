=== Accunet ===
Version: 2.0.0
Requires at least: 6.5
Requires PHP: 7.4
License: GPLv2 or later

Block theme for Accunet Telecommunication Services (Talomo, Davao City).
Same design as https://lhawzer.github.io/accunet-website/5-pages/
Every section is made of WordPress blocks, so text, buttons, photos and
links can be changed in the editor without touching code.

== Install ==
1. WordPress admin > Appearance > Themes > Add New Theme > Upload Theme.
2. Choose accunet-theme.zip, click Install Now, then Activate.

On activation the theme:
* creates the pages Home, About, Services, Our Works, Careers and Contact
  and fills them with the designed sections (a page that already exists
  with that slug and has content is left alone),
* sets Home as the front page (Settings > Reading),
* creates the menu used in the header and the footer.

== Editing ==
* Page text, buttons and photos: Pages > open the page > click any text or
  photo and change it.
* Header, footer and the phone/Directions bar on phones:
  Appearance > Editor > Patterns > Header / Footer.
* Menu: Appearance > Editor > Navigation. Give a menu link the extra CSS
  class "cta" (Advanced panel) to show it as the amber button.
* Our Works photos: each photo is an Image block inside the gallery. Use
  Replace to change a photo, Link to set the full-size photo, and the
  caption for the title (bold) and place. The Advanced > Additional CSS
  class sets its filter: cat-pole, cat-site or cat-civil (add "wide" to
  make it span two columns).
* Button styles (Advanced > Additional CSS class on a Button block):
  btn-primary (amber), btn-ghost (outline on dark), btn-ghost-dark
  (outline on light), add btn-call for the phone icon.
* Drawn illustrations and icons are Custom HTML blocks.
* To rebuild a page from scratch: add a new page, choose the
  "Full-width sections" template, then insert one of the
  "Accunet pages" patterns.
* New ordinary pages and posts use the same header and footer with a
  simple text layout.

== Before going live ==
The theme does not block search engines. While the site is a preview, tick
Settings > Reading > "Discourage search engines from indexing this site",
and untick it when the owner approves.
