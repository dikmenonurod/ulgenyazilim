<?php
/**
 * İçerik türleri (çözümler, segmentler, paketler, hizmetler, eğitimler, tarihçe, referanslar)
 * ve tek bir genel alan (meta box) sistemi.
 *
 * @package Ulgen
 */

defined( 'ABSPATH' ) || exit;

/** Çözüm kategorileri. */
function ulgen_solution_categories() {
	return apply_filters(
		'ulgen_solution_categories',
		array(
			'insaat' => __( 'İnşaat', 'ulgen' ),
			'otel'   => __( 'Otel & Turizm', 'ulgen' ),
			'web'    => __( 'Web & E-Ticaret', 'ulgen' ),
			'agile'  => __( 'Agile & Jira', 'ulgen' ),
			'sosyal' => __( 'Sosyal Medya', 'ulgen' ),
			'erp'    => __( 'ERP & Otomasyon', 'ulgen' ),
		)
	);
}

/** Hizmet fiyat kategorileri. */
function ulgen_service_categories() {
	return apply_filters(
		'ulgen_service_categories',
		array(
			'egitim'      => __( 'Agile & Jira eğitimleri', 'ulgen' ),
			'danismanlik' => __( 'Agile dönüşüm & Jira', 'ulgen' ),
			'web'         => __( 'Web & e-ticaret', 'ulgen' ),
			'sosyal'      => __( 'Sosyal medya', 'ulgen' ),
			'otel'        => __( 'Otel & POS', 'ulgen' ),
		)
	);
}

/** SaaS segmentleri (Segmentler içerik türünden). */
function ulgen_segment_choices() {
	$out = array();
	foreach ( get_posts( array( 'post_type' => 'ulgen_segment', 'numberposts' => -1, 'orderby' => 'menu_order', 'order' => 'ASC', 'post_status' => 'publish' ) ) as $p ) {
		$out[ $p->post_name ] = $p->post_title;
	}
	return $out;
}

/**
 * İçerik türleri ve alanları.
 * Alan türleri: text, textarea, lines (her satıra bir), url, number, date, time, select, checkbox.
 */
