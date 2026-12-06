<?php
/**
 * Front end of the Kalcy Calculator block: the shared renderer inside the
 * block wrapper (alignment, margin, extra classes).
 *
 * @package WPGenius\Kalcy
 *
 * @var array<string, mixed> $attributes Block attributes: type, fields.
 */

defined( 'ABSPATH' ) || exit;

$kalcy_type = isset( $attributes['type'] ) ? sanitize_key( (string) $attributes['type'] ) : '';
$kalcy_html = '' === $kalcy_type ? '' : WPGenius\Kalcy\Calculator\Renderer::render(
	$kalcy_type,
	array( 'fields' => isset( $attributes['fields'] ) && is_array( $attributes['fields'] ) ? $attributes['fields'] : array() )
);

if ( '' !== $kalcy_html ) {
	echo wp_kses(
		'<div ' . get_block_wrapper_attributes() . '>' . $kalcy_html . '</div>',
		WPGenius\Kalcy\Calculator\Renderer::allowed_html()
	);
}
