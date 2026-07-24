<?php
/**
 * Set Kadence global fonts to the LECC brand typefaces natively, so they load +
 * apply through Kadence (Customizer-editable) instead of the child-theme CSS hack.
 *   heading_font -> Cormorant Garamond (Google), inherited by h1-h6
 *   base_font    -> Jost (Google), body/nav/UI
 * These are theme_mods (Kadence option() falls back to get_theme_mod).
 *
 * Run: wp eval-file set_fonts.php
 */
set_theme_mod( 'heading_font', array(
    'family'  => 'Cormorant Garamond',
    'google'  => true,
    'weight'  => '400',
    'variant' => 'regular',
    'style'   => 'normal',
    'fallback'=> 'serif',
) );

set_theme_mod( 'base_font', array(
    'family'  => 'Jost',
    'google'  => true,
    'weight'  => '400',
    'variant' => 'regular',
    'style'   => 'normal',
    'fallback'=> 'sans-serif',
) );

WP_CLI::success( 'Kadence heading_font=Cormorant Garamond, base_font=Jost.' );
