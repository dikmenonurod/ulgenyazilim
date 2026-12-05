# ulgenyazilim

Ülgen Yazılım kurumsal tanıtım web sitesi (2008'den beri — Kurucu: Onur Dikmen, Ordu).

Tek dosyalık statik site: `index.html`. Sunucu gerekmez; GitHub Pages veya herhangi bir hostingde çalışır.

## İçerik güncelleme

Projeler, demo adresleri (`demoUrl`), eğitim takvimi, tarihçe ve referanslar `index.html` içindeki `SITE_DATA` nesnesinden düzenlenir.

## Bölümler

- Hakkımızda ve kurucu profili
- İnteraktif tarihçe (2008 – bugün)
- Filtrelenebilir çözüm ve demo vitrini
- YAPIOS SaaS paketleri (taşeron, müteahhit, inşaat firması, emlak sitesi; aylık/yıllık, Premium üyelik, 14 gün ücretsiz deneme)
- Eğitim, danışmanlık, web, sosyal medya ve otel/POS fiyatları (`SITE_DATA.services`)
- Randevu oluşturma; demo sitelerinden `.../#randevu` veya `#randevu-taseron`, `#randevu-muteahhit`, `#randevu-firma`, `#randevu-emlak` bağlantısıyla doğrudan açılır
- Eğitim takvimi (kayıt, Google Takvim, .ics)
- Referanslar: Amadeus, Aygaz, Petrol Ofisi, İBB, Kalafatlar, Kartaca, Demirören (logolar için `logos/README.md`)
- Kartvizit tarzı iletişim ve WhatsApp'a iletilen demo talep formu

## WordPress teması

`wordpress/ulgen-yazilim.zip` — WordPress'e doğrudan yüklenebilen tema (kaynak: `wordpress/ulgen-yazilim/`).

1. WordPress paneli → Görünüm → Temalar → Yeni ekle → Tema yükle → `ulgen-yazilim.zip` → Şimdi kur → Etkinleştir.
2. Etkinleştirildiği anda örnek içerik ve logolar yüklenir; ana sayfa bu sitenin aynısı olarak açılır.
3. Tüm içerik sol menüdeki **Ülgen Yazılım** bölümünden yönetilir: Talepler, Çözümler, SaaS Segmentleri, SaaS Paketleri, Hizmet Fiyatları, Eğitim Takvimi, Tarihçe, Referanslar.
4. Metinler, iletişim bilgileri, kurucu fotoğrafı ve bildirim ayarları: Görünüm → Özelleştir → Ülgen Yazılım.

Formlardan gelen demo, randevu, deneme ve eğitim talepleri panelde saklanır, `dikmenonur@gmail.com` adresine e-postayla bildirilir ve CallMeBot anahtarı girildiğinde WhatsApp'a da iletilir. Ayrıntılar: `wordpress/ulgen-yazilim/readme.txt`.
