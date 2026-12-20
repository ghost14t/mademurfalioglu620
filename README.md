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

> **WAMP Server ile çalıştırma:** Proje klasörü `C:\wamp64\www\mademurfalioglu` dizinindedir. WAMP Apache açıkken tarayıcıdan `http://localhost/mademurfalioglu/public` (veya VirtualHost üzerinden) erişebilirsiniz.

---

## 3. Demo Giriş Bilgileri

`php artisan migrate --seed` komutu aşağıdaki hazır hesapları oluşturur (tümünün şifresi **`password`**):

| Rol | Ad Soyad | E-posta | Şifre |
| --- | --- | --- | --- |
| **Yönetici** | M. Adem Urfalıoğlu | `admin@pusulagezi.test` | `password` |
| **Editör** | Zeynep Karaca (Editör) | `editor@pusulagezi.test` | `password` |
| **Kullanıcı** | Kerem Yılmaz (Okur) | `okur@pusulagezi.test` | `password` |

- **Yönetim Paneli:** `/admin/dashboard`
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

## 6. Proje Süreci ve Özellik Listesi

Temel projeden çıkarılan özellik listesi, rol hiyerarşisi ve eklenen tüm ek özelliklerin detaylı açıklamaları [PROJE-SURECI.md](PROJE-SURECI.md) dosyasında yer almaktadır.
