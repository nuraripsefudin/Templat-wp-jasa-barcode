<?php
/**
 * Jasa Barcode Pertamina – theme functions.
 *
 * @package Jasa_Barcode_Pertamina
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'JBP_VERSION', '1.0.0' );

/**
 * Default WhatsApp / order URL, used across the template.
 *
 * @return string
 */
function jbp_wa_url() {
	return apply_filters( 'jbp_wa_url', 'https://jasabarcodepertamina.orderyuk.info' );
}

/**
 * Base URL of the theme image directory.
 *
 * @return string
 */
function jbp_asset_base() {
	return get_template_directory_uri() . '/assets/images';
}

/**
 * Theme setup.
 */
function jbp_setup() {
	load_theme_textdomain( 'jasa-barcode-pertamina', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 168,
		'width'       => 168,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );

	register_nav_menus( array(
		'primary'     => __( 'Menu Utama (Header)', 'jasa-barcode-pertamina' ),
		'footer_menu' => __( 'Menu Footer', 'jasa-barcode-pertamina' ),
		'footer_info' => __( 'Menu Informasi Footer', 'jasa-barcode-pertamina' ),
	) );
}
add_action( 'after_setup_theme', 'jbp_setup' );

/**
 * Enqueue styles and scripts.
 */
function jbp_assets() {
	// Google Fonts: Fredoka (headings/body), Inter, JetBrains Mono.
	wp_enqueue_style(
		'jbp-fonts',
		'https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap',
		array(),
		null
	);

	// Compiled stylesheet cloned from the reference landing page.
	wp_enqueue_style( 'jbp-main', get_template_directory_uri() . '/assets/css/main.css', array( 'jbp-fonts' ), JBP_VERSION );

	// Base theme stylesheet (theme header + WP-specific tweaks).
	wp_enqueue_style( 'jbp-style', get_stylesheet_uri(), array( 'jbp-main' ), JBP_VERSION );

	wp_enqueue_script( 'jbp-main', get_template_directory_uri() . '/assets/js/main.js', array(), JBP_VERSION, true );

	wp_localize_script( 'jbp-main', 'jbpData', array(
		'assets' => jbp_asset_base(),
		'wa'     => jbp_wa_url(),
	) );
}
add_action( 'wp_enqueue_scripts', 'jbp_assets' );

/**
 * Walker that renders menu items as bare anchor tags with a configurable class.
 */
class JBP_Nav_Walker extends Walker_Nav_Menu {
	/**
	 * CSS class applied to each link.
	 *
	 * @var string
	 */
	public $link_class = '';

	/**
	 * Optional element used to wrap each item (e.g. "li").
	 *
	 * @var string
	 */
	public $wrap = '';

	public function start_lvl( &$output, $depth = 0, $args = array() ) {}
	public function end_lvl( &$output, $depth = 0, $args = array() ) {}

	public function start_el( &$output, $item, $depth = 0, $args = array(), $id = 0 ) {
		$class  = $this->link_class ? ' class="' . esc_attr( $this->link_class ) . '"' : '';
		$target = ! empty( $item->target ) ? ' target="' . esc_attr( $item->target ) . '"' : '';
		$rel    = ! empty( $item->xfn ) ? ' rel="' . esc_attr( $item->xfn ) . '"' : '';
		$link   = '<a' . $class . ' href="' . esc_url( $item->url ) . '"' . $target . $rel . '>' . esc_html( $item->title ) . '</a>';
		$output .= $this->wrap ? '<' . $this->wrap . '>' . $link . '</' . $this->wrap . '>' : $link;
	}

	public function end_el( &$output, $item, $depth = 0, $args = array() ) {}
}

/**
 * Render the header navigation (falls back to the default links).
 */
function jbp_render_header_nav() {
	$link_class = 'rounded-full px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-black';

	if ( has_nav_menu( 'primary' ) ) {
		$walker              = new JBP_Nav_Walker();
		$walker->link_class  = $link_class;
		wp_nav_menu( array(
			'theme_location' => 'primary',
			'container'      => false,
			'depth'          => 1,
			'items_wrap'     => '<div class="hidden items-center gap-1 lg:flex">%3$s</div>',
			'walker'         => $walker,
			'fallback_cb'    => false,
		) );
		return;
	}

	$links = array(
		'Layanan'    => '/layanan',
		'Daftar Jasa'=> '#harga',
		'FAQ'        => '#faq',
		'Blog'       => '/blog',
	);
	echo '<div class="hidden items-center gap-1 lg:flex">';
	foreach ( $links as $label => $href ) {
		printf( '<a class="%s" href="%s">%s</a>', esc_attr( $link_class ), esc_url( $href ), esc_html( $label ) );
	}
	echo '</div>';
}

