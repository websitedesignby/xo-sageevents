<?php
/**
 * Title: Sage — Home page
 * Slug: xo-sageevents/page-home
 * Description: Full home page: hero, awards, catering, special diets, private dinners, reviews and inquiry call to action.
 * Categories: theme
 * Post Types: page
 * Inserter: true
 *
 * @package XO_Sageevents
 */

$contact  = esc_url( home_url( '/catering-inquiry/' ) );
$catering = esc_url( home_url( '/catering/' ) );
$about    = esc_url( home_url( '/about/' ) );
?>
<!-- wp:xo-dna/section {"width":"xl","backgroundPreset":"cream","className":"sage-band sage-hero"} -->
<section class="wp-block-xo-dna-section xo-section alignfull xo-section--bg-cream xo-section--text-auto sage-band sage-hero"><div class="xo-container"><div class="xo-container__inner xo-container__inner--xl"><!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"56%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:56%"><!-- wp:paragraph {"className":"sage-eyebrow"} -->
<p class="sage-eyebrow">Catering and private chef · Naples, Florida</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Thoughtful catering for every guest at your table</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"sage-lead"} -->
<p class="sage-lead">Since 2006, Chef Amber Phillips and the Sage Events team have cooked for weddings, dinner parties and company gatherings across Lee and Collier counties. Special menu wishes are our specialty.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"sage-actions","layout":{"type":"default"}} -->
<div class="wp-block-group sage-actions"><!-- wp:xo-dna/xo-button {"label":"Plan an event","url":"<?php echo $contact; ?>"} /-->

<!-- wp:xo-dna/xo-button {"label":"Explore catering","url":"<?php echo $catering; ?>","buttonClass":"sage-button--ghost"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"44%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:44%"><!-- wp:image {"sizeSlug":"large","className":"sage-photo sage-photo--portrait"} -->
<figure class="wp-block-image size-large sage-photo sage-photo--portrait"><img src="<?php echo xo_sageevents_image( 'plated-filet.webp' ); ?>" alt="Plated beef filet with a rich sauce, microgreens and asparagus"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div></div></section>
<!-- /wp:xo-dna/section -->

<!-- wp:xo-dna/section {"width":"xl","className":"sage-band sage-band--tight"} -->
<section class="wp-block-xo-dna-section xo-section alignfull sage-band sage-band--tight"><div class="xo-container"><div class="xo-container__inner xo-container__inner--xl"><!-- wp:list {"className":"sage-awards"} -->
<ul class="wp-block-list sage-awards"><!-- wp:list-item -->
<li><strong>Best Caterer</strong>Gulfshore Business Magazine</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Best Vegetarian</strong>Gulfshore Life Magazine</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Best Healthy Options, Farm to Table</strong>Gulfshore Life Magazine</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Top Female in Food &amp; Beverage</strong>P.O.W.E.R. Magazine</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div></div></section>
<!-- /wp:xo-dna/section -->

<!-- wp:xo-dna/section {"width":"xl","className":"sage-band"} -->
<section class="wp-block-xo-dna-section xo-section alignfull sage-band"><div class="xo-container"><div class="xo-container__inner xo-container__inner--xl"><!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"sizeSlug":"large","className":"sage-photo sage-photo--square"} -->
<figure class="wp-block-image size-large sage-photo sage-photo--square"><img src="<?php echo xo_sageevents_image( 'passed-bites.webp' ); ?>" alt="Tuna bites served on spoons as passed hors d'oeuvres"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"className":"sage-eyebrow"} -->
<p class="sage-eyebrow">Catering</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">From passed bites to plated dinners</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Buffets, family-style platters, plated multi-course dinners, brunch, passed hors d’oeuvres and drop-off. We build the menu and the service around your event, your venue and your guests.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Weddings, private dinner parties, corporate events, fundraisers and holiday gatherings, with servers, bar service and planning help when you need them.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"sage-actions","layout":{"type":"default"}} -->
<div class="wp-block-group sage-actions"><!-- wp:xo-dna/xo-button {"label":"See catering services","url":"<?php echo $catering; ?>"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div></div></section>
<!-- /wp:xo-dna/section -->

<!-- wp:xo-dna/section {"width":"xl","backgroundPreset":"sage","className":"sage-band"} -->
<section class="wp-block-xo-dna-section xo-section alignfull xo-section--bg-sage xo-section--text-auto sage-band"><div class="xo-container"><div class="xo-container__inner xo-container__inner--xl"><!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"56%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:56%"><!-- wp:paragraph {"className":"sage-eyebrow"} -->
<p class="sage-eyebrow">Every guest, every diet</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Allergy-aware cooking is where we started</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Gluten-free, dairy-free, vegan, vegetarian, Paleo and allergen-specific menus are not an afterthought here. Tell us what your guests need and Chef Amber will build the menu around it, with fresh, seasonal and mostly organic ingredients.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"sage-chips"} -->
<ul class="wp-block-list sage-chips"><!-- wp:list-item -->
<li>Gluten-free</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Dairy-free</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Vegan</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Vegetarian</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Paleo</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Food allergies</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"44%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:44%"><!-- wp:image {"sizeSlug":"large","className":"sage-photo sage-photo--square"} -->
<figure class="wp-block-image size-large sage-photo sage-photo--square"><img src="<?php echo xo_sageevents_image( 'seasonal-vegetables.webp' ); ?>" alt="Roasted seasonal vegetables topped with microgreens"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div></div></section>
<!-- /wp:xo-dna/section -->

