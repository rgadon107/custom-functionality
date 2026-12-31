# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org).

## [Unreleased Version 2.4.4 - 20XX-XX-XX](https://github.com/rgadon107/custom-functionality/pull/36)

### Added
- `/config/constant-contact.php`: Add configuration file for Constant Contact & Ninja Forms validation.

- `/config/constant-contact.example.php`:
    - Add example configuration file for Ninja Form validation with Constant Contact.

- `/src/integrations/ninja-forms.php`:
    - Add an orchestrator and helper functions to this file. The orchestrator function `check_existing_member_before_cc_email_list_signup($form_data)` calls a custom configuration for the email sign-up form, and validates whether the visitor's email address is already recorded with Constant Contact. If it is, a custom message is displayed and the form does not submit.

### Changed
- `/bootstrap.php`: Updated plugin version number to `2.4.4`.

- `/.gitignore`:
    - Update to exclude `/config/constant-contact.php` file. This excludes sensitive information (e.g. Constant Contact API key) from version control in a public repository.

- `/src/integrations/ninja-forms.php`:
    - Modify the orchestrator function `check_existing_member_before_cc_email_list_signup( $form_data )` to add the helper function `get_ninja_forms_cc_access_token()`. The helper dynamically gets the Constant Contact access token from the Ninja Form plugin.

- `/config/constant-contact.php`:
    - Modify the custom configuration to exclude a hard-copy of the Constant Contact access token. The token changes every 24 hours. Call the value dynamically instead from the Ninja Form plugin.
- `/config/constant-contact.example.php`:
    - Update example configuration file for Ninja Form validation with Constant Contact.

### Fixed

### Correction

## [Version 2.4.3 - 2026-12-27](https://github.com/rgadon107/custom-functionality/pull/35)

### Added
- `/src/custom/config/events.php`:
    - Register 4 new arrays to `$config['meta_fields']` for call-to-action button configuration in the editor meta-field sidebar.

- `/assets/scripts/event-meta-panel.js`:
    - Register toggle controls within Logistics & Scheduling editor sidebar panel.

- `/src/hooks.php`:
    - Register `filter_event_action_button()` to filter `render_block`.
    - function `filter_event_action_button()` customizes or suppresses the `.register-button` block in the `single-events.html` template based on meta_field values assigned to `_event_button_label`, `_event_button_url`, `_event_button_new_tab`, and `_event_button_popup_class` in the editor sidebar.

### Changed
- `/bootstrap.php`: Updated plugin version number to `2.4.3`.

## [Version 2.4.2 - 2026-11-29](https://github.com/rgadon107/custom-functionality/pull/34)

### Added

- `/src/patterns/events-calendar.php`: Add `"anchor":"events-calendar"` and `"id="events-calendar"` to the top-level `wp.group` block. This provides an in-page anchor on the 'Events Calendar' design pattern added to the home page.

### Changed

- `/bootstrap.php`: Update plugin version number to `2.4.2`.

## [Version 2.4.1 - 2026-11-25](https://github.com/rgadon107/custom-functionality/pull/33)

Updates targeted at the Quick Edit view for the Events admin table.
- Removed duplicate 'menu_order' by field.
- Moved HTML in the `/src/admin/events.php` file into a view.
- Move jQuery in the `/src/admin/events.php` file into a script file and enqueued the script.
- Restored the 'Private' checkbox for single events in the Quick Edit view of the 'Events' admin table.

Fixed select 'events-category' taxonomy terms so that they appear as separate badges in an event card.

### Added

- `/src/admin/views/events-quick-edit.php`:
  - Added Quick Edit fieldset view for the 'events' custom post-type.

-`/src/asset/handler.php`:
  - Added `enqueue_admin_scripts()` hooked to 'admin_enqueue_scripts'.
  - Refactored to use a configuration array and loop for multi-CPT scalability.

### Changed
- `/bootstrap.php`: Update plugin version number to 2.4.1.

- `/src/admin/events.php`: File changes:
	- `custom_events_quick_edit_fields()`: Removed duplicate 'menu_order' input displayed on Quick Edit view to prevent selector collision with core.
	- `custom_events_quick_edit_fields()`: Removed HTML from within callback and called it from '/views/events-quick-edit.php'.
	- Deleted callback `custom_events_quick_edit_js()`. The jQuery script was moved to `/assets/scripts/events-quick-edit.js` and enqueued in `/src/asset/handler.php`.

- `/src/custom/bindings.php`:
  - Update `get_event_category_badge_binding()` to get select taxonomy terms and display as separate badges on font-end.

- `/assets/styles/event-notices.css`: Update stylesheet to style individual taxonomy term badges in event card.

## [Version 2.4.0 - 2026-11-23](https://github.com/rgadon107/custom-functionality/pull/32)

### Added
- `/sandbox/testing.php`: Add a local development module for testing code.