function ulgen_types() {
	return array(
		'ulgen_cozum'    => array(
			'plural'   => __( 'Çözümler', 'ulgen' ),
			'singular' => __( 'Çözüm', 'ulgen' ),
			'icon'     => 'dashicons-screenoptions',
			'title'    => __( 'Çözüm / proje adı', 'ulgen' ),
			'fields'   => array(
				'cat'      => array( __( 'Kategori', 'ulgen' ), 'select', 'ulgen_solution_categories' ),
				'icon'     => array( __( 'Simge', 'ulgen' ), 'select', array( 'build' => 'Bina', 'hotel' => 'Otel', 'cart' => 'Sepet', 'gear' => 'Dişli', 'loop' => 'Döngü', 'flow' => 'Akış', 'mega' => 'Megafon' ) ),
				'desc'     => array( __( 'Kısa açıklama', 'ulgen' ), 'textarea' ),
				'tech'     => array( __( 'Teknoloji etiketleri (virgülle)', 'ulgen' ), 'text' ),
				'demoUrl'  => array( __( 'Canlı demo adresi (boşsa "Kapsamı gör" görünür)', 'ulgen' ), 'url' ),
				'form'     => array( __( 'İletişim formunda seçilecek konu', 'ulgen' ), 'text' ),
				'features' => array( __( 'Kapsam ve kazanımlar (her satıra bir)', 'ulgen' ), 'lines' ),
				'scenario' => array( __( 'Örnek kullanım senaryosu', 'ulgen' ), 'textarea' ),
			),
		),
		'ulgen_segment'  => array(
			'plural'   => __( 'SaaS Segmentleri', 'ulgen' ),
			'singular' => __( 'Segment', 'ulgen' ),
			'icon'     => 'dashicons-groups',
			'title'    => __( 'Segment adı (örn. Taşeron)', 'ulgen' ),
			'fields'   => array(
				'desc'    => array( __( 'Açıklama', 'ulgen' ), 'textarea' ),
				'demoUrl' => array( __( 'Segment demo adresi', 'ulgen' ), 'url' ),
				'example' => array( __( 'Örnek proje', 'ulgen' ), 'textarea' ),
			),
		),
		'ulgen_paket'    => array(
			'plural'   => __( 'SaaS Paketleri', 'ulgen' ),
			'singular' => __( 'Paket', 'ulgen' ),
			'icon'     => 'dashicons-tag',
			'title'    => __( 'Paket adı (örn. Profesyonel)', 'ulgen' ),
			'fields'   => array(
				'segment'  => array( __( 'Segment', 'ulgen' ), 'select', 'ulgen_segment_choices' ),
				'who'      => array( __( 'Kimin için', 'ulgen' ), 'text' ),
				'monthly'  => array( __( 'Aylık fiyat (₺, KDV hariç)', 'ulgen' ), 'number' ),
				'features' => array( __( 'Özellikler (her satıra bir)', 'ulgen' ), 'lines' ),
				'top'      => array( __( 'Premium üyelik olarak öne çıkar', 'ulgen' ), 'checkbox' ),
			),
		),
		'ulgen_hizmet'   => array(
			'plural'   => __( 'Hizmet Fiyatları', 'ulgen' ),
			'singular' => __( 'Hizmet', 'ulgen' ),
			'icon'     => 'dashicons-money-alt',
			'title'    => __( 'Hizmet / paket adı', 'ulgen' ),
			'fields'   => array(
				'kategori' => array( __( 'Kategori', 'ulgen' ), 'select', 'ulgen_service_categories' ),
				'price'    => array( __( 'Fiyat (₺, KDV hariç)', 'ulgen' ), 'number' ),
				'unit'     => array( __( 'Birim (örn. kişi · 2 gün)', 'ulgen' ), 'text' ),
				'features' => array( __( 'Kapsam (her satıra bir)', 'ulgen' ), 'lines' ),
				'cta'      => array( __( 'Buton', 'ulgen' ), 'select', array( 'teklif' => 'Teklif al (iletişim formu)', 'randevu' => 'Görüşme randevusu', 'egitim' => 'Takvimden kayıt ol', 'trial' => '14 gün ücretsiz dene' ) ),
				'form'     => array( __( 'Teklif formunda seçilecek konu', 'ulgen' ), 'text' ),
				'seg'      => array( __( 'Deneme için ürün kodu (örn. otel)', 'ulgen' ), 'text' ),
			),
		),
		'ulgen_egitim'   => array(
			'plural'   => __( 'Eğitim Takvimi', 'ulgen' ),
			'singular' => __( 'Eğitim', 'ulgen' ),
			'icon'     => 'dashicons-calendar-alt',
			'title'    => __( 'Eğitim adı', 'ulgen' ),
			'fields'   => array(
				'desc'   => array( __( 'Kısa açıklama', 'ulgen' ), 'textarea' ),
				'date'   => array( __( 'Tarih', 'ulgen' ), 'date' ),
				'time'   => array( __( 'Başlangıç saati', 'ulgen' ), 'time' ),
				'hours'  => array( __( 'Takvim süresi (saat)', 'ulgen' ), 'number' ),
				'dur'    => array( __( 'Süre yazısı (örn. 2 gün · 14 saat)', 'ulgen' ), 'text' ),
				'format' => array( __( 'Format', 'ulgen' ), 'select', array( 'Online' => 'Online', 'Kurum içi yüz yüze' => 'Kurum içi yüz yüze', 'Ordu – yüz yüze' => 'Ordu – yüz yüze' ) ),
				'seats'  => array( __( 'Kontenjan', 'ulgen' ), 'number' ),
				'price'  => array( __( 'Kişi başı fiyat (₺)', 'ulgen' ), 'number' ),
			),
		),
		'ulgen_tarihce'  => array(
			'plural'   => __( 'Tarihçe', 'ulgen' ),
			'singular' => __( 'Kilometre taşı', 'ulgen' ),
			'icon'     => 'dashicons-backup',
			'title'    => __( 'Dönem başlığı', 'ulgen' ),
			'fields'   => array(
				'y' => array( __( 'Yıl / dönem (örn. 2012–2019)', 'ulgen' ), 'text' ),
				's' => array( __( 'Kısa etiket', 'ulgen' ), 'text' ),
				'd' => array( __( 'Açıklama', 'ulgen' ), 'textarea' ),
				'h' => array( __( 'Öne çıkanlar (her satıra bir)', 'ulgen' ), 'lines' ),
			),
		),
		'ulgen_referans' => array(
			'plural'   => __( 'Referanslar', 'ulgen' ),
			'singular' => __( 'Referans', 'ulgen' ),
			'icon'     => 'dashicons-awards',
			'title'    => __( 'Kurum adı', 'ulgen' ),
			'thumb'    => true,
			'fields'   => array(
				'k'        => array( __( 'İş alanı etiketi', 'ulgen' ), 'text' ),
				'd'        => array( __( 'Açıklama', 'ulgen' ), 'textarea' ),
				'tags'     => array( __( 'Etiketler (virgülle)', 'ulgen' ), 'text' ),
				'logo_url' => array( __( 'Logo adresi (öne çıkan görsel yoksa kullanılır)', 'ulgen' ), 'url' ),
				'wide'     => array( __( 'Geniş kart', 'ulgen' ), 'checkbox' ),
			),
		),
	);
}

