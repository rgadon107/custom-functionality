<?php
/**
 * Example configuration for Constant Contact & Ninja Forms validation.
 * Copy this file to `/config/constant-contact.php` and populate with live values.
 */

if (!defined('ABSPATH')) {
	exit;
}

return array(
	'non_member_form_id' => 0, // Replace with your Non-Member Ninja Form ID
	'email_field_key' => 'email_000000000', // Replace with your Email Field Key
	'members_list_id' => 'your-members-list-uuid', // Replace with your CC Members List ID
	'cc_access_token' => 'your-constant-contact-v3-token', // Replace with your CC API Token
);
