<?php /** @noinspection ALL */

/**
 * Custom callbacks hooked to Ninja Forms actions or filters.
 *
 * @package     gardenClubOfMpls\CustomFunctionalityPlugin\Source\Integrations
 * @since       1.7.0
 * @author      Robert Gadon
 * @link        https://github.com/rgadon107/custom-functionality
 * @license     GPL-2.0+
 */

declare(strict_types=1);

namespace gardenClubOfMpls\CustomFunctionalityPlugin\Source\Integrations;

use function gardenClubOfMpls\CustomFunctionalityPlugin\_get_plugin_directory;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter('ninja_forms_submit_data', __NAMESPACE__ .'\\cleanup_form_submission_data', 999);
/**
 * Ninja Forms Integration - Form Data Cleanup
 *
 * Strip whitespace, title case names, and lowercase email addresses before form submission.
 * Filter _all_ active Ninja Forms with field keys that contain the term `name`, `email`, address`, `city`, and `county`.
 *
 * @since 	1.7.0	Filter field keys that contain the terms `name`, and `email`.
 * @since	1.7.2	Filter field keys that contain the terms `zip`, `address`, `city`, and `county`.
 * @since	1.7.3	Filter field keys that contain the term `phone`.
 * @since 	1.8.3	Added data integrity enforcement when the 'county' field returns a value of 'none_of_these'.
 *
 * @param 	array $form_data The original form submission data.
 * @return 	array $form_data The sanitized form submission data returned on submit.
 */
function cleanup_form_submission_data(array $form_data): array	{

	if ( !isset( $form_data['fields']) || !is_array( $form_data['fields'] ) ) {
		return $form_data;
	}

	foreach ( $form_data['fields'] as $id => $field ) {

		$key_input 	=  $field['key'] ?? '';
		if ( !is_string( $key_input ) ) {
			continue;
		}
		$key_lowercase = strtolower( $key_input );

		$value_input 	= $field['value'] ?? '';
		if ( !is_string( $value_input  ) || empty( $value_input ) ) {
			continue;
		}

		// Data Integrity Enforcement: If applicant submits a county outside the MSP metro area, force the dropdown to match.
		if ( str_contains( $key_lowercase, 'county_outside_msp_metro' ) ) {
			// Find the companion dropdown field in the payload and ensure its value matches the logic
			foreach ( $form_data['fields'] as $search_id => $search_field ) {
				if ( str_contains( strtolower( $search_field['key'] ?? '' ), 'county_new_1790575767223' ) ) {
					$form_data['fields'][$search_id]['value'] = 'None Of These';
					break;
				}
			}
		}

		// Universal Trim (Remove standard spaces, tabs, and non-breaking spaces.)
		$value_trimmed = preg_replace('/^[\pZ\pC]+|[\pZ\pC]+$/u', '', $value_input );

		// Sorting Machine using PHP 8 `match` expression
		$value_trimmed = match ( true ) {
			// Names: Title Case 'name' fields
			str_contains($key_lowercase, 'name') => ucwords(mb_strtolower($value_trimmed), " \t\r\n\f\v-'"),

			// Emails: Lowercase 'email' field(s)
			str_contains($key_lowercase, 'email') => mb_strtolower($value_trimmed),

			// Zip Codes: Truncate to first 5 characters for Zapier compatibility
			str_contains($key_lowercase, 'zip') => substr($value_trimmed, 0, 5),

			/**
			 * Phone Numbers: Strip the '+1 ' prefix (indices 0, 1, 2)
			 * Returns (XXX) XXX-XXXX
			 */
			str_contains($key_lowercase, 'phone') => substr($value_trimmed, 3, 16),

			// Render full address street abbreviations; title case 'city' and 'county' fields
			str_contains($key_lowercase, 'address') ||
			str_contains($key_lowercase, 'city') ||
			str_contains($key_lowercase, 'county') => standardize_location_data($value_trimmed, $key_lowercase),

			// Default: If match returns false, leave $value_trimmed unchanged
			default => $value_trimmed,
		};

		// Update the array
		$form_data['fields'][$id]['value'] = $value_trimmed;
	}

	return $form_data;
}

/**
 * Specialized helper function to filter address, city, and county fields.
 *
 * @since 1.7.2
 *
 * @param string $value The value to be filtered.
 * @param string $key The field key.
 * @return string The filtered value.
 */
