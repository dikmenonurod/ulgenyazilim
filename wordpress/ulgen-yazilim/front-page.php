<?php
/**
 * Ana sayfa: Ülgen Yazılım tanıtım sitesi.
 * Bölümlerin içeriği "Ülgen Yazılım" menüsünden, metinler Görünüm → Özelleştir'den gelir.
 *
 * @package Ulgen
 */

defined( 'ABSPATH' ) || exit;
get_header();

$ulgen_tel   = ulgen_phone_digits();
$ulgen_refs  = wp_count_posts( 'ulgen_referans' )->publish;
$ulgen_sols  = wp_count_posts( 'ulgen_cozum' )->publish;
$ulgen_chips = array_filter( array_map( 'trim', explode( ',', ulgen_mod( 'founder_chips' ) ) ) );
?>

<section class="hero" id="top"><div class="wrap">
	<div>
		<span class="tag"><?php ulgen_e( 'hero_tag' ); ?></span>
		<h1 style="margin-top:18px"><?php ulgen_e( 'hero_title' ); ?></h1>
		<p class="lead"><?php ulgen_e( 'hero_lead' ); ?></p>
		<div class="acts"><a class="btn pri" href="#cozumler"><?php ulgen_e( 'hero_btn1' ); ?></a><a class="btn" href="#iletisim" data-demo=""><?php ulgen_e( 'hero_btn2' ); ?></a></div>
		<div class="stats">
			<div><b><span class="count" data-to="<?php echo esc_attr( (int) ulgen_mod( 'stat1_num' ) ); ?>"><?php echo esc_html( (int) ulgen_mod( 'stat1_num' ) ); ?></span><i><?php ulgen_e( 'stat1_suffix' ); ?></i></b><span><?php ulgen_e( 'stat1_label' ); ?></span></div>
			<div><b><span class="count" data-to="<?php echo (int) $ulgen_refs; ?>"><?php echo (int) $ulgen_refs; ?></span></b><span><?php ulgen_e( 'stat2_label' ); ?></span></div>
			<div><b><span class="count" data-to="<?php echo (int) $ulgen_sols; ?>"><?php echo (int) $ulgen_sols; ?></span></b><span><?php ulgen_e( 'stat3_label' ); ?></span></div>
		</div>
	</div>
	<div class="stage">
		<?php ulgen_ram( 200, 104, 'emb' ); ?>
		<div class="card mod">
			<div class="top"><strong><?php esc_html_e( 'Ülgen modül önizleme', 'ulgen' ); ?></strong><span class="live"><?php esc_html_e( 'Canlı modül', 'ulgen' ); ?></span></div>
			<div class="tabs" role="tablist">
				<button role="tab" aria-selected="true" data-tab="0"><?php esc_html_e( 'İnşaat', 'ulgen' ); ?></button><button role="tab" aria-selected="false" data-tab="1"><?php esc_html_e( 'Agile & Jira', 'ulgen' ); ?></button><button role="tab" aria-selected="false" data-tab="2"><?php esc_html_e( 'Otel & POS', 'ulgen' ); ?></button>
			</div>
			<div class="panel" data-panel="0">
				<div class="row"><span><?php esc_html_e( 'Proje', 'ulgen' ); ?></span><b>YAPIOS · <?php esc_html_e( '3D maliyet simülasyonu', 'ulgen' ); ?></b></div>
				<div class="row" style="display:grid;gap:8px;justify-content:stretch"><div style="display:flex;justify-content:space-between"><span><?php esc_html_e( 'Kaba yapı ilerlemesi', 'ulgen' ); ?></span><b>%82</b></div><div class="bar"><i style="width:82%"></i></div></div>
				<div class="row"><span><?php esc_html_e( 'Taşeron hakediş', 'ulgen' ); ?></span><b style="color:var(--em2)"><?php esc_html_e( 'Otomatik hesaplanır', 'ulgen' ); ?></b></div>
				<div class="row"><span><?php esc_html_e( 'Fire ve stok uyarısı', 'ulgen' ); ?></span><b><?php esc_html_e( 'Anlık', 'ulgen' ); ?></b></div>
			</div>
			<div class="panel" data-panel="1" hidden>
				<div class="row"><span><?php esc_html_e( 'Jira kuralı', 'ulgen' ); ?></span><b><?php esc_html_e( 'PR birleşti → Done', 'ulgen' ); ?></b></div>
				<div class="row"><span><?php esc_html_e( 'Scrum olayları', 'ulgen' ); ?></span><b>Planlama · Daily · Review · Retro</b></div>
				<div class="row"><span><?php esc_html_e( 'Panolar', 'ulgen' ); ?></span><b style="color:var(--em2)"><?php esc_html_e( 'Velocity ve darboğaz', 'ulgen' ); ?></b></div>
				<div class="row"><span><?php esc_html_e( 'Eğitim', 'ulgen' ); ?></span><b><?php esc_html_e( 'Jira nasıl kullanılır?', 'ulgen' ); ?></b></div>
			</div>
			<div class="panel" data-panel="2" hidden>
				<div class="row"><span><?php esc_html_e( 'Kanal senkronu', 'ulgen' ); ?></span><b>Amadeus / GDS</b></div>
				<div class="row"><span><?php esc_html_e( 'Adisyon & POS', 'ulgen' ); ?></span><b style="color:var(--em2)"><?php esc_html_e( 'Oda hesabına işlenir', 'ulgen' ); ?></b></div>
				<div class="row"><span><?php esc_html_e( 'Akıllı minibar', 'ulgen' ); ?></span><b><?php esc_html_e( 'Stok uyarısı', 'ulgen' ); ?></b></div>
				<div class="row"><span><?php esc_html_e( 'Raporlar', 'ulgen' ); ?></span><b>Doluluk · RevPAR</b></div>
			</div>
			<p class="note" style="margin-top:14px"><?php esc_html_e( 'Önizleme ekranıdır; tam sürüm için demo talep edin.', 'ulgen' ); ?></p>
		</div>
	</div>
