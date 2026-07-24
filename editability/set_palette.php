<?php
/**
 * Set the Kadence Global Palette to the LECC brand colors.
 *
 * Kadence reads the palette from the WP OPTION `kadence_global_palette` (a JSON
 * string with keys palette / second-palette / third-palette and an `active` key),
 * NOT a theme mod. Slots 1/2/3/9 match what the child theme force-rendered before
 * (navy/teal/coral/cream) so the site looks the same — but now the block-editor
 * swatches + Customizer show BRAND colors instead of Kadence's default blue, and
 * they're editable without code.
 *
 * Run: wp eval-file set_palette.php
 */
$palette = array(
    array( 'color' => '#2b3d52', 'slug' => 'palette1', 'name' => 'Navy' ),
    array( 'color' => '#2e6b5e', 'slug' => 'palette2', 'name' => 'Teal' ),
    array( 'color' => '#c96b4a', 'slug' => 'palette3', 'name' => 'Coral' ),
    array( 'color' => '#1e2d3e', 'slug' => 'palette4', 'name' => 'Navy Dark' ),
    array( 'color' => '#4a4a4a', 'slug' => 'palette5', 'name' => 'Body Text' ),
    array( 'color' => '#6a6a6a', 'slug' => 'palette6', 'name' => 'Muted Text' ),
    array( 'color' => '#d9d2c6', 'slug' => 'palette7', 'name' => 'Border' ),
    array( 'color' => '#efe9df', 'slug' => 'palette8', 'name' => 'Light Cream' ),
    array( 'color' => '#f5f1ea', 'slug' => 'palette9', 'name' => 'Cream' ),
);

$data = wp_json_encode( array(
    'active'         => 'palette',
    'palette'        => $palette,
    'second-palette' => $palette,
    'third-palette'  => $palette,
) );

update_option( 'kadence_global_palette', $data );

// Clean up the incorrectly-placed theme mod from the first attempt.
remove_theme_mod( 'global_palette' );

WP_CLI::success( 'kadence_global_palette option set to LECC brand colors.' );