function standardize_location_data( string $value, string $key ): string {

	// Initial cleanup: Lowercase then Title Case
	$value = mb_strtolower( $value );
	$value = ucwords( $value, " \t\r\n\f\v-'" );

	// Street Suffix Expansion (Only for the 'address' field)
	if ( str_contains( $key, 'address' ) ) {
		$suffixes = [
			'Dr'    => 'Drive',
			'Ln'    => 'Lane',
			'Lm'	=> 'Lane',
			'Lsne'	=> 'Lane',
			'Tr'    => 'Trail',
			'Cir'   => 'Circle',
			'Av'    => 'Avenue',
			'Ave'   => 'Avenue',
			'Ct'    => 'Court',
			'Rd'    => 'Road',
			'Pkwy'  => 'Parkway',
			'Bl'    => 'Boulevard',
			'St'    => 'Street',
			'Ter'   => 'Terrace',
			'Terr'  => 'Terrace',
			'Pl'    => 'Place',
			'Wy'    => 'Way',
			'Path'  => 'Path',
			'Hwy'   => 'Highway',
			'Sq' 	=> 'Square',
			'Trce'	=> 'Trace',
			'S'		=> 'South',
			'So'	=> 'South',
			'Sw'	=> 'Southwest',
			'Se'	=> 'Southeast',
			'N'		=> 'North',
			'No'	=> 'North',
			'Ne'	=> 'Northeast',
			'Nw'	=> 'Northwest',
			'E'		=> 'East',
			'W'		=> 'West',
			'Cv'	=> 'Curve',
			'Crv'	=> 'Curve',
			'Curv'	=> 'Curve',

		];

		foreach ( $suffixes as $abbr => $full ) {
			/**
			 * Updated Regex:
			 * \b      : Start at a word boundary
			 * $abbr   : Match the abbreviation (e.g., 'No')
			 * \b      : Ensure the word 'No' ends here (prevents matching 'North')
			 * \.?     : Swallows the period if it exists
			 */
			$pattern = '/\b' . preg_quote( $abbr, '/' ) . '\b\.?/';
			$value   = preg_replace( $pattern, $full, $value );
		}
	}

	return $value;
}

add_action( 'ninja_forms_loaded', __NAMESPACE__ . '\\load_nf_filter_to_modify_stripe_checkout_expiration' );
/**
 *	Load the filter 'ninja_forms_stripe_checkout_session_create_params' and registered callback on the 'ninja_forms_loaded' hook.
 *
 *  Once Ninja Forms and all its add-on plugin extensions are loaded, then call the filter and its registered callbacks.
 *
 * @ since 2.0.0
 * @ return void
 */
function load_nf_filter_to_modify_stripe_checkout_expiration(): void	{

	add_filter( 'ninja_forms_stripe_checkout_session_create_params', __NAMESPACE__ . '\\organize_stripe_checkout_session_payload' );
}

/**
 * Shorten the Stripe checkout session expiration time for a failed payment, and get Ninja Forms metadata.
 *
 * @since 2.0.0	Intial commit.
 * @since 2.0.1	Added a check of array key and array data type, else set an empty array.
 * @since 2.0.2	Check the Ninja Forms global instance to get the metadata values for `customer_first_name` and `customer_last_name`.
 * @since 2.0.3	Refactor and rename this function to serve as an orchestrator of the included helper functions.
 *
 * @param array $session_parameters The unfiltered payload arguments passed by Ninja Forms.
 * @return array The altered payload array with modified 'expires_at' and metadata parameters.
 */
function organize_stripe_checkout_session_payload( array $session_parameters ): array {
	// 1. DEFENSIVE CHECK: Verify input integrity.
	if ( ! is_array( $session_parameters ) ) {
		return $session_parameters;
	}

	// 2. TRANSFORM: Run modifications
	$session_parameters = reduce_stripe_checkout_session_expiry_time( $session_parameters );
	$session_parameters = get_stripe_checkout_activity_type( $session_parameters );

	return $session_parameters;
}

/**
 * Reduce the Stripe checkout session expiry time for failed payment.
 *
 * 	The Unix timestamp (time()) starts the moment that a Stripe payment page opens.
 *	The minimum time allowed by Stripe to reduce the "expire_at" property is 30 min. (1800 s).
 *
 * @since 2.0.3
 *
 * @param array $session_parameters Stripe checkout session parameters
 * @return array $session_parameters Modified checkout session expiration time.
 */
function reduce_stripe_checkout_session_expiry_time( array $session_parameters ): array {
	$session_parameters['expires_at'] = time() + 1800;
	return $session_parameters;
}

/**
 * Extract and dynamically resolve the value of the Ninja Forms metadata key 'activity_type'.
 *
 * This helper function inspects whether Ninja Forms has already nested the
 * 	'activity_type' metadata key inside the Stripe 'payment_intent_data' array layer. If absent,
 * 	it seamlessly falls back to analyzing the current page context using a regex
 * 	(regular expression) equivalent match condition against the request URI path.
 *
 * @since 2.0.0 Initial release.
 * @since 2.3.2 Assign the metadata keys 'customer_first_name' and 'customer_last_name' to the $session_parameters array.
 *	These parameters will be passed to both the Stripe checkout.session.payment_intent and checkout.session.expired objects.
 *
 * @param array $session_parameters The active Stripe checkout session configuration parameters.
 * @return array The resolved value of the 'activity_type' metadata key to append to the top-level Stripe checkout session data object.
 *
 */
