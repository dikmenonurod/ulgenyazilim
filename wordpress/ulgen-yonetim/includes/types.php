<?php
/**
 * İçerik türleri ve alan düzenleyicisi.
 * Alan türleri: text, textarea, list (satır ekle/sil/sırala), url, number, money, date, time, select, checkbox, image.
 *
 * @package UlgenYonetim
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

/** Paket segmentleri. */
function ulgen_segment_choices() {
	$out = array();
	foreach ( get_posts( array( 'post_type' => 'ulgen_segment', 'numberposts' => -1, 'orderby' => 'menu_order', 'order' => 'ASC', 'post_status' => array( 'publish', 'draft' ) ) ) as $p ) {
		$out[ $p->post_name ] = $p->post_title;
	}
	if ( ! $out ) {
		$out[''] = __( '— Önce "Paket Segmentleri"nden segment ekleyin —', 'ulgen' );
	}
	return $out;
}

/** İçerik türleri. */
function ulgen_types() {
	return array(
		'ulgen_cozum'    => array(
			'plural'   => __( 'Çözümler & Demolar', 'ulgen' ),
			'singular' => __( 'Çözüm', 'ulgen' ),
			'icon'     => 'dashicons-screenoptions',
			'title'    => __( 'Çözüm veya ürün adı (örn. YAPIOS / BuilderOS)', 'ulgen' ),
			'intro'    => __( 'Ana sayfadaki "Çözümler ve proje vitrini" kartları. Demo adresi girilirse karttaki "Canlı demoyu aç" düğmesi bu adrese gider.', 'ulgen' ),
			'fields'   => array(
				'cat'      => array( 'label' => __( 'Kategori', 'ulgen' ), 'type' => 'select', 'choices' => 'ulgen_solution_categories' ),
				'icon'     => array( 'label' => __( 'Simge', 'ulgen' ), 'type' => 'select', 'choices' => array( 'build' => 'Bina', 'hotel' => 'Otel', 'cart' => 'Alışveriş sepeti', 'gear' => 'Dişli / otomasyon', 'loop' => 'Döngü / Agile', 'flow' => 'İş akışı', 'mega' => 'Megafon / sosyal medya' ) ),
				'image'    => array( 'label' => __( 'Kart görseli (isteğe bağlı)', 'ulgen' ), 'type' => 'image', 'help' => __( 'Ekran görüntüsü veya ürün görseli. Önerilen 1200×700 px.', 'ulgen' ) ),
				'desc'     => array( 'label' => __( 'Kısa açıklama', 'ulgen' ), 'type' => 'textarea' ),
				'tech'     => array( 'label' => __( 'Teknoloji etiketleri', 'ulgen' ), 'type' => 'list', 'add' => __( 'Etiket ekle', 'ulgen' ) ),
				'demoUrl'  => array( 'label' => __( 'Canlı demo adresi', 'ulgen' ), 'type' => 'url', 'placeholder' => 'https://demo.ulgenyasilim.com.tr/...', 'help' => __( 'Boş bırakılırsa "Kapsamı gör" düğmesi çıkar.', 'ulgen' ) ),
				'form'     => array( 'label' => __( 'Teklif formunda seçilecek konu', 'ulgen' ), 'type' => 'text' ),
				'features' => array( 'label' => __( 'Kapsam ve kazanımlar', 'ulgen' ), 'type' => 'list', 'add' => __( 'Madde ekle', 'ulgen' ) ),
				'scenario' => array( 'label' => __( 'Örnek kullanım senaryosu', 'ulgen' ), 'type' => 'textarea' ),
			),
		),
		'ulgen_segment'  => array(
			'plural'   => __( 'Paket Segmentleri', 'ulgen' ),
			'singular' => __( 'Segment', 'ulgen' ),
			'icon'     => 'dashicons-groups',
			'title'    => __( 'Segment adı (örn. Taşeron, Müteahhit, Emlak sitesi)', 'ulgen' ),
			'intro'    => __( 'Fiyatlar bölümündeki sekmeler. Her segmentin paketlerini "SaaS Paketleri"nden ekleyin.', 'ulgen' ),
			'fields'   => array(
				'desc'    => array( 'label' => __( 'Açıklama', 'ulgen' ), 'type' => 'textarea' ),
				'demoUrl' => array( 'label' => __( 'Segment demo adresi', 'ulgen' ), 'type' => 'url', 'placeholder' => 'https://' ),
				'example' => array( 'label' => __( 'Örnek proje', 'ulgen' ), 'type' => 'textarea', 'help' => __( 'Örn. "24 daireli konut projesi, 14 aylık şantiye → Profesyonel paket, yıllık ₺69.900"', 'ulgen' ) ),
			),
		),
		'ulgen_paket'    => array(
			'plural'   => __( 'SaaS Paketleri', 'ulgen' ),
			'singular' => __( 'Paket', 'ulgen' ),
			'icon'     => 'dashicons-tag',
			'title'    => __( 'Paket adı (örn. Başlangıç, Profesyonel, Premium)', 'ulgen' ),
			'intro'    => __( 'Aylık fiyatı girin; yıllık fiyat otomatik hesaplanır (12 ay, 10 ay ücretine).', 'ulgen' ),
			'fields'   => array(
				'segment'  => array( 'label' => __( 'Segment', 'ulgen' ), 'type' => 'select', 'choices' => 'ulgen_segment_choices' ),
				'who'      => array( 'label' => __( 'Kimin için', 'ulgen' ), 'type' => 'text', 'placeholder' => __( 'Örn. Birden fazla iş yürüten ekipler', 'ulgen' ) ),
				'monthly'  => array( 'label' => __( 'Aylık fiyat', 'ulgen' ), 'type' => 'money', 'help' => __( 'TL, KDV hariç.', 'ulgen' ) ),
				'features' => array( 'label' => __( 'Paket özellikleri', 'ulgen' ), 'type' => 'list', 'add' => __( 'Özellik ekle', 'ulgen' ) ),
				'top'      => array( 'label' => __( 'Premium üyelik olarak öne çıkar', 'ulgen' ), 'type' => 'checkbox' ),
			),
		),
		'ulgen_hizmet'   => array(
			'plural'   => __( 'Hizmet & Eğitim Fiyatları', 'ulgen' ),
			'singular' => __( 'Hizmet', 'ulgen' ),
			'icon'     => 'dashicons-money-alt',
			'title'    => __( 'Hizmet veya paket adı (örn. Jira Nasıl Kullanılır? Atölye)', 'ulgen' ),
			'intro'    => __( '"Hizmetler" bölümündeki fiyat kartları. Kategori, kartın hangi sekmede görüneceğini belirler.', 'ulgen' ),
			'fields'   => array(
				'kategori' => array( 'label' => __( 'Kategori', 'ulgen' ), 'type' => 'select', 'choices' => 'ulgen_service_categories' ),
				'price'    => array( 'label' => __( 'Fiyat', 'ulgen' ), 'type' => 'money', 'help' => __( 'TL, KDV hariç.', 'ulgen' ) ),
				'unit'     => array( 'label' => __( 'Birim', 'ulgen' ), 'type' => 'text', 'placeholder' => __( 'Örn. kişi · 2 gün (14 saat)', 'ulgen' ) ),
				'features' => array( 'label' => __( 'Kapsam', 'ulgen' ), 'type' => 'list', 'add' => __( 'Madde ekle', 'ulgen' ) ),
				'cta'      => array( 'label' => __( 'Kart düğmesi', 'ulgen' ), 'type' => 'select', 'choices' => array( 'teklif' => __( 'Teklif al (iletişim formuna gider)', 'ulgen' ), 'randevu' => __( 'Görüşme randevusu', 'ulgen' ), 'egitim' => __( 'Takvimden kayıt ol', 'ulgen' ), 'trial' => __( '14 gün ücretsiz dene', 'ulgen' ) ) ),
				'form'     => array( 'label' => __( 'Teklif formunda seçilecek konu', 'ulgen' ), 'type' => 'text' ),
				'seg'      => array( 'label' => __( 'Ücretsiz deneme ürün kodu', 'ulgen' ), 'type' => 'text', 'help' => __( 'Yalnızca "14 gün ücretsiz dene" düğmesi için; örn. otel.', 'ulgen' ) ),
			),
		),
		'ulgen_egitim'   => array(
			'plural'   => __( 'Eğitim Takvimi', 'ulgen' ),
			'singular' => __( 'Eğitim', 'ulgen' ),
			'icon'     => 'dashicons-calendar-alt',
			'title'    => __( 'Eğitim adı', 'ulgen' ),
			'intro'    => __( 'Takvimdeki eğitimler. Kayıtlar "Talepler" altına düşer; kontenjan dolunca kayıt düğmesi kapanır.', 'ulgen' ),
			'fields'   => array(
				'desc'   => array( 'label' => __( 'Kısa açıklama', 'ulgen' ), 'type' => 'textarea' ),
				'date'   => array( 'label' => __( 'Tarih', 'ulgen' ), 'type' => 'date' ),
				'time'   => array( 'label' => __( 'Başlangıç saati', 'ulgen' ), 'type' => 'time' ),
				'hours'  => array( 'label' => __( 'Takvim süresi (saat)', 'ulgen' ), 'type' => 'number', 'help' => __( 'Google Takvim ve .ics etkinliğinin uzunluğu.', 'ulgen' ) ),
				'dur'    => array( 'label' => __( 'Süre yazısı', 'ulgen' ), 'type' => 'text', 'placeholder' => __( 'Örn. 2 gün · 14 saat', 'ulgen' ) ),
				'format' => array( 'label' => __( 'Format', 'ulgen' ), 'type' => 'select', 'choices' => array( 'Online' => 'Online', 'Kurum içi yüz yüze' => 'Kurum içi yüz yüze', 'Ordu – yüz yüze' => 'Ordu – yüz yüze' ) ),
				'seats'  => array( 'label' => __( 'Kontenjan', 'ulgen' ), 'type' => 'number' ),
				'price'  => array( 'label' => __( 'Kişi başı fiyat', 'ulgen' ), 'type' => 'money' ),
			),
		),
		'ulgen_tarihce'  => array(
			'plural'   => __( 'Tarihçe', 'ulgen' ),
			'singular' => __( 'Kilometre Taşı', 'ulgen' ),
			'icon'     => 'dashicons-backup',
			'title'    => __( 'Dönem başlığı', 'ulgen' ),
			'intro'    => __( '"2008\'den bugüne kilometre taşlarımız" bölümü.', 'ulgen' ),
			'fields'   => array(
				'y' => array( 'label' => __( 'Yıl / dönem', 'ulgen' ), 'type' => 'text', 'placeholder' => '2012–2019' ),
				's' => array( 'label' => __( 'Kısa etiket', 'ulgen' ), 'type' => 'text', 'placeholder' => __( 'Amadeus & turizm', 'ulgen' ) ),
				'd' => array( 'label' => __( 'Açıklama', 'ulgen' ), 'type' => 'textarea' ),
				'h' => array( 'label' => __( 'Öne çıkanlar', 'ulgen' ), 'type' => 'list', 'add' => __( 'Madde ekle', 'ulgen' ) ),
			),
		),
		'ulgen_referans' => array(
			'plural'   => __( 'Referanslar & Logolar', 'ulgen' ),
			'singular' => __( 'Referans', 'ulgen' ),
			'icon'     => 'dashicons-awards',
			'title'    => __( 'Kurum adı (örn. AYGAZ)', 'ulgen' ),
			'intro'    => __( 'Logo şeridi ve referans kartları. Logo yüklenmezse kurum adı yazı olarak görünür.', 'ulgen' ),
			'fields'   => array(
				'logo' => array( 'label' => __( 'Logo', 'ulgen' ), 'type' => 'image', 'help' => __( 'PNG, SVG veya WebP; şeffaf zeminli ve geniş logolar en iyi sonucu verir.', 'ulgen' ) ),
				'k'    => array( 'label' => __( 'İş alanı etiketi', 'ulgen' ), 'type' => 'text', 'placeholder' => __( 'Örn. Agile & süreç', 'ulgen' ) ),
				'd'    => array( 'label' => __( 'Yapılan iş', 'ulgen' ), 'type' => 'textarea' ),
				'tags' => array( 'label' => __( 'Etiketler', 'ulgen' ), 'type' => 'list', 'add' => __( 'Etiket ekle', 'ulgen' ) ),
				'url'  => array( 'label' => __( 'Kurumun web sitesi (isteğe bağlı)', 'ulgen' ), 'type' => 'url' ),
				'wide' => array( 'label' => __( 'Geniş kart olarak göster', 'ulgen' ), 'type' => 'checkbox' ),
			),
		),
	);
}

