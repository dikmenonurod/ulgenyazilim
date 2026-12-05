<?php
/**
 * "Ülgen Panel" menüsü, Genel Bakış sayfası ve yönetim ekranı dosyaları.
 *
 * @package UlgenYonetim
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'admin_menu',
	function () {
		$new = ulgen_new_lead_count();
		add_menu_page(
			__( 'Ülgen Panel', 'ulgen' ),
			__( 'Ülgen Panel', 'ulgen' ) . ( $new ? ' <span class="awaiting-mod">' . (int) $new . '</span>' : '' ),
			'edit_posts',
			'ulgen-panel',
			'ulgen_dashboard_page',
			'dashicons-building',
			3
		);
		add_submenu_page( 'ulgen-panel', __( 'Genel Bakış', 'ulgen' ), __( 'Genel Bakış', 'ulgen' ), 'edit_posts', 'ulgen-panel', 'ulgen_dashboard_page', 0 );
		add_submenu_page( 'ulgen-panel', __( 'Ayarlar', 'ulgen' ), __( 'Ayarlar', 'ulgen' ), 'manage_options', 'ulgen-ayarlar', 'ulgen_settings_page', 50 );
		add_submenu_page( 'ulgen-panel', __( 'Demo İçe Aktar & Yedekleme', 'ulgen' ), __( 'Demo İçe Aktar', 'ulgen' ), 'manage_options', 'ulgen-demo', 'ulgen_demo_page', 51 );
	}
);

/** Eski "ulgen-yazilim" bağlantılarını yeni panele yönlendir. */
add_action(
	'admin_init',
	function () {
		if ( isset( $_GET['page'] ) && 'ulgen-yazilim' === $_GET['page'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			wp_safe_redirect( admin_url( 'admin.php?page=ulgen-panel' ) );
			exit;
		}
	}
);

/** "Yeni" talep sayısı. */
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

/** Yönetim ekranı dosyaları. */
add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		$screen = get_current_screen();
		$ours   = ( $screen && ( array_key_exists( (string) $screen->post_type, ulgen_types() ) || 'ulgen_talep' === $screen->post_type ) ) || false !== strpos( (string) $hook, 'ulgen' );
		if ( ! $ours ) {
			return;
		}
		wp_enqueue_style( 'ulgen-admin', ULGEN_YN_URL . 'assets/admin.css', array( 'wp-color-picker' ), ULGEN_YN_VERSION );
		wp_enqueue_media();
		$deps = array( 'jquery', 'jquery-ui-sortable', 'wp-color-picker' );
		if ( false !== strpos( (string) $hook, 'ulgen-ayarlar' ) ) {
			$css  = wp_enqueue_code_editor( array( 'type' => 'text/css' ) );
			$html = wp_enqueue_code_editor( array( 'type' => 'text/html' ) );
			wp_localize_script( 'jquery', 'ULGEN_CODE', array( 'css' => $css, 'html' => $html ) );
		}
		wp_enqueue_script( 'ulgen-admin', ULGEN_YN_URL . 'assets/admin.js', $deps, ULGEN_YN_VERSION, true );
		wp_localize_script(
			'ulgen-admin',
			'ULGEN_ADMIN',
			array(
				'pick'    => __( 'Görsel seç', 'ulgen' ),
				'use'     => __( 'Bu görseli kullan', 'ulgen' ),
				'none'    => __( 'Görsel seçilmedi', 'ulgen' ),
				'yearly'  => __( 'Yıllık ödemede: %1$s / yıl (aylık %2$s)', 'ulgen' ),
				'confirm' => __( 'Seçili bölümlerdeki mevcut kayıtlar silinip demo içerik yüklenecek. Emin misiniz?', 'ulgen' ),
				'confirmJson' => __( 'Yedekteki bölümler, sitedeki aynı bölümlerin yerine geçecek. Devam edilsin mi?', 'ulgen' ),
			)
		);
	}
);

