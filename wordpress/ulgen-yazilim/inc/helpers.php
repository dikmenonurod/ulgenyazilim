<?php
/**
 * Yardımcı fonksiyonlar ve varsayılan metinler.
 *
 * @package Ulgen
 */

defined( 'ABSPATH' ) || exit;

/**
 * Özelleştirici (Customizer) varsayılanları.
 */
function ulgen_defaults() {
	return array(
		'brand_tagline'  => "2008'den beri • Ordu",
		'phone'          => '+90 553 731 44 04',
		'whatsapp'       => '905537314404',
		'email'          => 'onur@ulgenyasilim.com.tr',
		'address'        => 'Selimiye Erkoçak Sok. No 39 Daire 1',
		'city'           => 'Ordu',
		'notify_email'   => 'dikmenonur@gmail.com',
		'wa_notify_phone' => '905537314404',
		'wa_notify_key'  => '',
		'notify_webhook' => '',
		'header_cta'     => 'Demo talep et',

		'hero_tag'       => "2008'den bu yana kurumsal yazılım ve Agile dönüşüm",
		'hero_title'     => 'Kurumsal yazılım, inşaat ve otel teknolojileri ile Agile dönüşüm',
		'hero_lead'      => 'Kurucumuz Onur Dikmen liderliğinde inşaat maliyet simülasyonu, otel ve POS sistemleri, Jira otomasyonları, Agile/Scrum eğitimleri, web ve e-ticaret çözümleriyle kurumların dijital dönüşümüne yön veriyoruz.',
		'hero_btn1'      => 'Projeleri ve demoları incele',
		'hero_btn2'      => 'Ücretsiz keşif görüşmesi planla',
		'stat1_num'      => '18',
		'stat1_suffix'   => '+ yıl',
		'stat1_label'    => "2008'den beri sektör tecrübesi",
		'stat2_label'    => 'Köklü kurumla iş birliği',
		'stat3_label'    => 'Uzmanlık ve çözüm alanı',

		'about_title'    => 'Mühendislik disiplinini çevik dönüşümle birleştiren teknoloji ortağınız',
		'about_p1'       => '<strong>Ülgen Yazılım</strong>, 2008 yılında işletmelerin karmaşık operasyonlarını sadeleştirmek, ölçülebilir kılmak ve dijital dönüşümlerine liderlik etmek için kuruldu. Yalnızca kod yazan bir yazılım evi değil; kurumların çalışma kültürünü çevikleştiren stratejik bir çözüm ortağıyız.',
		'about_p2'       => 'Amadeus ile edinilen yüksek ölçekli turizm teknolojileri deneyimini; inşaat maliyet simülasyonu yazılımları, otel ve POS otomasyonları, Aygaz, Petrol Ofisi ve İBB gibi kurumlarda yürütülen Agile/Scrum ve Jira dönüşüm danışmanlıklarıyla birleştiriyoruz.',
		'pill1_title'    => 'Sektöre özel derinlik',
		'pill1_text'     => 'Şantiye maliyetinden otel adisyonuna, sahadaki gerçek problemlere odaklı yazılımlar.',
		'pill2_title'    => 'Uçtan uca Agile & Jira',
		'pill2_text'     => 'Araç kullanımının ötesinde, sürdürülebilir Scrum kültürü ve otomasyon kurgusu.',

		'founder_name'   => 'Onur Dikmen',
		'founder_title'  => 'Kurucu / Yazılım Danışmanı',
		'founder_sub'    => 'Yazılım mimarı · PSM I Professional Scrum Master · Agile & Jira eğitmeni',
		'founder_photo'  => '',
		'founder_q1'     => "Ülgen Yazılım'ı 2008'de kurarken hedefimiz, işletmelerin kararlarını tahminlerden kurtarıp veriye ve otomasyona dayandırmaktı. Amadeus ekosisteminde geçirdiğim 8 yılı aşkın süre, yüksek erişilebilirlikli sistemlerin nasıl kurulduğunu öğretti.",
		'founder_q2'     => 'Bugün inşaat için 3D/2D maliyet simülasyonu yazılımları, turizm işletmeleri için otel ve POS çözümleri, kurumlara Agile/Scrum ve Jira eğitimleri, markalara web ve sosyal medya danışmanlığı sunuyoruz.',
		'founder_chips'  => 'Agile & Scrum dönüşüm, Jira & otomasyon mimarisi, İnşaat maliyet simülasyonu, Amadeus & otel sistemleri, E-ticaret & dijital strateji',

		'trial_text'     => '<b>Tüm paketler 14 gün ücretsiz.</b> Kredi kartı istemiyoruz; deneme bitince paketi seçerseniz verileriniz aynen kalır.',
		'saas_slots'     => '10:00, 11:00, 13:30, 14:30, 15:30, 16:30',
		'form_options'   => "YAPIOS SaaS Üyeliği\nYAPIOS / BuilderOS İnşaat Yazılımı\nEmlak Sitesi / Portal\nOtel & Adisyon POS Sistemi\nWeb Sitesi / E-Ticaret\nÖzel Yazılım / ERP Otomasyonu\nAgile / Jira Danışmanlığı ve Eğitimi\nSosyal Medya Danışmanlığı",

		'svc_note_egitim'      => 'Kurum içi eğitimlerde içerik, şirketinizin gerçek projeleri ve Jira ortamı üzerinden uyarlanır. Katılımcılara sertifika verilir.',
		'svc_note_danismanlik' => 'Dönüşüm programları ölçülebilir hedeflerle başlar: teslim süresi, sprint hedefi tutturma oranı ve ekip memnuniyeti başta ve sonda ölçülür.',
		'svc_note_web'         => 'Siteler size teslim edilir ve kaynak kodu sizindir. Bakım paketi isteğe bağlıdır.',
		'svc_note_sosyal'      => 'Sözleşmeler en az 3 aylıktır. Reklam bütçesi paket ücretine dahil değildir ve doğrudan platforma ödenir.',
		'svc_note_otel'        => 'Otel paketleri 14 gün ücretsiz denenebilir. Donanım (tablet, yazıcı) ayrıca tekliflendirilir.',

		'footer_about'   => "2008'de Onur Dikmen tarafından kurulan Ülgen Yazılım; inşaat ve turizm teknolojileri, Agile/Jira dönüşümü, otomasyon ve dijital ticaret çözümleriyle kurumlara değer katar.",
		'footer_copy'    => '© 2008–' . gmdate( 'Y' ) . ' Ülgen Yazılım. Tüm hakları saklıdır.',
	);
}

