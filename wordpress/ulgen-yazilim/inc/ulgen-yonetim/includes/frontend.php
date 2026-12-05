<?php
/**
 * Ön yüz eklemeleri: vurgu rengi, özel CSS, analitik kodları, WhatsApp düğmesi, bakım modu.
 *
 * @package UlgenYonetim
 */

defined( 'ABSPATH' ) || exit;

/** Vurgu rengi ve özel CSS (tema stillerinden sonra). */
add_action(
	'wp_head',
	function () {
		$css    = '';
		$accent = sanitize_hex_color( ulgen_opt( 'accent' ) );
		if ( $accent && '#0a8a5f' !== strtolower( $accent ) ) {
			$css .= ':root{--em:' . $accent . ';--em2:color-mix(in srgb,' . $accent . ' 88%,#000);--em-h:color-mix(in srgb,' . $accent . ' 82%,#000);--mint:color-mix(in srgb,' . $accent . ' 12%,#fff)}';
		}
		if ( '1' === ulgen_opt( 'wa_float' ) ) {
			$css .= '.ulgen-wa{position:fixed;right:18px;bottom:18px;z-index:55;display:inline-flex;align-items:center;gap:8px;min-height:52px;padding:0 18px 0 14px;border-radius:999px;background:#25d366;color:#fff;font:600 15px Inter,system-ui,sans-serif;text-decoration:none;box-shadow:0 12px 28px -10px rgba(0,0,0,.35)}.ulgen-wa:hover{background:#1ebe5b}.ulgen-wa svg{width:26px;height:26px;fill:#fff}@media(max-width:600px){.ulgen-wa span{display:none}.ulgen-wa{padding:0 13px}}';
		}
		$custom = (string) ulgen_opt( 'custom_css' );
		if ( $css || $custom ) {
			echo "<style id=\"ulgen-custom-css\">\n" . $css . "\n" . wp_strip_all_tags( $custom ) . "\n</style>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		$head = (string) ulgen_opt( 'head_code' );
		if ( $head ) {
			echo $head . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- yalnızca unfiltered_html yetkili yöneticiler kaydedebilir.
		}
	},
	100
);

/** WhatsApp düğmesi ve alt kodlar. */
add_action(
	'wp_footer',
	function () {
		if ( '1' === ulgen_opt( 'wa_float' ) ) {
			$wa = preg_replace( '/\D/', '', (string) ulgen_opt( 'whatsapp' ) );
			if ( $wa ) {
				echo '<a class="ulgen-wa" href="' . esc_url( 'https://wa.me/' . $wa ) . '" target="_blank" rel="noopener" aria-label="WhatsApp"><svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16 3a13 13 0 0 0-11.2 19.6L3 29l6.6-1.7A13 13 0 1 0 16 3Zm0 23.6c-2 0-4-.6-5.7-1.6l-.4-.2-3.9 1 1-3.8-.3-.4A10.6 10.6 0 1 1 16 26.6Zm5.8-7.9c-.3-.2-1.9-.9-2.2-1-.3-.1-.5-.2-.7.2l-1 1.2c-.2.2-.4.2-.7.1a8.7 8.7 0 0 1-4.3-3.8c-.3-.6.3-.5 1-1.7.1-.2 0-.4 0-.5l-1-2.4c-.3-.6-.5-.5-.7-.5h-.6c-.2 0-.6.1-.9.4-.3.3-1.2 1.2-1.2 2.9s1.2 3.3 1.4 3.6c.2.2 2.4 3.7 5.8 5.1 2.2.9 3 1 4.1.8.7-.1 1.9-.8 2.2-1.5.3-.8.3-1.4.2-1.5-.1-.2-.3-.3-.6-.4Z"/></svg><span>' . esc_html( ulgen_opt( 'wa_float_text' ) ) . '</span></a>';
			}
		}
		$foot = (string) ulgen_opt( 'footer_code' );
		if ( $foot ) {
			echo $foot . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- yalnızca unfiltered_html yetkili yöneticiler kaydedebilir.
		}
	},
	100
);

/** Bakım modu: giriş yapmış editörler siteyi görür, diğerleri bakım sayfasını. */
add_action(
	'template_redirect',
	function () {
		if ( '1' !== ulgen_opt( 'maintenance' ) || current_user_can( 'edit_posts' ) ) {
			return;
		}
		$wa = preg_replace( '/\D/', '', (string) ulgen_opt( 'whatsapp' ) );
		status_header( 503 );
		header( 'Retry-After: 3600' );
		nocache_headers();
		?>
		<!DOCTYPE html><html <?php language_attributes(); ?>><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex"><title><?php echo esc_html( get_bloginfo( 'name' ) ); ?></title>
		<style>body{margin:0;min-height:100vh;display:grid;place-items:center;background:#f6f8f7;color:#1d2925;font:17px/1.6 Inter,system-ui,sans-serif;padding:24px}main{max-width:560px;text-align:center;background:#fff;border:1px solid #e3e9e6;border-radius:20px;padding:40px 28px;box-shadow:0 10px 30px -14px rgba(20,45,36,.2)}h1{font-size:30px;margin:0 0 12px}a{display:inline-block;margin:6px;padding:12px 18px;border-radius:12px;background:#0a8a5f;color:#fff;text-decoration:none;font-weight:600}a.l{background:#fff;color:#0a8a5f;border:1px solid #cfe3d9}</style></head>
		<body><main><h1><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h1><p><?php echo esc_html( ulgen_opt( 'maintenance_msg' ) ); ?></p>
		<?php if ( $wa ) : ?><a href="<?php echo esc_url( 'https://wa.me/' . $wa ); ?>">WhatsApp</a><?php endif; ?>
		<a class="l" href="tel:+<?php echo esc_attr( $wa ); ?>"><?php echo esc_html( ulgen_opt( 'phone' ) ); ?></a>
		<a class="l" href="mailto:<?php echo esc_attr( ulgen_opt( 'email' ) ); ?>"><?php echo esc_html( ulgen_opt( 'email' ) ); ?></a></main></body></html>
		<?php
		exit;
	},
	1
);

/** Bakım modu açıkken yönetici çubuğunda uyarı. */
add_action(
	'admin_bar_menu',
	function ( $bar ) {
		if ( '1' === ulgen_opt( 'maintenance' ) && current_user_can( 'edit_posts' ) ) {
			$bar->add_node(
				array(
					'id'    => 'ulgen-maint',
					'title' => '⚠ ' . __( 'Bakım modu açık', 'ulgen' ),
					'href'  => admin_url( 'admin.php?page=ulgen-ayarlar&tab=bakim' ),
				)
			);
		}
	},
	100
);
