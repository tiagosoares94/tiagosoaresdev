<?php
/**
 * Theme setup.
 *
 * Languages: English lives at "/" (templates/index.html) and Portuguese at "/pt/"
 * (templates/page-pt.html, a page with the slug "pt"). Each language has its own URL,
 * so Cloudflare can cache full HTML; browser-language detection runs client-side.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Current language of the page being rendered: 'pt' or 'en'.
 */
function tiagosoares_lang() {
	return is_page( 'pt' ) ? 'pt' : 'en';
}

/**
 * Runs before anything paints: applies the saved theme (dark by default) and,
 * on the English home, sends first-time visitors whose browser prefers Portuguese to /pt/.
 */
add_action(
	'wp_head',
	function () {
		$home = wp_make_link_relative( home_url( '/' ) );
		$pt   = wp_make_link_relative( home_url( '/pt/' ) );
		?>
<script>
(function(){var d=document.documentElement,s=null;try{s=window.localStorage}catch(e){}
d.dataset.theme=(s&&s.getItem('theme'))||'dark';
if(location.pathname===<?php echo wp_json_encode( $home ); ?>&&!(s&&s.getItem('lang'))){var l=(navigator.languages&&navigator.languages[0])||navigator.language||'';if(/^pt\b/i.test(l)){location.replace(<?php echo wp_json_encode( $pt ); ?>+location.hash);}}})();
</script>
		<?php
	},
	0
);

/**
 * <html lang>, hreflang alternates, title and description per language.
 */
add_filter(
	'language_attributes',
	function () {
		return 'pt' === tiagosoares_lang() ? 'lang="pt-BR"' : 'lang="en-US"';
	}
);

add_filter(
	'pre_get_document_title',
	function () {
		return 'pt' === tiagosoares_lang()
			? 'Tiago Soares · Desenvolvedor WordPress Sênior'
			: 'Tiago Soares · Senior WordPress Developer';
	}
);

add_action(
	'wp_head',
	function () {
		$description = 'pt' === tiagosoares_lang()
			? 'Desenvolvedor WordPress sênior: block themes, Gutenberg, ACF, performance e acessibilidade, do Figma ao servidor.'
			: 'Senior WordPress developer: block themes, Gutenberg, ACF, performance and accessibility, from Figma to server.';

		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );

		// Link previews (LinkedIn, WhatsApp, Slack, X): Open Graph + Twitter card, one image per language.
		$is_pt = 'pt' === tiagosoares_lang();
		$og    = array(
			'og:type'             => 'website',
			'og:site_name'        => 'Tiago Soares',
			'og:title'            => wp_get_document_title(),
			'og:description'      => $description,
			'og:url'              => $is_pt ? home_url( '/pt/' ) : home_url( '/' ),
			'og:locale'           => $is_pt ? 'pt_BR' : 'en_US',
			'og:locale:alternate' => $is_pt ? 'en_US' : 'pt_BR',
			'og:image'            => get_theme_file_uri( $is_pt ? 'assets/og/og-pt.png' : 'assets/og/og-en.png' ),
			'og:image:width'      => '1200',
			'og:image:height'     => '630',
			'og:image:alt'        => $is_pt ? 'Tiago Soares, Desenvolvedor WordPress Sênior' : 'Tiago Soares, Senior WordPress Developer',
		);
		foreach ( $og as $property => $content ) {
			printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $property ), esc_attr( $content ) );
		}
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
		printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( get_theme_file_uri( 'assets/icons/favicon.svg' ) ) );
		printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( get_theme_file_uri( 'assets/icons/apple-touch-icon.png' ) ) );
		echo '<meta name="theme-color" content="#0b0d12">' . "\n";
		printf( '<link rel="alternate" hreflang="en" href="%s">' . "\n", esc_url( home_url( '/' ) ) );
		printf( '<link rel="alternate" hreflang="pt-BR" href="%s">' . "\n", esc_url( home_url( '/pt/' ) ) );
		printf( '<link rel="alternate" hreflang="x-default" href="%s">' . "\n", esc_url( home_url( '/' ) ) );
	},
	1
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$version = wp_get_theme()->get( 'Version' );

		// The stylesheet is small (~3.5 KB compressed) and this is a one-page site, so it is inlined
		// in <head>: no render-blocking request. The HTML itself is cached at the Cloudflare edge.
		wp_register_style( 'tiagosoares', false, array(), $version );
		wp_enqueue_style( 'tiagosoares' );
		wp_add_inline_style( 'tiagosoares', (string) file_get_contents( get_theme_file_path( 'style.css' ) ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local theme file, inlined for performance.
		wp_enqueue_script(
			'tiagosoares',
			get_theme_file_uri( 'assets/js/site.js' ),
			array(),
			$version,
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}
);

// Cloudflare Web Analytics: cookieless (no consent banner needed), small beacon. Module scripts
// are deferred by default. Only on the production host, so local Docker visits are not counted,
// and not for logged-in users. The token is public by design (it ships in the page HTML).
add_action(
	'wp_footer',
	function () {
		if ( 'tiagosoares.dev' !== wp_parse_url( home_url(), PHP_URL_HOST ) || is_user_logged_in() ) {
			return;
		}
		wp_print_script_tag(
			array(
				'type'           => 'module',
				'src'            => 'https://static.cloudflareinsights.com/beacon.min.js',
				'data-cf-beacon' => wp_json_encode( array( 'token' => 'c507e748ae4f4b6f8e7607a75f7f26a4' ) ),
			)
		);
	}
);

add_action(
	'after_setup_theme',
	function () {
		add_editor_style( 'style.css' );
	}
);

// Lean output: no emoji script, no generator tag, no XML-RPC.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'xmlrpc_enabled', '__return_false' );
