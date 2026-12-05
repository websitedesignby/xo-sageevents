<?php
/**
 * Title: Sage — Experiences page
 * Slug: xo-sageevents/page-experiences
 * Description: Experiences page: weddings, funerals, private dining and small intimate gatherings, each its own section.
 * Categories: theme
 * Post Types: page
 * Inserter: true
 *
 * @package XO_Sageevents
 */

$inquiry = esc_url( home_url( '/catering-inquiry/' ) );
?>

<!-- wp:xo-dna/section {"width": "xl", "backgroundPreset": "cream", "className": "sage-band"} -->
<section class="wp-block-xo-dna-section xo-section alignfull xo-section--bg-cream xo-section--text-auto sage-band"><div class="xo-container"><div class="xo-container__inner xo-container__inner--xl"><!-- wp:paragraph {"className": "sage-eyebrow"} -->
<p class="sage-eyebrow">Experiences</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level": 1} -->
<h1 class="wp-block-heading">Food for the moments that matter</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className": "sage-lead sage-measure"} -->
<p class="sage-lead sage-measure">From a wedding for two hundred to dinner for eight at home, we plan the menu, the service and the details so you can be present with your guests.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className": "sage-jump"} -->
<ul class="wp-block-list sage-jump"><!-- wp:list-item -->
<li><a href="#weddings">Weddings</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#funerals">Funerals</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#private-dining">Private Dining Cheffing</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#intimate-gatherings">Small Intimate Gatherings</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div></div></section>
<!-- /wp:xo-dna/section -->