add_action(
	'init',
	function () {
		foreach ( ulgen_types() as $type => $c ) {
			$supports = array( 'title', 'page-attributes' );
			if ( ! empty( $c['thumb'] ) ) {
				$supports[] = 'thumbnail';
			}
			register_post_type(
				$type,
				array(
					'labels'       => array(
						'name'               => $c['plural'],
						'singular_name'      => $c['singular'],
						'menu_name'          => $c['plural'],
						'all_items'          => $c['plural'],
						/* translators: %s: içerik adı */
						'add_new_item'       => sprintf( __( 'Yeni %s ekle', 'ulgen' ), $c['singular'] ),
						'add_new'            => __( 'Yeni ekle', 'ulgen' ),
						/* translators: %s: içerik adı */
						'edit_item'          => sprintf( __( '%s düzenle', 'ulgen' ), $c['singular'] ),
						'not_found'          => __( 'Kayıt bulunamadı', 'ulgen' ),
						'featured_image'     => __( 'Logo', 'ulgen' ),
						'set_featured_image' => __( 'Logo seç', 'ulgen' ),
					),
					'public'       => false,
					'show_ui'      => true,
					'show_in_menu' => 'ulgen-yazilim',
					'show_in_rest' => false,
					'hierarchical' => false,
					'supports'     => $supports,
					'menu_icon'    => $c['icon'],
				)
			);
		}
	}
);

/** Başlık alanı yer tutucusu. */
add_filter(
	'enter_title_here',
	function ( $text, $post ) {
		$t = ulgen_types();
		return isset( $t[ $post->post_type ] ) ? $t[ $post->post_type ]['title'] : $text;
	},
	10,
	2
);

/** Alan seçeneklerini (dizi ya da fonksiyon adı) çözer. */
function ulgen_field_choices( $f ) {
	if ( ! isset( $f[2] ) ) {
		return array();
	}
	return is_callable( $f[2] ) ? call_user_func( $f[2] ) : (array) $f[2];
}

/** Meta değeri. */
function ulgen_meta( $post_id, $key ) {
	return get_post_meta( $post_id, '_u_' . $key, true );
}

add_action(
	'add_meta_boxes',
	function () {
		foreach ( ulgen_types() as $type => $c ) {
			add_meta_box(
				'ulgen_fields',
				/* translators: %s: içerik adı */
				sprintf( __( '%s bilgileri', 'ulgen' ), $c['singular'] ),
				'ulgen_render_fields',
				$type,
				'normal',
				'high'
			);
		}
	}
);

/**
 * Alan kutusunu çizer.
 *
 * @param WP_Post $post Yazı.
 */
