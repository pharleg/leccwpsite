<?php
/**
 * LECC Kadence Child — theme functions.
 *
 * @package kadence-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

/**
 * Enqueue parent + child styles, design system, and brand fonts.
 */
function lecc_child_enqueue_assets() {
	$theme = wp_get_theme();

	wp_enqueue_style(
		'kadence-parent',
		get_template_directory_uri() . '/style.css',
		array(),
		$theme->parent() ? $theme->parent()->get( 'Version' ) : null
	);

	wp_enqueue_style(
		'lecc-child',
		get_stylesheet_uri(),
		array( 'kadence-parent' ),
		$theme->get( 'Version' )
	);

	wp_enqueue_style(
		'lecc-design-system',
		get_stylesheet_directory_uri() . '/assets/design-system.css',
		array( 'lecc-child' ),
		$theme->get( 'Version' )
	);

	wp_enqueue_style(
		'lecc-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Jost:wght@300;400;500;600&display=swap',
		array( 'lecc-design-system' ),
		null
	);
}
add_action( 'wp_enqueue_scripts', 'lecc_child_enqueue_assets' );

/**
 * Output Organization JSON-LD in the head. Filterable so later phases extend it.
 */
function lecc_child_organization_schema() {
	$data = apply_filters(
		'lecc_organization_schema',
		array(
			'@context' => 'https://schema.org',
			'@type'    => 'Organization',
			'name'     => 'Lake Erie Clothing Company',
			'url'      => home_url( '/' ),
		)
	);

	if ( empty( $data ) ) {
		return;
	}

	echo '<script type="application/ld+json">'
		. wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG )
		. '</script>' . "\n";
}
add_action( 'wp_head', 'lecc_child_organization_schema' );