</div></section>

<section class="strip"><div class="wrap">
	<p><?php esc_html_e( 'Danışmanlık ve teknoloji iş birliği yaptığımız köklü kurumlar', 'ulgen' ); ?></p>
	<div class="logos" id="logos"></div>
</div></section>

<section class="band" id="hakkimizda"><div class="wrap about">
	<div class="txt">
		<span class="kick"><?php esc_html_e( 'Hakkımızda', 'ulgen' ); ?></span>
		<h2><?php ulgen_e( 'about_title' ); ?></h2>
		<p style="margin-top:18px"><?php ulgen_html( 'about_p1' ); ?></p>
		<p><?php ulgen_html( 'about_p2' ); ?></p>
		<div class="pill2">
			<div><h4><?php ulgen_e( 'pill1_title' ); ?></h4><p><?php ulgen_e( 'pill1_text' ); ?></p></div>
			<div><h4><?php ulgen_e( 'pill2_title' ); ?></h4><p><?php ulgen_e( 'pill2_text' ); ?></p></div>
		</div>
	</div>
	<div class="card founder" id="kurucu">
		<div class="fhead">
			<img class="mono" src="<?php echo esc_url( ulgen_founder_photo() ); ?>" alt="<?php echo esc_attr( ulgen_mod( 'founder_name' ) ); ?>" width="120" height="120" loading="lazy">
			<div><span class="tag"><?php ulgen_e( 'founder_title' ); ?></span><h3 style="font-size:26px;margin-top:8px"><?php ulgen_e( 'founder_name' ); ?></h3><p class="note" style="font-size:14px"><?php ulgen_e( 'founder_sub' ); ?></p></div>
		</div>
		<blockquote>
			<?php if ( ulgen_mod( 'founder_q1' ) ) : ?><p>“<?php ulgen_e( 'founder_q1' ); ?>”</p><?php endif; ?>
			<?php if ( ulgen_mod( 'founder_q2' ) ) : ?><p>“<?php ulgen_e( 'founder_q2' ); ?>”</p><?php endif; ?>
		</blockquote>
		<div class="chips"><?php foreach ( $ulgen_chips as $c ) : ?><span><?php echo esc_html( $c ); ?></span><?php endforeach; ?></div>
	</div>
</div></section>

