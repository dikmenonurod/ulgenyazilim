<?php
/**
 * Ülgen Panel → Ayarlar: iletişim, bildirimler, görünüm (renk, özel CSS), formlar/KVKK, kodlar, bakım modu.
 *
 * @package UlgenYonetim
 */

defined( 'ABSPATH' ) || exit;

/** Ayar varsayılanları. */
function ulgen_opt_defaults() {
	return array(
		// İletişim.
		'phone'              => '+90 553 731 44 04',
		'whatsapp'           => '905537314404',
		'email'              => 'onur@ulgenyasilim.com.tr',
		'address'            => 'Selimiye Erkoçak Sok. No 39 Daire 1',
		'city'               => 'Ordu',
		// Bildirimler.
		'notify_email'       => 'dikmenonur@gmail.com',
		'wa_notify_phone'    => '905537314404',
		'wa_notify_key'      => '',
		'notify_webhook'     => '',
		'auto_reply'         => '1',
		'auto_reply_subject' => 'Talebiniz bize ulaştı — Ülgen Yazılım',
		'auto_reply_body'    => "Merhaba {ad},\n\n\"{konu}\" konulu talebiniz bize ulaştı. En kısa sürede sizinle iletişime geçeceğiz.\n\nAcil durumlar için WhatsApp: {telefon}\n\nSaygılarımızla,\nOnur Dikmen\nÜlgen Yazılım",
		// Görünüm.
		'accent'             => '#0a8a5f',
		'wa_float'           => '1',
		'wa_float_text'      => 'WhatsApp ile yazın',
		'custom_css'         => '',
		// Formlar ve KVKK.
		'kvkk_required'      => '1',
		'kvkk_text'          => 'Kişisel verilerimin talebimin yanıtlanması amacıyla işlenmesine ilişkin aydınlatma metnini okudum, onaylıyorum.',
		'kvkk_page'          => 0,
		// Kodlar.
		'head_code'          => '',
		'footer_code'        => '',
		// Bakım modu.
		'maintenance'        => '',
		'maintenance_msg'    => 'Sitemizde kısa bir bakım çalışması yapıyoruz. Bize WhatsApp veya telefonla ulaşabilirsiniz.',
	);
}

/**
 * Ayar değeri.
 *
 * @param string $key Anahtar.
 * @return mixed
 */
function ulgen_opt( $key ) {
	$o = get_option( 'ulgen_settings', array() );
	$d = ulgen_opt_defaults();
	if ( is_array( $o ) && array_key_exists( $key, $o ) ) {
		return $o[ $key ];
	}
	return isset( $d[ $key ] ) ? $d[ $key ] : '';
}

/** Bildirim e-postası. */
function ulgen_notify_email() {
	$e = sanitize_email( ulgen_opt( 'notify_email' ) );
	return $e ? $e : get_option( 'admin_email' );
}

/** Tema, iletişim ve bildirim bilgilerini eklentiden okur. */
foreach ( array( 'phone', 'whatsapp', 'email', 'address', 'city', 'notify_email', 'wa_notify_phone', 'wa_notify_key', 'notify_webhook' ) as $ulgen_k ) {
	add_filter(
		'theme_mod_ulgen_' . $ulgen_k,
		function () use ( $ulgen_k ) {
			return (string) ulgen_opt( $ulgen_k );
		}
	);
}
unset( $ulgen_k );

/** Tema 1.0'da Özelleştir'e girilmiş iletişim bilgilerini bir kez ayarlara taşır. */
add_action(
	'admin_init',
	function () {
		if ( false !== get_option( 'ulgen_settings', false ) ) {
			return;
		}
		$mods = get_theme_mods();
		$o    = array();
		foreach ( array( 'phone', 'whatsapp', 'email', 'address', 'city', 'notify_email', 'wa_notify_phone', 'wa_notify_key', 'notify_webhook' ) as $k ) {
			if ( ! empty( $mods[ 'ulgen_' . $k ] ) ) {
				$o[ $k ] = $mods[ 'ulgen_' . $k ];
			}
		}
		add_option( 'ulgen_settings', $o );
	}
);

