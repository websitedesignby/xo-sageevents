<?php
/**
 * Catering inquiry form (XO Forms, form key "catering").
 *
 * Carries over the fields of the live site's catering/booking inquiry form.
 * Markup is owned here; XO Forms validates, stores and emails entries.
 * Place it with the [sage_catering_form] shortcode.
 *
 * XO Forms' validator does not accept arrays, so the "Are you seeking?"
 * checkboxes are joined into the hidden `service_style` field by
 * assets/js/catering-form.js.
 *
 * @package XO_Sageevents
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Field options shared by the schema labels and the markup.
 */
function xo_sageevents_catering_options(): array {
	return array(
		'worked_with_caterer' => array( 'Yes', 'No' ),
		'kitchen'             => array( 'No kitchen', 'Limited kitchen', 'Standard home kitchen', 'Gourmet kitchen', 'Commercial kitchen', 'Other' ),
		'venue_type'          => array( 'Private residence or estate', 'Banquet hall', 'Vacation rental', 'Conference or business center', 'Hotel or resort', 'Our private event space', 'Sage Supper Club (up to 32 guests)', 'Boat or yacht', 'County park', 'Other' ),
		'service_style'       => array( 'Buffet style', 'Family style', 'Multiple courses', 'Plated dinner', 'Brunch', "Passed hors d'oeuvres", 'A combination of the above', 'Drop-off', 'Other' ),
		'servers'             => array( 'Yes', 'No', 'Maybe', 'Other' ),
		'bar_options'         => array( 'Mocktails', 'Mixers only', 'Beer and wine', 'Full liquor package', 'No bar needed' ),
		'referral_source'     => array( 'Search engine', 'Magazine ad', 'News article', 'Referral', 'Facebook', 'Instagram', 'LinkedIn', 'Other' ),
	);
}

/**
 * Field contract: key => type, required, label.
 */
function xo_sageevents_catering_schema(): array {
	return array(
		'full_name'           => array( 'type' => 'text', 'required' => true, 'label' => 'Full name' ),
		'email'               => array( 'type' => 'email', 'required' => true, 'label' => 'Email' ),
		'phone'               => array( 'type' => 'tel', 'required' => true, 'label' => 'Phone' ),
		'event_date'          => array( 'type' => 'date', 'required' => true, 'label' => 'Event date' ),
		'event_time'          => array( 'type' => 'text', 'required' => true, 'label' => 'Start and end time' ),
		'event_type'          => array( 'type' => 'text', 'required' => true, 'label' => 'Type of event' ),
		'guest_count'         => array( 'type' => 'integer', 'required' => true, 'label' => 'Number of guests' ),
		'event_location'      => array( 'type' => 'text', 'required' => true, 'label' => 'Event location / address' ),
		'venue_type'          => array( 'type' => 'text', 'required' => true, 'label' => 'Venue type' ),
		'kitchen'             => array( 'type' => 'text', 'required' => true, 'label' => 'Onsite kitchen' ),
		'service_style'       => array( 'type' => 'text', 'required' => true, 'label' => 'Service style' ),
		'menu_options'        => array( 'type' => 'text', 'required' => false, 'label' => 'Number of menu options' ),
		'favorite_foods'      => array( 'type' => 'textarea', 'required' => false, 'label' => 'Favorite foods or dishes' ),
		'dietary_needs'       => array( 'type' => 'textarea', 'required' => true, 'label' => 'Allergies, restrictions or sensitivities' ),
		'servers'             => array( 'type' => 'text', 'required' => true, 'label' => 'Servers needed' ),
		'bar_options'         => array( 'type' => 'text', 'required' => false, 'label' => 'Bar options' ),
		'rentals'             => array( 'type' => 'textarea', 'required' => false, 'label' => 'Rentals needed' ),
		'worked_with_caterer' => array( 'type' => 'text', 'required' => true, 'label' => 'Worked with a caterer or personal chef before' ),
		'referral_source'     => array( 'type' => 'text', 'required' => true, 'label' => 'How they heard about Sage Events' ),
		'anything_else'       => array( 'type' => 'textarea', 'required' => false, 'label' => 'Anything else for Chef Amber' ),
	);
}

