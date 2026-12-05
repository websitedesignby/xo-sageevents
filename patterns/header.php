<?php
/**
 * Title: Sage Header
 * Slug: xo-sageevents/header
 * Categories: header
 * Block Types: core/template-part/header
 * Description: The xo-dna header (patterns/header.php in the parent) with Catering Inquiries and Contact buttons: upper right on desktop, at the bottom of the mobile menu.
 * Inserter: no
 *
 * @package XO_Sageevents
 */

$inquiry = esc_url( home_url( '/catering-inquiry/' ) );
$contact = esc_url( home_url( '/contact/' ) );
?>
<!-- wp:group {"align":"full","className":"xo-site-header","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull xo-site-header">
	<!-- wp:xo-dna/section {"metadata":{"name":"Header Content"},"width":"xl","className":"xo-site-header__section"} -->
	<section class="wp-block-xo-dna-section xo-site-header__section xo-section alignfull"><div class="xo-container"><div class="xo-container__inner xo-container__inner--xl">
	<!-- wp:group {"className":"xo-site-header__inner","layout":{"type":"default"}} -->
	<div class="wp-block-group xo-site-header__inner">
		<!-- wp:group {"metadata":{"name":"Desktop Header","blockVisibility":{"viewport":{"tablet":false,"mobile":false}},"lock":{"move":false,"remove":false}},"className":"xo-site-header__desktop","layout":{"type":"default"}} -->
		<div class="wp-block-group xo-site-header__desktop">

			<!-- wp:group {"className":"xo-site-header__branding-row","layout":{"type":"default"}} -->
			<div class="wp-block-group xo-site-header__branding-row">

				<!-- wp:group {"className":"xo-site-header__identity","layout":{"type":"flex","flexWrap":"nowrap"}} -->
				<div class="wp-block-group xo-site-header__identity">
					<!-- wp:xo-dna/site-logo /-->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"className":"xo-site-header__utility","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"right"}} -->
				<div class="wp-block-group xo-site-header__utility">
					<!-- wp:navigation {"overlayMenu":"never","className":"xo-site-header__navigation","layout":{"type":"flex","justifyContent":"right","flexWrap":"wrap"}} /-->
					<!-- wp:group {"metadata":{"name":"Header Actions"},"className":"sage-header-actions","layout":{"type":"flex","flexWrap":"nowrap"}} -->
					<div class="wp-block-group sage-header-actions">
						<!-- wp:xo-dna/xo-button {"label":"Catering Inquiries","url":"<?php echo $inquiry; ?>"} /-->
						<!-- wp:xo-dna/xo-button {"label":"Contact","url":"<?php echo $contact; ?>"} /-->
					</div>
					<!-- /wp:group -->
					<!-- wp:xo-dna/theme-mode-toggle /-->
				</div>
				<!-- /wp:group -->

			</div>
			<!-- /wp:group -->

		</div>
		<!-- /wp:group -->

		<!-- wp:group {"metadata":{"name":"Mobile Header","blockVisibility":{"viewport":{"desktop":false}},"lock":{"move":false,"remove":false}},"className":"xo-site-header__mobile","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
		<div class="wp-block-group xo-site-header__mobile">

			<!-- wp:group {"className":"xo-site-header__identity","layout":{"type":"flex","flexWrap":"nowrap"}} -->
			<div class="wp-block-group xo-site-header__identity">
				<!-- wp:xo-dna/site-logo /-->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"className":"xo-site-header__mobile-controls","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
			<div class="wp-block-group xo-site-header__mobile-controls">
				<!-- wp:xo-dna/theme-mode-toggle /-->
				<!-- wp:xo-dna/mobile-menu-toggle {"metadata":{"lock":{"move":false,"remove":false}}} /-->
			</div>
			<!-- /wp:group -->

		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->

	</div></div></section>
	<!-- /wp:xo-dna/section -->

	<!-- wp:group {"metadata":{"name":"Mobile Menu Overlay","blockVisibility":{"viewport":{"desktop":false}},"lock":{"move":false,"remove":false}},"anchor":"xo-mobile-menu","className":"xo-mobile-menu","layout":{"type":"default"}} -->
	<div id="xo-mobile-menu" class="wp-block-group xo-mobile-menu">

		<!-- wp:xo-dna/mobile-menu-backdrop {"metadata":{"lock":{"move":false,"remove":false}}} /-->

		<!-- wp:group {"metadata":{"name":"Mobile Menu Panel","lock":{"move":false,"remove":false}},"className":"xo-mobile-menu__panel","layout":{"type":"default"}} -->
		<div class="wp-block-group xo-mobile-menu__panel">

			<!-- wp:xo-dna/mobile-menu-close {"metadata":{"lock":{"move":false,"remove":false}}} /-->

			<!-- wp:group {"metadata":{"name":"Mobile Menu Content","lock":{"move":false,"remove":false}},"className":"xo-mobile-menu__content","layout":{"type":"default"}} -->
			<div class="wp-block-group xo-mobile-menu__content">
				<!-- wp:navigation {"overlayMenu":"never","openSubmenusOnClick":true,"className":"xo-mobile-menu__navigation","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} /-->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"metadata":{"name":"Mobile Menu Actions"},"className":"sage-mobile-actions","layout":{"type":"default"}} -->
			<div class="wp-block-group sage-mobile-actions">
				<!-- wp:xo-dna/xo-button {"label":"Catering Inquiries","url":"<?php echo $inquiry; ?>"} /-->
				<!-- wp:xo-dna/xo-button {"label":"Contact","url":"<?php echo $contact; ?>"} /-->
			</div>
			<!-- /wp:group -->

		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
