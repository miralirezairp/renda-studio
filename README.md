# Renda Studio — WordPress child theme

A custom Persian RTL website for Renda Studio, built as a Blocksy child theme. The visual direction follows the dark editorial layout and modular section structure of the Blocksy Codespot starter site, adapted to Renda's charcoal, warm-gold and off-white identity.

## Repository structure
- `wp-content/themes/renda-studio/` — child theme, responsive layouts, page templates and assets.
- `wp-content/plugins/renda-core/` — Services and Portfolio custom post types.

## Install / update on WordPress Studio
1. Keep **Blocksy** and **Blocksy Companion** installed.
2. Download the latest ZIP from the repository's main branch.
3. Open the extracted folder and copy `wp-content/themes/renda-studio` into your site's `wp-content/themes/` folder, replacing the older `renda-studio` folder.
4. Keep the existing `renda-core` plugin active. If it is not installed yet, copy `wp-content/plugins/renda-core` into `wp-content/plugins/` and activate it.
5. In Appearance → Themes, confirm **Renda Studio** is active.
6. Visit Settings → Permalinks and click **Save Changes** once.
7. Confirm the WordPress homepage is configured as intended and assign the primary navigation menu under Appearance → Menus.

## Included page templates
- Home page
- Services: `/services/`
- About: `/about/` and imported alias `/about-us/`
- Contact: `/contact/` and imported alias `/contact-us/`
- Academy: `/academy/`
- Insights/news: `/news/`
- Portfolio and service archives and single-item layouts

WordPress uses these templates when the page slug matches. Existing imported pages with different slugs may need their slug changed to the matching path.

## Design and content notes
- Persian RTL layout, responsive navigation and mobile layouts.
- Charcoal / black, warm gold and off-white palette.
- CSS-generated visual motifs are used where the original starter uses decorative graphics.
- Portfolio cards use real published Renda Portfolio entries when available; otherwise they show illustrative placeholders. Replace placeholders with approved project images and case studies before launch.
- The contact page is ready to accept page content or a Fluent Forms shortcode. Add the actual form from the WordPress editor and verify the recipient address.
- This is a Renda-specific adaptation of the Codespot layout, not a pixel-identical clone of the original demo.

## Local development
The repository does not automatically sync with WordPress Studio. Changes committed here must be copied into the local WordPress theme folder or deployed through a configured Git workflow.
