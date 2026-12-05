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

## Yayına alma (Docker)

Depo kök klasöründeki `Dockerfile`, statik siteyi (index.html, assets/, logos/) nginx ile sunar. WordPress dosyaları imaja girmez.

- Port: varsayılan 80; platform `PORT` ortam değişkeni verirse o kullanılır.
- Sağlık kontrolü: `/healthz`
- Platform ayarı: Build türü **Dockerfile**, Dockerfile yolu `Dockerfile` (kök), ek komut gerekmez.

## WordPress teması ve Ülgen Yönetim eklentisi

| Dosya | Ne işe yarar |
|---|---|
| `wordpress/ulgen-yazilim.zip` | Tema. İçinde Ülgen Yönetim eklentisi gömülü gelir; tek başına yüklemek yeterlidir. |
| `wordpress/ulgen-yonetim.zip` | Bağımsız eklenti (isteğe bağlı). Tema değiştirseniz de içeriği yönetmeye devam etmek için. |

Kaynaklar: `wordpress/ulgen-yazilim/` (tema), `wordpress/ulgen-yonetim/` (eklenti). Paketleri yeniden üretmek için `wordpress/build.sh`.

### Kurulum
1. Görünüm → Temalar → Yeni ekle → Tema yükle → `ulgen-yazilim.zip` → Şimdi kur → Etkinleştir.
2. Demo içerik ve referans logoları otomatik yüklenir; ana sayfa hemen hazırdır.
3. Sol menüde **Ülgen Panel** açılır.

### Ülgen Panel
- **Genel Bakış** — talep sayıları, içerik kısayolları, WhatsApp bildirim kurulumu
- **Talepler (CRM)** — demo/teklif, randevu, ücretsiz deneme ve eğitim kayıtları; durum takibi, CSV indirme
- **Çözümler & Demolar**, **Paket Segmentleri**, **SaaS Paketleri**, **Hizmet & Eğitim Fiyatları**, **Eğitim Takvimi**, **Tarihçe**, **Referanslar & Logolar** — liste alanları satır ekle/sil/sürükle, logo ve görsel yükleme, kayıt kopyalama
- **Ayarlar** — iletişim; bildirimler (e-posta `dikmenonur@gmail.com`, WhatsApp/CallMeBot, webhook, otomatik yanıt); vurgu rengi, WhatsApp düğmesi, özel CSS; KVKK onayı; Analytics/Pixel kodları; bakım modu
- **Demo İçe Aktar** — bölüm seçerek demo yükleme veya silip yeniden yükleme, JSON yedek alma ve geri yükleme

Metinler (giriş başlığı, hakkımızda, kurucu fotoğrafı, randevu saatleri): Görünüm → Özelleştir → Ülgen Yazılım.
