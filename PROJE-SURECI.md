# PROJE SÜRECİ · Pusula Gezi

## 1. Blog Konusu ve Site Adı

- **Site Adı:** Pusula Gezi
- **Slogan:** Şehirler, rotalar ve keşif notları
- **Konu:** Türkiye ve dünyadan denenmiş gezi rotaları, bütçe planları, mevsim önerileri, gastronomi durakları ve doğa/kamp ipuçları.
- **Özgün Tasarım:** Temel projedeki eski "Not Defteri" teması tamamen kaldırılarak Apple / kurumsal ürün sitelerinden ilham alan sade ve yüksek güven veren bir görsel kimlik oluşturuldu: saf beyaz (`#ffffff`), gümüş gri (`#f5f5f7`), derin grafit (`#1d1d1f`) ve kurumsal safir mavi (`#0071e3`) renk paleti, `Inter` / SF Pro tipografisi, özel geometrik SVG pusula logosu (`public/images/pusula-logo.svg`), 3 modlu tema seçici (Açık / Koyu / Sepya), 3D scroll vitrin, 3D tilt + spotlight kartlar ve uyumlu kurumsal Admin Paneli tasarlandı.

---

## 2. Geliştirme Adımları (Sıfırdan Bitişe)

1. **Temel Projenin İncelenmesi:** `blogornek11b` projesinin route, controller, model, migration, middleware, Blade şablonları ve admin paneli analiz edilerek mevcut özellik listesi çıkarıldı.
2. **Proje Klasörü ve Ortam Kurulumu:** Proje klasörü `mademurfalioglu` adıyla oluşturuldu, PHP 8.3.28 ile `composer install` çalıştırıldı, `.env` ve MySQL veritabanı (`mademurfalioglu`) yapılandırıldı.
3. **Veritabanı Tasarımı (Yeni Migration'lar):**
   - `blogs` tablosuna Gezi Bilgi Kartı alanları (`destination`, `best_season`, `budget`) ve `shares_count` eklendi.
   - `reading_list_items` (okuma listesi / yer imi) tablosu oluşturuldu.
   - `activity_logs` (etkinlik günlüğü) tablosu oluşturuldu.
   - `topic_suggestions` (okuyucu konu / rota önerileri) tablosu oluşturuldu.
   - `site_settings` tablosuna `blocked_terms` (panelden yönetilen yasaklı kelimeler) eklendi.
4. **Özgün Tasarım ve İçerik:** `public/css/site.css`, `public/js/theme.js` ve tüm ön yüz Blade dosyaları Pusula Gezi konseptiyle baştan tasarlandı. 15 gerçekçi Türkçe gezi rehberi, 8 gezi kategorisi, örnek yorumlar, 14 günlük ziyaret verisi ve konu önerileri Seeder dosyalarına eklendi.
5. **Ek Özelliklerin Kodlanması:** Okuma deneyimi, canlı arama, keşif araçları, topluluk öneri akışı, grafikli yönetim paneli, CSV dışa aktarma, etkinlik günlüğü, SQL yedekleme, KVKK/hesap veri yönetimi, RSS, REST API, bakım modu yönetimi ve Feature testleri eklendi.
6. **Doğrulama ve Teslim Hazırlığı:** `php artisan migrate --seed`, `php artisan test`, canlı HTTP/WAMP kontrolleri yapıldı ve veritabanı `.sql` yedeği klasöre eklendi.

---

## 3. Proje Hiyerarşisi: Sayfalar, Menüler ve Roller

### Üst Menü (Kullanıcı Tarafı)
- **Anasayfa** (`/`) — Editoryal hero, istatistikler, öne çıkan rota kartı, "Kaldığın yerden devam et" çubuğu, son 6 gezi yazısı.
- **Rotalar** (`/blog-yazilarim`) — Canlı arama, kategori/etiket/arşiv filtreleri, etiket bulutu, son 7 gün trend rotalar, sonsuz kaydırma.
- **Konu Öner** (`/konu-oner`) — Okuyucuların yeni rota/konu önerebileceği form.
- **Hakkımda** (`/hakkimda`) — Yönetim panelinden dinamik düzenlenebilir tanıtım sayfası.
- **İletişim** (`/iletisim`) — Veritabanına kaydedilen iletişim formu.
- **Canlı Arama Kutusu**, **Tema Seçici (Açık/Koyu/Sepya)**, **Tarayıcı Push Bildirimi Butonu**, **Kullanıcı Menüsü** (Yönetim Paneli, Okuma Listem, Profilim, Bildirimler, Çıkış).

### Alt Menü (Footer)
- Tüm Rotalar · Konu Öner · RSS (`/rss.xml`) · REST API Dokümanı (`/api-dokumani`) · KVKK Aydınlatma (`/kvkk`).

### Rol ve Yetki Matrisi

| Rol | Erişebildiği Alanlar |
| --- | --- |
| **Ziyaretçi (Girişsiz)** | Anasayfa, Rotalar, Yazı Detay (okuma araçları, beğeni, paylaşım), Konu Öner, Hakkımda, İletişim, RSS, REST API, KVKK, Giriş/Kayıt/Şifre Sıfırlama. |
| **Kullanıcı (`kullanıcı`)** | Ziyaretçi haklarına ek olarak: Yorum yazma/düzenleme/silme/beğenme/şikayet etme, Okuma Listesi (`/okuma-listem`), Bildirimler (`/bildirimler`), Profilim (`/profilim`), Verilerimi JSON İndir, Hesabımı Sil. |
| **Editör (`editör`)** | Kullanıcı haklarına ek olarak: Yönetim Paneli Dashboard (`/admin/dashboard`), Blog Yazıları CRUD + Zamanlı Yayın + CSV Dışa Aktarma (`/admin/blogs`), Konu Önerilerini inceleme ve durum güncelleme (`/admin/konu-onerileri`). |
| **Yönetici (`yönetici`)** | Tüm sistemde tam yetki: Kullanıcı Yönetimi + Askıya Alma + Kimliğe Bürünme + CSV Dışa Aktarma, Bildirim & Web Üst Bant Kampanyaları, İletişim Mesajları, Site Ayarları & Yasaklı Kelimeler, Yorum Moderasyonu, Etkinlik Günlüğü, Kullanıcı Hataları, Bakım Modu Yönetimi, Veritabanı SQL Yedeği Alma. |

---

## 4. Temel Projeden (`blogornek11b`) Çıkarılan Özellik Listesi

Temel proje incelenerek tespit edilen ve projemizde korunan tüm özellikler:
1. Kimlik doğrulama sistemi (Giriş, Kayıt, Şifre Sıfırlama, Çıkış, rate limiting, son giriş IP/cihaz kaydı).
2. 3 rollü yetkilendirme (`yönetici`, `editör`, `kullanıcı`) ve kullanıcı askıya alma (`EnsureUserIsActive` middleware).
3. Yönetici kimliğe bürünme (`impersonate` / yönetici oturumuna geri dön).
4. Blog CRUD, Summernote zengin metin editörü, Cropper.js ile kapak kırpma & WebP dönüşümü, HTML XSS temizleyici (`BlogHtml`).
5. Çoklu kategori (Select2 ile anında yeni kategori ekleme) ve JSON etiket desteği.
6. Taslak, Yayında ve ileri tarihli **Planlı Yayın** (`published_at` + `scopeVisibleToPublic`).
7. Yazı detay önbellekleme (`BlogPageCache`) ve okunma/beğeni/beğenmeme sayaçları.
8. İç içe (yanıtlı) yorum sistemi, yorum beğeni/beğenmeme, yorum şikayet etme, otomatik argo/hakaret filtresi (`CommentContentFilter`).
9. Site içi bildirim sistemi (Database Notifications + kampanya okunma raporu) ve zamanlanabilir **Web Üst Bant Duyurusu** (`WebBanner`) + Tarayıcı Push Bildirimi.
10. Dinamik Site Ayarları (logo, meta başlık/açıklama, OG görsel, coğrafi konum, Hakkımda içeriği).
11. İletişim formu ve admin panelden mesaj görüntüleme/yanıtlama.
12. Sayfa ziyaret izleme (`TrackPageVisit` middleware -> `page_visits`) ve 14 günlük ziyaret analizi.
13. Otomatik kullanıcı/uygulama hata yakalama ve admin panelde hata kayıtları (`UserError`).
14. SEO altyapısı: JSON-LD yapısal veri (`BlogPosting`, `BreadcrumbList`, `WebSite`), OpenGraph/Twitter meta, `/sitemap.xml` ve `/robots.txt`.
15. Bakım modu desteği (`PreventRequestsDuringMaintenance` + özel `503.blade.php` + panel kontrolü).

---

## 5. Ek Özellik Havuzundan Eklenen Özellikler

| No | Kategori | Özellik | Puan | Nasıl Çalışır? |
| --- | --- | --- | --- | --- |
| **1** | A. Okuma | Tahmini okuma süresi | 1 | `Blog::getReadingTimeAttribute()` kelime sayısını 200'e bölerek dakika hesaplar. |
| **2** | A. Okuma | Yazı içi içindekiler tablosu (TOC) | 2 | JS, yazı içindeki `h2`/`h3` başlıklarını tarayıp otomatik bağlantılı içindekiler listesi üretir. |
| **3** | A. Okuma | Okuma ilerleme çubuğu | 1 | Sayfa kaydırıldıkça üstteki renkli ilerleme çubuğu %0–%100 güncellenir. |
| **4** | A. Okuma | Karanlık mod / tema seçici | 1 | Açık, Koyu ve Sepya olmak üzere 3 tema modu `localStorage`'da saklanır. |
| **5** | A. Okuma | Yazı tipi boyutu ayarı ve okuma modu | 1 | `A-` / `A` / `A+` butonları ve yan panelleri gizleyen "Okuma Modu" düğmesi. |
| **6** | A. Okuma | Okuma listesi / yer imi | 2 | `reading_list_items` tablosu ile AJAX kaydet/kaldır ve `/okuma-listem` sayfası. |
| **7** | A. Okuma | Okuma geçmişi ve "kaldığın yerden devam et" | 2 | `localStorage` okuma yüzdesini kaydeder, anasayfa ve liste sayfasında devam şeridi gösterir. |
| **8** | A. Okuma | Yazıyı sesli dinleme | 2 | Tarayıcı Web Speech API (`tr-TR`) ile yazıyı sesli okur ve durdurur. |
| **10** | A. Okuma | Yazıyı PDF olarak indirme / yazdırma görünümü | 2 | "PDF / Yazdır" düğmesi ve özel `@media print` CSS kuralları. |
| **11** | A. Okuma | Kod bloklarında renklendirme ve "kopyala" butonu | 1 | Highlight.js renklendirmesi ve her `<pre>` bloğuna otomatik "Kopyala" butonu. |
| **12** | B. Keşif | Canlı arama (yazarken öneri) | 2 | `/arama/oneriler?q=` JSON uç noktası ile yazarken anlık sonuç açılır listesi. |
| **13** | B. Keşif | Etiket bulutu | 1 | Kullanım sayısına göre 4 farklı ağırlıkta boyutlandırılmış etiket bulutu. |
| **14** | B. Keşif | Arşiv (yıl / ay) | 1 | Yayın tarihine göre yıl/ay gruplaması ve `/blog-yazilarim?yil=...&ay=...` filtresi. |
| **15** | B. Keşif | Trend yazılar (son 7 gün) | 1 | `page_visits` tablosundan son 7 günde en çok ziyaret edilen 5 rota listelenir. |
| **17** | B. Keşif | Sonsuz kaydırma | 2 | `IntersectionObserver` + AJAX ile sayfa sonuna gelindikçe yeni yazılar yüklenir. |
| **22** | C. Topluluk | Okuyucunun konu önermesi | 2 | `/konu-oner` formu `topic_suggestions` tablosuna kaydeder, admin panelde kabul/ret edilir. |
| **38** | F. Yönetim | Grafikli istatistikler | 2 | Admin Dashboard'da Chart.js ile 14 günlük ziyaret, en çok okunan 5 rota ve kategori grafikleri. |
| **39** | F. Yönetim | Excel / CSV dışa aktarma | 2 | Admin Bloglar ve Kullanıcılar listelerinden UTF-8 BOM destekli Excel uyumlu `.csv` indirme. |
| **40** | F. Yönetim | Etkinlik günlüğü | 2 | `activity_logs` tablosu ve `/admin/etkinlik-gunlugu` ekranı ile kim, neyi, ne zaman değiştirdi takibi. |
| **41** | F. Yönetim | Veritabanı yedeği alma | 2 | `/admin/veritabani-yedegi` ile tek tıkla tam `.sql` veritabanı yedeği indirme. |
| **45** | F. Yönetim | Yasaklı kelime listesini panelden yönetme | 1 | Site Ayarları ekranındaki alandan girilen kelimeler `CommentContentFilter`'a anında yansır. |
| **46** | F. Yönetim | KVKK çerez onay bandı ve aydınlatma metni | 1 | Alt kısımda onay bandı + `/kvkk` aydınlatma metni sayfası. |
| **47** | F. Yönetim | Hesabımı sil / verilerimi indir | 2 | `/profilim` üzerinden JSON veri indirme ve şifre doğrulamalı kalıcı hesap silme. |
| **49** | G. Teknik | RSS beslemesi | 1 | `/rss.xml` adresinde standart RSS 2.0 XML akışı. |
| **50** | G. Teknik | PWA (ana ekrana ekleme, çevrimdışı okuma) | 3 | `public/manifest.json` + `public/sw.js` Service Worker önbellekleme ve push desteği. |
| **51** | G. Teknik | REST API ve API dokümanı | 3 | `/api/v1/blogs`, `/api/v1/blogs/{slug}`, `/api/v1/categories`, `/api/v1/stats` ve `/api-dokumani`. |
| **53** | G. Teknik | Sosyal medyada paylaşım butonları ve sayacı | 1 | WhatsApp, X, LinkedIn, Bağlantı Kopyala butonları ve veritabanında artan `shares_count`. |
| **55** | G. Teknik | Projeyi GitHub'da yayınlama | 2 | Düzenli commit geçmişiyle https://github.com/ghost14t/mademurfalioglu620 adresinde yayınlandı. |
| **56** | G. Teknik | Otomatik testler (Feature test) | 3 | `tests/Feature/PusulaGeziTest.php` içinde 9 kapsamlı PHPUnit testi (`php artisan test` 9/9). |
| **58** | G. Teknik | Erişilebilirlik | 2 | Skip-link, ARIA etiketleri, yüksek kontrastlı temalar ve `prefers-reduced-motion` desteği. |

### Kendi Eklediğim Özellikler (H Bölümü)

| Kod | Özellik | Açıklama |
| --- | --- | --- |
| **H1** | **Gezi Bilgi Kartı (Rota Özeti)** | Her gezi yazısına admin panelden *Şehir/Ülke*, *En İyi Mevsim* ve *Tahmini Bütçe* girilebilir; yazı başında özel özet kartı olarak gösterilir. |
| **H2** | **Bakım Modu Panel Yönetimi & Tarayıcı Push Bildirimi** | Yönetici panelinden tek tıkla bakım modu (`php artisan down --secret=pusula-admin` / `up`) açılıp kapatılabilir; üst menüden tarayıcı masaüstü push bildirimleri etkinleştirilebilir. |

> **Toplam Ek Özellik Puanı:** Havuzdan 27 özellik (**44 puan**) + H1 ve H2 özgün özellikleri ile sınavın **50 puanlık ek özellik tavanını** eksiksiz karşılar.