/** Ayar sekmeleri ve alanları. */
function ulgen_settings_tabs() {
	return array(
		'iletisim'   => array(
			__( 'İletişim', 'ulgen' ),
			array(
				'phone'    => array( __( 'Telefon (sitede görünen)', 'ulgen' ), 'text' ),
				'whatsapp' => array( __( 'WhatsApp numarası', 'ulgen' ), 'text', __( 'Ülke koduyla, boşluksuz: 905537314404. "WhatsApp\'tan yaz" düğmeleri bu numaraya açılır.', 'ulgen' ) ),
				'email'    => array( __( 'E-posta (sitede görünen)', 'ulgen' ), 'text' ),
				'address'  => array( __( 'Adres', 'ulgen' ), 'text' ),
				'city'     => array( __( 'Şehir', 'ulgen' ), 'text' ),
			),
		),
		'bildirim'   => array(
			__( 'Bildirimler', 'ulgen' ),
			array(
				'notify_email'       => array( __( 'Talep bildirimi e-postası', 'ulgen' ), 'text', __( 'Her yeni talep bu adrese gönderilir.', 'ulgen' ) ),
				'wa_notify_phone'    => array( __( 'WhatsApp bildirim numarası', 'ulgen' ), 'text' ),
				'wa_notify_key'      => array( __( 'CallMeBot API anahtarı', 'ulgen' ), 'text', __( 'Doldurulursa her yeni talep WhatsApp\'a da bildirilir. Nasıl alınır: Genel Bakış sayfası.', 'ulgen' ) ),
				'notify_webhook'     => array( __( 'Webhook adresi (isteğe bağlı)', 'ulgen' ), 'url', __( 'Make, Zapier, n8n gibi otomasyonlara talebi JSON olarak gönderir.', 'ulgen' ) ),
				'auto_reply'         => array( __( 'Talep sahibine otomatik yanıt gönder', 'ulgen' ), 'checkbox' ),
				'auto_reply_subject' => array( __( 'Otomatik yanıt konusu', 'ulgen' ), 'text' ),
				'auto_reply_body'    => array( __( 'Otomatik yanıt metni', 'ulgen' ), 'textarea', __( 'Kullanılabilir alanlar: {ad} {firma} {konu} {telefon}', 'ulgen' ) ),
			),
		),
		'gorunum'    => array(
			__( 'Görünüm ve özel CSS', 'ulgen' ),
			array(
				'accent'        => array( __( 'Vurgu rengi', 'ulgen' ), 'color', __( 'Butonlar, etiketler ve vurgular bu renge döner.', 'ulgen' ) ),
				'wa_float'      => array( __( 'Sağ altta WhatsApp düğmesi göster', 'ulgen' ), 'checkbox' ),
				'wa_float_text' => array( __( 'WhatsApp düğmesi yazısı', 'ulgen' ), 'text' ),
				'custom_css'    => array( __( 'Özel CSS', 'ulgen' ), 'css', __( 'Tüm sayfalarda temanın stillerinden sonra yüklenir.', 'ulgen' ) ),
			),
		),
		'formlar'    => array(
			__( 'Formlar ve KVKK', 'ulgen' ),
			array(
				'kvkk_required' => array( __( 'Formlarda KVKK onay kutusu zorunlu', 'ulgen' ), 'checkbox' ),
				'kvkk_text'     => array( __( 'Onay metni', 'ulgen' ), 'textarea' ),
				'kvkk_page'     => array( __( 'Aydınlatma metni sayfası', 'ulgen' ), 'page' ),
			),
		),
		'kodlar'     => array(
			__( 'Kodlar (Analytics, Pixel)', 'ulgen' ),
			array(
				'head_code'   => array( __( '<head> içine eklenecek kod', 'ulgen' ), 'code', __( 'Google Analytics, Search Console doğrulaması, Meta Pixel vb.', 'ulgen' ) ),
				'footer_code' => array( __( '</body> öncesine eklenecek kod', 'ulgen' ), 'code' ),
			),
		),
		'bakim'      => array(
			__( 'Bakım modu', 'ulgen' ),
			array(
				'maintenance'     => array( __( 'Bakım modunu aç', 'ulgen' ), 'checkbox', __( 'Açıkken ziyaretçiler bakım sayfasını görür; giriş yapmış yöneticiler siteyi normal görür.', 'ulgen' ) ),
				'maintenance_msg' => array( __( 'Bakım mesajı', 'ulgen' ), 'textarea' ),
			),
		),
	);
}