/**
 * Register the schema with XO Forms.
 */
function xo_sageevents_register_catering_form(): void {
	if ( ! function_exists( 'xo_forms_register_schema' ) ) {
		return;
	}

	xo_forms_register_schema( 'catering', xo_sageevents_catering_schema() );
}
add_action( 'init', 'xo_sageevents_register_catering_form' );

/**
 * Register assets; enqueued only on pages that use the shortcode.
 */
function xo_sageevents_catering_form_assets(): void {
	if ( ! defined( 'XO_FORMS_URL' ) ) {
		return;
	}

	$post = get_post();

	if ( ! is_singular() || ! $post || ! has_shortcode( $post->post_content, 'sage_catering_form' ) ) {
		return;
	}

	wp_enqueue_style( 'xo-forms', XO_FORMS_URL . 'assets/css/xo-forms.css', array(), XO_FORMS_VERSION );
	wp_enqueue_script( 'xo-forms', XO_FORMS_URL . 'assets/js/xo-forms.js', array(), XO_FORMS_VERSION, true );
	wp_localize_script(
		'xo-forms',
		'xoForms',
		array(
			'endpoint'  => esc_url_raw( rest_url( 'xo-forms/v1/submit' ) ),
			'restNonce' => wp_create_nonce( 'wp_rest' ),
		)
	);

	$js = '/assets/js/catering-form.js';
	wp_enqueue_script(
		'xo-sageevents-catering-form',
		get_stylesheet_directory_uri() . $js,
		array(),
		(string) filemtime( get_stylesheet_directory() . $js ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'xo_sageevents_catering_form_assets' );

/**
 * One labelled control.
 *
 * @param string $key      Field key.
 * @param string $label    Visible label.
 * @param string $control  Control HTML (must carry id="catering-{key}").
 * @param bool   $required Required marker.
 * @param string $hint     Optional help text.
 */
function xo_sageevents_catering_group( string $key, string $label, string $control, bool $required, string $hint = '' ): string {
	$id   = 'catering-' . $key;
	$html = '<div class="xo-form__group sage-form__group--' . esc_attr( $key ) . '">';
	$html .= '<label class="xo-form__label" for="' . esc_attr( $id ) . '">' . esc_html( $label );
	if ( $required ) {
		$html .= ' <span class="xo-form__required" aria-hidden="true">*</span>';
	}
	$html .= '</label>';
	if ( '' !== $hint ) {
		$html .= '<p class="xo-form__hint" id="' . esc_attr( $id ) . '-hint">' . esc_html( $hint ) . '</p>';
	}
	$html .= $control;
	$html .= '<p class="xo-form__error" id="' . esc_attr( $id ) . '-error"></p>';
	$html .= '</div>';
	return $html;
}

/**
 * Shared attributes for a control.
 */
function xo_sageevents_catering_attrs( string $key, bool $required, bool $hint = false ): string {
	$id       = 'catering-' . $key;
	$describe = $id . '-error' . ( $hint ? ' ' . $id . '-hint' : '' );
	return sprintf(
		'class="xo-form__control" id="%1$s" name="%2$s" aria-describedby="%3$s"%4$s',
		esc_attr( $id ),
		esc_attr( $key ),
		esc_attr( $describe ),
		$required ? ' required' : ''
	);
}

function xo_sageevents_catering_input( string $key, string $type, bool $required, string $extra = '', bool $hint = false ): string {
	return '<input type="' . esc_attr( $type ) . '" ' . xo_sageevents_catering_attrs( $key, $required, $hint ) . ' ' . $extra . '>';
}

function xo_sageevents_catering_textarea( string $key, bool $required, bool $hint = false ): string {
	return '<textarea rows="4" ' . xo_sageevents_catering_attrs( $key, $required, $hint ) . '></textarea>';
}

function xo_sageevents_catering_select( string $key, bool $required ): string {
	$options = xo_sageevents_catering_options()[ $key ];
	$html    = '<select ' . xo_sageevents_catering_attrs( $key, $required ) . '>';
	$html   .= '<option value="">' . esc_html__( 'Choose one', 'xo-sageevents' ) . '</option>';
	foreach ( $options as $option ) {
		$html .= '<option value="' . esc_attr( $option ) . '">' . esc_html( $option ) . '</option>';
	}
	return $html . '</select>';
}

/**
 * Render the form.
 */
function xo_sageevents_render_catering_form(): string {
	if ( ! function_exists( 'xo_forms_nonce_field' ) ) {
		return '';
	}

	$styles = xo_sageevents_catering_options()['service_style'];

	ob_start();
	?>
	<form id="catering-inquiry" class="xo-form sage-catering-form" data-xo-form="catering" novalidate>
		<?php xo_forms_nonce_field(); ?>
		<input type="hidden" name="xo_form" value="catering">

		<div class="xo-forms-honeypot" aria-hidden="true">
			<input type="text" name="xo_forms_fax_number" value="" tabindex="-1" autocomplete="off">
		</div>

		<div class="xo-form__errors" tabindex="-1" role="alert"></div>

		<p class="xo-form__hint">Fields marked <span class="xo-form__required">*</span> are required.</p>

		<fieldset class="sage-form__section">
			<legend>About you</legend>
			<div class="sage-form__grid">
				<?php
				echo xo_sageevents_catering_group( 'full_name', 'Full name', xo_sageevents_catering_input( 'full_name', 'text', true, 'autocomplete="name"' ), true ); // phpcs:ignore WordPress.Security.EscapeOutput
				echo xo_sageevents_catering_group( 'email', 'Email', xo_sageevents_catering_input( 'email', 'email', true, 'autocomplete="email"' ), true ); // phpcs:ignore WordPress.Security.EscapeOutput
				echo xo_sageevents_catering_group( 'phone', 'Phone', xo_sageevents_catering_input( 'phone', 'tel', true, 'autocomplete="tel"' ), true ); // phpcs:ignore WordPress.Security.EscapeOutput
				echo xo_sageevents_catering_group( 'worked_with_caterer', 'Have you worked with a caterer or personal chef before?', xo_sageevents_catering_select( 'worked_with_caterer', true ), true ); // phpcs:ignore WordPress.Security.EscapeOutput
				?>
			</div>
		</fieldset>

		<fieldset class="sage-form__section">
			<legend>Your event</legend>
			<div class="sage-form__grid">
				<?php
				echo xo_sageevents_catering_group( 'event_type', 'Type of event', xo_sageevents_catering_input( 'event_type', 'text', true, 'placeholder="Wedding, dinner party, brunch, fundraiser…"' ), true ); // phpcs:ignore WordPress.Security.EscapeOutput
				echo xo_sageevents_catering_group( 'event_date', 'Event date', xo_sageevents_catering_input( 'event_date', 'date', true ), true ); // phpcs:ignore WordPress.Security.EscapeOutput
				echo xo_sageevents_catering_group( 'event_time', 'Start and end time', xo_sageevents_catering_input( 'event_time', 'text', true, 'placeholder="4pm – 8pm"', true ), true, 'For a multi-day event, list each date and time.' ); // phpcs:ignore WordPress.Security.EscapeOutput
				echo xo_sageevents_catering_group( 'guest_count', 'How many guests?', xo_sageevents_catering_input( 'guest_count', 'number', true, 'min="1" inputmode="numeric"' ), true ); // phpcs:ignore WordPress.Security.EscapeOutput
				echo xo_sageevents_catering_group( 'event_location', 'Event location or address', xo_sageevents_catering_input( 'event_location', 'text', true ), true ); // phpcs:ignore WordPress.Security.EscapeOutput
				echo xo_sageevents_catering_group( 'venue_type', 'Venue type', xo_sageevents_catering_select( 'venue_type', true ), true ); // phpcs:ignore WordPress.Security.EscapeOutput
				echo xo_sageevents_catering_group( 'kitchen', 'Will there be an onsite kitchen for our team?', xo_sageevents_catering_select( 'kitchen', true ), true ); // phpcs:ignore WordPress.Security.EscapeOutput
				echo xo_sageevents_catering_group( 'servers', 'Will your event need servers?', xo_sageevents_catering_select( 'servers', true ), true ); // phpcs:ignore WordPress.Security.EscapeOutput
				?>
			</div>
		</fieldset>

		<fieldset class="sage-form__section">
			<legend>Food and service</legend>

			<div class="xo-form__group sage-form__group--service_style">
				<p class="xo-form__label" id="catering-service_style-label">What style of service are you looking for? <span class="xo-form__required" aria-hidden="true">*</span></p>
				<div class="sage-form__choices" role="group" aria-labelledby="catering-service_style-label">
					<?php foreach ( $styles as $i => $style ) : ?>
						<label class="sage-form__choice" for="catering-service_style-<?php echo (int) $i; ?>">
							<input type="checkbox" class="<?php echo 0 === $i ? 'xo-form__control ' : ''; ?>sage-form__style" id="catering-service_style-<?php echo (int) $i; ?>" name="service_style_choice" value="<?php echo esc_attr( $style ); ?>"<?php echo 0 === $i ? ' aria-describedby="catering-service_style-error"' : ''; ?>>
							<?php echo esc_html( $style ); ?>
						</label>
					<?php endforeach; ?>
				</div>
				<input type="hidden" name="service_style" value="">
				<p class="xo-form__error" id="catering-service_style-error"></p>
			</div>

			<div class="sage-form__grid">
				<?php
				echo xo_sageevents_catering_group( 'menu_options', 'How many menu options would you like?', xo_sageevents_catering_input( 'menu_options', 'text', false ), false ); // phpcs:ignore WordPress.Security.EscapeOutput
				echo xo_sageevents_catering_group( 'bar_options', 'Will you need bar service?', xo_sageevents_catering_select( 'bar_options', false ), false ); // phpcs:ignore WordPress.Security.EscapeOutput
				?>
			</div>
			<?php
			echo xo_sageevents_catering_group( 'dietary_needs', 'Do you or your guests have food allergies, aversions, restrictions or sensitivities?', xo_sageevents_catering_textarea( 'dietary_needs', true, true ), true, 'If none, write "None". Special menu wishes are our specialty.' ); // phpcs:ignore WordPress.Security.EscapeOutput
			echo xo_sageevents_catering_group( 'favorite_foods', 'What are some of your favorite foods or dishes?', xo_sageevents_catering_textarea( 'favorite_foods', false ), false ); // phpcs:ignore WordPress.Security.EscapeOutput
			echo xo_sageevents_catering_group( 'rentals', 'Do you need rentals?', xo_sageevents_catering_textarea( 'rentals', false, true ), false, 'Tables, chairs, linens, glassware, china…' ); // phpcs:ignore WordPress.Security.EscapeOutput
			?>
		</fieldset>

		<fieldset class="sage-form__section">
			<legend>Anything else</legend>
			<?php
			echo xo_sageevents_catering_group( 'anything_else', 'Is there anything else you would like Chef Amber to know?', xo_sageevents_catering_textarea( 'anything_else', false ), false ); // phpcs:ignore WordPress.Security.EscapeOutput
			echo xo_sageevents_catering_group( 'referral_source', 'How did you hear about Sage Events?', xo_sageevents_catering_select( 'referral_source', true ), true ); // phpcs:ignore WordPress.Security.EscapeOutput
			?>
		</fieldset>

		<?php if ( function_exists( 'xo_forms_turnstile_field' ) ) : ?>
			<?php xo_forms_turnstile_field( 'catering' ); ?>
		<?php endif; ?>

		<div class="xo-form__status" aria-live="polite"></div>

		<div class="xo-form__actions">
			<button class="xo-form__submit xo-button" type="submit">Send inquiry</button>
		</div>
	</form>
	<?php
	return (string) ob_get_clean();
}
add_shortcode( 'sage_catering_form', 'xo_sageevents_render_catering_form' );
