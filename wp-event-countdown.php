<?php
/**
 * Plugin Name: Event Countdown
 * Description: Display days remaining until a local calendar date.
 * Version: 1.0.0
 * Requires PHP: 7.4
 */
defined( 'ABSPATH' ) || exit;

function pf_event_days( $raw, $today ) {
    $event = DateTimeImmutable::createFromFormat( '!Y-m-d', $raw, $today->getTimezone() );
    if ( ! $event || $event->format( 'Y-m-d' ) !== $raw ) {
        return 'Invalid event date.';
    }
    $days = (int) $today->setTime( 0, 0 )->diff( $event )->format( '%r%a' );
    if ( $days < 0 ) { return 'Event finished.'; }
    if ( 0 === $days ) { return 'Today'; }
    return sprintf( '%d %s to go', $days, 1 === $days ? 'day' : 'days' );
}
add_shortcode( 'event_days', function ( $attrs ) {
    $options = shortcode_atts( array( 'date' => '' ), $attrs );
    return esc_html( pf_event_days( $options['date'], current_datetime() ) );
} );