add_action(
	'admin_init',
	function () {
		register_setting( 'ulgen_settings', 'ulgen_settings', array( 'sanitize_callback' => 'ulgen_sanitize_settings' ) );
	}
);

/**
 * Ayarları temizler. Yalnızca gönderilen sekmenin alanları güncellenir.
 *
 * @param array $in Gelen değerler.
 */
function ulgen_sanitize_settings( $in ) {
	$cur = get_option( 'ulgen_settings', array() );
	$cur = is_array( $cur ) ? $cur : array();
	$in  = is_array( $in ) ? $in : array();
	$tab = isset( $in['_tab'] ) ? sanitize_key( $in['_tab'] ) : '';
	$all = ulgen_settings_tabs();
	if ( ! isset( $all[ $tab ] ) ) {
		return $cur;
	}
	foreach ( $all[ $tab ][1] as $k => $f ) {
		$v = isset( $in[ $k ] ) ? $in[ $k ] : '';
		switch ( $f[1] ) {
			case 'checkbox':
				$v = $v ? '1' : '';
				break;
			case 'textarea':
				$v = sanitize_textarea_field( $v );
				break;
			case 'url':
				$v = esc_url_raw( $v );
				break;
			case 'color':
				$v = sanitize_hex_color( $v ) ? sanitize_hex_color( $v ) : '#0a8a5f';
				break;
			case 'page':
				$v = absint( $v );
				break;
			case 'css':
				$v = wp_strip_all_tags( $v );
				break;
			case 'code':
				$v = current_user_can( 'unfiltered_html' ) ? $v : ( isset( $cur[ $k ] ) ? $cur[ $k ] : '' );
				break;
			default:
				$v = sanitize_text_field( $v );
		}
		$cur[ $k ] = $v;
	}
	return $cur;
}

