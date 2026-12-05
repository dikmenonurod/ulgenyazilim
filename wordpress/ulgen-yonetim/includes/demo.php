<?php
/**
 * Demo içe aktarma, JSON yedekleme (dışa/içe aktarma) ve sıfırlama.
 *
 * @package UlgenYonetim
 */

defined( 'ABSPATH' ) || exit;

/** Bölümler: anahtar => [başlık, içerik türleri]. */
function ulgen_demo_sections() {
	return array(
		'projects'   => array( __( 'Çözümler & Demolar', 'ulgen' ), array( 'ulgen_cozum' ) ),
		'saas'       => array( __( 'Paket segmentleri ve SaaS paketleri', 'ulgen' ), array( 'ulgen_segment', 'ulgen_paket' ) ),
		'services'   => array( __( 'Hizmet & Eğitim Fiyatları', 'ulgen' ), array( 'ulgen_hizmet' ) ),
		'trainings'  => array( __( 'Eğitim Takvimi', 'ulgen' ), array( 'ulgen_egitim' ) ),
		'milestones' => array( __( 'Tarihçe', 'ulgen' ), array( 'ulgen_tarihce' ) ),
		'refs'       => array( __( 'Referanslar & Logolar', 'ulgen' ), array( 'ulgen_referans' ) ),
	);
}

/** Demo verisi. */
function ulgen_default_data() {
	$file = ULGEN_YN_DIR . 'data/defaults.json';
	$json = file_exists( $file ) ? json_decode( file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	return is_array( $json ) ? $json : array();
}

/** Türde kayıt var mı? */
function ulgen_type_has_posts( $type ) {
	return (bool) get_posts( array( 'post_type' => $type, 'numberposts' => 1, 'post_status' => 'any', 'fields' => 'ids' ) );
}

/** Türdeki tüm kayıtları siler. */
function ulgen_delete_type( $type ) {
	foreach ( get_posts( array( 'post_type' => $type, 'numberposts' => -1, 'post_status' => 'any', 'fields' => 'ids' ) ) as $id ) {
		wp_delete_post( $id, true );
	}
}

/** Kayıt ekler. */
function ulgen_seed_post( $type, $title, $fields, $order, $slug = '' ) {
	$id = wp_insert_post(
		array(
			'post_type'   => $type,
			'post_status' => 'publish',
			'post_title'  => wp_strip_all_tags( (string) $title ),
			'post_name'   => $slug ? sanitize_title( $slug ) : sanitize_title( $title ),
			'menu_order'  => (int) $order,
		)
	);
	if ( $id && ! is_wp_error( $id ) ) {
		foreach ( $fields as $k => $v ) {
			if ( is_array( $v ) ) {
				$v = implode( "\n", array_map( 'sanitize_text_field', $v ) );
			} elseif ( is_bool( $v ) ) {
				$v = $v ? '1' : '';
			} else {
				$v = sanitize_textarea_field( (string) $v );
			}
			update_post_meta( $id, '_u_' . $k, $v );
		}
		return $id;
	}
	return 0;
}

/**
 * Logoyu Ortam Kütüphanesi'ne aktarır.
 * "logos/aygaz.webp" → eklentinin data/logos klasörü; http(s) adresi → indirilir.
 */
function ulgen_import_image( $ref, $post_id ) {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	if ( preg_match( '#^https?://#', $ref ) ) {
		$id = media_sideload_image( $ref, $post_id, null, 'id' );
		return is_wp_error( $id ) ? 0 : (int) $id;
	}
	$src = ULGEN_YN_DIR . 'data/' . ltrim( str_replace( '..', '', $ref ), '/' );
	if ( ! file_exists( $src ) ) {
		return 0;
	}
	$tmp = wp_tempnam( basename( $src ) );
	if ( ! $tmp || ! copy( $src, $tmp ) ) {
		return 0;
	}
	$id = media_handle_sideload( array( 'name' => basename( $src ), 'tmp_name' => $tmp ), $post_id );
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $tmp );
		return 0;
	}
	return (int) $id;
}

