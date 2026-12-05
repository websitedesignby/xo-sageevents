<?php
/**
 * Sage Events MVP staging setup.
 *
 * Builds the MVP pages (Home, Catering, About, Catering Inquiry from the
 * child theme's patterns; Contact from the xo-dna standard contact page
 * pattern; Menus, Meal Plans and Experiences), sets Home as the front page,
 * moves the earlier placeholder pages to Draft, points the main navigation at
 * Menus, Meal Plans, Experiences, Catering and About (the
 * header buttons link to Catering Inquiries and Contact) and creates the
 * "catering" and "contact" XO Forms if they do not exist.
 *
 * Safe to run again: pages are matched by slug and updated (WordPress keeps
 * a revision of each previous version); nothing is deleted.
 *
 * Usage, from the WordPress root (home/dev):
 *   wp eval-file wp-content/themes/xo-sageevents/_utilities/seed-mvp.php dry-run
 *   wp eval-file wp-content/themes/xo-sageevents/_utilities/seed-mvp.php
 *
 * @package XO_Sageevents
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sage_dry = in_array( 'dry-run', isset( $args ) ? (array) $args : array(), true );

$sage_log = function ( string $message ) use ( $sage_dry ): void {
	$line = ( $sage_dry ? '[dry-run] ' : '' ) . $message;
	if ( class_exists( 'WP_CLI' ) ) {
		WP_CLI::log( $line );
	} else {
		echo $line . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
	}
};

if ( 'xo-sageevents' !== get_stylesheet() ) {
	$sage_log( 'Stopped: the active theme is "' . get_stylesheet() . '", not xo-sageevents.' );
	return;
}

/*
 * 0. Refresh cached pattern file lists so newly added patterns register.
 */
foreach ( array_unique( array( get_stylesheet(), get_template() ) ) as $sage_theme_slug ) {
	$sage_theme = wp_get_theme( $sage_theme_slug );
	if ( method_exists( $sage_theme, 'delete_pattern_cache' ) ) {
		$sage_theme->delete_pattern_cache();
	}
}
if ( function_exists( '_register_theme_block_patterns' ) ) {
	_register_theme_block_patterns();
}

/*
 * 1. Pages.
 */
$sage_pages = array(
	'home'             => array( 'title' => 'Home', 'pattern' => 'xo-sageevents/page-home', 'template' => '' ),
	'catering'         => array( 'title' => 'Catering', 'pattern' => 'xo-sageevents/page-catering', 'template' => 'page-no-title' ),
	'about'            => array( 'title' => 'About', 'pattern' => 'xo-sageevents/page-about', 'template' => 'page-no-title' ),
	'catering-inquiry' => array( 'title' => 'Catering Inquiries', 'pattern' => 'xo-sageevents/page-catering-inquiry', 'template' => 'page-no-title' ),
	'menus'            => array( 'title' => 'Menus', 'pattern' => 'xo-sageevents/page-menus', 'template' => 'page-no-title' ),
	'meal-plans'       => array( 'title' => 'Meal Plans', 'pattern' => 'xo-sageevents/page-meal-plans', 'template' => 'page-no-title' ),
	'experiences'      => array( 'title' => 'Experiences', 'pattern' => 'xo-sageevents/page-experiences', 'template' => 'page-no-title' ),
	'contact'          => array( 'title' => 'Contact', 'pattern' => 'xo-dna/page-contact', 'template' => '' ),
);

$sage_ids = array();
$registry = WP_Block_Patterns_Registry::get_instance();

foreach ( $sage_pages as $slug => $page ) {
	$pattern = $registry->get_registered( $page['pattern'] );

	if ( ! $pattern || empty( $pattern['content'] ) ) {
		$sage_log( "Skipped {$slug}: pattern {$page['pattern']} is not registered." );
		continue;
	}

	$existing = get_page_by_path( $slug, OBJECT, 'page' );
	$postarr  = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => $page['title'],
		'post_name'    => $slug,
		'post_content' => $pattern['content'],
	);

	if ( $existing ) {
		$postarr['ID'] = $existing->ID;
		$sage_log( "Update page {$slug} (ID {$existing->ID})." );
	} else {
		$sage_log( "Create page {$slug}." );
	}

	if ( $sage_dry ) {
		$sage_ids[ $slug ] = $existing ? $existing->ID : 0;
		continue;
	}

	$id = $existing ? wp_update_post( wp_slash( $postarr ), true ) : wp_insert_post( wp_slash( $postarr ), true );

	if ( is_wp_error( $id ) ) {
		$sage_log( "Error on {$slug}: " . $id->get_error_message() );
		continue;
	}

	update_post_meta( $id, '_wp_page_template', $page['template'] ? $page['template'] : 'default' );
	$sage_ids[ $slug ] = (int) $id;
}

/*
 * 2. Front page.
 */
if ( ! empty( $sage_ids['home'] ) ) {
	$sage_log( 'Set Home as the static front page.' );
	if ( ! $sage_dry ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $sage_ids['home'] );
	}
}