/** İçerik türlerini kaydeder. */
function ulgen_register_types() {
	foreach ( ulgen_types() as $type => $c ) {
		register_post_type(
			$type,
			array(
				'labels'       => array(
					'name'          => $c['plural'],
					'singular_name' => $c['singular'],
					'menu_name'     => $c['plural'],
					'all_items'     => $c['plural'],
					/* translators: %s: içerik adı */
					'add_new_item'  => sprintf( __( 'Yeni %s', 'ulgen' ), $c['singular'] ),
					'add_new'       => __( 'Yeni ekle', 'ulgen' ),
					/* translators: %s: içerik adı */
					'edit_item'     => sprintf( __( '%s düzenle', 'ulgen' ), $c['singular'] ),
					'not_found'     => __( 'Henüz kayıt yok. "Yeni ekle" ile başlayın veya Demo İçe Aktar\'ı kullanın.', 'ulgen' ),
					'search_items'  => __( 'Ara', 'ulgen' ),
				),
				'public'       => false,
				'show_ui'      => true,
				'show_in_menu' => 'ulgen-panel',
				'show_in_rest' => false,
				'supports'     => array( 'title', 'page-attributes' ),
				'menu_icon'    => $c['icon'],
			)
		);
	}
}
add_action( 'init', 'ulgen_register_types' );