<section class="band hist" id="tarihce"><div class="wrap">
	<span class="kick"><?php esc_html_e( 'Yolculuğumuz', 'ulgen' ); ?></span>
	<h2><?php esc_html_e( "2008'den bugüne kilometre taşlarımız", 'ulgen' ); ?></h2>
	<p class="lead"><?php esc_html_e( '18 yılı aşkın kurumsal yazılım, turizm entegrasyonu, çevik dönüşüm ve simülasyon mühendisliği serüveni.', 'ulgen' ); ?></p>
	<div class="steps" id="steps" role="tablist"></div>
	<div class="card mdet" id="mdet"></div>
</div></section>

<section class="band" id="cozumler"><div class="wrap">
	<div class="shead">
		<div><span class="kick"><?php esc_html_e( 'Çözümler ve proje vitrini', 'ulgen' ); ?></span><h2><?php esc_html_e( 'Sektöre yön veren yazılım ve danışmanlık çözümleri', 'ulgen' ); ?></h2></div>
		<div class="filters" id="filters"></div>
	</div>
	<div class="grid sols" id="sols"></div>
	<p class="note" style="margin-top:16px"><?php esc_html_e( 'Yayında olmayan demolar için “Özel demo talep et” ile size özel bir tanıtım hazırlıyoruz.', 'ulgen' ); ?></p>
</div></section>

<section class="band simb" id="fiyatlar"><div class="wrap">
	<span class="kick"><?php esc_html_e( 'YAPIOS SaaS üyelikleri', 'ulgen' ); ?></span>
	<h2><?php esc_html_e( 'İnşaat ve emlak sektörü için aylık ve yıllık paketler', 'ulgen' ); ?></h2>
	<p class="lead"><?php esc_html_e( 'Taşeron, müteahhit, inşaat firması veya emlak sitesi; işinize uygun paketi seçin, demoyu inceleyin ve birebir tanıtım için randevu oluşturun.', 'ulgen' ); ?></p>
	<?php if ( ulgen_mod( 'trial_text' ) ) : ?><div class="trialbar"><?php ulgen_html( 'trial_text' ); ?></div><?php endif; ?>
	<div class="pctl">
		<div class="filters" id="segs" role="tablist" aria-label="<?php esc_attr_e( 'Segment', 'ulgen' ); ?>"></div>
		<div class="bill" id="bill" aria-label="<?php esc_attr_e( 'Faturalama dönemi', 'ulgen' ); ?>"><button data-b="m" aria-pressed="true"><?php esc_html_e( 'Aylık', 'ulgen' ); ?></button><button data-b="y" aria-pressed="false"><?php esc_html_e( 'Yıllık', 'ulgen' ); ?> <small><?php esc_html_e( '2 ay hediye', 'ulgen' ); ?></small></button></div>
	</div>
	<div class="segd" id="segd"></div>
	<div class="grid plans" id="plans"></div>
	<p class="note" style="margin-top:14px"><?php esc_html_e( 'Fiyatlar KDV hariçtir. Yıllık ödemede 12 ay, 10 ay ücretine kullanılır. Kurulum, veri aktarımı ve yerinde eğitim ayrıca tekliflendirilir.', 'ulgen' ); ?></p>
	<div class="card ent"><div><h3 style="color:#fff"><?php esc_html_e( 'Kurumsal kurulum, tanıtım ve özel fiyat', 'ulgen' ); ?></h3><p><?php esc_html_e( 'Çok şirketli yapılar, özel entegrasyon (Logo, Mikro, ERP) ve yerinde kurulum için bizimle iletişime geçin; ihtiyacınıza göre paket hazırlayalım.', 'ulgen' ); ?></p></div><div class="acts"><button class="btn" type="button" data-randevu=""><?php esc_html_e( 'Tanıtım randevusu al', 'ulgen' ); ?></button><a class="btn gh" href="#iletisim" data-demo="YAPIOS SaaS Üyeliği"><?php esc_html_e( 'İletişime geçin', 'ulgen' ); ?></a></div></div>
</div></section>