/**
 * Render a footer navigation list.
 *
 * @param string $which Which list to render: 'menu' or 'info'.
 */
function jbp_render_footer_nav( $which = 'menu' ) {
	$link_class = 'inline-flex py-1.5 transition-colors hover:text-white';

	$defaults = array(
		'menu' => array(
			'Layanan'         => '/layanan',
			'Cara kerja'      => '#cara-kerja',
			'Pertanyaan umum' => '/faq',
			'Artikel'         => '/blog',
		),
		'info' => array(
			'Tentang Kami'          => '/tentang-kami',
			'Kontak'                => '/kontak',
			'Syarat & Ketentuan'    => '/syarat-ketentuan',
			'Kebijakan Privasi'     => '/kebijakan-privasi',
			'WhatsApp Admin'        => jbp_wa_url(),
		),
	);
	$location = ( 'info' === $which ) ? 'footer_info' : 'footer_menu';

	echo '<ul class="space-y-1 text-sm text-gray-300">';

	if ( has_nav_menu( $location ) ) {
		$walker             = new JBP_Nav_Walker();
		$walker->link_class = $link_class;
		$walker->wrap       = 'li';
		echo wp_nav_menu( array(
			'theme_location' => $location,
			'container'      => false,
			'depth'          => 1,
			'items_wrap'     => '%3$s',
			'walker'         => $walker,
			'fallback_cb'    => false,
			'echo'           => false,
		) );
	} else {
		foreach ( $defaults[ $which ] as $label => $href ) {
			$external = ( 0 === strpos( $href, 'http' ) );
			printf(
				'<li><a class="%s" href="%s"%s>%s</a></li>',
				esc_attr( $link_class ),
				esc_url( $href ),
				$external ? ' target="_blank" rel="noreferrer"' : '',
				esc_html( $label )
			);
		}
	}

	echo '</ul>';
}

/**
 * On activation create the default pages the menu links point to.
 */
function jbp_activate() {
	$pages = array(
		'Layanan'            => 'layanan',
		'FAQ'                => 'faq',
		'Blog'               => 'blog',
		'Tentang Kami'       => 'tentang-kami',
		'Kontak'             => 'kontak',
		'Syarat & Ketentuan' => 'syarat-ketentuan',
		'Kebijakan Privasi'  => 'kebijakan-privasi',
	);

	foreach ( $pages as $title => $slug ) {
		if ( get_page_by_path( $slug ) ) {
			continue;
		}
		wp_insert_post( array(
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_content' => '',
		) );
	}
}
add_action( 'after_switch_theme', 'jbp_activate' );

/**
 * Meta description + Open Graph tags, with sane defaults.
 */
function jbp_meta_tags() {
	$desc = 'Jasa barcode Pertamina & QR Code Subsidi Tepat untuk mobil pribadi, niaga, dan armada. Biro pendaftaran barcode bensin, konsultasi admin via WhatsApp.';

	if ( is_singular() ) {
		$post = get_queried_object();
		if ( $post && ! empty( $post->post_excerpt ) ) {
			$desc = wp_strip_all_tags( $post->post_excerpt );
		} elseif ( $post && ! empty( $post->post_content ) ) {
			$desc = wp_trim_words( wp_strip_all_tags( $post->post_content ), 30 );
		}
	}

	printf( '<meta name="description" content="%s" />' . "\n", esc_attr( $desc ) );
	printf( '<meta property="og:title" content="%s" />' . "\n", esc_attr( wp_get_document_title() ) );
	printf( '<meta property="og:description" content="%s" />' . "\n", esc_attr( $desc ) );
	printf( '<meta property="og:url" content="%s" />' . "\n", esc_url( home_url( '/' ) ) );
	printf( '<meta property="og:site_name" content="%s" />' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	printf( '<meta property="og:locale" content="%s" />' . "\n", esc_attr( get_locale() ) );
	printf( '<meta property="og:type" content="website" />' . "\n" );
	printf( '<meta property="og:image" content="%s/cover.webp" />' . "\n", esc_url( jbp_asset_base() ) );
	printf( '<meta name="twitter:card" content="summary_large_image" />' . "\n" );

	// Favicon (theme bundled).
	printf( '<link rel="icon" href="%s/icon.png" sizes="192x192" type="image/png" />' . "\n", esc_url( jbp_asset_base() ) );
}
add_action( 'wp_head', 'jbp_meta_tags', 1 );
