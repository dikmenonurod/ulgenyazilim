<?php
/**
 * Plugin Name:       Ülgen Yönetim
 * Plugin URI:        https://github.com/dikmenonurod/ulgenyazilim
 * Description:       Ülgen Yazılım sitesinin yönetim paneli: talepler (CRM), çözümler ve demolar, SaaS paketleri, hizmet ve eğitim fiyatları, eğitim takvimi, tarihçe, referans logoları, demo içe aktarma, JSON yedekleme, özel CSS, WhatsApp/e-posta bildirimleri, KVKK onayı ve bakım modu.
 * Version:           1.1.0
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Author:            Ülgen Yazılım — Onur Dikmen
 * License:           GPL-2.0-or-later
 * Text Domain:       ulgen
 *
 * @package UlgenYonetim
 */

defined( 'ABSPATH' ) || exit;

// Aynı eklenti hem bağımsız hem de tema içinden yüklenebilir; yalnızca bir kez çalışır.
if ( defined( 'ULGEN_YN_VERSION' ) ) {
	return;
}

define( 'ULGEN_YN_VERSION', '1.1.0' );
define( 'ULGEN_YN_FILE', __FILE__ );
define( 'ULGEN_YN_DIR', plugin_dir_path( __FILE__ ) );

// Tema içine gömülü kopya mı, bağımsız eklenti mi? URL'yi buna göre bul.
$ulgen_yn_theme_dir = wp_normalize_path( (string) realpath( get_template_directory() ) );
$ulgen_yn_here      = wp_normalize_path( (string) realpath( __DIR__ ) );
if ( $ulgen_yn_theme_dir && 0 === strpos( $ulgen_yn_here, $ulgen_yn_theme_dir . '/' ) ) {
	define( 'ULGEN_YN_URL', get_template_directory_uri() . substr( $ulgen_yn_here, strlen( $ulgen_yn_theme_dir ) ) . '/' );
	define( 'ULGEN_YN_BUNDLED', true );
} else {
	define( 'ULGEN_YN_URL', plugin_dir_url( __FILE__ ) );
	define( 'ULGEN_YN_BUNDLED', false );
}
unset( $ulgen_yn_theme_dir, $ulgen_yn_here );

require ULGEN_YN_DIR . 'includes/settings.php';
require ULGEN_YN_DIR . 'includes/types.php';
require ULGEN_YN_DIR . 'includes/data.php';
require ULGEN_YN_DIR . 'includes/leads.php';
require ULGEN_YN_DIR . 'includes/demo.php';
require ULGEN_YN_DIR . 'includes/admin.php';
require ULGEN_YN_DIR . 'includes/frontend.php';

if ( ! ULGEN_YN_BUNDLED ) {
	register_activation_hook(
		__FILE__,
		function () {
			// İçerik türlerini kaydet, sonra boş bölümleri demo içerikle doldur.
			ulgen_register_types();
			ulgen_import_demo( array(), false );
			flush_rewrite_rules();
		}
	);
}
