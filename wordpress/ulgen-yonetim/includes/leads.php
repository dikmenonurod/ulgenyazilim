<?php
/**
 * Talepler: demo/teklif, randevu, ücretsiz deneme ve eğitim kayıtları.
 * Formlar admin-ajax ile buraya gelir, "Ülgen Yazılım → Talepler" altında saklanır ve e-postayla bildirilir.
 *
 * @package UlgenYonetim
 */

defined( 'ABSPATH' ) || exit;

/** Talep türleri. */
function ulgen_lead_types() {
	return array(
		'demo'    => __( 'Demo / teklif', 'ulgen' ),
		'randevu' => __( 'Randevu', 'ulgen' ),
		'deneme'  => __( 'Ücretsiz deneme', 'ulgen' ),
		'egitim'  => __( 'Eğitim kaydı', 'ulgen' ),
	);
}

/** Talep durumları. */
function ulgen_lead_statuses() {
	return array(
		'yeni'    => __( 'Yeni', 'ulgen' ),
		'arandi'  => __( 'Arandı', 'ulgen' ),
		'teklif'  => __( 'Teklif verildi', 'ulgen' ),
		'kazanil' => __( 'Kazanıldı', 'ulgen' ),
		'kayip'   => __( 'Kaybedildi', 'ulgen' ),
	);
}

/** Saklanan alanlar ve etiketleri. */
function ulgen_lead_fields() {
	return array(
		'name'  => __( 'Ad soyad', 'ulgen' ),
		'co'    => __( 'Firma', 'ulgen' ),
		'tel'   => __( 'Telefon', 'ulgen' ),
		'mail'  => __( 'E-posta', 'ulgen' ),
		'topic' => __( 'Konu / ürün', 'ulgen' ),
		'plan'  => __( 'Paket', 'ulgen' ),
		'when'  => __( 'Tercih edilen zaman', 'ulgen' ),
		'way'   => __( 'Görüşme şekli', 'ulgen' ),
		'size'  => __( 'Ekip büyüklüğü', 'ulgen' ),
		'note'  => __( 'Not', 'ulgen' ),
		'kvkk'  => __( 'KVKK onayı', 'ulgen' ),
	);
}

add_action(
	'init',
	function () {
		register_post_type(
			'ulgen_talep',
			array(
				'labels'       => array(
					'name'          => __( 'Talepler (CRM)', 'ulgen' ),
					'singular_name' => __( 'Talep', 'ulgen' ),
					'menu_name'     => __( 'Talepler (CRM)', 'ulgen' ),
					'all_items'     => __( 'Talepler (CRM)', 'ulgen' ),
					'edit_item'     => __( 'Talep', 'ulgen' ),
					'not_found'     => __( 'Henüz talep yok', 'ulgen' ),
				),
				'public'       => false,
				'show_ui'      => true,
				'show_in_menu' => 'ulgen-panel',
				'supports'     => array( 'title' ),
				'capabilities' => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap' => true,
			)
		);
	}
);

/**
 * Ön yüzden gelen talebi kaydeder.
 */
