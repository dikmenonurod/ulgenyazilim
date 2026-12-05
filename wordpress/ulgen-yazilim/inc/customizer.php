<?php
/**
 * Görünüm → Özelleştir ayarları.
 *
 * @package Ulgen
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'customize_register',
	function ( WP_Customize_Manager $wp ) {
		$d = ulgen_defaults();

		$wp->add_panel( 'ulgen', array( 'title' => __( 'Ülgen Yazılım', 'ulgen' ), 'priority' => 20 ) );

		$sections = array(
			'ulgen_contact' => array(
				__( 'İletişim ve kartvizit', 'ulgen' ),
				array(
					'brand_tagline' => array( __( 'Logo altı yazı', 'ulgen' ), 'text' ),
					'phone'         => array( __( 'Telefon (görünen)', 'ulgen' ), 'text' ),
					'whatsapp'      => array( __( 'WhatsApp numarası (ülke koduyla, örn. 905537314404)', 'ulgen' ), 'text' ),
					'email'         => array( __( 'E-posta', 'ulgen' ), 'text' ),
					'address'       => array( __( 'Adres', 'ulgen' ), 'text' ),
					'city'          => array( __( 'Şehir', 'ulgen' ), 'text' ),
					'header_cta'    => array( __( 'Üst menü buton yazısı', 'ulgen' ), 'text' ),
				),
			),
			'ulgen_notify'  => array(
				__( 'Talep bildirimleri (e-posta ve WhatsApp)', 'ulgen' ),
				array(
					'notify_email'    => array( __( 'Bildirim e-postası', 'ulgen' ), 'text' ),
					'wa_notify_phone' => array( __( 'WhatsApp bildirimi gidecek numara (ülke koduyla, örn. 905537314404)', 'ulgen' ), 'text' ),
					'wa_notify_key'   => array( __( 'CallMeBot API anahtarı (WhatsApp bildirimi için; nasıl alınır: Ülgen Yazılım → Kontrol paneli)', 'ulgen' ), 'text' ),
					'notify_webhook'  => array( __( 'İsteğe bağlı webhook adresi (Zapier, Make, n8n…)', 'ulgen' ), 'text' ),
				),
			),
			'ulgen_hero'    => array(
				__( 'Giriş (hero) alanı', 'ulgen' ),
				array(
					'hero_tag'     => array( __( 'Üst etiket', 'ulgen' ), 'text' ),
					'hero_title'   => array( __( 'Başlık', 'ulgen' ), 'textarea' ),
					'hero_lead'    => array( __( 'Açıklama', 'ulgen' ), 'textarea' ),
					'hero_btn1'    => array( __( '1. buton', 'ulgen' ), 'text' ),
					'hero_btn2'    => array( __( '2. buton', 'ulgen' ), 'text' ),
					'stat1_num'    => array( __( '1. sayaç değeri', 'ulgen' ), 'text' ),
					'stat1_suffix' => array( __( '1. sayaç eki', 'ulgen' ), 'text' ),
					'stat1_label'  => array( __( '1. sayaç açıklaması', 'ulgen' ), 'text' ),
					'stat2_label'  => array( __( '2. sayaç (referans sayısı) açıklaması', 'ulgen' ), 'text' ),
					'stat3_label'  => array( __( '3. sayaç (çözüm sayısı) açıklaması', 'ulgen' ), 'text' ),
				),
			),
			'ulgen_about'   => array(
				__( 'Hakkımızda ve kurucu', 'ulgen' ),
				array(
					'about_title'   => array( __( 'Hakkımızda başlığı', 'ulgen' ), 'textarea' ),
					'about_p1'      => array( __( '1. paragraf (<strong> kullanılabilir)', 'ulgen' ), 'textarea' ),
					'about_p2'      => array( __( '2. paragraf', 'ulgen' ), 'textarea' ),
					'pill1_title'   => array( __( '1. kutu başlığı', 'ulgen' ), 'text' ),
					'pill1_text'    => array( __( '1. kutu metni', 'ulgen' ), 'textarea' ),
					'pill2_title'   => array( __( '2. kutu başlığı', 'ulgen' ), 'text' ),
					'pill2_text'    => array( __( '2. kutu metni', 'ulgen' ), 'textarea' ),
					'founder_name'  => array( __( 'Kurucu adı', 'ulgen' ), 'text' ),
					'founder_title' => array( __( 'Kurucu unvanı', 'ulgen' ), 'text' ),
					'founder_sub'   => array( __( 'Kurucu alt satırı', 'ulgen' ), 'text' ),
					'founder_photo' => array( __( 'Kurucu fotoğrafı', 'ulgen' ), 'image' ),
					'founder_q1'    => array( __( '1. alıntı', 'ulgen' ), 'textarea' ),
					'founder_q2'    => array( __( '2. alıntı', 'ulgen' ), 'textarea' ),
					'founder_chips' => array( __( 'Uzmanlık etiketleri (virgülle)', 'ulgen' ), 'textarea' ),
				),
			),
			'ulgen_sales'   => array(
				__( 'Paketler, hizmetler ve formlar', 'ulgen' ),
				array(
					'trial_text'           => array( __( 'Ücretsiz deneme şeridi (<b> kullanılabilir)', 'ulgen' ), 'textarea' ),
					'saas_slots'           => array( __( 'Randevu saatleri (virgülle)', 'ulgen' ), 'text' ),
					'form_options'         => array( __( 'İletişim formu konu seçenekleri (her satıra bir)', 'ulgen' ), 'textarea' ),
					'svc_note_egitim'      => array( __( 'Hizmet notu: Eğitimler', 'ulgen' ), 'textarea' ),
					'svc_note_danismanlik' => array( __( 'Hizmet notu: Danışmanlık', 'ulgen' ), 'textarea' ),
					'svc_note_web'         => array( __( 'Hizmet notu: Web', 'ulgen' ), 'textarea' ),
					'svc_note_sosyal'      => array( __( 'Hizmet notu: Sosyal medya', 'ulgen' ), 'textarea' ),
					'svc_note_otel'        => array( __( 'Hizmet notu: Otel & POS', 'ulgen' ), 'textarea' ),
				),
			),
			'ulgen_footer'  => array(
				__( 'Alt bilgi', 'ulgen' ),
				array(
					'footer_about' => array( __( 'Alt bilgi tanıtım metni', 'ulgen' ), 'textarea' ),
					'footer_copy'  => array( __( 'Telif satırı', 'ulgen' ), 'text' ),
				),
			),
		);

		$prio = 10;
		foreach ( $sections as $sid => $sec ) {
			$wp->add_section( $sid, array( 'title' => $sec[0], 'panel' => 'ulgen', 'priority' => $prio++ ) );
			foreach ( $sec[1] as $key => $f ) {
				$setting = 'ulgen_' . $key;
				$is_html = in_array( $key, array( 'about_p1', 'trial_text' ), true );
				$wp->add_setting(
					$setting,
					array(
						'default'           => isset( $d[ $key ] ) ? $d[ $key ] : '',
						'sanitize_callback' => 'image' === $f[1] ? 'esc_url_raw' : ( $is_html ? 'wp_kses_post' : ( 'textarea' === $f[1] ? 'sanitize_textarea_field' : 'sanitize_text_field' ) ),
					)
				);
				if ( 'image' === $f[1] ) {
					$wp->add_control( new WP_Customize_Image_Control( $wp, $setting, array( 'label' => $f[0], 'section' => $sid ) ) );
				} else {
					$wp->add_control( $setting, array( 'label' => $f[0], 'section' => $sid, 'type' => $f[1] ) );
				}
			}
		}
	}
);