function get_stripe_checkout_activity_type( array $session_parameters ): array {
	// 1. Determine the activity type string
	// We keep your existing resilient logic
	$activity_type = '';

	if ( isset( $session_parameters['payment_intent_data']['metadata']['activity_type'] ) ) {
		$activity_type = (string) $session_parameters['payment_intent_data']['metadata']['activity_type'];
	} else {
		$current_uri = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '';
		$activity_type = match ( true ) {
			str_contains( $current_uri, 'membership' ) => 'membership application',
			str_contains( $current_uri, 'awards' )     => 'annual awards banquet registration',
			str_contains( $current_uri, 'tour' )       => 'public garden tour registration',
			default                                    => 'dinner registration',
		};
	}

	// 2. Ensure both metadata structural arrays exist
	if ( ! isset( $session_parameters['payment_intent_data']['metadata'] ) ) {
		$session_parameters['payment_intent_data']['metadata'] = [];
	}
	if ( ! isset( $session_parameters['metadata'] ) ) {
		$session_parameters['metadata'] = [];
	}

	// 3. Extract names safely if they exist in the incoming payload or defaults
	$first_name = $session_parameters['payment_intent_data']['metadata']['customer_first_name'] ?? '';
	$last_name  = $session_parameters['payment_intent_data']['metadata']['customer_last_name'] ?? '';

	// 4. Assign data to payment_intent_data (for financial records)
	$session_parameters['payment_intent_data']['metadata']['activity_type']       = $activity_type;
	$session_parameters['payment_intent_data']['metadata']['customer_first_name'] = $first_name;
	$session_parameters['payment_intent_data']['metadata']['customer_last_name']  = $last_name;

	// 5. PROMOTE data to the root-level metadata (so Checkout Session webhooks see it)
	$session_parameters['metadata']['activity_type']       = $activity_type;
	$session_parameters['metadata']['customer_first_name'] = $first_name;
	$session_parameters['metadata']['customer_last_name']  = $last_name;

	// 6. Return the entire modified array
	return $session_parameters;
}

add_filter( 'ninja_forms_submit_data', __NAMESPACE__ . '\check_existing_member_before_cc_email_list_signup' );

/**
 * Orchestrate member verification before adding a subscriber to the 'Monthly Newsletter' list in Constant Contact.
 *
 * If the subscriber is registered to the list, do not add them to the 'Event Notifications-Non-Members' list.
 *
 * @since 2.4.4 Initial release
 *
 * @param array $form_data Ninja Forms submission data.
 * @return array
 */
function check_existing_member_before_cc_email_list_signup( $form_data ) {
	$config = get_constant_contact_config();

	if ( empty( $config ) || (int) $form_data['id'] !== (int) $config['email_list_signup_form_id'] ) {
		return $form_data;
	}

	$email_field = extract_submitted_email_field( $form_data['fields'], $config['email_field_key_value'] );

	if ( empty( $email_field['email'] ) || ! $email_field['id'] ) {
		return $form_data;
	}

	$access_token = get_ninja_forms_cc_access_token();

	if ( empty( $access_token ) ) {
		return $form_data;
	}

	if ( is_email_on_cc_list( $email_field['email'], $config['cc_mail_list_id_value'], $access_token ) ) {
		$form_data['errors']['fields'][ $email_field['id'] ] =
			'You are already a member of the Garden Club of Minneapolis. ' .
			'Your membership includes advance notification of upcoming club events. ' .
			'Your name and email address will not be added to the Email Signup List.';
	}

	return $form_data;
}

/**
 * Load the Constant Contact integration configuration array.
 *
 * @since 2.4.4 Initial release
 *
 * @return array
 */
function get_constant_contact_config() {
	$config_path = _get_plugin_directory() . '/config/constant-contact.php';

	if ( ! file_exists( $config_path ) ) {
		return array();
	}

	$config = require $config_path;

	return is_array( $config ) ? $config : array();
}

/**
 * Retrieve the active Constant Contact V3 OAuth Access Token stored by Ninja Forms.
 *
 * @since 2.4.4 Initial release
 *
 * @return string
 */
function get_ninja_forms_cc_access_token() {
	if ( function_exists( 'Ninja_Forms' ) ) {
		$token = Ninja_Forms()->get_setting( 'constant_contact_access_token' );
		if ( ! empty( $token ) && is_string( $token ) ) {
			return $token;
		}
	}

	$nf_settings = get_option( 'ninja_forms_settings', array() );

	return isset( $nf_settings['constant_contact_access_token'] ) ? (string) $nf_settings['constant_contact_access_token'] : '';
}

