# Pusula Gezi · Laravel Gezi & Rota Rehberi Blogu

**Hazırlayan:** M. Adem Urfalıoğlu (Okul No: 620)  
**GitHub Deposu:** https://github.com/ghost14t/mademurfalioglu620  
**Ders:** Web Tabanlı Uygulama Geliştirme (1. Dönem 2. Uygulama Sınavı Projesi)  
**Tema / Konu:** Gezi, Rota & Kültür Rehberi (**Pusula Gezi**)

---

## 1. Gereksinimler

- PHP `8.1+` (WAMP Server PHP `8.3.28` ile test edilmiştir)
- Composer
- MySQL / MariaDB (WAMP Server)
- Node.js ve npm

---

## 2. Kurulum Adımları

```bash
# 1) PHP bağımlılıklarını kurun
composer install

# 2) Ortam dosyasını oluşturun ve veritabanı bilgilerini düzenleyin
cp .env.example .env
# .env içinde DB_DATABASE=mademurfalioglu (veya kendi veritabanı adınız) yapın

# 3) Uygulama anahtarını oluşturun
php artisan key:generate

# 4) Storage sembolik bağlantısını oluşturun
php artisan storage:link

# 5) Tabloları oluşturun ve örnek verileri (15 gezi yazısı, kategoriler, kullanıcılar, yorumlar) yükleyin
php artisan migrate --seed

# 6) Ön yüz paketlerini derleyin (isteğe bağlı)
npm install
npm run dev

# 7) Geliştirme sunucusunu başlatın (veya WAMP Server üzerinden açın)
php artisan serve
```

> **WAMP Server ile çalıştırma:** Proje klasörü `C:\wamp64\www\mademurfalioglu620` dizinindedir. WAMP Apache açıkken tarayıcıdan `http://localhost/mademurfalioglu620/public` (veya VirtualHost üzerinden) erişebilirsiniz.

---

## 3. Hazır Giriş Bilgileri (Yönetici / Editör / Kullanıcı)

`php artisan migrate --seed` (veya `mademurfalioglu.sql` içe aktarımı) ile aşağıdaki 3 rol için hazır hesaplar oluşturulur:

| Rol | Kullanıcı Adı / Ad Soyad | E-posta | Şifre |
| --- | --- | --- | --- |
| **Admin (Yönetici)** | M. Adem Urfalıoğlu | `admin@pusulagezi.test` | `password` |
| **Editör** | Zeynep Karaca (Editör) | `editor@pusulagezi.test` | `password` |
| **Kullanıcı (Okur)** | Kerem Yılmaz (Okur) | `okur@pusulagezi.test` | `password` |

- **Giriş Sayfası:** `/login`
- **Yönetim Paneli (Admin & Editör):** `/admin/dashboard`
- **Bakım Modu Yönetici Geçiş Adresi:** `/pusula-admin` (Bakım modu açıkken tarayıcıya yönetici çerezi tanımlar)

---

## 4. Önemli Uç Noktalar

- **Anasayfa:** `/`
- **Rotalar (Blog Listesi & Arama/Filtre/Arşiv):** `/blog-yazilarim`
- **Rota / Konu Öner:** `/konu-oner`
- **Okuma Listem (Giriş gerekli):** `/okuma-listem`
- **RSS 2.0 Beslemesi:** `/rss.xml`
- **REST API Dokümanı:** `/api-dokumani` (`/api/v1/blogs`, `/api/v1/categories`, `/api/v1/stats`)
- **KVKK Aydınlatma Metni:** `/kvkk`
- **Site Haritası & Robots:** `/sitemap.xml`, `/robots.txt`

---

## 5. Otomatik Testleri Çalıştırma

```bash
php artisan test
```

---

## 6. Yapılış Adımları (Kısa Özet)

1. **Temel Proje & Ortam:** `blogornek11b` incelendi, proje `mademurfalioglu620` olarak yapılandırıldı, PHP 8.3 + MySQL (`mademurfalioglu`) ile kuruldu.
2. **Veritabanı & İçerik:** Gezi Bilgi Kartı, Okuma Listesi, Etkinlik Günlüğü, Konu Önerileri, Yasaklı Kelimeler ve Paylaşım Sayacı için 6 yeni migration + 15 özgün Türkçe gezi yazısı (Seeder) eklendi.
3. **Özgün Tasarım & Animasyon:** Eski tema tamamen kaldırıldı; Apple/kurumsal tarzda ön yüz, giriş/kayıt ekranları ve uyumlu Admin Paneli, 3D scroll vitrin, 3D tilt/spotlight kartlar ve 3'lü tema seçici (Açık/Koyu/Sepya) tasarlandı.
4. **Ek Özellikler:** Okuma araçları (süre, TOC, ilerleme çubuğu, odak modu, sesli dinle, PDF, kod kopyala), canlı arama, etiket bulutu, arşiv, 7 günlük trendler, konu önerme, Chart.js grafikleri, CSV & SQL yedekleme, KVKK/hesap veri yönetimi, RSS, REST API, bakım modu ve push bildirimi eklendi.
5. **Test & Yayın:** Saf UTF-8 `mademurfalioglu.sql` yedeği temiz veritabanında içe aktarma testiyle doğrulandı, `php artisan test` (9/9) çalıştırıldı ve GitHub'da yayınlandı.

> Detaylı süreç ve rol hiyerarşisi için: [PROJE-SURECI.md](PROJE-SURECI.md)