/*
 * 3. Earlier placeholder pages to Draft (kept, not deleted).
 */
$sage_retire = array(
	'classic',
	'cordial-bar-catering',
	'by-the-box-to-go-catering',
	'december-holiday-catering',
	'thanksgiving-catering',
	'experience',
	'gluten-free-dairy-free',
	'paleo',
	'medically-restrictive-allergen-specific-custom-meal-plans',
);

foreach ( $sage_retire as $slug ) {
	$page = get_page_by_path( $slug, OBJECT, 'page' );
	if ( ! $page || 'draft' === $page->post_status ) {
		continue;
	}
	$sage_log( "Move page {$slug} (ID {$page->ID}) to Draft." );
	if ( ! $sage_dry ) {
		wp_update_post( array( 'ID' => $page->ID, 'post_status' => 'draft' ) );
	}
}

/*
 * 4. Navigation: Menus, Meal Plans, Experiences, Catering, About.
 *    Updates the most recent published menu (its previous version stays in
 *    revisions) or creates one.
 */
$sage_nav_items = '';
foreach ( array( 'menus' => 'Menus', 'meal-plans' => 'Meal Plans', 'experiences' => 'Experiences', 'catering' => 'Catering', 'about' => 'About' ) as $slug => $label ) {
	$id = isset( $sage_ids[ $slug ] ) ? (int) $sage_ids[ $slug ] : 0;
	if ( ! $id ) {
		continue;
	}
	$sage_nav_items .= sprintf(
		'<!-- wp:navigation-link {"label":"%1$s","type":"page","id":%2$d,"url":"%3$s","kind":"post-type"} /-->',
		$label,
		$id,
		esc_url_raw( get_permalink( $id ) )
	);
}

if ( '' !== $sage_nav_items || $sage_dry ) {
	$menus = get_posts(
		array(
			'post_type'      => 'wp_navigation',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);

	if ( $menus ) {
		$sage_log( 'Update navigation menu "' . $menus[0]->post_title . '" (ID ' . $menus[0]->ID . ').' );
		if ( ! $sage_dry ) {
			wp_update_post( wp_slash( array( 'ID' => $menus[0]->ID, 'post_content' => $sage_nav_items ) ) );
		}
	} else {
		$sage_log( 'Create navigation menu "Main".' );
		if ( ! $sage_dry ) {
			wp_insert_post(
				wp_slash(
					array(
						'post_type'    => 'wp_navigation',
						'post_status'  => 'publish',
						'post_title'   => 'Main',
						'post_content' => $sage_nav_items,
					)
				)
			);
		}
	}
}

/*
 * 5. XO Forms "catering" and "contact" (created once; existing settings are
 *    left alone). Both deliver to the site admin email until changed.
 */
$sage_forms = array(
	'catering' => array(
		'title'   => 'Catering Inquiry',
		'success' => 'Thank you! We have your inquiry and will reply within 1–3 business days to set up a free 20-minute phone consultation.',
		'subject' => 'Sage Events - Catering Inquiry [{entry_number}]',
	),
	'contact'  => array(
		'title'   => 'Contact',
		'success' => 'Thank you! Your message has been sent. We will get back to you soon.',
		'subject' => 'Sage Events - Contact: {subject} [{entry_number}]',
	),
);

if ( post_type_exists( 'xo_form' ) ) {
	$recipient = get_option( 'admin_email' );
	$host      = wp_parse_url( home_url(), PHP_URL_HOST );

	foreach ( $sage_forms as $key => $form ) {
		$existing = get_posts(
			array(
				'post_type'      => 'xo_form',
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'meta_key'       => '_xo_form_key', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'     => $key, // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);

		if ( $existing ) {
			$sage_log( "XO Form \"{$key}\" exists (ID {$existing[0]->ID}); left unchanged." );
			continue;
		}

		$sage_log( "Create XO Form \"{$form['title']}\" (key {$key}), delivering to {$recipient}." );

		if ( $sage_dry ) {
			continue;
		}

		$form_id = wp_insert_post(
			array(
				'post_type'   => 'xo_form',
				'post_status' => 'publish',
				'post_title'  => $form['title'],
			),
			true
		);

		if ( is_wp_error( $form_id ) ) {
			$sage_log( "Error creating the {$key} XO Form: " . $form_id->get_error_message() );
			continue;
		}

		update_post_meta( $form_id, '_xo_form_key', $key );
		update_post_meta( $form_id, '_xo_form_success_message', $form['success'] );
		update_post_meta(
			$form_id,
			'_xo_form_delivery',
			array(
				'from_name'  => 'Sage Events Website',
				'from_email' => 'no-reply@' . $host,
				'reply_to'   => '{email}',
				'recipient'  => $recipient,
				'cc'         => '',
				'subject'    => $form['subject'],
				'body'       => '{entry_table}',
			)
		);
	}
} else {
	$sage_log( 'XO Forms is not active; skipped the forms.' );
}

$sage_log( 'Done. Visit ' . home_url( '/' ) );