- `src/custom/config/events.php`:
  - Added 3 helper functions to the 'Events' post-type configuration array file for handling metadata.
    - `sanitize_event_date()` - Sanitize and validate an event date string against the YYYY-MM-DD format.
    - `sanitize_event_datetime()` - Sanitize and validate an event date-time string (YYYY-MM-DD HH:MM or YYYY-MM-DDTHH:MM).
	- `authorize_event_meta_edit()` - Authorize REST API and editor modifications for protected event metadata keys.
  - Register the `$config['meta_fields']` array along with the 'events' custom post-type.
  - Register `$config['meta_fields']['_event_anchor_id']` to the Events custom post-type to display field in editor of `single-events.html` template.
  - Register `$config['meta_fields']['_event_registration_start_date']` and `$config['meta_fields']['_event_registration_stop_date']` metadata fields.
  - Register `$config['meta_fields'][_event_registration_before_message']` and `$config['meta_fields'][_event_registration_after_message']` metadata fields.
  - Updated `$config['meta_fields']['_event_location_address']['sanitize_callback']` to 'sanitize_textarea_field'. This allows newlines in the textarea field.

- `/src/admin/events.php`: Initial release of file.
  - Added custom admin columns, sorting, filtering, and quick edit capability for the 'events' custom post-type.

- `/assets/scripts/event-meta-panel.js`:
  - Add file to activate the 'Events' metadata sidebar panel in the WordPress block editor.
  - Via the Block Bindings API, the metadata sidebar panel is now linked to post-meta JSON wrapping the HTML in the editor.
  - The meta_fields registered in the 'Events' custom post-type are now rendered in the WP block editor and bound to the `core/meta` objects in the 'single-events.html' template
  - Register helper function `renderDataTimeControl` to handle date and time changes for 'Registration Opens' and 'Registration Closes' fields.

- `/assets/scripts/event-accordion.js`:
  - Add event accordion script file. Handles expanding and collapsing the event details container on the
	single-events.html template, updating button labels, chevron visibility, an ARIA accessibility states.
  - Replaced `getElementById()` with `querySelectorAll()` to search on specific class attributes (instead of IDs) to operate the 'Read More' toggle.

- `/src/custom/bindings.php`: Add file to plugin and declare 4 functions:
  - `register_event_block_bindings()` - Wrapper function to register custom block binding sources for event metadata.
  - `get_formatted_event_date_binding()` - Retrieves and formats an event date meta value as "Tuesday, January 12, 2027".
  - `get_event_meta_binding()` - Retrieves an event meta value as a sanitized string, returning '' when empty so template placeholder text is cleared on the frontend.
  - `get_event_card_composite_binding()` - Builds composite HTML strings (byline, organization link, location link) for single-line event card paragraphs.

- `/src/custom/template-loader.php`: Register and load block templates for custom post-types using WP's `register_block_template()`.

- `/src/templates/*` directory and files:
  - Added directory to hold template files for use with each registered custom post-type.
  - Added 2 `events` post-type template files; `single-events.html` and `archive-events.html`.

- `/src/custom/template-loader.php`:
  - `register_block_templates()`:
    - Added function to register and load block templates for each registered custom post-type.
    - Registered 2 block templates for the 'events' post-type; `single-events.html` and `archive-events.html`.

- `/src/hooks.php`: Added the following functions:
  - `register_cpt_block_templates(...)`: Register custom post-type block templates with the site editor on the WP `init` hook.
  - `inject_event_card_anchor()`: Injects a dynamic HTML anchor ID onto the `.custom-tight-card` group block in 'single-events.html'.

  - `register_plugin_taxonomies()`: Register all custom taxonomies defined in the plugin configuration files on the `init` hook.
  - `seed_plugin_taxonomy_terms()`: Seeds default terms for all custom taxonomies that define a 'terms' payload.
  - `sort_events_front_end_archive()`:
    - Register callback to 'pre_get_posts' to order the front-end 'events' post-type archive chronologically by the `_event_start_date` meta_field.
    - Modify callback to exclude the display of past events using a meta_query.
  - `render_full_event_description_in_loop()`: Replace the 'core/post-excerpt' output with the fully formatted event post_content inside `.event-description blocks`.
  - `filter_scheduled_event_blocks()`:
    - Control scheduled visibility for registration blocks in 'single-events.html' and render default or custom before/after status messages when outside the active window.
    - Added `\WP_Block $block_instance` context resolution and updated guards so registration scheduling runs in query loops and archives as well as singular `events` views.
  - `filter_events_calendar_query_loop()`: Filters the standalone Events Query Loop (`/src/patterns/events-calendar.php`) to sort chronologically by `_event_start_date` and exclude events whose stop/start date has passed.

- `/includes/patterns/pattern-loader.php`: Register `event-secondary-session` block pattern category, and load and register pattern `event-secondary-session.php`.

- `/src/patterns/event-secondary-session.php`: Added custom design pattern file `event-secondary-session.php`. Update `metadata.name` properties to semantically name event title, presenter, and event description groups.

- `/includes/patterns/pattern-loader.php`: Register 'events-calendar' design pattern category and `events-calendar.php` file to render the 'events' posts archive.

- `/src/patterns/events-calendar.php`: Added custom design pattern to render a header and query loop to display the 'events' archive in an Events Calendar.

- `/src/shortcodes/events-calendar.php`: Register 'events-calendar' shortcode to render events post-archive in the WP editor.

- `/assets/styles/event-accordion.css`: Added styles for 'Read More' accordion toggle in single- and archive-events templates, and events-calendar.php design pattern.

