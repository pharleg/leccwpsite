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

	// Klaviyo onsite script (renders embedded signup forms + onsite tracking).
	wp_enqueue_script(
		'klaviyo-onsite',
		'https://static.klaviyo.com/onsite/js/klaviyo.js?company_id=SsY6E6',
		array(),
		null,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'lecc_child_enqueue_assets' );

/**
 * Announcement bar above the header (matches the live site's free-shipping bar).
 */
function lecc_child_announcement_bar() {
	echo '<div class="lecc-announce"><span>Free shipping on orders over $50. Always.</span></div>';
}
add_action( 'kadence_before_wrapper', 'lecc_child_announcement_bar' );

/**
 * Fox 8 "New Day Cleveland" feature strip. Front page only, directly beneath
 * the announcement bar. Styles live in design-system.css (scoped to .lecc-fox8).
 */
function lecc_child_fox8_bar() {
	if ( ! is_front_page() ) {
		return;
	}
	?>
	<div class="lecc-fox8 strip">
		<div class="strip-inner">
			<div class="strip-left">
				<div class="eyebrow">
					<div class="eyebrow-line"></div>
					<span class="eyebrow-text">Featured on Fox 8 New Day Cleveland</span>
				</div>
				<h2 class="headline">Lake Erie Clothing<br><em>on New Day Cleveland.</em></h2>
				<p class="subtext">Niccole joined New Day Cleveland on Fox 8, where they spotlighted our Lake Erie clothing. We're grateful for the feature. Shop the looks online or find us at 2536 Stoney Ridge Road in Avon.</p>
				<div class="actions">
					<a class="btn-shop" href="/shop">Shop Now</a>
					<a class="btn-watch" href="https://fox8.com/on-air/new-day-cleveland/" target="_blank" rel="noopener">
						Watch the segment
						<svg viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2 10L10 2M10 2H5M10 2V7" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
					</a>
				</div>
			</div>
			<div class="strip-right">
				<div class="video-container">
					<iframe id="nxs-video-iframe-12" frameborder="0" allowfullscreen loading="lazy" src="https://redir1.fox8.com/nxs-video/vid-anvato-11813318/embed/?autoplay=0&amp;injected_via=embed&amp;post_id=3669843" rel="nofollow" title="Lake Erie Clothing on Fox 8 New Day Cleveland"></iframe>
				</div>
				<div class="fox8-badge">Fox 8 · New Day Cleveland</div>
			</div>
		</div>
	</div>
	<?php
}
add_action( 'kadence_before_wrapper', 'lecc_child_fox8_bar', 11 );

/**
 * Brand footer (navy, 4 columns) rendered into Kadence's footer hook.
 * Kadence's own default footer rows are hidden via design-system.css.
 */
function lecc_child_footer() {
	$shop = array(
		"Women's apparel" => '/product-category/womens-clothing/',
		'Unisex apparel'  => '/product-category/unisex-clothing/',
		'Fishing apparel' => '/product-category/fishing-apparel/',
		'Lake Erie gifts' => '/product-category/lake-living/',
	);
	$info = array(
		'About us'          => '/about/',
		'Shipping policy'   => '/shipping/',
		'Refund policy'     => '/refund/',
		'Privacy policy'    => '/privacy/',
		'Terms & Conditions'=> '/terms/',
	);
	?>
	<div class="lecc-footer">
		<div class="lecc-footer__inner">
			<div class="lecc-footer__col lecc-footer__brand">
				<div class="lecc-footer__logo">Lake Erie Clothing Co.</div>
				<p>Great Lakes lifestyle apparel designed and sold out of Avon, Ohio. Ships to all 50 states.</p>
			</div>
			<div class="lecc-footer__col">
				<h4>Shop</h4>
				<ul>
					<?php foreach ( $shop as $label => $href ) : ?>
						<li><a href="<?php echo esc_url( $href ); ?>"><?php echo esc_html( $label ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<div class="lecc-footer__col">
				<h4>Info</h4>
				<ul>
					<?php foreach ( $info as $label => $href ) : ?>
						<li><a href="<?php echo esc_url( $href ); ?>"><?php echo esc_html( $label ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<div class="lecc-footer__col">
				<h4>Contact</h4>
				<ul>
					<li><a href="mailto:customerservice@lakeerieclothing.com">customerservice@lakeerieclothing.com</a></li>
					<li>2536 Stoney Ridge Rd, Avon, OH 44011</li>
					<li><a href="tel:+12164350884">(216) 435-0884</a></li>
				</ul>
			</div>
		</div>
		<div class="lecc-footer__legal">© <?php echo esc_html( gmdate( 'Y' ) ); ?> Lake Erie Clothing Company. Anchored in Lake Erie.</div>
	</div>
	<?php
}
add_action( 'kadence_footer', 'lecc_child_footer', 5 );

/**
 * Output Organization JSON-LD in the head. Filterable so later phases extend it.
 */
function lecc_child_organization_schema() {
	$data = apply_filters(
		'lecc_organization_schema',
		array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Organization',
			'name'        => 'Lake Erie Clothing Company',
			'url'         => home_url( '/' ),
			'email'       => 'customerservice@lakeerieclothing.com',
			'telephone'   => '+1-216-435-0884',
			'foundingDate'=> '2023',
			'address'     => array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => '2536 Stoney Ridge Rd',
				'addressLocality' => 'Avon',
				'addressRegion'   => 'OH',
				'postalCode'      => '44011',
				'addressCountry'  => 'US',
			),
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
