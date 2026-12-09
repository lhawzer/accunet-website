# Accunet WordPress theme

Block theme version of the [5-page site](https://lhawzer.github.io/accunet-website/5-pages/). Every section is editable in the WordPress block editor.

- Installable file: [`accunet-theme.zip`](accunet-theme.zip) (Appearance > Themes > Add New Theme > Upload Theme). Needs WordPress 6.5 or newer.
- Source: [`accunet/`](accunet/). Setup and editing notes are in `accunet/readme.txt`.
- Page layouts live in `accunet/patterns/page-*.php`; on activation they become the content of the six pages.

To rebuild the zip after changing the theme: `cd wordpress-theme && rm -f accunet-theme.zip && zip -r accunet-theme.zip accunet`