add_filter(
	'enter_title_here',
	function ( $text, $post ) {
		$t = ulgen_types();
		return isset( $t[ $post->post_type ] ) ? $t[ $post->post_type ]['title'] : $text;
	},
	10,
	2
);

/** Alan seçenekleri. */
function ulgen_field_choices( $f ) {
	if ( empty( $f['choices'] ) ) {
		return array();
	}
	return is_string( $f['choices'] ) && is_callable( $f['choices'] ) ? call_user_func( $f['choices'] ) : (array) $f['choices'];
}

/** Meta değeri. */
function ulgen_meta( $post_id, $key ) {
	return get_post_meta( $post_id, '_u_' . $key, true );
}

add_action(
	'add_meta_boxes',
	function () {
		foreach ( ulgen_types() as $type => $c ) {
			add_meta_box( 'ulgen_fields', $c['singular'] . ' — ' . __( 'bilgiler', 'ulgen' ), 'ulgen_render_fields', $type, 'normal', 'high' );
		}
	}
);

/**
 * Alan düzenleyicisi.
 *
 * @param WP_Post $post Kayıt.
 */
function ulgen_render_fields( $post ) {
	$types = ulgen_types();
	$c     = $types[ $post->post_type ];
	wp_nonce_field( 'ulgen_save_fields', 'ulgen_fields_nonce' );
	if ( ! empty( $c['intro'] ) ) {
		echo '<p class="ulgen-intro">' . esc_html( $c['intro'] ) . '</p>';
	}
	echo '<div class="ulgen-fields">';
	foreach ( $c['fields'] as $key => $f ) {
		$id    = 'ulgen_f_' . $key;
		$name  = 'ulgen_f[' . $key . ']';
		$val   = ulgen_meta( $post->ID, $key );
		$wide  = in_array( $f['type'], array( 'textarea', 'list', 'image' ), true ) ? ' is-wide' : '';
		$ph    = isset( $f['placeholder'] ) ? $f['placeholder'] : '';
		echo '<div class="ulgen-field type-' . esc_attr( $f['type'] ) . esc_attr( $wide ) . '">';
		if ( 'checkbox' !== $f['type'] ) {
			echo '<label class="ulgen-label" for="' . esc_attr( $id ) . '">' . esc_html( $f['label'] ) . '</label>';
		}
		switch ( $f['type'] ) {
			case 'textarea':
				printf( '<textarea class="large-text" rows="3" id="%s" name="%s" placeholder="%s">%s</textarea>', esc_attr( $id ), esc_attr( $name ), esc_attr( $ph ), esc_textarea( $val ) );
				break;
			case 'list':
				$items = array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $val ) ) ) );
				echo '<ul class="ulgen-list" data-name="' . esc_attr( $name ) . '[]">';
				foreach ( $items ? $items : array( '' ) as $it ) {
					echo '<li><span class="ulgen-handle dashicons dashicons-menu" aria-hidden="true"></span><input type="text" class="regular-text" name="' . esc_attr( $name ) . '[]" value="' . esc_attr( $it ) . '"><button type="button" class="button-link ulgen-del" aria-label="' . esc_attr__( 'Sil', 'ulgen' ) . '"><span class="dashicons dashicons-trash"></span></button></li>';
				}
				echo '</ul><button type="button" class="button ulgen-add"><span class="dashicons dashicons-plus-alt2"></span> ' . esc_html( isset( $f['add'] ) ? $f['add'] : __( 'Ekle', 'ulgen' ) ) . '</button>';
				break;
			case 'select':
				printf( '<select id="%s" name="%s">', esc_attr( $id ), esc_attr( $name ) );
				foreach ( ulgen_field_choices( $f ) as $k => $label ) {
					printf( '<option value="%s" %s>%s</option>', esc_attr( $k ), selected( $val, $k, false ), esc_html( $label ) );
				}
				echo '</select>';
				break;
			case 'checkbox':
				printf( '<label class="ulgen-check"><input type="checkbox" id="%s" name="%s" value="1" %s> %s</label>', esc_attr( $id ), esc_attr( $name ), checked( $val, '1', false ), esc_html( $f['label'] ) );
				break;
			case 'image':
				$src = $val ? wp_get_attachment_image_url( (int) $val, 'medium' ) : '';
				echo '<div class="ulgen-image" data-title="' . esc_attr( $f['label'] ) . '">';
				echo '<input type="hidden" name="' . esc_attr( $name ) . '" value="' . esc_attr( $val ) . '">';
				echo '<div class="ulgen-image-prev">' . ( $src ? '<img src="' . esc_url( $src ) . '" alt="">' : '<span>' . esc_html__( 'Görsel seçilmedi', 'ulgen' ) . '</span>' ) . '</div>';
				echo '<button type="button" class="button button-primary ulgen-image-pick"><span class="dashicons dashicons-upload"></span> ' . esc_html__( 'Yükle / seç', 'ulgen' ) . '</button> ';
				echo '<button type="button" class="button ulgen-image-clear"' . ( $val ? '' : ' hidden' ) . '>' . esc_html__( 'Kaldır', 'ulgen' ) . '</button>';
				echo '</div>';
				break;
			case 'money':
				printf( '<div class="ulgen-money"><span>₺</span><input type="number" step="1" min="0" id="%s" name="%s" value="%s"></div>', esc_attr( $id ), esc_attr( $name ), esc_attr( $val ) );
				if ( 'monthly' === $key ) {
					echo '<p class="description ulgen-yearly" data-for="' . esc_attr( $id ) . '"></p>';
				}
				break;
			default:
				$type = in_array( $f['type'], array( 'url', 'number', 'date', 'time' ), true ) ? $f['type'] : 'text';
				printf( '<input class="regular-text" type="%s" %s id="%s" name="%s" value="%s" placeholder="%s">', esc_attr( $type ), 'number' === $type ? 'step="any" min="0"' : '', esc_attr( $id ), esc_attr( $name ), esc_attr( $val ), esc_attr( $ph ) );
		}
		if ( ! empty( $f['help'] ) ) {
			echo '<p class="description">' . esc_html( $f['help'] ) . '</p>';
		}
		echo '</div>';
	}
	echo '</div><p class="description ulgen-order-tip"><span class="dashicons dashicons-sort"></span> ' . esc_html__( 'Sıralama: sağdaki "Sayfa özellikleri → Sıra" (küçük sayı önce gelir). Taslağa alınan kayıtlar sitede görünmez.', 'ulgen' ) . '</p>';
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
			switch ( $f['type'] ) {
				case 'list':
					$v = implode( "\n", array_filter( array_map( 'sanitize_text_field', (array) $raw ) ) );
					break;
				case 'textarea':
					$v = sanitize_textarea_field( $raw );
					break;
				case 'url':
					$v = esc_url_raw( $raw );
					break;
				case 'number':
				case 'money':
					$v = '' === $raw ? '' : (string) floatval( $raw );
					break;
				case 'image':
					$v = $raw ? (string) absint( $raw ) : '';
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

/* ---------- Liste ekranları ---------- */

foreach ( array_keys( ulgen_types() ) as $ulgen_pt ) {
	add_filter(
		"manage_{$ulgen_pt}_posts_columns",
		function ( $cols ) use ( $ulgen_pt ) {
			$new = array();
			foreach ( $cols as $k => $v ) {
				if ( 'title' === $k && 'ulgen_referans' === $ulgen_pt ) {
					$new['ulgen_logo'] = __( 'Logo', 'ulgen' );
				}
				$new[ $k ] = $v;
				if ( 'title' === $k ) {
					$new['ulgen_info']  = __( 'Özet', 'ulgen' );
					$new['ulgen_order'] = __( 'Sıra', 'ulgen' );
				}
			}
			unset( $new['date'] );
			return $new;
		}
	);
	add_action(
		"manage_{$ulgen_pt}_posts_custom_column",
		'ulgen_list_column',
		10,
		2
	);
	add_filter(
		"manage_edit-{$ulgen_pt}_sortable_columns",
		function ( $c ) {
			$c['ulgen_order'] = 'menu_order';
			return $c;
		}
	);
}
unset( $ulgen_pt );

/** TL biçimi. */
function ulgen_money( $n ) {
	return '₺' . number_format( (float) $n, 0, ',', '.' );
}

/** Liste sütunları. */
function ulgen_list_column( $col, $id ) {
	if ( 'ulgen_order' === $col ) {
		echo (int) get_post_field( 'menu_order', $id );
		return;
	}
	if ( 'ulgen_logo' === $col ) {
		$img = ulgen_meta( $id, 'logo' );
		if ( $img ) {
			echo wp_get_attachment_image( (int) $img, 'medium', false, array( 'style' => 'max-height:38px;max-width:120px;width:auto;height:auto;object-fit:contain' ) );
		}
		return;
	}
	if ( 'ulgen_info' !== $col ) {
		return;
	}
	switch ( get_post_type( $id ) ) {
		case 'ulgen_paket':
			$segs = ulgen_segment_choices();
			$s    = ulgen_meta( $id, 'segment' );
			echo esc_html( ( isset( $segs[ $s ] ) ? $segs[ $s ] : $s ) . ' · ' . ulgen_money( ulgen_meta( $id, 'monthly' ) ) . ' / ay' . ( ulgen_meta( $id, 'top' ) ? ' · ★ Premium' : '' ) );
			break;
		case 'ulgen_hizmet':
			$cats = ulgen_service_categories();
			$k    = ulgen_meta( $id, 'kategori' );
			echo esc_html( ( isset( $cats[ $k ] ) ? $cats[ $k ] : $k ) . ' · ' . ulgen_money( ulgen_meta( $id, 'price' ) ) . ' / ' . ulgen_meta( $id, 'unit' ) );
			break;
		case 'ulgen_egitim':
			echo esc_html( ulgen_meta( $id, 'date' ) . ' ' . ulgen_meta( $id, 'time' ) . ' · ' . ulgen_meta( $id, 'format' ) . ' · ' . ulgen_training_taken( $id ) . '/' . (int) ulgen_meta( $id, 'seats' ) . ' kayıt' );
			break;
		case 'ulgen_cozum':
			$cats = ulgen_solution_categories();
			$k    = ulgen_meta( $id, 'cat' );
			echo esc_html( ( isset( $cats[ $k ] ) ? $cats[ $k ] : $k ) . ( ulgen_meta( $id, 'demoUrl' ) ? ' · demo var' : '' ) );
			break;
		case 'ulgen_segment':
			$n = count( get_posts( array( 'post_type' => 'ulgen_paket', 'numberposts' => -1, 'fields' => 'ids', 'meta_key' => '_u_segment', 'meta_value' => get_post_field( 'post_name', $id ) ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
			/* translators: %d: paket sayısı */
			echo esc_html( sprintf( __( '%d paket', 'ulgen' ), $n ) );
			break;
		case 'ulgen_tarihce':
			echo esc_html( ulgen_meta( $id, 'y' ) );
			break;
		case 'ulgen_referans':
			echo esc_html( ulgen_meta( $id, 'k' ) );
			break;
	}
}

/** Sıraya göre listele. */
add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( is_admin() && $q->is_main_query() && array_key_exists( (string) $q->get( 'post_type' ), ulgen_types() ) && ! $q->get( 'orderby' ) ) {
			$q->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'ASC' ) );
		}
	}
);

