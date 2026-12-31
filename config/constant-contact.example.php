<?php
/**
 * Example configuration for Constant Contact & Ninja Forms validation.
 * Copy this file to `/config/constant-contact.php` and populate with live values.
 */

if (!defined('ABSPATH')) {
	exit;
}

return array(
	'email_list_signup_form_id' => 0, // The Ninja Forms form_id value assigned by the plugin.
	'email_field_key_value'  	=> 'email_000000000', // The email field key value in the 'Email Signup' form.
	'cc_mail_list_id_value'		=> 'your-members-list-uuid', // The data-value for the 'Monthly Newsletter' list in Constant Contact.
);