- `/bootstrap.php`: Added the following file paths to the autoload_files() function:
	- `/src/admin/events.php`
    - `/src/custom/bindings.php`
    - `/src/custom/template-loader.php`
    - `/src/taxonomy/registrar.php`
    - `/src/taxonomy/seeder.php`
    - `/src/taxonomy/config/events.php`
    - `/src/shortcodes/events-calendar.php`

### Changed
- `/boostrap.php`:
  - Version number updated to `2.4.0`.
  - Requires WP updated to `7.1`.
  - `_is_in_development_mode()`: Add environment check for local/development environments.
  - `launch()`: Load `/sandbox/` module when environment mode is 'local' or 'development'.

- `/src/asset/handler.php`:
  - `enqueue_plugin_scripts()`:
    - Enqueued 'custom-event-accordion-script' to run on single event views, event archives, event category archives, and any singular page containing `[gcm_events_calendar]`.
    - The script manages the interactivity of the 'Read More' toggle on 'single-events.html'.
  - `enqueue_plugin_styles()`:
    - Refactored `$styles` array to expose `deps` (dependencies) array.
    - Added 'color-variables' dependency to 'event-registration-notice-styles'.
    - Enqueued 'custom-event-accordion-style' conditionally on single 'events' posts.
  - `enqueue_block_editor_scripts()`: Updated function.
    - Added conditional check for 'events' post-type.
    - Registered `event-meta-panel.js` file and dependencies to display a metadata sidebar in the WordPress editor for the 'events' post-type.

- `/src/templates/single-events.html`:
  - Updated template file to fix styles in `.event-description` section.
  - Added an inline-style to `div.register-button` (increased "margin-bottom" property).
  - Updated the file HTML to add a 'Read More' / 'Read Less' button to hide / show content below the post header.
  - Removed ID attributes and changed some to classes.
	  - Removed id="event-accordion-content".
	  - Removed id="event-read-more-btn" and aria-controls="event-accordion-content".
	  - Converted #toggle-label, #chevron-down, and #chevron-up to .toggle-label, .chevron-down, and .chevron-up.
  - Updated single-events file to display select event-category badges on event posts.

- `/src/templates/archive-events.html`:
  - Add `entry-content` class attribute to `<main>` element tag.
  - Update 'archive-events.html' file.
	  - Incorporate the full `.custom-tight-card` layout, custom Block Bindings, and the class-based 'Read More / Read Less' accordion.
	  - Every card in the archive renders identically to 'single-events.html' and the `[gcm_events_calendar]` shortcode without duplicate id attributes.
  - Updated archive-events file to display select event-category badges on event posts.

- `/assets/scripts/event-meta-panel.js`:
  - Change argument for `createElement()` from TextControl to TextareaControl for `meta._event_location_address`. Allow text area field to accept newlines.
  - Add sidebar metadata field `Event HTML Anchor ID` in the `single-events.html` editor sidebar.
  - Add sidebar metadata fields `Registration Opens` and `Registration Closes` in the `single-events.html` editor sidebar.
  - Add sidebar metadata fields `Pre-Registration Message` and `Registration Closed Message` in the `single-events.html` editor sidebar.

- `/assets/styles/event-notices.css`:
  - Added styles targeting the '_event_registration_before_message' and '_event_registration_after_message' meta_fields shown by 'single-events.html'.
  - Documented the remaining styles targeting messages rendered by the ``[expire]`` and ``[expire_inner]`` shortcodes.
  - Added styles for 'event-category' taxonomy term badges applied to events templates.
  - Override the Ixion parent theme's style for `.hentry` affecting archive-events.html rendering on front-end.

- `/includes/patterns/pattern-loader.php`:
  - Register the 'events-calendar' design pattern with `register_pattern_categories()`.
  - Register the block pattern file 'events-calendar.php'

- `/src/patterns/events-calendar.php`:
  - Change `wp.post-content` to `wp.post-excerpt` to clear React parsing error of post-content in archive.
  - Updated pattern file to display select event-category badges on each event post within the archive rendered by the `[gcm_events_calendar]` shortcode.

- `/src/custom/bindings.php`:
  - Register 'gcm/event-category-badge' to `register_event_block_bindings()`. This allows the display of select 'event-category' terms in a single- and archive-events template.
  - Declare`get_event_category_badge_binding()` which is called during the binding registration.

### Fixed
- `/src/custom/bindings.php`: Refactored `register_event_block_bindings()` to declare an array and loop through it to register block bindings for metadata.