<!-- wp:xo-dna/section {"anchor": "weddings", "width": "xl", "className": "sage-band"} -->
<section id="weddings" class="wp-block-xo-dna-section xo-section alignfull sage-band"><div class="xo-container"><div class="xo-container__inner xo-container__inner--xl"><!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment": "center", "width": "56%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:56%"><!-- wp:heading -->
<h2 class="wp-block-heading">Weddings</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Plated, family-style or buffet dinners, cocktail-hour bites, late-night snacks and the brunch the next morning. We plan the menu with you, cook for every guest’s diet and staff the day so it runs on time.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Ask about bar service, rentals, wedding planning help and wedding officiants.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className": "sage-draft-note"} -->
<p class="sage-draft-note">Review note: Confirm the wedding process (proposal, tasting, timeline) and any pricing guidance.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"sage-actions","layout":{"type":"default"}} -->
<div class="wp-block-group sage-actions"><!-- wp:xo-dna/xo-button {"label": "Start your inquiry", "url": "<?php echo $inquiry; ?>"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment": "center", "width": "44%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:44%"><!-- wp:image {"sizeSlug":"large","className":"sage-photo sage-photo--square"} -->
<figure class="wp-block-image size-large sage-photo sage-photo--square"><img src="<?php echo xo_sageevents_image( 'plated-filet.webp' ); ?>" alt="Plated beef filet for a wedding dinner"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div></div></section>
<!-- /wp:xo-dna/section -->

<!-- wp:xo-dna/section {"anchor": "funerals", "width": "xl", "backgroundPreset": "leaf", "className": "sage-band"} -->
<section id="funerals" class="wp-block-xo-dna-section xo-section alignfull xo-section--bg-leaf xo-section--text-auto sage-band"><div class="xo-container"><div class="xo-container__inner xo-container__inner--xl"><!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment": "center", "width": "44%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:44%"><!-- wp:group {"className":"sage-card","layout":{"type":"default"}} -->
<div class="wp-block-group sage-card"><!-- wp:heading {"level": 3} -->
<h3 class="wp-block-heading">We can help with</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Luncheons and receptions after a service</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Food delivered to the family’s home</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Menus for every guest’s diet</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Setup, serving and cleanup</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment": "center", "width": "56%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:56%"><!-- wp:heading -->
<h2 class="wp-block-heading">Funerals</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>When a family is grieving, a shared meal helps people gather. We handle the food and the details with care, from a small luncheon at home to a larger reception after a service, often on short notice.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className": "sage-draft-note"} -->
<p class="sage-draft-note">Review note: Confirm the shortest notice Sage can accommodate.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"sage-actions","layout":{"type":"default"}} -->
<div class="wp-block-group sage-actions"><!-- wp:xo-dna/xo-button {"label": "Contact us", "url": "<?php echo $inquiry; ?>"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div></div></section>
<!-- /wp:xo-dna/section -->

<!-- wp:xo-dna/section {"anchor": "private-dining", "width": "xl", "className": "sage-band"} -->
<section id="private-dining" class="wp-block-xo-dna-section xo-section alignfull sage-band"><div class="xo-container"><div class="xo-container__inner xo-container__inner--xl"><!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment": "center", "width": "56%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:56%"><!-- wp:heading -->
<h2 class="wp-block-heading">Private Dining Cheffing</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Sage Events began as a private chef service, and it is still one of our favorite ways to cook. Chef Amber plans a menu around your guests, cooks in your kitchen or ours and serves a multi-course dinner at your table.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Private dinner parties start at $750.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className": "sage-draft-note"} -->
<p class="sage-draft-note">Review note: Confirm what the $750 minimum includes.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"sage-actions","layout":{"type":"default"}} -->
<div class="wp-block-group sage-actions"><!-- wp:xo-dna/xo-button {"label": "Start your inquiry", "url": "<?php echo $inquiry; ?>"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment": "center", "width": "44%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:44%"><!-- wp:image {"sizeSlug":"large","className":"sage-photo sage-photo--square"} -->
<figure class="wp-block-image size-large sage-photo sage-photo--square"><img src="<?php echo xo_sageevents_image( 'chef-amber.webp' ); ?>" alt="Chef Amber Phillips"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div></div></section>
<!-- /wp:xo-dna/section -->

<!-- wp:xo-dna/section {"anchor": "intimate-gatherings", "width": "xl", "backgroundPreset": "leaf", "className": "sage-band"} -->
<section id="intimate-gatherings" class="wp-block-xo-dna-section xo-section alignfull xo-section--bg-leaf xo-section--text-auto sage-band"><div class="xo-container"><div class="xo-container__inner xo-container__inner--xl"><!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment": "center", "width": "44%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:44%"><!-- wp:group {"className":"sage-card","layout":{"type":"default"}} -->
<div class="wp-block-group sage-card"><!-- wp:heading {"level": 3} -->
<h3 class="wp-block-heading">Ways to host</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>A private chef dinner at home</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Family-style platters for the table</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Passed bites and a small bar</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Dinner at the Sage Supper Club</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment": "center", "width": "56%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:56%"><!-- wp:heading -->
<h2 class="wp-block-heading">Small Intimate Gatherings</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Birthdays, anniversaries, showers, rehearsal dinners and family visits. Host at home, at a vacation rental or at the Sage Supper Club, which seats up to 32 guests.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"sage-actions","layout":{"type":"default"}} -->
<div class="wp-block-group sage-actions"><!-- wp:xo-dna/xo-button {"label": "Start your inquiry", "url": "<?php echo $inquiry; ?>"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div></div></section>
<!-- /wp:xo-dna/section -->

<!-- wp:xo-dna/section {"width": "ml", "backgroundPreset": "sage", "className": "sage-band"} -->
<section class="wp-block-xo-dna-section xo-section alignfull xo-section--bg-sage xo-section--text-auto sage-band"><div class="xo-container"><div class="xo-container__inner xo-container__inner--ml"><!-- wp:heading {"textAlign": "center"} -->
<h2 class="wp-block-heading has-text-align-center">Tell us about your occasion</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Share the date, the guest count and anything we should know, and we’ll take it from there.</p>
<!-- /wp:paragraph -->

<!-- wp:xo-dna/xo-button {"label":"Start your inquiry","url":"<?php echo $inquiry; ?>","alignment":"center"} /--></div></div></section>
<!-- /wp:xo-dna/section -->