<section class="band" id="hizmetler"><div class="wrap">
	<span class="kick"><?php esc_html_e( 'Eğitim, danışmanlık ve dijital hizmetler', 'ulgen' ); ?></span>
	<h2><?php esc_html_e( 'Şeffaf fiyatlarla eğitim ve hizmet paketleri', 'ulgen' ); ?></h2>
	<p class="lead"><?php esc_html_e( 'Agile/Scrum ve Jira eğitimleri, dönüşüm danışmanlığı, web ve e-ticaret, sosyal medya ve otel/POS sistemleri için başlangıç fiyatları. Kapsamınıza göre net teklif hazırlıyoruz.', 'ulgen' ); ?></p>
	<div class="filters svtabs" id="svtabs" role="tablist" aria-label="<?php esc_attr_e( 'Hizmet kategorisi', 'ulgen' ); ?>"></div>
	<div class="grid svgrid" id="svgrid"></div>
	<p class="svnote" id="svnote"></p>
	<p class="note" style="margin-top:10px"><?php esc_html_e( 'Fiyatlar KDV hariç başlangıç fiyatlarıdır. Yüz yüze eğitimlerde Ordu dışı yol ve konaklama ayrıca faturalanır.', 'ulgen' ); ?></p>
</div></section>

<section class="band" id="egitim"><div class="wrap">
	<span class="kick"><?php esc_html_e( 'Eğitim takvimi', 'ulgen' ); ?></span>
	<h2><?php esc_html_e( 'Yaklaşan Agile, Scrum ve Jira eğitimleri', 'ulgen' ); ?></h2>
	<p class="lead"><?php esc_html_e( "Online veya kurum içi yüz yüze. Kaydınızı oluşturun, eğitimi Google Takvim'e ekleyin ya da Outlook için .ics dosyasını indirin.", 'ulgen' ); ?></p>
	<div class="cal" id="cal"></div>
	<div class="card reqt"><div><h3><?php esc_html_e( 'Kurumunuza özel grup eğitimi mi istiyorsunuz?', 'ulgen' ); ?></h3><p class="note" style="font-size:15px;margin-top:6px"><?php esc_html_e( 'Ekibinizin büyüklüğüne ve takviminize göre yeni bir eğitim tarihi planlayalım.', 'ulgen' ); ?></p></div><a class="btn pri" href="#iletisim" data-demo="Agile / Jira Danışmanlığı ve Eğitimi"><?php esc_html_e( 'Grup eğitimi talep et', 'ulgen' ); ?></a></div>
</div></section>

<section class="band refs" id="referanslar"><div class="wrap">
	<span class="kick"><?php esc_html_e( 'Referanslar', 'ulgen' ); ?></span>
	<h2><?php esc_html_e( 'Köklü kurumlarla gerçekleştirdiğimiz iş birlikleri', 'ulgen' ); ?></h2>
	<p class="lead"><?php esc_html_e( 'Yazılım geliştirme, turizm sistemleri, Agile dönüşüm ve kurumsal danışmanlık çalışmalarımızdan seçkiler.', 'ulgen' ); ?></p>
	<div class="grid rgrid" id="refs"></div>
</div></section>

