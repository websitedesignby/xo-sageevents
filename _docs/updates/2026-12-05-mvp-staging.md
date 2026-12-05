# Sage Events MVP staging build

Date: 2026-12-05
Brief: XO AI Studio session `5cabcb48-e68c-48f0-9454-ceb552bd8f92`, "Sage Events Development".
Plan: Claude Doc "Sage Events — Platform Evaluation and Content Strategy".

## Decisions this build follows

- Sage Events no longer offers meal delivery. The site is catering only.
- Pages: Home, Catering, About, Contact. Meal Delivery is dropped from the quoted five.
- The live site's catering inquiry form is kept, field for field, rebuilt on XO Forms.
- The Chowgirls product names ("Cordial", "By the Box") are not used.

## What was added to `xo-sageevents`

| Path | Purpose |
| --- | --- |
| `functions.php` | Enqueues `assets/css/main.css` after `xo-dna-main`; editor style; `theme` pattern category; section presets `sage`, `cream`, `leaf`; `xo_sageevents_image()`; loads the form. |
| `includes/catering-form.php` | XO Forms schema `catering` (20 fields from the live form) and the `[sage_catering_form]` shortcode. Assets load only on pages with the shortcode. |
| `assets/js/catering-form.js` | Joins the service-style checkboxes into the hidden `service_style` field (the validator takes no arrays) and keeps that group required. |
| `assets/css/src/*` → `assets/css/main.css` | Brand tokens from the logo greens and tan, serif headings, section rhythm (`.sage-band`), photo, card, awards, chips and form styles. Build: `npx gulp build`. |
| `assets/images/*.webp` | Six existing photos, resized, used by the patterns until real photos go in the Media Library. |
| `patterns/page-*.php` | Full-page patterns: Home, Catering, About, Contact (Theme category). |
| `_utilities/seed-mvp.php` | Builds the pages from the patterns, sets the front page, drafts the placeholder pages, sets the menu and creates the XO Form. |
| `package.json`, `gulpfile.js`, `.gitignore` | Copied from `xo-dna-child`. |

## Set up the staging site

From `~/Sites/sageevents/home/dev`:

```bash
wp eval-file wp-content/themes/xo-sageevents/_utilities/seed-mvp.php dry-run
wp eval-file wp-content/themes/xo-sageevents/_utilities/seed-mvp.php
```

The script matches pages by slug and updates them (each earlier version stays in
revisions). It moves Classic, Cordial, By the Box, December Holiday,
Thanksgiving, Experience, Gluten Free / Dairy Free, Paleo and Medically
Restrictive to Draft. Nothing is deleted. It updates the most recent
`wp_navigation` menu (or creates "Main") with Catering, About and Contact, and
creates the XO Form "Catering Inquiry" (key `catering`) delivering to the site
admin email, unless a `catering` form already exists.

## Form field changes from the live form

- "Is there anything else…" is optional (it was required).
- Bar options add "No bar needed".
- "Have you worked with a caterer…" offers Yes / No (the live options were not visible).

## Before launch

- Set the form recipient (Amber's address) and decide on Turnstile.
- Replace the `.sage-draft-note` review notes with final copy.
- Move photos into the Media Library and swap them into the pages.
- Run a search-replace for the dev host on migration: button URLs are stored absolute.
- Set Branding (logo, colors) in XO DNA so admin values match the CSS defaults; decide whether Sage keeps the dark-mode toggle.
- Remove the loose XO Forms checkout in the `wp-content/plugins` root.

## Update: separate contact and catering inquiry pages

- `/contact/` is the general contact page: the xo-dna standard "Contact Page" pattern (`xo-dna/contact-form` block: name, email, subject, message; XO Form key `contact`) beside the address, phone, email, hours and map from XO DNA → General. See `xo-dna/_docs/contact-page.md`.
- `/catering-inquiry/` holds the catering form (`patterns/page-catering-inquiry.php`, formerly `page-contact.php`). Every "Plan an event" / "Start your inquiry" button and the header's Catering Inquiries button point there.
- Header (`parts/header.html`, `patterns/header.php`): Catering Inquiries and Contact buttons, upper right on desktop, bottom of the mobile menu.
- The seed script builds both pages, creates both XO Forms, sets the menu to Catering and About, and clears the pattern caches first. Theme version 1.0.2.

## Update: Menus, Meal Plans and Experiences

- New pages built from patterns `page-menus.php`, `page-meal-plans.php`, `page-experiences.php`: a cream intro with jump links, then one anchored XO Section per topic with an H2 (Cordial adds `<p class="subhead">Bar Catering</p>`), copy, a photo or an examples card, and an inquiry button.
- Anchors: menus `#classic`, `#cordial`, `#by-the-box`, `#thanksgiving`, `#december-holiday`; meal plans `#gluten-free-dairy-free`, `#paleo`, `#medically-restrictive`; experiences `#weddings`, `#funerals`, `#private-dining`, `#intimate-gatherings`.
- Copy is temporary: structure follows the Chowgirls pages (classic menu by season and course, bar packages with spirit-free drinks, seasonal drop-off boxes, holiday party menus, wedding service styles, celebration-of-life care), written for Sage. Dish examples come from the legacy menu posts in `content/posts` (Paleo and gluten-free weekly menus, HERC café menus, November–December weeks). Review notes mark facts to confirm.
- Menu: Menus, Meal Plans, Experiences, Catering, About. Theme version 1.0.3.
- `_utilities/generate-section-pages.py` regenerates the three patterns from structured content (run where Python 3 is available; it writes into `patterns/`).
