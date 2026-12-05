<?php
/**
 * "Ülgen Yazılım" yönetim menüsü ve kontrol paneli.
 *
 * @package Ulgen
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'admin_menu',
	function () {
		$new = ulgen_new_lead_count();
		add_menu_page(
			__( 'Ülgen Yazılım', 'ulgen' ),
			__( 'Ülgen Yazılım', 'ulgen' ) . ( $new ? ' <span class="awaiting-mod">' . (int) $new . '</span>' : '' ),
			'edit_posts',
			'ulgen-yazilim',
			'ulgen_dashboard_page',
			'dashicons-building',
			3
		);
		add_submenu_page( 'ulgen-yazilim', __( 'Kontrol paneli', 'ulgen' ), __( 'Kontrol paneli', 'ulgen' ), 'edit_posts', 'ulgen-yazilim', 'ulgen_dashboard_page', 0 );
	}
);

/** "Yeni" durumdaki talep sayısı. */
function ulgen_new_lead_count() {
	$q = new WP_Query(
		array(
			'post_type'      => 'ulgen_talep',
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_query'     => array( array( 'key' => '_lead_status', 'value' => 'yeni' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
		)
	);
	return (int) $q->found_posts;
}

/** Örnek içeriği yeniden yükleme isteği. */
add_action(
	'admin_post_ulgen_seed',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'ulgen_seed' ) ) {
			wp_die( esc_html__( 'Yetkiniz yok.', 'ulgen' ) );
		}
		$n = ulgen_seed( true );
		wp_safe_redirect( admin_url( 'admin.php?page=ulgen-yazilim&seeded=' . (int) $n ) );
		exit;
	}
);