function ulgen_handle_lead() {
	check_ajax_referer( 'ulgen_lead', 'nonce' );

	// Bot tuzağı: gizli alan dolu gelirse sessizce kabul et, kaydetme.
	if ( ! empty( $_POST['website'] ) ) {
		wp_send_json_success();
	}

	// Basit hız sınırı: aynı IP'den saatte 15 talep.
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'ulgen_rl_' . md5( $ip );
	$n   = (int) get_transient( $key );
	if ( $n >= 15 ) {
		wp_send_json_error( array( 'message' => __( 'Çok fazla talep gönderildi. Lütfen biraz sonra tekrar deneyin.', 'ulgen' ) ), 429 );
	}
	set_transient( $key, $n + 1, HOUR_IN_SECONDS );

	$type = isset( $_POST['type'] ) ? sanitize_key( wp_unslash( $_POST['type'] ) ) : '';
	if ( ! isset( ulgen_lead_types()[ $type ] ) ) {
		wp_send_json_error( array( 'message' => 'type' ), 400 );
	}
	$raw  = isset( $_POST['data'] ) ? json_decode( wp_unslash( $_POST['data'] ), true ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$raw  = is_array( $raw ) ? $raw : array();
	$data = array();
	foreach ( array_keys( ulgen_lead_fields() ) as $k ) {
		$v = isset( $raw[ $k ] ) ? (string) $raw[ $k ] : '';
		if ( 'mail' === $k ) {
			$v = sanitize_email( $v );
		} elseif ( 'note' === $k ) {
			$v = sanitize_textarea_field( mb_substr( $v, 0, 2000 ) );
		} else {
			$v = sanitize_text_field( mb_substr( $v, 0, 300 ) );
		}
		$data[ $k ] = $v;
	}
	if ( '1' === ulgen_opt( 'kvkk_required' ) ) {
		if ( empty( $raw['kvkk'] ) ) {
			wp_send_json_error( array( 'message' => __( 'Lütfen KVKK onay kutusunu işaretleyin.', 'ulgen' ) ), 400 );
		}
		$data['kvkk'] = __( 'Onaylandı', 'ulgen' ) . ' · ' . wp_date( 'Y-m-d H:i' ) . ' · IP ' . $ip;
	} else {
		$data['kvkk'] = '';
	}
	if ( '' === $data['name'] || ( '' === $data['tel'] && '' === $data['mail'] ) ) {
		wp_send_json_error( array( 'message' => __( 'Ad ve iletişim bilgisi gerekli.', 'ulgen' ) ), 400 );
	}

	$egitim = isset( $raw['egitim_id'] ) ? absint( $raw['egitim_id'] ) : 0;
	if ( $egitim && 'ulgen_egitim' !== get_post_type( $egitim ) ) {
		$egitim = 0;
	}
	if ( $egitim ) {
		$seats = (int) ulgen_meta( $egitim, 'seats' );
		if ( $seats && ulgen_training_taken( $egitim ) >= $seats ) {
			wp_send_json_error( array( 'message' => __( 'Bu eğitimin kontenjanı doldu.', 'ulgen' ) ), 409 );
		}
		$data['topic'] = get_the_title( $egitim ) . ' (' . ulgen_meta( $egitim, 'date' ) . ' ' . ulgen_meta( $egitim, 'time' ) . ')';
	}

	$types = ulgen_lead_types();
	$title = $types[ $type ] . ' – ' . $data['name'] . ( $data['co'] ? ' (' . $data['co'] . ')' : '' );
	$id    = wp_insert_post(
		array(
			'post_type'   => 'ulgen_talep',
			'post_status' => 'publish',
			'post_title'  => $title,
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		wp_send_json_error( array( 'message' => 'save' ), 500 );
	}
	update_post_meta( $id, '_lead_type', $type );
	update_post_meta( $id, '_lead_status', 'yeni' );
	update_post_meta( $id, '_lead_data', $data );
	if ( $egitim ) {
		update_post_meta( $id, '_lead_egitim', $egitim );
	}

	// E-posta bildirimi (teslimat için WP Mail SMTP gibi bir eklenti önerilir).
	$lines = array();
	foreach ( ulgen_lead_fields() as $k => $label ) {
		if ( '' !== $data[ $k ] ) {
			$lines[] = $label . ': ' . $data[ $k ];
		}
	}
	$lines[] = '';
	$lines[] = admin_url( 'post.php?post=' . $id . '&action=edit' );
	$headers = array();
	if ( is_email( $data['mail'] ) ) {
		$headers[] = 'Reply-To: ' . $data['name'] . ' <' . $data['mail'] . '>';
	}
	wp_mail( ulgen_notify_email(), '[' . get_bloginfo( 'name' ) . '] ' . $title, implode( "\n", $lines ), $headers );

	ulgen_auto_reply( $data );
	ulgen_whatsapp_notify( $title, $data );
	ulgen_webhook_notify( $id, $type, $data );

	do_action( 'ulgen_lead_created', $id, $type, $data );
	wp_send_json_success( array( 'id' => $id ) );
}
add_action( 'wp_ajax_ulgen_submit', 'ulgen_handle_lead' );
add_action( 'wp_ajax_nopriv_ulgen_submit', 'ulgen_handle_lead' );

/* ---------- Yönetim ekranı ---------- */

add_filter(
	'manage_ulgen_talep_posts_columns',
	function () {
		return array(
			'cb'           => '<input type="checkbox" />',
			'title'        => __( 'Talep', 'ulgen' ),
			'ulgen_type'   => __( 'Tür', 'ulgen' ),
			'ulgen_status' => __( 'Durum', 'ulgen' ),
			'ulgen_tel'    => __( 'Telefon', 'ulgen' ),
			'ulgen_mail'   => __( 'E-posta', 'ulgen' ),
			'ulgen_topic'  => __( 'Konu', 'ulgen' ),
			'date'         => __( 'Tarih', 'ulgen' ),
		);
	}
);

add_action(
	'manage_ulgen_talep_posts_custom_column',
	function ( $col, $id ) {
		$d = (array) get_post_meta( $id, '_lead_data', true );
		switch ( $col ) {
			case 'ulgen_type':
				$t = ulgen_lead_types();
				$k = get_post_meta( $id, '_lead_type', true );
				echo esc_html( isset( $t[ $k ] ) ? $t[ $k ] : $k );
				break;
			case 'ulgen_status':
				$s = ulgen_lead_statuses();
				$k = get_post_meta( $id, '_lead_status', true );
				echo esc_html( isset( $s[ $k ] ) ? $s[ $k ] : $s['yeni'] );
				break;
			case 'ulgen_tel':
				if ( ! empty( $d['tel'] ) ) {
					echo '<a href="tel:' . esc_attr( preg_replace( '/[^\d+]/', '', $d['tel'] ) ) . '">' . esc_html( $d['tel'] ) . '</a>';
				}
				break;
			case 'ulgen_mail':
				if ( ! empty( $d['mail'] ) ) {
					echo '<a href="mailto:' . esc_attr( $d['mail'] ) . '">' . esc_html( $d['mail'] ) . '</a>';
				}
				break;
			case 'ulgen_topic':
				echo esc_html( trim( ( isset( $d['topic'] ) ? $d['topic'] : '' ) . ( ! empty( $d['plan'] ) ? ' · ' . $d['plan'] : '' ) ) );
				break;
		}
	},
	10,
	2
);

/** Türe göre filtre. */
add_action(
	'restrict_manage_posts',
	function ( $post_type ) {
		if ( 'ulgen_talep' !== $post_type ) {
			return;
		}
		$cur = isset( $_GET['lead_type'] ) ? sanitize_key( wp_unslash( $_GET['lead_type'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		echo '<select name="lead_type"><option value="">' . esc_html__( 'Tüm türler', 'ulgen' ) . '</option>';
		foreach ( ulgen_lead_types() as $k => $v ) {
			printf( '<option value="%s" %s>%s</option>', esc_attr( $k ), selected( $cur, $k, false ), esc_html( $v ) );
		}
		echo '</select>';
	}
);
add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( is_admin() && $q->is_main_query() && 'ulgen_talep' === $q->get( 'post_type' ) && ! empty( $_GET['lead_type'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$q->set( 'meta_key', '_lead_type' ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			$q->set( 'meta_value', sanitize_key( wp_unslash( $_GET['lead_type'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		}
	}
);

/** Talep ayrıntısı ve durum kutusu. */
add_action(
	'add_meta_boxes_ulgen_talep',
	function () {
		add_meta_box(
			'ulgen_lead',
			__( 'Talep ayrıntıları', 'ulgen' ),
			function ( $post ) {
				$d = (array) get_post_meta( $post->ID, '_lead_data', true );
				wp_nonce_field( 'ulgen_lead_status', 'ulgen_lead_nonce' );
				echo '<table class="widefat striped"><tbody>';
				foreach ( ulgen_lead_fields() as $k => $label ) {
					if ( empty( $d[ $k ] ) ) {
						continue;
					}
					echo '<tr><th style="width:200px">' . esc_html( $label ) . '</th><td>' . nl2br( esc_html( $d[ $k ] ) ) . '</td></tr>';
				}
				echo '</tbody></table>';
				$cur = get_post_meta( $post->ID, '_lead_status', true );
				echo '<p><label><strong>' . esc_html__( 'Durum', 'ulgen' ) . '</strong> <select name="ulgen_lead_status">';
				foreach ( ulgen_lead_statuses() as $k => $v ) {
					printf( '<option value="%s" %s>%s</option>', esc_attr( $k ), selected( $cur, $k, false ), esc_html( $v ) );
				}
				echo '</select></label></p>';
				if ( ! empty( $d['tel'] ) ) {
					$wa = preg_replace( '/\D/', '', $d['tel'] );
					if ( 0 === strpos( $wa, '0' ) ) {
						$wa = '9' . $wa;
					}
					echo '<p><a class="button" href="' . esc_url( 'https://wa.me/' . $wa ) . '" target="_blank" rel="noopener">' . esc_html__( 'WhatsApp ile yaz', 'ulgen' ) . '</a></p>';
				}
			},
			'ulgen_talep',
			'normal',
			'high'
		);
	}
);
add_action(
	'save_post_ulgen_talep',
	function ( $id ) {
		if ( ! isset( $_POST['ulgen_lead_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['ulgen_lead_nonce'] ) ), 'ulgen_lead_status' ) || ! current_user_can( 'edit_post', $id ) ) {
			return;
		}
		$s = isset( $_POST['ulgen_lead_status'] ) ? sanitize_key( wp_unslash( $_POST['ulgen_lead_status'] ) ) : 'yeni';
		if ( isset( ulgen_lead_statuses()[ $s ] ) ) {
			update_post_meta( $id, '_lead_status', $s );
		}
	}
);

/** CSV dışa aktarma. */
add_action(
	'admin_post_ulgen_export',
	function () {
		if ( ! current_user_can( 'edit_posts' ) || ! check_admin_referer( 'ulgen_export' ) ) {
			wp_die( esc_html__( 'Yetkiniz yok.', 'ulgen' ) );
		}
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=ulgen-talepler-' . gmdate( 'Y-m-d' ) . '.csv' );
		$out = fopen( 'php://output', 'w' );
		fwrite( $out, "\xEF\xBB\xBF" ); // Excel için UTF-8 BOM.
		$fields = ulgen_lead_fields();
		fputcsv( $out, array_merge( array( 'Tarih', 'Tür', 'Durum' ), array_values( $fields ) ), ';' );
		$types = ulgen_lead_types();
		$st    = ulgen_lead_statuses();
		foreach ( get_posts( array( 'post_type' => 'ulgen_talep', 'numberposts' => -1, 'post_status' => 'any' ) ) as $p ) {
			$d   = (array) get_post_meta( $p->ID, '_lead_data', true );
			$t   = get_post_meta( $p->ID, '_lead_type', true );
			$s   = get_post_meta( $p->ID, '_lead_status', true );
			$row = array( get_the_date( 'Y-m-d H:i', $p ), isset( $types[ $t ] ) ? $types[ $t ] : $t, isset( $st[ $s ] ) ? $st[ $s ] : $s );
			foreach ( array_keys( $fields ) as $k ) {
				$row[] = isset( $d[ $k ] ) ? $d[ $k ] : '';
			}
			fputcsv( $out, $row, ';' );
		}
		fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
		exit;
	}
);

/**
 * WhatsApp bildirimi (CallMeBot). Numara ve API anahtarı Özelleştir → Talep bildirimleri'nden girilir.
 *
 * @param string $title Talep başlığı.
 * @param array  $data  Talep alanları.
 */
function ulgen_whatsapp_notify( $title, $data ) {
	$phone = preg_replace( '/\D/', '', ulgen_opt( 'wa_notify_phone' ) );
	$key   = trim( (string) ulgen_opt( 'wa_notify_key' ) );
	if ( ! $phone || ! $key ) {
		return;
	}
	$parts = array( '🔔 ' . $title );
	foreach ( array( 'tel', 'mail', 'topic', 'plan', 'when' ) as $k ) {
		if ( ! empty( $data[ $k ] ) ) {
			$parts[] = $data[ $k ];
		}
	}
	$url = add_query_arg(
		array(
			'phone'  => $phone,
			'text'   => rawurlencode( implode( "\n", $parts ) ),
			'apikey' => rawurlencode( $key ),
		),
		'https://api.callmebot.com/whatsapp.php'
	);
	wp_remote_get( $url, array( 'timeout' => 5, 'blocking' => false ) );
}

/**
 * İsteğe bağlı webhook (Zapier, Make, n8n, Twilio/WhatsApp Cloud API akışları için).
 */
function ulgen_webhook_notify( $id, $type, $data ) {
	$hook = esc_url_raw( ulgen_opt( 'notify_webhook' ) );
	if ( ! $hook ) {
		return;
	}
	wp_remote_post(
		$hook,
		array(
			'timeout'  => 5,
			'blocking' => false,
			'headers'  => array( 'Content-Type' => 'application/json' ),
			'body'     => wp_json_encode( array( 'id' => $id, 'type' => $type, 'data' => $data, 'site' => home_url() ) ),
		)
	);
}

/**
 * Talep sahibine otomatik yanıt.
 *
 * @param array $data Talep alanları.
 */
function ulgen_auto_reply( $data ) {
	if ( '1' !== ulgen_opt( 'auto_reply' ) || ! is_email( $data['mail'] ) ) {
		return;
	}
	$map  = array(
		'{ad}'      => $data['name'],
		'{firma}'   => $data['co'],
		'{konu}'    => $data['topic'] ? $data['topic'] : __( 'bilgi', 'ulgen' ),
		'{telefon}' => ulgen_opt( 'phone' ),
	);
	$subj = strtr( (string) ulgen_opt( 'auto_reply_subject' ), $map );
	$body = strtr( (string) ulgen_opt( 'auto_reply_body' ), $map );
	wp_mail( $data['mail'], $subj, $body, array( 'Reply-To: ' . ulgen_notify_email() ) );
}

/** WordPress Başlangıç ekranına son talepler kutusu. */
add_action(
	'wp_dashboard_setup',
	function () {
		if ( ! current_user_can( 'edit_posts' ) ) {
			return;
		}
		wp_add_dashboard_widget(
			'ulgen_leads_widget',
			__( 'Ülgen — son talepler', 'ulgen' ),
			function () {
				$leads = get_posts( array( 'post_type' => 'ulgen_talep', 'numberposts' => 6, 'post_status' => 'any' ) );
				if ( ! $leads ) {
					echo '<p>' . esc_html__( 'Henüz talep yok.', 'ulgen' ) . '</p>';
					return;
				}
				$st = ulgen_lead_statuses();
				echo '<ul>';
				foreach ( $leads as $l ) {
					$s = get_post_meta( $l->ID, '_lead_status', true );
					echo '<li><a href="' . esc_url( get_edit_post_link( $l->ID ) ) . '">' . esc_html( $l->post_title ) . '</a> <span style="color:#646970">· ' . esc_html( ( isset( $st[ $s ] ) ? $st[ $s ] : '' ) . ' · ' . human_time_diff( get_post_time( 'U', true, $l ) ) ) . '</span></li>';
				}
				echo '</ul><p><a class="button" href="' . esc_url( admin_url( 'edit.php?post_type=ulgen_talep' ) ) . '">' . esc_html__( 'Tüm talepler', 'ulgen' ) . '</a></p>';
			}
		);
	}
);