/**
 * Locate the email field by key and return its internal field ID and sanitized value.
 *
 * @since 2.4.4 Initial release
 *
 * @param array  $fields          Submitted Ninja Forms fields.
 * @param string $email_field_key Target email field key.
 * @return array{id: int|string|null, email: string}
 */
function extract_submitted_email_field( $fields, $email_field_key ) {
	foreach ( $fields as $field_id => $field ) {
		if ( isset( $field['key'] ) && $field['key'] === $email_field_key ) {
			return array(
				'id'    => $field_id,
				'email' => sanitize_email( $field['value'] ),
			);
		}
	}

	return array(
		'id'    => null,
		'email' => '',
	);
}

/**
 * Query the Constant Contact V3 API to determine if an email belongs to a specific list.
 *
 * @since 2.4.4 Initial release
 *
 * @param string $email        Sanitized email address.
 * @param string $list_id      Constant Contact list UUID.
 * @param string $access_token Constant Contact V3 Bearer token.
 * @return bool
 */
function is_email_on_cc_list( $email, $list_id, $access_token ) {
	$api_url = add_query_arg(
		array(
			'email'   => $email,
			'include' => 'list_memberships',
			'status'  => 'all',
		),
		'https://api.cc.email/v3/contacts'
	);

	$response = wp_remote_get(
		$api_url,
		array(
			'headers' => array(
				'Authorization' => 'Bearer ' . $access_token,
				'Content-Type'  => 'application/json',
			),
			'timeout' => 10,
		)
	);

	// Fail open if the API request encounters an error so legitimate signups are not blocked.
	if ( is_wp_error( $response ) || wp_remote_retrieve_response_code( $response ) !== 200 ) {
		return false;
	}

	$body = json_decode( wp_remote_retrieve_body( $response ), true );

	if ( empty( $body['contacts'] ) ) {
		return false;
	}

	foreach ( $body['contacts'] as $contact ) {
		$lists = isset( $contact['list_memberships'] ) ? $contact['list_memberships'] : array();

		if ( in_array( $list_id, $lists, true ) ) {
			return true;
		}
	}

	return false;
}

/**
 * Filter Ninja Forms to prevent hard downward scroll following form submit.
 *
 * @since 2.1.0
 *
 * @return false
 */
add_filter( 'ninja_forms_enable_submission_scroll', '__return_false' );

/**
 * Helper function to log milestone durations during Ninja Forms processing.
 *
 * @since 2.3.2 Initial release
 *
 * @param string $label Milestone description for debug.log.
 */
function log_nf_milestone(string $label): void
{
	if (!isset($GLOBALS['nf_trace_start'])) {
		return;
	}

	$now = microtime(true);
	$step = round($now - ($GLOBALS['nf_trace_last'] ?? $now), 4);
	$total = round($now - $GLOBALS['nf_trace_start'], 4);

	error_log(sprintf('[NF TRACE] +%ss (Total: %ss) - %s', $step, $total, $label));
	$GLOBALS['nf_trace_last'] = $now;
}

/**
 * Temporary execution trace for Ninja Forms submissions.
 *
 * @since 2.3.2 Initial release
 * @return void
 */
add_action('wp_ajax_ninja_forms_ajax_submit', function (): void {
	$GLOBALS['nf_trace_start'] = microtime(true);
	$GLOBALS['nf_trace_last'] = $GLOBALS['nf_trace_start'];

	error_log('--- [NF TRACE START] AJAX Submit Hook Triggered ---');
}, 1);

/**
 *
 * @return void
 * @since 2.3.2 Initial release
 */
add_action('ninja_forms_processing', function (array $form_data): void {
	$form_id = $form_data['form_id'] ?? ($form_data['id'] ?? 'unknown');
	log_nf_milestone(sprintf('Processing Started (Form ID: %s)', $form_id));
}, 1);

/**
 *
 * @return array
 * @since 2.3.2 Initial release
 */
add_action('ninja_forms_submit_data', function (array $form_data): array {
	log_nf_milestone('Submit Data Filter');
	return $form_data;
}, 99);

/**
 *
 * @return void
 * @since 2.3.2 Initial release
 */
add_action( 'ninja_forms_before_response', function( array $form_data ): void {
	log_nf_milestone( 'Before Response' );

	// Inspect processed actions and any recorded submission errors
	$actions = $form_data['actions'] ?? [];
	$errors  = $form_data['errors'] ?? [];

	error_log( sprintf( '[NF DEBUG] Actions Count: %d | Errors Count: %d', count( $actions ), count( $errors ) ) );

	if ( ! empty( $errors ) ) {
		error_log( '[NF ERRORS] ' . print_r( $errors, true ) );
	}
}, 1 );