/**
 * Tema ayarını varsayılanıyla birlikte getirir.
 *
 * @param string $key Ayar anahtarı.
 * @return string
 */
function ulgen_mod( $key ) {
	$d = ulgen_defaults();
	$v = get_theme_mod( 'ulgen_' . $key, isset( $d[ $key ] ) ? $d[ $key ] : '' );
	return is_string( $v ) ? $v : (string) $v;
}

/** Düz metin olarak yazdırır. */
function ulgen_e( $key ) {
	echo esc_html( ulgen_mod( $key ) );
}

/** Basit HTML'e (strong, b, em, a, br) izin vererek yazdırır. */
function ulgen_html( $key ) {
	echo wp_kses(
		ulgen_mod( $key ),
		array(
			'strong' => array(),
			'b'      => array(),
			'em'     => array(),
			'br'     => array(),
			'a'      => array( 'href' => array(), 'target' => array(), 'rel' => array() ),
		)
	);
}

/** Telefonun yalnızca rakamları (WhatsApp ve tel: bağlantıları için). */
function ulgen_phone_digits() {
	$wa = preg_replace( '/\D/', '', ulgen_mod( 'whatsapp' ) );
	return $wa ? $wa : preg_replace( '/\D/', '', ulgen_mod( 'phone' ) );
}

/** Kurucu fotoğrafı URL'si. */
function ulgen_founder_photo() {
	$p = ulgen_mod( 'founder_photo' );
	return $p ? $p : ULGEN_URI . '/assets/img/onur-dikmen.webp';
}

/**
 * Ana sayfa dışındaki sayfalarda bağlantıların ana sayfadaki bölüme gitmesini sağlar.
 *
 * @param string $hash Örn. "#iletisim".
 */
function ulgen_anchor( $hash ) {
	return ( is_front_page() ? '' : home_url( '/' ) ) . $hash;
}

/** Bildirim e-postası. */
function ulgen_notify_email() {
	$e = sanitize_email( ulgen_mod( 'notify_email' ) );
	return $e ? $e : get_option( 'admin_email' );
}

/** Koç amblemi (inline SVG <use>). */
function ulgen_ram( $w = 46, $h = 34, $class = '' ) {
	printf(
		'<svg %sviewBox="10 20 200 104" width="%d" height="%d" aria-hidden="true"><use href="#ram"/></svg>',
		$class ? 'class="' . esc_attr( $class ) . '" ' : '',
		(int) $w,
		(int) $h
	);
}

/** Marka logosu: Özelleştir'den logo yüklendiyse o, yoksa koç amblemi. */
function ulgen_brand_logo() {
	$id = get_theme_mod( 'custom_logo' );
	if ( $id ) {
		echo wp_get_attachment_image( $id, 'medium', false, array( 'alt' => get_bloginfo( 'name' ) ) );
		return;
	}
	ulgen_ram();
}