<!-- wp:xo-dna/section {"width":"xl","className":"sage-band"} -->
<section class="wp-block-xo-dna-section xo-section alignfull sage-band"><div class="xo-container"><div class="xo-container__inner xo-container__inner--xl"><!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Dinner at home, or at ours</h2>
<!-- /wp:heading -->

<!-- wp:separator {"className":"sage-rule aligncenter"} -->
<hr class="wp-block-separator has-alpha-channel-opacity sage-rule aligncenter"/>
<!-- /wp:separator -->

<!-- wp:columns {"className":"sage-cards"} -->
<div class="wp-block-columns sage-cards"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"sage-card","layout":{"type":"default"}} -->
<div class="wp-block-group sage-card"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Private chef dinners</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Sage Events began as a private chef service. Chef Amber still cooks dinner parties in homes, vacation rentals and estates. Private dinner parties start at $750.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"sage-card","layout":{"type":"default"}} -->
<div class="wp-block-group sage-card"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Sage Supper Club</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Host your event with us. The Sage Supper Club in Naples seats up to 32 guests for private dinners and celebrations.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"sage-card","layout":{"type":"default"}} -->
<div class="wp-block-group sage-card"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Meet Chef Amber</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Twenty years of cooking for Southwest Florida, from private chef dinners to full-service catering. <a href="<?php echo $about; ?>">Read our story</a>.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div></div></section>
<!-- /wp:xo-dna/section -->

<!-- wp:xo-dna/section {"width":"l","backgroundPreset":"leaf","className":"sage-band"} -->
<section class="wp-block-xo-dna-section xo-section alignfull xo-section--bg-leaf xo-section--text-auto sage-band"><div class="xo-container"><div class="xo-container__inner xo-container__inner--l"><!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">What our clients say</h2>
<!-- /wp:heading -->

<!-- wp:xo-dna/review-fader /--></div></div></section>
<!-- /wp:xo-dna/section -->

<!-- wp:xo-dna/section {"width":"ml","className":"sage-band"} -->
<section class="wp-block-xo-dna-section xo-section alignfull sage-band"><div class="xo-container"><div class="xo-container__inner xo-container__inner--ml"><!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Let’s plan your event</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Share a few details and we’ll reply within 1–3 business days to set up a free 20-minute phone consultation.</p>
<!-- /wp:paragraph -->

<!-- wp:xo-dna/xo-button {"label":"Start your inquiry","url":"<?php echo $contact; ?>","alignment":"center"} /--></div></div></section>
<!-- /wp:xo-dna/section -->
