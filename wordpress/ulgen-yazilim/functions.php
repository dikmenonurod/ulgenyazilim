<?php
/**
 * Ülgen Yazılım teması — başlangıç dosyası.
 *
 * İçerik yönetimi "Ülgen Yönetim" eklentisindedir. Eklenti ayrıca kurulu değilse
 * temanın içindeki kopyası otomatik yüklenir; böylece tema tek başına da çalışır.
 *
 * @package Ulgen
 */

defined( 'ABSPATH' ) || exit;

define( 'ULGEN_VERSION', '1.1.0' );
define( 'ULGEN_DIR', get_template_directory() );
define( 'ULGEN_URI', get_template_directory_uri() );

if ( ! defined( 'ULGEN_YN_VERSION' ) ) {
	require ULGEN_DIR . '/inc/ulgen-yonetim/ulgen-yonetim.php';
}

require ULGEN_DIR . '/inc/helpers.php';
require ULGEN_DIR . '/inc/setup.php';
require ULGEN_DIR . '/inc/customizer.php';

/** Tema etkinleşince boş bölümleri demo içerikle doldur. */
add_action(
	'after_switch_theme',
	function () {
		if ( function_exists( 'ulgen_import_demo' ) ) {
			ulgen_import_demo( array(), false );
		}
		flush_rewrite_rules();
	}
);

/** Tema etkinleşince yönlendirme notu. */
add_action(
	'admin_notices',
	function () {
		global $pagenow;
		if ( 'themes.php' === $pagenow && isset( $_GET['activated'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			echo '<div class="notice notice-success is-dismissible"><p>' . wp_kses_post( sprintf( /* translators: %s: bağlantı */ __( 'Ülgen Yazılım teması hazır ve demo içerik yüklendi. Tüm içeriği <a href="%s">Ülgen Panel</a> menüsünden yönetebilirsiniz.', 'ulgen' ), esc_url( admin_url( 'admin.php?page=ulgen-panel' ) ) ) ) . '</p></div>';
		}
	}
);