function ulgen_render_fields( $post ) {
	$types = ulgen_types();
	$c     = $types[ $post->post_type ];
	wp_nonce_field( 'ulgen_save_fields', 'ulgen_fields_nonce' );
	echo '<table class="form-table" role="presentation"><tbody>';
	foreach ( $c['fields'] as $key => $f ) {
		$id  = 'ulgen_f_' . $key;
		$val = ulgen_meta( $post->ID, $key );
		echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $f[0] ) . '</label></th><td>';
		switch ( $f[1] ) {
			case 'textarea':
			case 'lines':
				printf( '<textarea class="large-text" rows="%d" id="%s" name="ulgen_f[%s]">%s</textarea>', 'lines' === $f[1] ? 5 : 3, esc_attr( $id ), esc_attr( $key ), esc_textarea( $val ) );
				break;
			case 'select':
				printf( '<select id="%s" name="ulgen_f[%s]">', esc_attr( $id ), esc_attr( $key ) );
				foreach ( ulgen_field_choices( $f ) as $k => $label ) {
					printf( '<option value="%s" %s>%s</option>', esc_attr( $k ), selected( $val, $k, false ), esc_html( $label ) );
				}
				echo '</select>';
				break;
			case 'checkbox':
				printf( '<label><input type="checkbox" id="%s" name="ulgen_f[%s]" value="1" %s> %s</label>', esc_attr( $id ), esc_attr( $key ), checked( $val, '1', false ), esc_html__( 'Evet', 'ulgen' ) );
				break;
			default:
				$type = in_array( $f[1], array( 'url', 'number', 'date', 'time' ), true ) ? $f[1] : 'text';
				printf( '<input class="regular-text" type="%s" %s id="%s" name="ulgen_f[%s]" value="%s">', esc_attr( $type ), 'number' === $type ? 'step="any" min="0"' : '', esc_attr( $id ), esc_attr( $key ), esc_attr( $val ) );
		}
		echo '</td></tr>';
	}
	echo '</tbody></table><p class="description">' . esc_html__( 'Sıralama için sağdaki "Sayfa özellikleri → Sıra" alanını kullanın (küçük sayı önce gelir).', 'ulgen' ) . '</p>';
}

add_action(
	'save_post',
	function ( $post_id, $post ) {
		$types = ulgen_types();
		if ( ! isset( $types[ $post->post_type ] ) || ! isset( $_POST['ulgen_fields_nonce'] ) ) {
			return;
		}
		if ( ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['ulgen_fields_nonce'] ) ), 'ulgen_save_fields' ) || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$in = isset( $_POST['ulgen_f'] ) && is_array( $_POST['ulgen_f'] ) ? wp_unslash( $_POST['ulgen_f'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		foreach ( $types[ $post->post_type ]['fields'] as $key => $f ) {
			$raw = isset( $in[ $key ] ) ? $in[ $key ] : '';
			switch ( $f[1] ) {
				case 'textarea':
				case 'lines':
					$v = sanitize_textarea_field( $raw );
					break;
				case 'url':
					$v = esc_url_raw( $raw );
					break;
				case 'number':
					$v = '' === $raw ? '' : (string) floatval( $raw );
					break;
				case 'checkbox':
					$v = $raw ? '1' : '';
					break;
				default:
					$v = sanitize_text_field( $raw );
			}
			update_post_meta( $post_id, '_u_' . $key, $v );
		}
	},
	10,
	2
);

/** Liste ekranlarına sıra ve önemli alan sütunları. */
foreach ( array( 'ulgen_paket', 'ulgen_hizmet', 'ulgen_egitim', 'ulgen_cozum' ) as $ulgen_pt ) {
	add_filter(
		"manage_{$ulgen_pt}_posts_columns",
		function ( $cols ) {
			$new = array();
			foreach ( $cols as $k => $v ) {
				$new[ $k ] = $v;
				if ( 'title' === $k ) {
					$new['ulgen_info']  = __( 'Bilgi', 'ulgen' );
					$new['ulgen_order'] = __( 'Sıra', 'ulgen' );
				}
			}
			return $new;
		}
	);
	add_action(
		"manage_{$ulgen_pt}_posts_custom_column",
		function ( $col, $id ) {
			if ( 'ulgen_order' === $col ) {
				echo (int) get_post_field( 'menu_order', $id );
			}
			if ( 'ulgen_info' === $col ) {
				$pt = get_post_type( $id );
				if ( 'ulgen_paket' === $pt ) {
					echo esc_html( ulgen_meta( $id, 'segment' ) . ' · ₺' . number_format_i18n( (float) ulgen_meta( $id, 'monthly' ) ) . ' / ay' );
				} elseif ( 'ulgen_hizmet' === $pt ) {
					echo esc_html( ulgen_meta( $id, 'kategori' ) . ' · ₺' . number_format_i18n( (float) ulgen_meta( $id, 'price' ) ) );
				} elseif ( 'ulgen_egitim' === $pt ) {
					echo esc_html( ulgen_meta( $id, 'date' ) . ' ' . ulgen_meta( $id, 'time' ) . ' · ' . ulgen_meta( $id, 'format' ) );
				} else {
					echo esc_html( ulgen_meta( $id, 'cat' ) );
				}
			}
		},
		10,
		2
	);
}
