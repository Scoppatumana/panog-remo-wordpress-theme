# PANOG Remo WordPress theme

Custom WordPress theme I wrote for the **Poultry Association of Nigeria (PANOG), Remo Zone**. Live at **https://panogremozone.org.ng** since November 2026.

I designed and have looked after this website since 2024. In 2026 I rebuilt it from an Elementor site into this custom theme, keeping Elementor inactive on the server so the old site could be restored in one step if needed.

## What I built

- **Templates:** front page, blog, archive, single, page and 404 templates, plus page templates for About, What We Do, Membership, Partners, Gallery, Contact, Privacy and the annual Poultry Fiesta (`tpl-*.php`).
- **Editable without code:** page text and photos are custom fields defined in `fields/`, edited in the normal page editor; contact details live under Settings > PANOG Settings (Settings API with sanitising callbacks).
- **Hero slider and news cards** rendered from the same field system (`functions.php`, `pz_*` helpers).
- **Performance and SEO:** deferred scripts, responsive images, branded social share cards for every page, and Search Console and Analytics tracking.

## Install

Copy the folder to `wp-content/themes/` and activate it.

Shared with the association's permission.