/** Ayarlar sayfası. */
function ulgen_settings_page() {
	$tabs = ulgen_settings_tabs();
	$tab  = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'iletisim'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( ! isset( $tabs[ $tab ] ) ) {
		$tab = 'iletisim';
	}
	?>
	<div class="wrap ulgen-wrap">
		<h1><?php esc_html_e( 'Ülgen Panel — Ayarlar', 'ulgen' ); ?></h1>
		<nav class="nav-tab-wrapper">
			<?php foreach ( $tabs as $k => $t ) : ?>
				<a class="nav-tab <?php echo $k === $tab ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=ulgen-ayarlar&tab=' . $k ) ); ?>"><?php echo esc_html( $t[0] ); ?></a>
			<?php endforeach; ?>
		</nav>
		<form method="post" action="options.php" class="ulgen-card">
			<?php settings_fields( 'ulgen_settings' ); ?>
			<input type="hidden" name="ulgen_settings[_tab]" value="<?php echo esc_attr( $tab ); ?>">
			<table class="form-table" role="presentation"><tbody>
			<?php
			foreach ( $tabs[ $tab ][1] as $k => $f ) {
				$id   = 'ulgen_s_' . $k;
				$name = 'ulgen_settings[' . $k . ']';
				$val  = ulgen_opt( $k );
				echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $f[0] ) . '</label></th><td>';
				switch ( $f[1] ) {
					case 'checkbox':
						printf( '<label><input type="checkbox" id="%s" name="%s" value="1" %s> %s</label>', esc_attr( $id ), esc_attr( $name ), checked( $val, '1', false ), esc_html__( 'Açık', 'ulgen' ) );
						break;
					case 'textarea':
						printf( '<textarea class="large-text" rows="6" id="%s" name="%s">%s</textarea>', esc_attr( $id ), esc_attr( $name ), esc_textarea( $val ) );
						break;
					case 'css':
					case 'code':
						printf( '<textarea class="large-text code ulgen-code" data-mode="%s" rows="14" id="%s" name="%s" %s>%s</textarea>', 'css' === $f[1] ? 'text/css' : 'text/html', esc_attr( $id ), esc_attr( $name ), ( 'code' === $f[1] && ! current_user_can( 'unfiltered_html' ) ) ? 'readonly' : '', esc_textarea( $val ) );
						break;
					case 'color':
						printf( '<input type="text" class="ulgen-color" id="%s" name="%s" value="%s" data-default-color="#0a8a5f">', esc_attr( $id ), esc_attr( $name ), esc_attr( $val ) );
						break;
					case 'page':
						wp_dropdown_pages(
							array(
								'name'              => esc_attr( $name ),
								'id'                => esc_attr( $id ),
								'selected'          => (int) $val,
								'show_option_none'  => esc_html__( '— Seçilmedi —', 'ulgen' ),
								'option_none_value' => 0,
							)
						);
						echo ' <a href="' . esc_url( admin_url( 'post-new.php?post_type=page' ) ) . '">' . esc_html__( 'Yeni sayfa oluştur', 'ulgen' ) . '</a>';
						break;
					default:
						printf( '<input class="regular-text" type="%s" id="%s" name="%s" value="%s">', 'url' === $f[1] ? 'url' : 'text', esc_attr( $id ), esc_attr( $name ), esc_attr( $val ) );
				}
				if ( ! empty( $f[2] ) ) {
					echo '<p class="description">' . esc_html( $f[2] ) . '</p>';
				}
				echo '</td></tr>';
			}
			?>
			</tbody></table>
			<?php if ( 'bildirim' === $tab ) : ?>
				<p><a class="button" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=ulgen_test_notify' ), 'ulgen_test_notify' ) ); ?>"><?php esc_html_e( 'Test bildirimi gönder', 'ulgen' ); ?></a></p>
			<?php endif; ?>
			<?php submit_button( __( 'Ayarları kaydet', 'ulgen' ) ); ?>
		</form>
	</div>
	<?php
}

/** Test bildirimi. */
add_action(
	'admin_post_ulgen_test_notify',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'ulgen_test_notify' ) ) {
			wp_die( esc_html__( 'Yetkiniz yok.', 'ulgen' ) );
		}
		$ok = wp_mail( ulgen_notify_email(), '[' . get_bloginfo( 'name' ) . '] Test bildirimi', "Ülgen Panel bildirimleri çalışıyor.\n" . home_url() );
		ulgen_whatsapp_notify( 'Test bildirimi', array( 'topic' => home_url() ) );
		wp_safe_redirect( admin_url( 'admin.php?page=ulgen-ayarlar&tab=bildirim&test=' . ( $ok ? 'ok' : 'fail' ) ) );
		exit;
	}
);
add_action(
	'admin_notices',
	function () {
		if ( isset( $_GET['page'], $_GET['test'] ) && 'ulgen-ayarlar' === $_GET['page'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$ok = 'ok' === $_GET['test']; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			printf(
				'<div class="notice notice-%s is-dismissible"><p>%s</p></div>',
				$ok ? 'success' : 'error',
				$ok ? esc_html__( 'Test e-postası gönderildi. Gelen kutunuzu (ve spam klasörünü) kontrol edin.', 'ulgen' ) : esc_html__( 'E-posta gönderilemedi. Sunucu e-posta ayarı için WP Mail SMTP eklentisini kurun.', 'ulgen' )
			);
		}
	}
);