<section class="band" id="iletisim"><div class="wrap">
	<span class="kick"><?php esc_html_e( 'İletişim ve demo talebi', 'ulgen' ); ?></span>
	<h2><?php esc_html_e( 'Projenizi konuşalım', 'ulgen' ); ?></h2>
	<p class="lead"><?php esc_html_e( "Demo, teklif veya eğitim talebinizi iletin; kartvizit bilgilerimizle doğrudan arayabilir ya da WhatsApp'tan yazabilirsiniz.", 'ulgen' ); ?></p>
	<div class="contact">
		<div class="biz">
			<div class="up">
				<svg class="qr" viewBox="0 0 29 29" shape-rendering="crispEdges" role="img" aria-label="<?php esc_attr_e( 'Kartvizit QR kodu görseli', 'ulgen' ); ?>"><rect width="29" height="29" fill="#e6dcc8"/><g fill="#18181b"><path d="M2 2h7v7H2zM20 2h7v7h-7zM2 20h7v7H2z"/></g><g fill="#e6dcc8"><path d="M3 3h5v5H3zM21 3h5v5h-5zM3 21h5v5H3z"/></g><g fill="#18181b"><path d="M4 4h3v3H4zM22 4h3v3h-3zM4 22h3v3H4zM11 2h2v2h-2zM15 3h3v2h-3zM11 6h4v2h-4zM17 6h2v3h-2zM2 11h3v2H2zM7 11h2v3H7zM11 11h5v2h-5zM18 11h3v2h-3zM23 11h4v2h-4zM4 15h2v3H4zM9 15h4v2H9zM15 15h2v4h-2zM19 15h4v2h-4zM25 15h2v3h-2zM11 20h2v3h-2zM14 21h3v2h-3zM19 20h2v4h-2zM23 21h4v2h-4zM11 25h5v2h-5zM18 25h3v2h-3zM23 25h2v2h-2z"/></g></svg>
				<i><?php echo esc_html( get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Ülgen Yazılım' ); ?></i>
			</div>
			<div class="lo">
				<div><div class="nm"><?php ulgen_e( 'founder_name' ); ?></div><div class="ti"><?php ulgen_e( 'founder_title' ); ?></div></div>
				<div style="font-weight:600;font-size:15px"><?php ulgen_e( 'address' ); ?><br><u><?php ulgen_e( 'city' ); ?></u></div>
				<a href="tel:+<?php echo esc_attr( $ulgen_tel ); ?>"><?php ulgen_e( 'phone' ); ?></a>
				<div class="em"><a href="mailto:<?php echo esc_attr( ulgen_mod( 'email' ) ); ?>" style="color:inherit;font-size:15px;font-weight:600"><?php ulgen_e( 'email' ); ?></a></div>
				<div class="qa">
					<button type="button" data-copy="+<?php echo esc_attr( $ulgen_tel ); ?>" data-label="<?php esc_attr_e( 'Telefon numarası', 'ulgen' ); ?>"><?php esc_html_e( 'Telefonu kopyala', 'ulgen' ); ?></button>
					<button type="button" data-copy="<?php echo esc_attr( ulgen_mod( 'email' ) ); ?>" data-label="<?php esc_attr_e( 'E-posta adresi', 'ulgen' ); ?>"><?php esc_html_e( 'E-postayı kopyala', 'ulgen' ); ?></button>
					<a href="<?php echo esc_url( 'https://wa.me/' . $ulgen_tel ); ?>" target="_blank" rel="noopener">WhatsApp</a>
				</div>
				<div class="toast" id="toast" hidden></div>
			</div>
		</div>

		<form class="card" id="demoForm" novalidate>
			<div class="two">
				<label class="f"><?php esc_html_e( 'Ad soyad', 'ulgen' ); ?> <em>*</em><input id="fName" required autocomplete="name" placeholder="<?php esc_attr_e( 'Örn. Ahmet Yılmaz', 'ulgen' ); ?>"></label>
				<label class="f"><?php esc_html_e( 'Firma adı', 'ulgen' ); ?> <em>*</em><input id="fCo" required autocomplete="organization" placeholder="<?php esc_attr_e( 'Örn. Anadolu Yapı A.Ş.', 'ulgen' ); ?>"></label>
			</div>
			<div class="two">
				<label class="f"><?php esc_html_e( 'Telefon', 'ulgen' ); ?> <em>*</em><input id="fTel" type="tel" required autocomplete="tel" placeholder="0 5XX XXX XX XX"></label>
				<label class="f"><?php esc_html_e( 'E-posta', 'ulgen' ); ?> <em>*</em><input id="fMail" type="email" required autocomplete="email" placeholder="ornek@sirketiniz.com"></label>
			</div>
			<div class="two">
				<label class="f"><?php esc_html_e( 'İlgilenilen çözüm / proje', 'ulgen' ); ?> <em>*</em><select id="fSol" required></select></label>
				<label class="f"><?php esc_html_e( 'Tercih edilen tarih ve saat', 'ulgen' ); ?><input id="fWhen" type="datetime-local"></label>
			</div>
			<label class="f"><?php esc_html_e( 'Proje notu', 'ulgen' ); ?><textarea id="fNote" placeholder="<?php esc_attr_e( 'Ekip büyüklüğünüz, mevcut yazılımlarınız veya hedeflediğiniz takvim…', 'ulgen' ); ?>"></textarea></label>
			<label class="hp" aria-hidden="true">Web sitesi<input id="fWeb" tabindex="-1" autocomplete="off"></label>
			<p class="note" id="fErr" role="alert" hidden style="color:#b42318"></p>
			<button class="btn pri" type="submit" style="min-height:54px;font-size:16px"><?php esc_html_e( 'Demo / teklif talebini gönder', 'ulgen' ); ?></button>
			<div id="fOk" hidden></div>
		</form>
	</div>
</div></section>

<?php
get_footer();