/**
 * Veriyi içe aktarır.
 *
 * @param array      $sections Bölüm anahtarları (boş = hepsi).
 * @param bool       $replace  true: seçili bölümleri silip yeniden yükle; false: yalnızca boş bölümleri doldur.
 * @param array|null $d        Veri (null = demo).
 * @param bool       $logos    Logoları da aktar.
 * @return int Eklenen kayıt sayısı.
 */
function ulgen_import_demo( $sections = array(), $replace = false, $d = null, $logos = true ) {
	$d    = null === $d ? ulgen_default_data() : $d;
	$all  = ulgen_demo_sections();
	$sel  = $sections ? array_intersect( array_keys( $all ), $sections ) : array_keys( $all );
	$n    = 0;
	$take = function ( $key ) use ( $all, $sel, $replace ) {
		if ( ! in_array( $key, $sel, true ) ) {
			return false;
		}
		if ( $replace ) {
			foreach ( $all[ $key ][1] as $t ) {
				ulgen_delete_type( $t );
			}
			return true;
		}
		return ! ulgen_type_has_posts( $all[ $key ][1][0] );
	};

	if ( ! empty( $d['projects'] ) && $take( 'projects' ) ) {
		foreach ( $d['projects'] as $i => $p ) {
			$n += (bool) ulgen_seed_post(
				'ulgen_cozum',
				$p['title'],
				array(
					'cat'      => isset( $p['cat'] ) ? $p['cat'] : '',
					'icon'     => isset( $p['icon'] ) ? $p['icon'] : 'gear',
					'desc'     => isset( $p['desc'] ) ? $p['desc'] : '',
					'tech'     => isset( $p['tech'] ) ? (array) $p['tech'] : array(),
					'demoUrl'  => isset( $p['demoUrl'] ) ? $p['demoUrl'] : '',
					'form'     => isset( $p['form'] ) ? $p['form'] : '',
					'features' => isset( $p['features'] ) ? (array) $p['features'] : array(),
					'scenario' => isset( $p['scenario'] ) ? $p['scenario'] : '',
				),
				$i,
				isset( $p['id'] ) ? $p['id'] : ''
			);
		}
	}

	if ( ! empty( $d['saas']['segments'] ) && $take( 'saas' ) ) {
		foreach ( $d['saas']['segments'] as $i => $s ) {
			$n += (bool) ulgen_seed_post( 'ulgen_segment', $s['name'], array( 'desc' => isset( $s['desc'] ) ? $s['desc'] : '', 'demoUrl' => isset( $s['demoUrl'] ) ? $s['demoUrl'] : '', 'example' => isset( $s['example'] ) ? $s['example'] : '' ), $i, $s['id'] );
			foreach ( (array) ( isset( $s['plans'] ) ? $s['plans'] : array() ) as $j => $pl ) {
				$n += (bool) ulgen_seed_post(
					'ulgen_paket',
					$pl['name'],
					array(
						'segment'  => sanitize_title( $s['id'] ),
						'who'      => isset( $pl['who'] ) ? $pl['who'] : '',
						'monthly'  => isset( $pl['monthly'] ) ? $pl['monthly'] : '',
						'features' => isset( $pl['features'] ) ? (array) $pl['features'] : array(),
						'top'      => ! empty( $pl['top'] ),
					),
					$i * 10 + $j,
					$s['id'] . '-' . $pl['name']
				);
			}
		}
	}

	if ( ! empty( $d['services'] ) && $take( 'services' ) ) {
		foreach ( $d['services'] as $i => $c ) {
			foreach ( (array) $c['items'] as $j => $it ) {
				$n += (bool) ulgen_seed_post(
					'ulgen_hizmet',
					$it['name'],
					array(
						'kategori' => $c['id'],
						'price'    => isset( $it['price'] ) ? $it['price'] : '',
						'unit'     => isset( $it['unit'] ) ? $it['unit'] : '',
						'features' => isset( $it['features'] ) ? (array) $it['features'] : array(),
						'cta'      => isset( $it['cta'] ) ? $it['cta'] : 'teklif',
						'form'     => isset( $it['form'] ) ? $it['form'] : '',
						'seg'      => isset( $it['seg'] ) ? $it['seg'] : '',
					),
					$i * 10 + $j,
					$c['id'] . '-' . $it['name']
				);
			}
		}
	}

	if ( ! empty( $d['trainings'] ) && $take( 'trainings' ) ) {
		foreach ( $d['trainings'] as $i => $t ) {
			$f = array();
			foreach ( array( 'desc', 'date', 'time', 'hours', 'dur', 'format', 'seats', 'price' ) as $k ) {
				$f[ $k ] = isset( $t[ $k ] ) ? $t[ $k ] : '';
			}
			$n += (bool) ulgen_seed_post( 'ulgen_egitim', $t['title'], $f, $i );
		}
	}

	if ( ! empty( $d['milestones'] ) && $take( 'milestones' ) ) {
		foreach ( $d['milestones'] as $i => $m ) {
			$n += (bool) ulgen_seed_post( 'ulgen_tarihce', $m['t'], array( 'y' => $m['y'], 's' => $m['s'], 'd' => $m['d'], 'h' => (array) $m['h'] ), $i );
		}
	}

	if ( ! empty( $d['refs'] ) && $take( 'refs' ) ) {
		foreach ( $d['refs'] as $i => $r ) {
			$id = ulgen_seed_post(
				'ulgen_referans',
				$r['n'],
				array(
					'k'    => isset( $r['k'] ) ? $r['k'] : '',
					'd'    => isset( $r['d'] ) ? $r['d'] : '',
					'tags' => isset( $r['tags'] ) ? (array) $r['tags'] : array(),
					'url'  => isset( $r['url'] ) ? $r['url'] : '',
					'wide' => ! empty( $r['wide'] ),
				),
				$i
			);
			if ( $id && $logos && ! empty( $r['logo'] ) ) {
				$att = ulgen_import_image( $r['logo'], $id );
				if ( $att ) {
					update_post_meta( $id, '_u_logo', (string) $att );
				} elseif ( preg_match( '#^https?://#', $r['logo'] ) ) {
					update_post_meta( $id, '_u_logo_url', esc_url_raw( $r['logo'] ) );
				}
			}
			$n += (bool) $id;
		}
	}

	update_option( 'ulgen_seeded', ULGEN_YN_VERSION );
	return $n;
}

