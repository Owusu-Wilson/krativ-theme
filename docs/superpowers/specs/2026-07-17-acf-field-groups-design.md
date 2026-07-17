# ACF Field Groups for the Krativ Theme — Design

**Date:** 2026-07-17
**Status:** Approved (design), pending implementation plan
**Author:** Owusu Wilson (with Claude)

## Context

The Krativ theme (a remake of tegghana.com) already ships a substantial amount of
scaffolding, but its ACF layer is empty. Specifically:

- `Project` custom post type + `ProjectCategory` taxonomy — registered in
  `app/PostTypes/Project.php`, `app/Taxonomies/ProjectCategory.php`.
- `Service` custom post type — `app/PostTypes/Service.php`.
- Templates: `templates/single-project.php`, `templates/archive-project.php`,
  `templates/single-service.php`, `templates/archive-service.php`.
- Nine ACF Gutenberg blocks registered in `app/Blocks/BlockRegistrar.php` with
  render files under `blocks/*/render.php`.
- `acf-json/` directory exists but is **empty** — so every `get_field()` call in the
  theme currently returns nothing, and no block is editable.

ACF **Pro 6.8.6** is installed and active (`advanced-custom-fields-pro`), so repeater,
gallery, flexible content, link fields, and options pages are all available.

## Goal

Author the complete set of ACF field groups the theme already expects, so that:

1. Projects and Services have their custom fields.
2. All nine builder blocks are fully editable in Gutenberg.
3. Global contact/social information is editable from one place and drives the footer.

Field names and return formats are chosen to match how each existing template/render
file consumes the value, so **no template or render file needs to change** — the only
edits are the footer (to read the new options) and `ThemeServiceProvider` (to register
the options page).

## Storage approach

All field groups are authored as **ACF Local JSON** files in `acf-json/`. ACF auto-loads
them; the admin shows a "Sync available" notice to import them into the database. This
keeps the entire field configuration version-controlled inside the theme, which is the
standard professional WordPress convention. Each group and field gets a stable, unique
`key` (`group_*` / `field_*`) so JSON and DB stay in sync.

## Field groups

### Post-type groups

#### Project Details — `group_project_details`
Location: `post_type == project`

| Field name | Type | Return / notes |
|---|---|---|
| `client` | text | |
| `location` | text | also rendered in archive + projects-showcase cards |
| `completion_date` | date_picker | echoed as-is by the template |
| `project_type` | text | |
| `services_provided` | repeater | sub: `service_name` (text) |
| `gallery` | repeater | sub: `image` (image, **return ID**) — template reads `$row['image']` |

#### Service Details — `group_service_details`
Location: `post_type == service`

| Field name | Type | Return / notes |
|---|---|---|
| `icon` | image | **return ID** (passed to `wp_get_attachment_image`) |
| `benefits` | repeater | sub: `benefit` (text) |

### Block groups

Location for each: `block == acf/<slug>`. Every block shares `heading` (text) and
`description` (textarea) unless noted.

#### hero — `group_block_hero` (`acf/hero`)
- `heading` (text), `description` (textarea)
- `background` (image, **return URL** — template uses `esc_url($background)`)
- `primary_button` (link, **return array**)
- `secondary_button` (link, **return array**)
- `statistics` (repeater → `number` text, `label` text)

#### services-grid — `group_block_services_grid` (`acf/services-grid`)
- `heading`, `description`
- `services` (repeater → `service` = post_object, post_type `service`, **return object**)
- `columns` (select: `2`,`3`,`4`; default `3`)

#### projects-showcase — `group_block_projects_showcase` (`acf/projects-showcase`)
- `heading`, `description`
- `projects` (repeater → `project` = post_object, post_type `project`, **return object**)
- `layout` (select: `grid`; default `grid`)
- `show_filter` (true_false, default `0`)

#### testimonials — `group_block_testimonials` (`acf/testimonials`)
- `heading`, `description`
- `testimonials` (repeater → `testimonial` textarea, `avatar` image **ID**,
  `client_name` text, `position` text, `company` text)
- `layout` (select: `grid`; default `grid`)

#### statistics — `group_block_statistics` (`acf/statistics`)
- `heading`, `description`
- `statistics` (repeater → `icon` image **ID**, `number` text, `label` text)
  — note the field name is `statistics`, matching `$fields['statistics']`

#### cta-banner — `group_block_cta_banner` (`acf/cta-banner`)
- `heading`, `description`
- `button` (link, **return array**)
- `background` (image, **return URL**)

#### faq-accordion — `group_block_faq_accordion` (`acf/faq-accordion`)
- `heading`, `description`
- `faqs` (repeater → `question` text, `answer` wysiwyg — template uses `wp_kses_post`)

#### process-timeline — `group_block_process_timeline` (`acf/process-timeline`)
- `heading`, `description`
- `steps` (repeater → `title` text, `description` textarea)

#### gallery — `group_block_gallery` (`acf/gallery`)
- `heading`, `description`
- `images` (repeater → `image` image **ID**) — template reads `$row['image']`
- `columns` (select: `2`,`3`,`4`; default `3`)
- `lightbox` (true_false, default `1`)

### Global options

#### Site Settings options page
A new class `app/Setup/OptionsPages.php` calls `acf_add_options_page([...])` with
`menu_slug => 'site-settings'`, wired into `ThemeServiceProvider::boot()` on the `init`
/ `acf/init` action alongside the other registrations. Guarded by
`function_exists('acf_add_options_page')`.

#### Contact & Social — `group_site_contact`
Location: `options_page == site-settings`

| Field name | Type | Notes |
|---|---|---|
| `address` | textarea | |
| `phone` | text | |
| `email` | email | |
| `map_embed` | textarea | optional embed/iframe markup |
| `social_links` | repeater | sub: `network` (select: facebook/x/instagram/linkedin/youtube/whatsapp), `url` (url) |

Then `footer.php` is rewired to read `get_field('address','option')`,
`get_field('phone','option')`, `get_field('email','option')`, and loop
`get_field('social_links','option')` — replacing the currently hardcoded address, phone,
email, and adding social icons. Sensible fallbacks are kept if a field is empty so the
footer never renders blank.

## Files

**New**
- `acf-json/group_project_details.json`
- `acf-json/group_service_details.json`
- `acf-json/group_block_hero.json`
- `acf-json/group_block_services_grid.json`
- `acf-json/group_block_projects_showcase.json`
- `acf-json/group_block_testimonials.json`
- `acf-json/group_block_statistics.json`
- `acf-json/group_block_cta_banner.json`
- `acf-json/group_block_faq_accordion.json`
- `acf-json/group_block_process_timeline.json`
- `acf-json/group_block_gallery.json`
- `acf-json/group_site_contact.json`
- `app/Setup/OptionsPages.php`

**Modified**
- `app/Setup/ThemeServiceProvider.php` (register options page)
- `footer.php` (read contact/social from options)

## Out of scope (unchanged)

- All `templates/*.php` and `blocks/*/render.php` — field names and return formats are
  designed to match them exactly.
- Post-type / taxonomy registration (already done).
- No new blocks, no design/CSS changes.

## Verification

1. In `wp-admin`, ACF shows all 12 field groups under Custom Fields with a sync/loaded
   state, and a "Site Settings" options menu appears.
2. Editing a Project/Service exposes the fields; single/archive templates render them.
3. Each block in the editor shows its fields; front end renders without warnings.
4. Populating Site Settings updates the footer contact block and social links.
5. No PHP notices in `debug.log` for missing/empty fields.