/* ---------- Kopyala ---------- */

add_filter(
	'post_row_actions',
	function ( $actions, $post ) {
		if ( array_key_exists( $post->post_type, ulgen_types() ) && current_user_can( 'edit_posts' ) ) {
			$actions['ulgen_dup'] = '<a href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=ulgen_duplicate&post=' . $post->ID ), 'ulgen_dup_' . $post->ID ) ) . '">' . esc_html__( 'Kopyala', 'ulgen' ) . '</a>';
		}
		return $actions;
	},
	10,
	2
);

add_action(
	'admin_post_ulgen_duplicate',
	function () {
		$id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0;
		if ( ! $id || ! current_user_can( 'edit_post', $id ) || ! check_admin_referer( 'ulgen_dup_' . $id ) ) {
			wp_die( esc_html__( 'Yetkiniz yok.', 'ulgen' ) );
		}
		$p   = get_post( $id );
		$new = wp_insert_post(
			array(
				'post_type'   => $p->post_type,
				'post_status' => 'draft',
				/* translators: %s: başlık */
				'post_title'  => sprintf( __( '%s (kopya)', 'ulgen' ), $p->post_title ),
				'menu_order'  => $p->menu_order + 1,
			)
		);
		foreach ( get_post_meta( $id ) as $k => $vals ) {
			if ( 0 === strpos( $k, '_u_' ) ) {
				update_post_meta( $new, $k, maybe_unserialize( $vals[0] ) );
			}
		}
		wp_safe_redirect( admin_url( 'post.php?post=' . $new . '&action=edit' ) );
		exit;
	}
);