/** Geriye dönük uyumluluk (tema 1.0). */
function ulgen_seed( $only_missing = true ) {
	return ulgen_import_demo( array(), ! $only_missing );
}

/** Mevcut içeriği demo verisiyle aynı biçimde dışa aktarır. */
function ulgen_export_data() {
	$data = ulgen_site_data();
	unset( $data['categories'], $data['kvkk'] );
	foreach ( $data['trainings'] as &$t ) {
		unset( $t['id'], $t['pid'], $t['taken'] );
	}
	unset( $t );
	$data['_meta'] = array(
		'site'     => home_url(),
		'date'     => wp_date( 'c' ),
		'version'  => ULGEN_YN_VERSION,
		'settings' => get_option( 'ulgen_settings', array() ),
	);
	return $data;
}

/* ---------- Sayfa ---------- */

/** Demo İçe Aktar & Yedekleme sayfası. */
function ulgen_demo_page() {
	$secs = ulgen_demo_sections();
	?>
	<div class="wrap ulgen-wrap">
		<h1><?php esc_html_e( 'Demo İçe Aktar & Yedekleme', 'ulgen' ); ?></h1>
		<?php if ( isset( $_GET['done'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success is-dismissible"><p>
				<?php
				/* translators: %d: kayıt sayısı */
				printf( esc_html__( 'İşlem tamamlandı: %d kayıt eklendi.', 'ulgen' ), (int) $_GET['done'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank"><?php esc_html_e( 'Siteyi görüntüle', 'ulgen' ); ?></a>
			</p></div>
		<?php endif; ?>
		<?php if ( isset( $_GET['err'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-error"><p><?php esc_html_e( 'Dosya okunamadı. Ülgen Panel\'den dışa aktarılmış geçerli bir .json dosyası seçin.', 'ulgen' ); ?></p></div>
		<?php endif; ?>

		<div class="ulgen-grid2">
			<form class="ulgen-card" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" id="ulgen-demo-form">
				<h2><span class="dashicons dashicons-download"></span> <?php esc_html_e( 'Demo içeriği içe aktar', 'ulgen' ); ?></h2>
				<p><?php esc_html_e( 'Ülgen Yazılım sitesinin hazır içeriğini (çözümler, paketler, fiyatlar, eğitimler, tarihçe, referans logoları) tek tıkla yükleyin.', 'ulgen' ); ?></p>
				<input type="hidden" name="action" value="ulgen_demo_import">
				<?php wp_nonce_field( 'ulgen_demo_import' ); ?>
				<fieldset class="ulgen-checks">
					<?php foreach ( $secs as $k => $s ) : ?>
						<label><input type="checkbox" name="sections[]" value="<?php echo esc_attr( $k ); ?>" checked> <?php echo esc_html( $s[0] ); ?> <span class="count">(<?php echo (int) wp_count_posts( $s[1][0] )->publish; ?>)</span></label>
					<?php endforeach; ?>
				</fieldset>
				<fieldset class="ulgen-radios">
					<label><input type="radio" name="mode" value="missing" checked> <strong><?php esc_html_e( 'Yalnızca boş bölümleri doldur', 'ulgen' ); ?></strong> — <?php esc_html_e( 'mevcut kayıtlara dokunmaz', 'ulgen' ); ?></label>
					<label><input type="radio" name="mode" value="replace"> <strong><?php esc_html_e( 'Seçili bölümleri sil ve demo içeriği yeniden yükle', 'ulgen' ); ?></strong> — <?php esc_html_e( 'geri alınamaz', 'ulgen' ); ?></label>
				</fieldset>
				<label><input type="checkbox" name="logos" value="1" checked> <?php esc_html_e( 'Referans logolarını Ortam Kütüphanesi\'ne aktar', 'ulgen' ); ?></label>
				<p><button class="button button-primary button-hero" type="submit"><?php esc_html_e( 'Demo içeriği içe aktar', 'ulgen' ); ?></button></p>
			</form>

			<div>
				<form class="ulgen-card" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<h2><span class="dashicons dashicons-database-export"></span> <?php esc_html_e( 'Yedek al (JSON)', 'ulgen' ); ?></h2>
					<p><?php esc_html_e( 'Tüm içerik ve Ülgen Panel ayarları tek bir dosyaya indirilir. Başka bir siteye taşımak veya yedek için kullanın.', 'ulgen' ); ?></p>
					<input type="hidden" name="action" value="ulgen_export_json">
					<?php wp_nonce_field( 'ulgen_export_json' ); ?>
					<button class="button button-secondary" type="submit"><?php esc_html_e( 'İçeriği dışa aktar', 'ulgen' ); ?></button>
				</form>

				<form class="ulgen-card" method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" id="ulgen-json-form">
					<h2><span class="dashicons dashicons-database-import"></span> <?php esc_html_e( 'Yedekten geri yükle', 'ulgen' ); ?></h2>
					<p><?php esc_html_e( 'Dosyadaki bölümler, sitedeki aynı bölümlerin yerine geçer. Ayarları da geri yüklemek için kutuyu işaretleyin.', 'ulgen' ); ?></p>
					<input type="hidden" name="action" value="ulgen_import_json">
					<?php wp_nonce_field( 'ulgen_import_json' ); ?>
					<p><input type="file" name="ulgen_json" accept=".json,application/json" required></p>
					<p><label><input type="checkbox" name="with_settings" value="1"> <?php esc_html_e( 'Ayarları da geri yükle', 'ulgen' ); ?></label></p>
					<button class="button" type="submit"><?php esc_html_e( 'Yedeği geri yükle', 'ulgen' ); ?></button>
				</form>
			</div>
		</div>
	</div>
	<?php
}

add_action(
	'admin_post_ulgen_demo_import',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'ulgen_demo_import' ) ) {
			wp_die( esc_html__( 'Yetkiniz yok.', 'ulgen' ) );
		}
		$secs = isset( $_POST['sections'] ) ? array_map( 'sanitize_key', (array) wp_unslash( $_POST['sections'] ) ) : array();
		if ( ! $secs ) {
			wp_safe_redirect( admin_url( 'admin.php?page=ulgen-demo&done=0' ) );
			exit;
		}
		$mode = isset( $_POST['mode'] ) && 'replace' === $_POST['mode'];
		$n    = ulgen_import_demo( $secs, $mode, null, ! empty( $_POST['logos'] ) );
		wp_safe_redirect( admin_url( 'admin.php?page=ulgen-demo&done=' . (int) $n ) );
		exit;
	}
);

add_action(
	'admin_post_ulgen_export_json',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'ulgen_export_json' ) ) {
			wp_die( esc_html__( 'Yetkiniz yok.', 'ulgen' ) );
		}
		nocache_headers();
		header( 'Content-Type: application/json; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=ulgen-yedek-' . gmdate( 'Y-m-d' ) . '.json' );
		echo wp_json_encode( ulgen_export_data(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
		exit;
	}
);

add_action(
	'admin_post_ulgen_import_json',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'ulgen_import_json' ) ) {
			wp_die( esc_html__( 'Yetkiniz yok.', 'ulgen' ) );
		}
		$file = isset( $_FILES['ulgen_json']['tmp_name'] ) ? sanitize_text_field( wp_unslash( $_FILES['ulgen_json']['tmp_name'] ) ) : '';
		$data = ( $file && is_uploaded_file( $file ) ) ? json_decode( file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		if ( ! is_array( $data ) || ( empty( $data['projects'] ) && empty( $data['refs'] ) && empty( $data['saas'] ) ) ) {
			wp_safe_redirect( admin_url( 'admin.php?page=ulgen-demo&err=1' ) );
			exit;
		}
		$secs = array();
		foreach ( array_keys( ulgen_demo_sections() ) as $k ) {
			if ( ! empty( $data[ $k ] ) ) {
				$secs[] = $k;
			}
		}
		$n = ulgen_import_demo( $secs, true, $data, true );
		if ( ! empty( $_POST['with_settings'] ) && ! empty( $data['_meta']['settings'] ) && is_array( $data['_meta']['settings'] ) ) {
			$clean = array();
			foreach ( $data['_meta']['settings'] as $k => $v ) {
				if ( array_key_exists( $k, ulgen_opt_defaults() ) ) {
					if ( ! is_string( $v ) ) {
						continue;
					}
					if ( in_array( $k, array( 'head_code', 'footer_code' ), true ) ) {
						$clean[ $k ] = current_user_can( 'unfiltered_html' ) ? $v : '';
					} elseif ( 'custom_css' === $k ) {
						$clean[ $k ] = wp_strip_all_tags( $v );
					} else {
						$clean[ $k ] = sanitize_textarea_field( $v );
					}
				}
			}
			update_option( 'ulgen_settings', $clean );
		}
		wp_safe_redirect( admin_url( 'admin.php?page=ulgen-demo&done=' . (int) $n ) );
		exit;
	}
);