/** Kontrol paneli. */
function ulgen_dashboard_page() {
	$types  = ulgen_lead_types();
	$counts = array();
	foreach ( array_keys( $types ) as $t ) {
		$q            = new WP_Query( array( 'post_type' => 'ulgen_talep', 'post_status' => 'any', 'posts_per_page' => 1, 'fields' => 'ids', 'meta_key' => '_lead_type', 'meta_value' => $t ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		$counts[ $t ] = (int) $q->found_posts;
	}
	$links = array(
		'ulgen_cozum'    => __( 'Çözümler ve demo adresleri', 'ulgen' ),
		'ulgen_segment'  => __( 'SaaS segmentleri (taşeron, müteahhit…)', 'ulgen' ),
		'ulgen_paket'    => __( 'SaaS paketleri ve fiyatları', 'ulgen' ),
		'ulgen_hizmet'   => __( 'Eğitim ve hizmet fiyatları', 'ulgen' ),
		'ulgen_egitim'   => __( 'Eğitim takvimi', 'ulgen' ),
		'ulgen_tarihce'  => __( 'Tarihçe', 'ulgen' ),
		'ulgen_referans' => __( 'Referanslar ve logolar', 'ulgen' ),
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Ülgen Yazılım', 'ulgen' ); ?></h1>
		<?php if ( isset( $_GET['seeded'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success"><p>
				<?php
				/* translators: %d: kayıt sayısı */
				printf( esc_html__( '%d örnek kayıt eklendi.', 'ulgen' ), (int) $_GET['seeded'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				?>
			</p></div>
		<?php endif; ?>

		<h2><?php esc_html_e( 'Talepler', 'ulgen' ); ?></h2>
		<p>
			<?php foreach ( $types as $k => $label ) : ?>
				<a class="button" href="<?php echo esc_url( admin_url( 'edit.php?post_type=ulgen_talep&lead_type=' . $k ) ); ?>"><?php echo esc_html( $label . ': ' . $counts[ $k ] ); ?></a>
			<?php endforeach; ?>
			<a class="button button-primary" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=ulgen_export' ), 'ulgen_export' ) ); ?>"><?php esc_html_e( 'Tüm talepleri CSV indir', 'ulgen' ); ?></a>
		</p>
		<p class="description">
			<?php
			/* translators: %s: e-posta adresi */
			printf( esc_html__( 'Yeni talepler %s adresine e-postayla bildirilir. E-postaların kesin ulaşması için WP Mail SMTP gibi bir SMTP eklentisi kurmanızı öneririz.', 'ulgen' ), '<code>' . esc_html( ulgen_notify_email() ) . '</code>' );
			?>
		</p>

		<h2><?php esc_html_e( 'WhatsApp bildirimi', 'ulgen' ); ?></h2>
		<?php if ( ulgen_mod( 'wa_notify_key' ) ) : ?>
			<p><span class="dashicons dashicons-yes" style="color:#0a8a5f"></span> <?php echo esc_html( sprintf( /* translators: %s: numara */ __( 'Açık: yeni talepler +%s numarasına WhatsApp ile bildiriliyor.', 'ulgen' ), preg_replace( '/\D/', '', ulgen_mod( 'wa_notify_phone' ) ) ) ); ?></p>
		<?php else : ?>
			<div class="notice notice-warning inline"><p><strong><?php esc_html_e( 'WhatsApp bildirimi henüz kapalı. 2 dakikada açın:', 'ulgen' ); ?></strong></p>
			<ol>
				<li><?php echo wp_kses_post( __( '<a href="https://www.callmebot.com/blog/free-api-whatsapp-messages/" target="_blank" rel="noopener">callmebot.com</a> sayfasındaki WhatsApp numarasını telefon rehberinize kaydedin.', 'ulgen' ) ); ?></li>
				<li><?php esc_html_e( 'Bu numaraya WhatsApp\'tan şu mesajı gönderin: I allow callmebot to send me messages', 'ulgen' ); ?></li>
				<li><?php esc_html_e( 'Gelen yanıttaki API anahtarını (apikey) Görünüm → Özelleştir → Ülgen Yazılım → Talep bildirimleri bölümüne yapıştırın.', 'ulgen' ); ?></li>
			</ol>
			<p class="description"><?php esc_html_e( 'CallMeBot ücretsizdir ve yalnızca kendi numaranıza bildirim gönderir; yoğunluk döneminde yeni kayıt almayabilir. Alternatif: webhook alanını Make/Zapier/n8n üzerinden WhatsApp Business Cloud API, Twilio veya TextMeBot akışına bağlayın.', 'ulgen' ); ?></p></div>
		<?php endif; ?>

		<h2><?php esc_html_e( 'Site içeriği', 'ulgen' ); ?></h2>
		<table class="widefat striped" style="max-width:760px"><tbody>
			<?php foreach ( $links as $pt => $label ) : ?>
				<tr>
					<td><strong><?php echo esc_html( $label ); ?></strong></td>
					<td><?php echo (int) wp_count_posts( $pt )->publish; ?></td>
					<td><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=' . $pt ) ); ?>"><?php esc_html_e( 'Yönet', 'ulgen' ); ?></a> · <a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=' . $pt ) ); ?>"><?php esc_html_e( 'Yeni ekle', 'ulgen' ); ?></a></td>
				</tr>
			<?php endforeach; ?>
			<tr>
				<td><strong><?php esc_html_e( 'Metinler, iletişim bilgileri, kurucu fotoğrafı', 'ulgen' ); ?></strong></td>
				<td>—</td>
				<td><a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[panel]=ulgen' ) ); ?>"><?php esc_html_e( 'Görünüm → Özelleştir', 'ulgen' ); ?></a></td>
			</tr>
			<tr>
				<td><strong><?php esc_html_e( 'Üst menü', 'ulgen' ); ?></strong></td>
				<td>—</td>
				<td><a href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>"><?php esc_html_e( 'Görünüm → Menüler', 'ulgen' ); ?></a> <span class="description"><?php esc_html_e( '(menü atanmazsa bölüm bağlantıları otomatik gelir)', 'ulgen' ); ?></span></td>
			</tr>
		</tbody></table>

		<h2><?php esc_html_e( 'Örnek içerik', 'ulgen' ); ?></h2>
		<p><?php esc_html_e( 'Bir bölümü tamamen boşalttıysanız, yalnızca boş bölümlere örnek içeriği yeniden yükler. Mevcut kayıtlarınıza dokunmaz.', 'ulgen' ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="ulgen_seed">
			<?php wp_nonce_field( 'ulgen_seed' ); ?>
			<?php submit_button( __( 'Boş bölümlere örnek içeriği yükle', 'ulgen' ), 'secondary', 'submit', false ); ?>
		</form>
	</div>
	<?php
}

/** Tema etkinleşince yönlendirme notu. */
add_action(
	'admin_notices',
	function () {
		global $pagenow;
		if ( 'themes.php' === $pagenow && isset( $_GET['activated'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			echo '<div class="notice notice-success is-dismissible"><p>' . wp_kses_post( sprintf( /* translators: %s: bağlantı */ __( 'Ülgen Yazılım teması hazır. İçeriği <a href="%s">Ülgen Yazılım</a> menüsünden yönetebilirsiniz.', 'ulgen' ), esc_url( admin_url( 'admin.php?page=ulgen-yazilim' ) ) ) ) . '</p></div>';
		}
	}
);