/** Genel Bakış. */
function ulgen_dashboard_page() {
	$types  = ulgen_lead_types();
	$counts = array();
	foreach ( array_keys( $types ) as $t ) {
		$q            = new WP_Query( array( 'post_type' => 'ulgen_talep', 'post_status' => 'any', 'posts_per_page' => 1, 'fields' => 'ids', 'meta_key' => '_lead_type', 'meta_value' => $t ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		$counts[ $t ] = (int) $q->found_posts;
	}
	$icons = array( 'demo' => 'dashicons-email-alt', 'randevu' => 'dashicons-calendar', 'deneme' => 'dashicons-clock', 'egitim' => 'dashicons-welcome-learn-more' );
	$cards = array(
		'ulgen_cozum'    => __( 'Çözüm ve demo kartları', 'ulgen' ),
		'ulgen_segment'  => __( 'Paket sekmeleri (taşeron, müteahhit…)', 'ulgen' ),
		'ulgen_paket'    => __( 'Aylık/yıllık SaaS paketleri', 'ulgen' ),
		'ulgen_hizmet'   => __( 'Eğitim, danışmanlık, web, sosyal medya, otel fiyatları', 'ulgen' ),
		'ulgen_egitim'   => __( 'Tarihli eğitimler ve kontenjan', 'ulgen' ),
		'ulgen_tarihce'  => __( '2008\'den bugüne dönemler', 'ulgen' ),
		'ulgen_referans' => __( 'Kurum logoları ve yapılan işler', 'ulgen' ),
	);
	$all_types = ulgen_types();
	?>
	<div class="wrap ulgen-wrap">
		<div class="ulgen-hero">
			<div>
				<h1><?php esc_html_e( 'Ülgen Panel', 'ulgen' ); ?></h1>
				<p><?php esc_html_e( 'Sitenin tüm içeriği, talepleri ve ayarları tek yerde.', 'ulgen' ); ?></p>
			</div>
			<div class="ulgen-hero-acts">
				<a class="button button-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank"><?php esc_html_e( 'Siteyi görüntüle', 'ulgen' ); ?></a>
				<a class="button" href="<?php echo esc_url( admin_url( 'customize.php?autofocus[panel]=ulgen' ) ); ?>"><?php esc_html_e( 'Metinleri düzenle', 'ulgen' ); ?></a>
			</div>
		</div>

		<h2><?php esc_html_e( 'Talepler', 'ulgen' ); ?></h2>
		<div class="ulgen-stats">
			<?php foreach ( $types as $k => $label ) : ?>
				<a class="ulgen-stat" href="<?php echo esc_url( admin_url( 'edit.php?post_type=ulgen_talep&lead_type=' . $k ) ); ?>">
					<span class="dashicons <?php echo esc_attr( $icons[ $k ] ); ?>"></span>
					<b><?php echo (int) $counts[ $k ]; ?></b><span><?php echo esc_html( $label ); ?></span>
				</a>
			<?php endforeach; ?>
			<a class="ulgen-stat is-accent" href="<?php echo esc_url( admin_url( 'edit.php?post_type=ulgen_talep' ) ); ?>">
				<span class="dashicons dashicons-flag"></span><b><?php echo (int) ulgen_new_lead_count(); ?></b><span><?php esc_html_e( 'Yeni (yanıt bekleyen)', 'ulgen' ); ?></span>
			</a>
		</div>
		<p>
			<a class="button" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=ulgen_export' ), 'ulgen_export' ) ); ?>"><span class="dashicons dashicons-media-spreadsheet"></span> <?php esc_html_e( 'Talepleri Excel (CSV) indir', 'ulgen' ); ?></a>
			<span class="description">
				<?php
				/* translators: %s: e-posta */
				printf( esc_html__( 'Bildirimler: %s', 'ulgen' ), '<code>' . esc_html( ulgen_notify_email() ) . '</code>' );
				echo ulgen_opt( 'wa_notify_key' ) ? ' · ' . esc_html__( 'WhatsApp açık', 'ulgen' ) : ' · <a href="' . esc_url( admin_url( 'admin.php?page=ulgen-ayarlar&tab=bildirim' ) ) . '">' . esc_html__( 'WhatsApp bildirimini aç', 'ulgen' ) . '</a>';
				?>
			</span>
		</p>

		<h2><?php esc_html_e( 'Site içeriği', 'ulgen' ); ?></h2>
		<div class="ulgen-tiles">
			<?php foreach ( $cards as $pt => $desc ) : ?>
				<div class="ulgen-tile">
					<span class="dashicons <?php echo esc_attr( $all_types[ $pt ]['icon'] ); ?>"></span>
					<div>
						<h3><?php echo esc_html( $all_types[ $pt ]['plural'] ); ?> <small><?php echo (int) wp_count_posts( $pt )->publish; ?></small></h3>
						<p><?php echo esc_html( $desc ); ?></p>
						<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=' . $pt ) ); ?>"><?php esc_html_e( 'Yönet', 'ulgen' ); ?></a> ·
						<a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=' . $pt ) ); ?>"><?php esc_html_e( 'Yeni ekle', 'ulgen' ); ?></a>
					</div>
				</div>
			<?php endforeach; ?>
			<div class="ulgen-tile">
				<span class="dashicons dashicons-admin-appearance"></span>
				<div>
					<h3><?php esc_html_e( 'Metinler & kurucu', 'ulgen' ); ?></h3>
					<p><?php esc_html_e( 'Giriş başlığı, hakkımızda, kurucu fotoğrafı, randevu saatleri', 'ulgen' ); ?></p>
					<a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[panel]=ulgen' ) ); ?>"><?php esc_html_e( 'Özelleştir', 'ulgen' ); ?></a>
				</div>
			</div>
			<div class="ulgen-tile">
				<span class="dashicons dashicons-admin-generic"></span>
				<div>
					<h3><?php esc_html_e( 'Ayarlar', 'ulgen' ); ?></h3>
					<p><?php esc_html_e( 'İletişim, bildirimler, renk, özel CSS, KVKK, analitik kodları, bakım modu', 'ulgen' ); ?></p>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=ulgen-ayarlar' ) ); ?>"><?php esc_html_e( 'Ayarları aç', 'ulgen' ); ?></a>
				</div>
			</div>
			<div class="ulgen-tile">
				<span class="dashicons dashicons-database-import"></span>
				<div>
					<h3><?php esc_html_e( 'Demo & yedek', 'ulgen' ); ?></h3>
					<p><?php esc_html_e( 'Demo içeriği yükle, JSON yedek al veya geri yükle', 'ulgen' ); ?></p>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=ulgen-demo' ) ); ?>"><?php esc_html_e( 'Demo İçe Aktar', 'ulgen' ); ?></a>
				</div>
			</div>
		</div>

		<?php if ( ! ulgen_opt( 'wa_notify_key' ) ) : ?>
			<div class="ulgen-card ulgen-help">
				<h2><span class="dashicons dashicons-whatsapp"></span> <?php esc_html_e( 'WhatsApp bildirimini açın', 'ulgen' ); ?></h2>
				<ol>
					<li><?php echo wp_kses_post( __( '<a href="https://www.callmebot.com/blog/free-api-whatsapp-messages/" target="_blank" rel="noopener">callmebot.com</a> sayfasındaki WhatsApp numarasını telefon rehberinize kaydedin.', 'ulgen' ) ); ?></li>
					<li><?php esc_html_e( 'Bu numaraya WhatsApp\'tan şu mesajı gönderin: I allow callmebot to send me messages', 'ulgen' ); ?></li>
					<li>
						<?php
						/* translators: %s: ayarlar bağlantısı */
						echo wp_kses_post( sprintf( __( 'Gelen API anahtarını <a href="%s">Ayarlar → Bildirimler</a> bölümüne yapıştırın ve "Test bildirimi gönder"e basın.', 'ulgen' ), esc_url( admin_url( 'admin.php?page=ulgen-ayarlar&tab=bildirim' ) ) ) );
						?>
					</li>
				</ol>
				<p class="description"><?php esc_html_e( 'CallMeBot ücretsizdir, yalnızca kendi numaranıza bildirim gönderir ve yoğun dönemlerde yeni kayıt almayabilir. Alternatif: Ayarlar → Bildirimler\'deki webhook ile Make/Zapier/n8n üzerinden WhatsApp Business API, Twilio veya TextMeBot.', 'ulgen' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
	<?php
}

/** Eklenti listesinde kısayollar. */
add_filter(
	'plugin_action_links_' . plugin_basename( ULGEN_YN_FILE ),
	function ( $links ) {
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'admin.php?page=ulgen-panel' ) ) . '">' . esc_html__( 'Panel', 'ulgen' ) . '</a>', '<a href="' . esc_url( admin_url( 'admin.php?page=ulgen-ayarlar' ) ) . '">' . esc_html__( 'Ayarlar', 'ulgen' ) . '</a>' );
		return $links;
	}
);