- `/src/hooks.php`:
  - Resolved PHPStorm warning by adding `use DateTime` declaration at the top of the file, and removing the `\` before calling the global `DateTime` object.

- `/src/custom/config/events.php`: Added `@noinspection` to top of docblock to turn off warning from IDE.

- `/assets/scripts/event-meta-panel.js`: Set the 'Registration Opens' and 'Registration Closes' metadata fields to default to a time unless customized (T00:00 for open and T23:59 for close).

### Corrections
- `/includes/patterns/pattern-loader.php`: Updated docblocks in file.

## [Version 2.3.5 - 2026-10-26](https://github.com/rgadon107/custom-functionality/pull/31)

### Changed
- `/boostrap.php`: Version number updated to `2.3.5`.
- `/src/shortcodes/config/member-photo-directory.php`:
  - Update month in `$upload_base_url` for photo directory version update.

## [Version 2.3.4 - 2026-10-10](https://github.com/rgadon107/custom-functionality/pull/30)

### Changed
- `/boostrap.php`: Updated plugin version number to `2.3.4`.
- `/src/integrations/ninja-forms.php`: Update a control statement in `cleanup_form_submission_data()` to match the updated 'County' field in the membership form.

## [Version 2.3.3 - 2026-09-28](https://github.com/rgadon107/custom-functionality/pull/29)

### Added
- `/assets/scripts/accordion-toggle-handler.js`: Add Ninja Forms `/accordion-toggle-handler.js` to build custom accordion feature in Ninja Form.
- `/assets/styles/ninja-form-styles.css`:
  - Add styles for Ninja Forms custom accordion handler.
  - Style a single checkbox to display the description below the element using the CSS "flex-wrap" property.

### Changed
- `/boostrap.php`: Updated plugin version number to `2.3.3`.
- `/src/asset/handler.php`: Update `__NAMESPACE__ . '/enqueue_plugin_scripts()'` to register `/accordion-toggle-handler.js` script file.

## [Version 2.3.2 - 2026-09-07](https://github.com/rgadon107/custom-functionality/pull/28)

### Added
- `src/integrations/ninja-forms.php`: Add tracing code to track the length of time required for Ninja Forms and WordPress to process an admin-ajax request on form submission.

### Changed
- `/boostrap.php`: Updated plugin version number to `2.3.2`.
- `/src/integrations/ninja-forms.php`:
  - Update function `get_stripe_checkout_activity_type( array $session_parameters )`.
    - Assign the metadata keys 'customer_first_name' and 'customer_last_name' to the $session_parameters array.
    - These parameters will be passed to both the Stripe `checkout.session.payment_intent` and `checkout.session.expired` objects.

## [Version 2.3.1 - 2026-08-25](https://github.com/rgadon107/custom-functionality/pull/27)

### Added
- `/src/custom/config/auction-item.php`:
	- Added `editor` to `[args][supports]` in the configuration array.
		- This activates the Gutenberg editor for the `auction_item` custom post-type.
	- Update the `['meta_fields']` array in the `auction_item` custom config.
		- Append `['auth_callback']` to each array key within the parent array.
		- This registers the CPT metadata fields with WordPress.
- `/src/asset/handler.php`:
  - Added helper function `_get_asset_paths()` to assign `_get_plugin_directory()` and `_get_plugin_url()` to the array `$asset_paths`.
  - Added function `enqueue_block_editor_scripts` to enqueue the block editor scripts for the `auction_item` metadata side panel.
  - Added `_get_media_asset_version( string $file_url )` to assign and append a query variable timestamp to the absolute URL of the photo directory file.
    - This helps to break the browser cache and serve the most recent file.
- `/src/admin/auction-item.php`:
  - Added directory and file `auction-item.php` to manage the admin page for the `auction_item` custom post-type.
- `/assets/scripts/nf-checkbox-toggle.js`: Added 3 merge tags to the `targetKeys` array for gluten-free dessert checkboxes on the awards banquet registration form.

### Changed
- `/boostrap.php`:
  - Updated `autoload_files()` by adding `/admin/auction-item.php`.
  - Updated `autoload_files()` docblock.
  - Updated plugin version number to `2.3.1`.
  - Increase required minimum WP version number to `7.0`.
- `/src/hooks.php`: Refactored `exclude_page_cache()` to target any page slug that starts with the term 'gardenspray'.
- `/src/shortcodes/config/member-photo-directory.php`:
  - Updated to use new asset versioning helper function.

### Fixed
- `/src/shortcodes/config/member-photo-directory.php`: Updated file docblock.

## [Version 2.3.0 - 2026-08-18](https://github.com/rgadon107/custom-functionality/pull/26)

Register custom post-types, post metadata, and taxonomies for the `auction_item` custom post-type and `auction_category` taxonomy.

Install the stub for an API to register v1 REST endpoints for the `members` custom post-type.

### Added
- New directories:
  - `/src/api/config/`, // For future use when registering v1 REST endpoints.
  - `/src/custom/config/`,
  - `/src/shortcodes/config/`,
  - `/src/taxonomy/config/`.
- New files:
  - `/src/api/registrar.php`: // For future use when registering v1 REST endpoints.
  - `/src/custom/registrar.php`: Generate labels for custom post-types and taxonomies. Register CPT and metadata from configurations.
  - `/src/custom/config/auction-item.php`: Add custom post-type and metadata configuration arrays for an auction item.
  - `/src/shortcodes/config/member-photo-directory.php`: Added file.
  - `/src/taxonomy/registrar.php`: Add generic registrar for custom taxonomies.
  - `/src/taxonomy/config/auction-category.php`: Add the `auction_category` taxonomy for the object_type (custom post-type) named `auction_item`.
- `/src/api/registrar.php`: Stub for registering Zapier's POST data with the WordPress v1 REST API endpoints.

### Changed
- `/bootstrap.php`: Increase plugin version number to `2.3.0`.
- `/configuration/shortcodes/member-photo-directory.php`: Removed file and directory. Moved the file to `/src/shortcodes/config/member-photo-directory.php`.
- `/src/shortcodes/config/member-photo-directory.php`: Change file path assigned to `$config_path`.
- `/src/hooks.php`:
  - Load the `registrar.php` files for CPTs, metadata, and taxonomies into memory with `require_once`.
  - Register and initialize the registration of CPTs, metadata, and taxonomies for the `auction-item` CPT.

### Fixed
- `/src/hooks.php`: Update docblock for `modify_cookie_expiration( int $expires )`.

## [Version 2.2.2 - 2026-08-13](https://github.com/rgadon107/custom-functionality/pull/25)

### Changed
- `/src/asset/handler.php`: Changed cookie expiration time to 1 hour. Require mobile browsers to require a password login once the browser session cookie expires.

### Correction
- `/boostrap.php`: Updated the plugin version number from `2.1.1` to `2.2.2`.

## [Version 2.2.1 - 2026-08-13](https://github.com/rgadon107/custom-functionality/pull/24)

### Added
- `src/hooks.php`: Added custom function to exclude `'gardenspray'` from server and browser caching.

## [Version 2.2.0 - 2026-08-13](https://github.com/rgadon107/custom-functionality/pull/23)

Add a PDF viewer to the website with a shortcode, HTML view file, a conditional file loader script and some styling. Files are served based on the viewport size. The absolute path to the PDF file paths are stored in a custom configuration array passed to the shortcode. The configuration path names can be easily changed as needed without disturbing the logic to process and serve those files.

### Added
- `/bootstrap.php`: Added the relative file path of shortcode to the autoload function.
- `/src/asset/handler.php`: Enqueue the scripts and styles to load and render the member photo directory view file.
- `/src/shortcodes/member-photo-directory.php`: Register the `[member_photo_directory]` shortcode and return the HTML template view.
- `/src/templates/member-photo-directory-view.php`: Add the template view to render the member photo directory file.
- `/assets/scripts/member-photo-directory-loader.js`: Add scripts to conditionally load and render the member photo directory file.
- `/assets/styles/member-photo-directory-viewer-styles.css`: Add styles to render the member photo directory file viewer.
- `/src/configuration/shortcodes/member-photo-directory.php`:
  - Added a `/configuration/shortcodes/` directory to plugin.
  - Added custom configuration to `[member-photo-directory]` shortcode to load absolute file paths of PDF files.

### Changed
- `/src/shortcodes/member-photo-directory.php`: Called the configuration array for the shortcode and passed the file URLs to the default shortcode attributes.
- `/assets/scripts/member-photo-directory-loader.js`:
  - Refined the file to:
	  - Select all potential view containers with `.querySelectorAll('.smart-pdf-viewer, #smart-pdf-viewer')`.
	  - Simplify conditional to serve a file based on viewport size.
	  - Render front-end and console error messages if configuration URLs fail to resolve.
	  - Process PDF views when using the `<details>` block or Popup Maker plugin.
- `src/asset/handler.php`: Renamed 'member-photo-directory-viewer-styles' to 'member-photo-directory-styles'.
- `/assets/styles/member-photo-directory-styles.css`:
  - Renamed file from `member-photo-directory-viewer-styles.css`.
  - Modify PDF fallback message styles.
  - Add styles for `.pdf-error-message`.

### Fixed
- `/src/asset/handler.php`: Fixed control statement within loop to allow scripts to load in browser.

## [Version 2.1.1 - 2026-07-10](https://github.com/rgadon107/custom-functionality/pull/22)

### Added
- `/assets/scripts/nf-scroll-fix.js`: Added and documented JQuery file to fix Ninja Forms scroll issue after form submit.
- `/src/asset/handler.php`: Added the config array for `'nf-scroll-fix'` to the custom configuration that enqueues script files.

### Changed
- `/src/asset/handler.php`: Refactored `/enqueue_plugin_scripts()` to add and loop through a custom configuration to enqueue script files.
- `/bootstrap.php`: Plugin version bump to `2.1.1`.

## [Version 2.1.0 - 2026-07-10](https://github.com/rgadon107/custom-functionality/pull/21)

### Added
- `/src/integrations/ninja-forms.php`: Added Ninja Forms filter 'ninja_forms_enable_submission_scroll' to prevent downward page scroll on form submit.

### Changed
- `/bootstrap.php`: Plugin version bump to `2.1.0`.

## [Version 2.0.3 - 2026-06-19](https://github.com/rgadon107/custom-functionality/pull/20)
Debugging to get the Ninja Forms metadata key-value pairs sent to the Stripe checkout session data object.

### Changed
- `/bootstrap.php`: Plugin version bump to `2.0.3`.
- `/src/integrations/ninja-forms.php`: Refactored and renamed function to serve as an orchestrator of the included helper functions.

## [Version 2.0.2 - 2026-06-15](https://github.com/rgadon107/custom-functionality/pull/19)

### Changed
- `/src/integrations/ninja-forms.php`: Modified function `shorten_stripe_checkout_session_expiration( array $session_parameters )`.
  - Check the Ninja Forms global instance to loop through merge tags and get metadata values for `first_name` and `last_name` based on string pattern matching.
- `/bootstrap.php`: Plugin version bump to `2.0.2`.

## [Version 2.0.1 - 2026-06-15](https://github.com/rgadon107/custom-functionality/pull/18)
This version modifies a function to ensure that an array is set to accept metadata key-value pairs sent by Ninja Forms to Stripe.
The update corresponds with the addition of 2 (two) new metadata fields to a Ninja Form - Stripe form action;
`customer_first_name` and `customer_last_name`.

### Changed
- `/bootstrap.php`: Plugin version bump to `2.0.1`.

### Fixed
- `/src/integrations/ninja-forms.php`: Modify `shorten_stripe_checkout_session_expiration( array $session_parameters )`.
  - Check if the array key is set and the data type is an array; else set an empty array.
  - Refactor assignment of helper function `get_stripe_checkout_activity_type( $session_parameters )`.

## [Version 2.0.0 - 2026-06-15](https://github.com/rgadon107/custom-functionality/pull/17)

Debugged the Ninja Forms filter that shortens the Stripe checkout session expiration time. The filter reduces
the default checkout session expiration time from 24 hours to 30 minutes. Stripe checkout sessions expire if a payment page is abandoned,
a card is rejected, or conditions on the Stripe server interfere with the completion of a checkout session.

When a checkout session expires, Stripe calls a Zapier webhook that triggers a Zapier workflow. The workflow sends a customized email
notifying the visitor that their payment was not processed, and encourages them to register and submit a new payment.

### Added
- `/src/integrations/ninja-forms.php`:
	- Added a new wrapper function hooked to the action `ninja_forms_loaded` that calls a filter to shorten the Stripe checkout session expiration time for all Ninja Forms submissions involving payment.
	- Added a helper function to extract and dynamically resolve the 'activity_type' metadata parameter passed by Ninja Forms to Stripe.

### Changed
- `/bootstrap.php`:
  - Plugin version bump to `2.0.0`.
  - `load_ninja_forms_integration()`: Changed the control structure `require_once` to `require` to ensure that the `/src/integrations/ninja-form.php` file is available when the `ninja_forms_loaded` action hook fires.

### Fixed
- Changed the Ninja Forms filter from `ninja_forms_stripe_checkout_session_args` to `ninja_forms_stripe_checkout_session_create_params`.
  - The former did not exist.

## [Version 1.9.0 - 2026-06-13](https://github.com/rgadon107/custom-functionality/pull/16)
### Added
- `/src/integrations/ninja-forms.php`: Registered callback to Ninja Forms filter 'ninja_forms_stripe_checkout_session_args' to shorten the Stripe checkout session expiration time for all Ninja Forms submissions involving payment.

### Changed
- `/bootstrap.php`: Plugin version bump to `1.9.0`.

## [Version 1.8.3 - 2026-06-04](https://github.com/rgadon107/custom-functionality/pull/15)

This plugin update introduces a drop-down menu of counties on the membership application form. This feature was added to prevent browsers from automatically passing in a string of 'MN' or 'Mn' in place of the actual county name. If the option 'None of These' is selected, conditionally display a single line text field to capture the name of the county.
### Added
- `/src/integrations/ninja-forms.php`: Added data integrity enforcement when the 'county' field is assigned a value of 'none_of_these'. Updated variable names in the callback logic to improve readability.

### Changed
- `/bootstrap.php`: Plugin version bump to `1.8.3`.

### Fixed
- Forced Ninja Forms to acknowledge and store the name of a county outside the Minneapolis-St. Paul metro area when a value of 'none_of_these' was selected in the 'County' field.
- `/src/integrations/ninja-forms.php`: Fixed version number in docblock of `function standardize_location_data()`.
- `/Changelog.md`: Update pull request number.

## Version 1.8.2 - 2026-05-21
### Added
- `/assets/styles/ninja-form-styles.css`: Added styles to target links in a Ninja Forms success message. These styles override the parent theme link styles.
- `/bootstrap.php`: Plugin version bump to `1.8.2`.

## [Version 1.8.1 - 2026-05-16](https://github.com/rgadon107/custom-functionality/pull/14)
### Added
- `/.editorconfig`: Configured editor settings targeting design pattern files and PHPStorm-specific settings.
  - Eliminate newlines at the end of files and markup indentation.
  - This will allow the WP parser to read the file and not insert `Classic` before patterns inserted into the editor.

### Changed
- `/includes/patterns/pattern-loader.php`: Added filter to `register_plugin_block_patterns()` to exclude pattern file docblock from being parsed by the WP parser.
- Minified delimiters and HTML in design pattern files.
  - `accordion-meeting-topics.php`;
  - `message-after-registration-stop.php`; and
  - `message-before-registration-start.php`.
- Modified IDE settings to target design pattern files.
- `/bootstrap.php`: Plugin version bump to `1.8.1`.

### Fixed
- Eliminated leading whitespace before delimiters and newlines at the end of each file.
  - `accordion-meeting-topics.php`;
  - `message-after-registration-stop.php`; and
  - `message-before-registration-start.php`.
- `/assets/styles/coblocks-accordion-styles.css`: Fix color contrast of the link in an accordion table row.

### Corrections
- `/assets/styles/coblocks-accordion-styles.css`: In version `1.8.0`, changed the file name from `/coblocks-accordion-fix.css` to `/coblocks-accordion-styles.css`.
- `/Changelog.md`: Fix reference in version 1.3.0 release notes to `/src/hooks.php`.

## [Version 1.8.0 - 2026-05-10](https://github.com/rgadon107/custom-functionality/pull/13)
### Added
- `/includes/patterns/`: Added directory to manage logic to register design patterns with WordPress.
- `/includes/patterns/pattern-loader.php`: Added a file to register block patterns and categories with WordPress.
- `/src/patterns/accordion-meeting-topics.php`: Added a design pattern to register the accordion meeting topics block.
  - Added a `templateLock` property to the block attributes to prevent site editors from accidentally deleting or moving any portion of the block.
  - Added placeholder text to the accordion label and the table fields.
- `/assets/styles/coblocks-accordion-fix.css`: Updates to stylesheet.
  - Prevent the browser from jumping when accordion is opened.
  - Change the background-color of the accordion from dark green to dark blue.
  - Change the link visibility inside an accordion item.
  - Add horizontal 'zebra-striping' colors to multi-row tables.
  - Adjust column widths to prevent character wrapping.
  - Add styles for mobile, tablet, and desktop view.
  - Add blue color variables.
- `/assets/scripts/coblocks-accordion-prevent-vertical-scroll.js`: Add and enqueue script to prevent the page from jumping when an accordion item is opened.
- `src/integrations/ninja-forms.php`: Added street suffix abbreviations to the `standardize_location_data()` function.

### Changed
- `/bootstrap.php`: Modified `autoload_files()` to serve as a module controller for the entire plugin.
  - Moved all module and file loading from `/src/controller.php` to `/bootstrap.php`.
  - Plugin version bump to `1.8.0`.
- `/src/controller.php`: Removed and relocated the `register_design_patterns()` function to `/includes/patterns/pattern-loader.php`.
- `/includes/patterns/pattern-loader.php`: Refactored `\\register_plugin_block_patterns()` to abstract away a new helper function `load_and_register_pattern()`.
  - `function load_and_register_pattern()`: Added the `$categories` variable to register with `register_block_pattern()`.
- `/src/controller.php`: Deleted the file from the project.
- `/src/asset/handler.php`: Refactor function`enqueue_plugin_scripts()` to add a custom configuration for new script files.
- `/src/README.md`: Update the `/src/README.md` file to document the addition of an `integrations` directory.

### Fixed
- `/includes/patterns/pattern-loader.php`: In `$patterns_to_register` array, updated the reference to `'message-after-registration-start.php'` pattern so it will now load.
- `/src/patterns/message-after-registration-stop.php`: Fixed category in file header to correctly register the pattern with WordPress.
- `/src/patterns/message-before-registration-start.php`: Fixed category in file header to correctly register the pattern with WordPress.

## [Version 1.7.3 - 2026-05-03](https://github.com/rgadon107/custom-functionality/pull/12)
### Added
- `/src/integrations/ninja-forms.php`: Added filter for 'phone' field key to remove the `+1 ` preceding the phone number.

### Changed
- `/src/integrations/ninja-forms.php`: Replaced complex `if elseif` control statement with `match` expression (valid in PHP 8).
- `/boostrap.php`: Plugin version bump to `1.7.3`.

## [Version 1.7.2 - 2026-05-02](https://github.com/rgadon107/custom-functionality/pull/11)
This version update filters Ninja Forms submission data for key fields that contain the term `name`, `email`, `zip`, `address`, `city`, and `county`.
It eliminates the need to filter form submission data in Zapier.
All Ninja Forms used on the `gardenclubmpls.org` website will now be filtered before they are submitted to the database, rendered to the front end, and sent to third party applications.

### Added
- `src/integrations/ninja-forms.php`:
  - Update the sorting machine in `cleanup_form_submission_data()` to use 'fuzzy' key matching.
    - This evaluates `zip`, `address`, `city`, and `county` key fields.
  - Add helper function `standardize_location_data()` to match regular expressions and expand street abbreviations.
  - Add and update function docblocks.

### Changed
- `/bootstrap.php`:
  - Modify path parameter in `plugins_url()` to an empty string to satisfy PHP 8.1+ type requirements.
  - Plugin version bump to `1.7.2`.

## [Version 1.7.1 - 2026-05-02](https://github.com/rgadon107/custom-functionality/pull/10)
### Fixed
- `/src/controller.php`: Fix string in filepath to resolve `500 Internal Server Error` on live staging server.

## [Version 1.7.0 - 2026-05-02](https://github.com/rgadon107/custom-functionality/pull/9)
### Added
- `/assets/styles/variables.css`: Added CSS file to plugin and assigned color values to variables.
- `/src/asset/handler.php`: Enqueue the `variables.css` stylesheet with `enqueue_plugin_styles()`.
- `/assets/styles/coblocks-accordion-fix.css`: Added color variables to `<svg>` fonts declared in file.
- `/src/integrations/ninja-forms.php`: Added a file to filter and cleanup all name and email fields in Ninja Forms before submitting data.
- `/src/controller.php`: Load the Ninja Forms integration file only when the Ninja Forms plugin is active.

### Fixed
- Clean up Ninja Forms name and email address fields before form submission.

## [Version 1.6 - 2026-04-27](https://github.com/rgadon107/custom-functionality/pull/8)
### Added
- `/assets/styles/coblocks-accordion-fix.css`: Added styles to fix the accordion caret in the Coblocks plugin.
  - This includes the svgs `caret-right` and `caret-down`.
- `/src/asset/handler.php`: Updated `enqueue_plugin_styles()` to enqueue the `coblocks-accordion-fix.css` stylesheet.

### Changed
- `/src/asset/handler.php`: Refactored `function __NAMESPACE__ . '\enqueue_plugin_styles'` to loop through stylesheets and enqueue them.
- `/bootstrap.php`: Updated header values:
  - plugin version bump to `1.6.0`;
  - requires WP increased to `6.9.4`, and
  - requires PHP to `8.3`.

### Fixed
- Used WP-CLI to search and remove all instances of the `?` icon in the `wp_posts` db table preceding the `.wp-block-coblocks-accordion-item summary::before` selector.

## [Version 1.5.1 - 2026-04-26](https://github.com/rgadon107/custom-functionality/pull/7)
### Fixed
- `/bootstrap.php`: Updated plugin version number to `1.5.1`.

## [Version 1.5 - 2026-04-25](https://github.com/rgadon107/custom-functionality/pull/6)
### Added
- `/assets/styles/ninja-form-styles.css`: Added styles for `Email Signup Form` rendered in popup opened from call-to-action button in footer.
- `/Changelog.md`: Add a file to track changes in the plugin over time.

### Changed
- `/src/asset/handler.php`: Changed `wp_register_script()` to `wp_enqueue_script()` inside custom function `__NAMESPACE__` . `\enqueue_plugin_styles`.
  - Registered stylesheet `ninja-form-styles.css` now loads on the front end.

## [Version 1.4 - 2026-04-22](https://github.com/rgadon107/custom-functionality/pull/5)
### Added
- `/src/shortcodes/current-year.php`: Register the shortcode `[current_year]` to display the current year following the copyright notice in the site footer.
- `/src/controller.php`: Register the shortcode `[current_year]` with WordPress.

## [Version 1.3 - 2026-04-16](https://github.com/rgadon107/custom-functionality/pull/4)
### Added
- `/src/hooks.php` - Filter `http_request_args` to handle latent responses from Constant Contact during household membership applications.

### Fixed
- Extend the maximum duration of an http request to Constant Contact to register email addresses for new household memberships.

## [Version 1.2 - 2026-03-31](https://github.com/rgadon107/custom-functionality/pull/3)
### Added
- `/src/shortcodes/expire-content.php`: Added the business logic to register two shortcodes with WordPress; `[expire]`, and `[expire_inner]`.
- `/src/controller.php`: Registered the shortcode `expire-content.php` with WordPress.
- `/assets/styles/event-notices.css`: Style the shortcode messages.
- `/src/asset/handler.php`: Enqueue the shortcode message styles.
- `/src/patterns/*`: Register the shortcode messages with WordPress as design patterns.
  - Useful for when the shortcodes are converted to blocks in the next development phase.
- `/bootstrap.php`: Autoload the shortcode with the plugin.
- `/src/shortcodes/README.md`: [Work in Progress] – Document the shortcodes.

## [Version 1.1 - 2026-02-13](https://github.com/rgadon107/custom-functionality/pull/2)
### Added
- Enqueue jquery script files:
  - `/assets/scripts/nf-checkbox-toggle.js`,
  - `/assets/scripts/nf-prevent-early-form-submit-while-using-return-key.js`.
- The `nf-checkbox-toggle.js` enables Ninja Forms to display a boolean response (Yes / No) when a checkbox is checked or unchecked.
  - This feature is needed for club dinner meeting registrations when offering a vegetarian or gluten-free meal option.
- The `nf-prevent-early-form-submit-while-using-return-key.js` script prevents the form from submitting early when a visitor uses the 'Return' key to navigate through the form.
- `/src/hook.php`:  Filter `post_password_expires` to change the password cookie set by WordPress on the member's only login page to a session cookie.

### Changed
- `/bootstrap.php`: Update file functions to conform to PHP v8.+ syntax.
- `/src/asset/handler.php`: Remove `enqueue_custom_styles()` as the plugin does not enqueue any styles.

### Fixed
- Mobile navigation menu: Sub-navigation list items (2nd and 3rd level) are now closed by default. This declutters the mobile navigation view.
- Moved the jquery script used to prevent an early return on the membership application form from the 'Scripts and Styles' plugin to a module in the `custom-functionality` plugin.
- Filtered WordPress' default session cookie on password-protected pages from 10 to 0 days. Members must now log back into the member-only content area on each new browser session.

## [Version 1.0 - 2026-02-03](https://github.com/rgadon107/custom-functionality/pull/1)

Initial commit of the plugin.

### Added
- Added `/src/hooks.php` file to plugin autoloader.

### Changed
- Bumped the minimum PHP version from '5.6.0' to '7.4'.

### Fixed
- `/bootstrap.php`:
	- Fixed WP_DEBUG declaration for activating plugin development mode.
	- Fixed functions `register_plugin()` and `delete_rewrite_rules()`
