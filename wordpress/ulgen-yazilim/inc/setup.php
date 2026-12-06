<?php
/**
 * Tema kurulumu, menüler ve dosya yüklemeleri.
 *
 * @package Ulgen
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'ulgen', ULGEN_DIR . '/languages' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 120, 'flex-height' => true, 'flex-width' => true ) );
		add_theme_support( 'align-wide' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'customize-selective-refresh-widgets' );
		register_nav_menus(
			array(
				'primary' => __( 'Üst menü', 'ulgen' ),
				'footer'  => __( 'Alt bilgi menüsü', 'ulgen' ),
			)
		);
	}
);

/**
 * Menü öğeleri; menü atanmadıysa sitenin bölüm bağlantıları kullanılır.
 *
 * @param string $location Menü konumu.
 * @return array<int, array{title:string,url:string}>
 */
function ulgen_menu_items( $location = 'primary' ) {
	$locations = get_nav_menu_locations();
	if ( ! empty( $locations[ $location ] ) ) {
		$items = wp_get_nav_menu_items( $locations[ $location ] );
		if ( $items ) {
			$out = array();
			foreach ( $items as $it ) {
				if ( (int) $it->menu_item_parent ) {
					continue;
				}
				$out[] = array( 'title' => $it->title, 'url' => $it->url );
			}
			return $out;
		}
	}
	$def = array(
		'#hakkimizda'  => __( 'Hakkımızda', 'ulgen' ),
		'#tarihce'     => __( 'Tarihçe', 'ulgen' ),
		'#cozumler'    => __( 'Çözümler', 'ulgen' ),
		'#fiyatlar'    => __( 'Fiyatlar', 'ulgen' ),
		'#hizmetler'   => __( 'Hizmetler', 'ulgen' ),
		'#egitim'      => __( 'Takvim', 'ulgen' ),
		'#referanslar' => __( 'Referanslar', 'ulgen' ),
		'#iletisim'    => __( 'İletişim', 'ulgen' ),
	);
	$out = array();
	foreach ( $def as $h => $t ) {
		$out[] = array( 'title' => $t, 'url' => ulgen_anchor( $h ) );
	}
	return $out;
}

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'ulgen-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap', array(), null );
		wp_enqueue_style( 'ulgen-site', ULGEN_URI . '/assets/css/site.css', array(), ULGEN_VERSION );
		wp_enqueue_style( 'ulgen-style', get_stylesheet_uri(), array( 'ulgen-site' ), ULGEN_VERSION );

		wp_enqueue_script( 'ulgen-site', ULGEN_URI . '/assets/js/site.js', array(), ULGEN_VERSION, true );
		$boot = array(
			'ajax'  => admin_url( 'admin-ajax.php' ),
			'nonce' => wp_create_nonce( 'ulgen_lead' ),
		);
		$data = ( is_front_page() && function_exists( 'ulgen_site_data' ) ) ? ulgen_site_data() : new stdClass();
		wp_add_inline_script(
			'ulgen-site',
			'window.ULGEN_AJAX=' . wp_json_encode( $boot ) . ';window.ULGEN_DATA=' . wp_json_encode( $data ) . ';',
			'before'
		);
	}
);

add_action(
	'wp_head',
	function () {
		echo '<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
		// Site simgesi: Ayarlar → Genel → Site simgesi yüklenmediyse temanın koç amblemi kullanılır.
		if ( ! has_site_icon() ) {
			$i = ULGEN_URI . '/assets/icons/';
			echo '<link rel="icon" href="' . esc_url( $i . 'favicon.ico' ) . '" sizes="any">' . "\n";
			echo '<link rel="icon" href="' . esc_url( $i . 'favicon.svg' ) . '" type="image/svg+xml">' . "\n";
			echo '<link rel="apple-touch-icon" href="' . esc_url( $i . 'apple-touch-icon.png' ) . '">' . "\n";
		}
		echo '<meta name="theme-color" content="#0a8a5f">' . "\n";
		// SEO eklentisi (Yoast, Rank Math, AIOSEO) yoksa ana sayfaya açıklama ekle.
		if ( is_front_page() && ! defined( 'WPSEO_VERSION' ) && ! class_exists( 'RankMath' ) && ! defined( 'AIOSEO_VERSION' ) ) {
			$desc = get_bloginfo( 'description' );
			if ( ! $desc ) {
				$desc = ulgen_mod( 'hero_lead' );
			}
			echo '<meta name="description" content="' . esc_attr( wp_strip_all_tags( $desc ) ) . '">' . "\n";
		}
	},
	1
);

/** Sayfa düzenleyiciler (Elementor vb.) için içerik genişliği. */
if ( ! isset( $content_width ) ) {
	$content_width = 1240; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
}
