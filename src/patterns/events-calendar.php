<?php
/**
 * Title: Events Calendar
 * Slug: events-calendar
 * Categories: events
 * Description: Displays a chronological Query Loop of Events with collapsible details and registration actions.
 *
 * Block Pattern: Events Calendar Section.
 *
 * Renders the "Events Calendar" heading and a Query Loop (`core/query`)
 * for the `events` custom post-type, embedding the `.custom-tight-card`
 * markup, custom Block Bindings, and collapsible 'Read More' accordion.
 *
 * @package    gardenClubOfMpls\CustomFunctionalityPlugin
 * @subpackage Source\Patterns
 * @since      2.4.0 Intial release.
 */

?>
<!-- wp:group {"anchor":"events-calendar","metadata":{"name":"Events Calendar Section"},"layout":{"type":"constrained"}} -->
<div id="events-calendar" class="wp-block-group"><!-- wp:heading {"style":{"typography":{"textAlign":"center","fontSize":"2.5rem"}}} --><h2
class="wp-block-heading has-text-align-center" style="font-size:2.5rem">Events Calendar</h2><!-- /wp:heading -->
<!-- wp:query {"queryId":13,"query":{"perPage":20,"pages":0,"offset":0,"postType":"events","order":"asc","orderBy":"menu_order","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template -->
<!-- wp:group {"className":"custom-tight-card","layout":{"type":"flow"}} -->
<div class="wp-block-group custom-tight-card">
<!-- wp:group {"className":"event-card-header","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group event-card-header">
<!-- wp:heading {"level":3,"textColor":"brand-text-main","className":"event-date","metadata":{"bindings":{"content":{"source":"gcm/formatted-event-date","args":{"key":"_event_start_date"}}}}} -->
<h3 class="wp-block-heading event-date has-brand-text-main-color has-text-color">Event Date</h3><!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"small","className":"event-category-badge","metadata":{"bindings":{"content":{"source":"gcm/event-category-badge"}}}} -->
<p class="event-category-badge has-small-font-size"></p><!-- /wp:paragraph --></div><!-- /wp:group -->
<!-- wp:post-title {"isLink":true,"level":2,"textColor":"brand-text-main","className":"event-title"} /-->
<!-- wp:group {"className":"presenter-group","layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group presenter-group">
<!-- wp:paragraph {"textColor":"brand-text-main","metadata":{"bindings":{"content":{"source":"gcm/event-card-field","args":{"field":"presenter_byline"}}}}} -->
<p class="has-brand-text-main-color has-text-color"><em>Presented by Speaker</em></p><!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"presenter-title-and-organization","metadata":{"bindings":{"content":{"source":"gcm/event-card-field","args":{"field":"presenter_org"}}}}} -->
<p class="presenter-title-and-organization">Title and Organization</p><!-- /wp:paragraph --></div><!-- /wp:group -->
<!-- wp:group {"className":"event-accordion-content event-accordion-hidden","layout":{"type":"flow"}} -->
<div class="wp-block-group event-accordion-content event-accordion-hidden">
<!-- wp:group {"className":"event-description-group","layout":{"type":"constrained"}} -->
<div class="wp-block-group event-description-group">
<!-- wp:post-excerpt {"textColor":"brand-text-main","className":"event-description"} /--></div><!-- /wp:group -->
<!-- wp:group {"className":"event-location-group","layout":{"type":"constrained"}} -->
<div class="wp-block-group event-location-group">
<!-- wp:paragraph {"backgroundColor":"brand-green-light","textColor":"brand-green-dark","className":"event-location","metadata":{"bindings":{"content":{"source":"gcm/event-card-field","args":{"field":"location_card"}}}}} -->
<p
class="event-location has-brand-green-dark-color has-brand-green-light-background-color has-text-color has-background">
Event Location</p><!-- /wp:paragraph --></div><!-- /wp:group -->
<!-- wp:group {"className":"event-schedule-group","layout":{"type":"constrained"}} -->
<div class="wp-block-group event-schedule-group">
<!-- wp:paragraph {"textColor":"brand-text-main","className":"event-schedule","metadata":{"bindings":{"content":{"source":"gcm/event-meta","args":{"key":"_event_schedule"}}}}} -->
<p class="event-schedule has-brand-text-main-color has-text-color">Event Schedule</p><!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:paragraph {"textColor":"brand-text-main","className":"dinner-preregistration-notice","metadata":{"bindings":{"content":{"source":"gcm/event-meta","args":{"key":"_event_preregistration_notice"}}}}} -->
<p class="dinner-preregistration-notice has-brand-text-main-color has-text-color">Dinner preregistration notice</p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"className":"register-button","style":{"spacing":{"margin":{"bottom":"1.5rem"}}},"layout":{"type":"flex"}} -->
<div class="wp-block-buttons register-button" style="margin-bottom:1.5rem">
<!-- wp:button {"backgroundColor":"brand-green-dark","textColor":"brand-white-lime","fontSize":"small","className":"has-button event-registration-popup-trigger"} -->
<div class="wp-block-button has-button event-registration-popup-trigger"><a
class="wp-block-button__link has-brand-white-lime-color has-brand-green-dark-background-color has-text-color has-background has-small-font-size wp-element-button"
href="#">Register for Dinner</a></div><!-- /wp:button --></div><!-- /wp:buttons --></div><!-- /wp:group -->
<!-- wp:html -->
<button type="button" class="event-read-more-btn" aria-expanded="false"><span class="toggle-label">Read More</span>
<svg class="chevron-down" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
<polyline points="6 9 12 15 18 9"></polyline>
</svg>
<svg class="chevron-up hidden-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
     stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
<polyline points="18 15 12 9 6 15"></polyline>
</svg>
</button><!-- /wp:html --></div><!-- /wp:group --><!-- /wp:post-template --><!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /--><!-- wp:query-pagination-numbers /--><!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --><!-- wp:query-no-results --><!-- wp:paragraph --><p>There are currently no upcoming events
scheduled.</p><!-- /wp:paragraph --><!-- /wp:query-no-results --></div><!-- /wp:query --></div><!-- /wp:group -->