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

	// Brand fonts (Cormorant Garamond + Jost) are loaded by Kadence global
	// typography now, so no separate font enqueue here.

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
 * Get a LECC editable setting (Customizer theme mod) with a default fallback.
 */
function lecc_opt( $key, $default = '' ) {
	return get_theme_mod( $key, $default );
}

/**
 * Register editable site-content controls in the Customizer, so the store owner
 * can change the announcement/footer/Fox 8 text (and toggle sections) from
 * Appearance -> Customize -> LECC Site Content, without editing code.
 */
function lecc_child_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'lecc_content', array(
		'title'    => __( 'LECC Site Content', 'kadence-child' ),
		'priority' => 30,
	) );

	$fields = array(
		'lecc_announce_enable' => array( 'label' => 'Show announcement bar', 'type' => 'checkbox', 'default' => true ),
		'lecc_announce_text'   => array( 'label' => 'Announcement bar text', 'type' => 'text', 'default' => 'Free shipping on orders over $50. Always.' ),
		'lecc_fox8_enable'     => array( 'label' => 'Show Fox 8 feature strip (home page)', 'type' => 'checkbox', 'default' => true ),
		'lecc_fox8_eyebrow'    => array( 'label' => 'Fox 8 eyebrow label', 'type' => 'text', 'default' => 'Featured on Fox 8 New Day Cleveland' ),
		'lecc_fox8_subtext'    => array( 'label' => 'Fox 8 description', 'type' => 'textarea', 'default' => "Niccole joined New Day Cleveland on Fox 8, where they spotlighted our Lake Erie clothing. We're grateful for the feature. Shop the looks online or find us at 2536 Stoney Ridge Road in Avon." ),
		'lecc_footer_tagline'  => array( 'label' => 'Footer tagline', 'type' => 'textarea', 'default' => 'Great Lakes lifestyle apparel designed and sold out of Avon, Ohio. Ships to all 50 states.' ),
		'lecc_footer_email'    => array( 'label' => 'Footer contact email', 'type' => 'text', 'default' => 'customerservice@lakeerieclothing.com' ),
		'lecc_footer_phone'    => array( 'label' => 'Footer contact phone', 'type' => 'text', 'default' => '(216) 435-0884' ),
		'lecc_footer_address'  => array( 'label' => 'Footer address', 'type' => 'text', 'default' => '2536 Stoney Ridge Rd, Avon, OH 44011' ),
	);

	foreach ( $fields as $id => $f ) {
		$sanitize = 'sanitize_text_field';
		if ( 'checkbox' === $f['type'] ) {
			$sanitize = 'wp_validate_boolean';
		} elseif ( 'textarea' === $f['type'] ) {
			$sanitize = 'sanitize_textarea_field';
		}
		$wp_customize->add_setting( $id, array(
			'default'           => $f['default'],
			'sanitize_callback' => $sanitize,
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( $id, array(
			'label'   => $f['label'],
			'section' => 'lecc_content',
			'type'    => $f['type'],
		) );
	}
}
add_action( 'customize_register', 'lecc_child_customize_register' );

/**
 * Announcement bar above the header (matches the live site's free-shipping bar).
 * Text + visibility are editable in the Customizer (LECC Site Content).
 */
function lecc_child_announcement_bar() {
	if ( ! lecc_opt( 'lecc_announce_enable', true ) ) {
		return;
	}
	$text = lecc_opt( 'lecc_announce_text', 'Free shipping on orders over $50. Always.' );
	if ( '' === trim( $text ) ) {
		return;
	}
	echo '<div class="lecc-announce"><span>' . esc_html( $text ) . '</span></div>';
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
	if ( ! lecc_opt( 'lecc_fox8_enable', true ) ) {
		return;
	}
	$eyebrow = lecc_opt( 'lecc_fox8_eyebrow', 'Featured on Fox 8 New Day Cleveland' );
	$subtext = lecc_opt( 'lecc_fox8_subtext', "Niccole joined New Day Cleveland on Fox 8, where they spotlighted our Lake Erie clothing. We're grateful for the feature. Shop the looks online or find us at 2536 Stoney Ridge Road in Avon." );
	?>
	<div class="lecc-fox8 strip">
		<div class="strip-inner">
			<div class="strip-left">
				<div class="eyebrow">
					<div class="eyebrow-line"></div>
					<span class="eyebrow-text"><?php echo esc_html( $eyebrow ); ?></span>
				</div>
				<h2 class="headline">Lake Erie Clothing<br><em>on New Day Cleveland.</em></h2>
				<p class="subtext"><?php echo esc_html( $subtext ); ?></p>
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
	$tagline = lecc_opt( 'lecc_footer_tagline', 'Great Lakes lifestyle apparel designed and sold out of Avon, Ohio. Ships to all 50 states.' );
	$email   = lecc_opt( 'lecc_footer_email', 'customerservice@lakeerieclothing.com' );
	$phone   = lecc_opt( 'lecc_footer_phone', '(216) 435-0884' );
	$address = lecc_opt( 'lecc_footer_address', '2536 Stoney Ridge Rd, Avon, OH 44011' );
	$tel     = preg_replace( '/[^0-9+]/', '', $phone );
	?>
	<div class="lecc-footer">
		<div class="lecc-footer__inner">
			<div class="lecc-footer__col lecc-footer__brand">
				<div class="lecc-footer__logo">Lake Erie Clothing Co.</div>
				<p><?php echo esc_html( $tagline ); ?></p>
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
					<li><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></li>
					<li><?php echo esc_html( $address ); ?></li>
					<li><a href="tel:<?php echo esc_attr( $tel ); ?>"><?php echo esc_html( $phone ); ?></a></li>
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

/**
 * Google Tag Manager container id. All analytics/marketing tags (GA4, etc.)
 * are managed inside this container, so the site loads only GTM — no separate
 * gtag — to avoid double-counting. Empty string disables the whole thing.
 */
if ( ! defined( 'LECC_GTM_ID' ) ) {
	define( 'LECC_GTM_ID', 'GTM-WVXBR5QV' );
}

/**
 * GTM head script — loaded as early as possible in <head>.
 */
function lecc_child_gtm_head() {
	if ( ! LECC_GTM_ID ) {
		return;
	}
	$id = LECC_GTM_ID;
	?>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','<?php echo esc_js( $id ); ?>');</script>
<!-- End Google Tag Manager -->
	<?php
}
add_action( 'wp_head', 'lecc_child_gtm_head', 1 );

/**
 * GTM <noscript> fallback — immediately after <body> opens.
 */
function lecc_child_gtm_body() {
	if ( ! LECC_GTM_ID ) {
		return;
	}
	$id = rawurlencode( LECC_GTM_ID );
	echo '<!-- Google Tag Manager (noscript) --><noscript><iframe src="https://www.googletagmanager.com/ns.html?id='
		. esc_attr( $id ) . '" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>'
		. '<!-- End Google Tag Manager (noscript) -->' . "\n";
}
add_action( 'wp_body_open', 'lecc_child_gtm_body', 1 );

/**
 * ---------------------------------------------------------------------------
 * SEO / AEO enhancements
 * ---------------------------------------------------------------------------
 */

/**
 * Canonical FAQ content. Single source for both the visible block and the
 * FAQPage schema, so the structured data always matches on-page text
 * (Google requires visible, matching Q&A).
 *
 * @return array<int,array{q:string,a:string}>
 */
function lecc_faq_items() {
	return array(
		array(
			'q' => 'Where is Lake Erie Clothing Company located?',
			'a' => 'We are based in Avon, Ohio, right on the shores of Lake Erie, and we ship across the United States.',
		),
		array(
			'q' => 'Are your products made to order?',
			'a' => 'Yes. Most of our apparel is printed on demand and made fresh when you order. That keeps waste low and lets us offer more designs, so please allow a little extra time for production.',
		),
		array(
			'q' => 'How long will my order take?',
			'a' => 'Production usually takes a few business days, then your order ships by standard carrier. See our Shipping Policy for current details.',
		),
		array(
			'q' => 'What sizes do you carry?',
			'a' => 'Most tees and hoodies come in unisex sizing with a full range of sizes. Each product page lists the sizes available for that item.',
		),
		array(
			'q' => 'What is the Back Bay Club?',
			'a' => 'It is our free email club for early access to new drops, restocks, and lake life news. You can join right here on the site.',
		),
		array(
			'q' => 'Can you do custom or group orders?',
			'a' => 'Yes. For team, event, or bulk orders, reach out through our Partner With Us page and we will help.',
		),
		array(
			'q' => 'What is your return policy?',
			'a' => 'Because items are made to order, please review our Returns and Refund Policy for how we handle defects, damaged items, and order errors.',
		),
	);
}

/**
 * Visible FAQ block, appended to the homepage output only.
 * Uses the_content filter so stored page content is never modified.
 */
function lecc_faq_append_to_home( $content ) {
	if ( ! is_front_page() || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	$items = lecc_faq_items();
	$html  = '<section class="lecc-faq" aria-labelledby="lecc-faq-title">';
	$html .= '<style>.lecc-faq{max-width:820px;margin:3rem auto;padding:0 1rem}.lecc-faq h2{font-family:var(--global-heading-font-family,inherit);text-align:center;margin-bottom:1.5rem}.lecc-faq details{border-bottom:1px solid var(--global-palette7,#e4e4e4);padding:1rem 0}.lecc-faq summary{cursor:pointer;font-weight:600;list-style:none;font-size:1.05rem}.lecc-faq summary::-webkit-details-marker{display:none}.lecc-faq summary::after{content:"+";float:right;color:var(--global-palette2,#2a7f8a)}.lecc-faq details[open] summary::after{content:"\2013"}.lecc-faq p{margin:.75rem 0 0;line-height:1.6;color:var(--global-palette5,#333)}</style>';
	$html .= '<h2 id="lecc-faq-title">Frequently Asked Questions</h2>';
	foreach ( $items as $item ) {
		$html .= '<details><summary>' . esc_html( $item['q'] ) . '</summary><p>' . esc_html( $item['a'] ) . '</p></details>';
	}
	$html .= '</section>';
	return $content . $html;
}
add_filter( 'the_content', 'lecc_faq_append_to_home', 20 );

/**
 * FAQPage JSON-LD on the homepage, matching the visible block above.
 */
function lecc_faq_schema() {
	if ( ! is_front_page() ) {
		return;
	}
	$entities = array();
	foreach ( lecc_faq_items() as $item ) {
		$entities[] = array(
			'@type'          => 'Question',
			'name'           => $item['q'],
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $item['a'],
			),
		);
	}
	$schema = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => $entities,
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $schema ) . '</script>' . "\n";
}
add_action( 'wp_head', 'lecc_faq_schema', 20 );

/**
 * Clean up Rank Math's Product schema:
 *  - name: strip the " | Lake Erie Clothing Co." SEO-title suffix so the
 *    structured product name is the clean product name.
 *  - brand: guarantee an explicit Brand entity (WooCommerce has no native
 *    brand set on this store).
 */
function lecc_fix_product_jsonld( $data, $jsonld ) {
	if ( ! is_array( $data ) ) {
		return $data;
	}
	foreach ( $data as $key => $schema ) {
		if ( empty( $schema['@type'] ) || 'Product' !== $schema['@type'] ) {
			continue;
		}
		if ( ! empty( $schema['name'] ) ) {
			$data[ $key ]['name'] = preg_replace( '/\s*\|\s*Lake Erie Clothing Co\.\s*$/', '', $schema['name'] );
		}
		if ( empty( $schema['brand'] ) ) {
			$data[ $key ]['brand'] = array( '@type' => 'Brand', 'name' => 'Lake Erie Clothing Co.' );
		} elseif ( is_array( $schema['brand'] ) && empty( $schema['brand']['name'] ) ) {
			$data[ $key ]['brand']['name'] = 'Lake Erie Clothing Co.';
		}
	}
	return $data;
}
add_filter( 'rank_math/json_ld', 'lecc_fix_product_jsonld', 99, 2 );
