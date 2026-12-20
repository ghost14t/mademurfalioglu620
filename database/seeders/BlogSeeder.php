<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Blog;
use App\Models\BlogComment;
use App\Models\Category;
use App\Models\PageVisit;
use App\Models\TopicSuggestion;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    public function run()
    {
        $admin = User::where('email', 'admin@pusulagezi.test')->first() ?? User::first();
        $editor = User::where('email', 'editor@pusulagezi.test')->first() ?? $admin;
        $reader = User::where('email', 'okur@pusulagezi.test')->first() ?? $admin;

        $posts = [
            [
                'title' => 'Kapadokya’da 3 Günlük Kusursuz Rota: Vadiler, Gün Doğumu ve Kaya Oteller',
                'destination' => 'Nevşehir, Türkiye',
                'best_season' => 'Nisan – Haziran / Eylül – Ekim',
                'budget' => '4.500 – 7.500 TL (3 gün)',
                'categories' => ['Türkiye Rotaları', 'Kültür ve Tarih'],
                'tags' => ['Kapadokya', 'Göreme', 'Balon Turu', 'Hafta Sonu'],
                'cover_image' => 'https://images.unsplash.com/photo-1641128324972-af3212f0f6bd?auto=format&fit=crop&w=1200&q=80',
                'excerpt' => 'Göreme’nin gün doğumu balonlarından Kızılçukur gün batımına kadar Kapadokya’yı kalabalığa takılmadan gezmenin adım adım planı.',
                'days_ago' => 2,
                'views' => 1480,
                'likes' => 124,
                'shares' => 38,
                'content' => '<h2>1. Gün: Göreme Açık Hava Müzesi ve Aşk Vadisi</h2><p>Kapadokya yolculuğuna erken saatte başlamak hem ışık hem de sakinlik açısından büyük fark yaratır. Sabah 08:30’da <strong>Göreme Açık Hava Müzesi</strong>’ne girerek Karanlık Kilise’deki freskleri kalabalık artmadan görebilirsiniz.</p><h3>Öğleden Sonra Yürüyüşü</h3><p>Öğle yemeği sonrası Aşk Vadisi’nin üst seyir noktasından vadi tabanına inen 4 kilometrelik patika, fotoğraf tutkunları için bölgenin en etkileyici yürüyüşlerinden biridir.</p><h2>2. Gün: Balon İzleme, Uçhisar Kalesi ve Kızılçukur</h2><p>Güneş doğmadan yarım saat önce Gün Doğumu Tepesi’nde yerinizi alın. Sıcak hava balonlarının vadi üzerinde yükselmesini izledikten sonra Uçhisar Kalesi’nden tüm bölgeye 360 derece bakabilirsiniz.</p><h2>3. Gün: Derinkuyu Yeraltı Şehri ve Ihlara Vadisi</h2><p>Son gününüzü yeraltı tarihine ayırın. Derinkuyu’nun sekiz kata inen tünellerini gezdikten sonra Ihlara Vadisi boyunca Melendiz Çayı kıyısında yürüyüp Belisırma’da mola verebilirsiniz.</p><blockquote><p><strong>Pratik İpucu:</strong> Vadi yürüyüşleri için mutlaka bileği destekleyen ve kaymayan tabanlı ayakkabı tercih edin; tüf zemin tozlu ve kaygan olabilir.</p></blockquote>',
            ],
            [
                'title' => 'Kaş ve Kekova’da Turkuaz Koylar: Tekne Turu ve Dalış Rehberi',
                'destination' => 'Antalya, Türkiye',
                'best_season' => 'Mayıs – Ekim',
                'budget' => '6.000 – 9.000 TL (4 gün)',
                'categories' => ['Türkiye Rotaları', 'Doğa ve Kamp'],
                'tags' => ['Kaş', 'Kekova', 'Akdeniz', 'Deniz'],
                'cover_image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80',
                'excerpt' => 'Batık Şehir üzerinde kano yapmak, Kaleköy’de ev yapımı dondurma yemek ve Kaputaş’ın berrak sularında yüzmek için eksiksiz Kaş rehberi.',
                'days_ago' => 5,
                'views' => 1290,
                'likes' => 98,
                'shares' => 29,
                'content' => '<h2>Kaş Merkezde İlk Akşam</h2><p>Uzun Çarşı’nın taş sokaklarında yürüyerek begonviller altındaki küçük atölyeleri gezmek Kaş’ın ritmine girmenin en güzel yoludur. Akşam saatlerinde Antiphellos Antik Tiyatrosu’nda gün batımını izlemeyi unutmayın.</p><h2>Kekova Batık Şehir ve Kaleköy</h2><p>Üçağız limanından kalkan küçük teknelerle ya da rehberli deniz kanosuyla Kekova kıyılarına açılabilirsiniz. Koruma altında olduğu için Batık Şehir’de yüzmek yasak ancak hemen karşısındaki Tersane Koyu’nda serinleyebilirsiniz.</p><h3>Kaleköy’de Ne Yapılır?</h3><ul><li>Simena Kalesi’ne çıkıp lahitler arasından koy manzarasını izleyin.</li><li>Limandaki küçük aile işletmelerinde şeftalili veya keçi sütlü ev yapımı dondurma deneyin.</li></ul><h2>Ulaşım ve Konaklama Notları</h2><p>Dalaman Havalimanı’ndan yaklaşık 2,5 saatlik keyifli bir sahil yoluyla Kaş’a ulaşabilirsiniz. Merkezde kalırsanız gün içi plajlara dolmuşla rahatça gidip gelebilirsiniz.</p>',
            ],
            [
                'title' => 'Doğu Ekspresi ile Kars Yolculuğu: Bilet, Vagon Seçimi ve Şehir Gezisi',
                'destination' => 'Kars, Türkiye',
                'best_season' => 'Aralık – Şubat',
                'budget' => '3.500 – 6.000 TL (3 gün)',
                'categories' => ['Türkiye Rotaları', 'Kültür ve Tarih', 'Bütçe Dostu Seyahat'],
                'tags' => ['Doğu Ekspresi', 'Kars', 'Tren', 'Kış'],
                'cover_image' => 'https://images.unsplash.com/photo-1474487548417-781cb71495f3?auto=format&fit=crop&w=1200&q=80',
                'excerpt' => 'Ankara’dan Kars’a uzanan 26 saatlik masalsı tren yolculuğu, Ani Harabeleri ve Çıldır Gölü üzerinde kızak deneyimi.',
                'days_ago' => 9,
                'views' => 1120,
                'likes' => 110,
                'shares' => 44,
                'content' => '<h2>Turistik mi, Ana Hat Doğu Ekspresi mi?</h2><p>Ana hat Doğu Ekspresi daha ekonomik olup pulman ve örtülü kuşetli vagonlar sunar. Turistik Doğu Ekspresi ise Erzincan, Erzurum ve İliç gibi duraklarda uzun gezi molaları verir ve yalnızca yataklı vagonlardan oluşur.</p><h2>Trende Yanınıza Almanız Gerekenler</h2><ul><li>Çoklu priz (kompartımanlarda genellikle tek priz bulunur).</li><li>Termos, bitki çayı ve kolay atıştırmalıklar.</li><li>İnce ama sıcak tutan katmanlı kıyafetler.</li></ul><h2>Kars’ta Mutlaka Görülmesi Gereken 3 Yer</h2><h3>1. Ani Ören Yeri</h3><p>Arpaçay kıyısındaki orta çağ kenti, kar altında olağanüstü bir atmosfere bürünür.</p><h3>2. Çıldır Gölü</h3><p>Kış aylarında tamamen donan göl üzerinde atlı kızak turu yapabilir, göl kıyısında sarı balık tadabilirsiniz.</p><h3>3. Baltık Mimarisi Sokakları</h3><p>Kars merkezindeki kesme taş konaklar ve Kars Kalesi yürüyerek yarım günde keşfedilebilir.</p>',
            ],
            [
                'title' => 'Prag Gezi Rehberi: Masalsı Köprüler ve Bütçe Dostu 3 Gün',
                'destination' => 'Prag, Çekya',
                'best_season' => 'Mayıs – Haziran / Eylül',
                'budget' => '12.000 – 18.000 TL (3 gün)',
                'categories' => ['Avrupa Şehirleri', 'Bütçe Dostu Seyahat'],
                'tags' => ['Prag', 'Avrupa', 'Şehir Turu', 'Mimari'],
                'cover_image' => 'https://images.unsplash.com/photo-1519677100203-a0e668c92439?auto=format&fit=crop&w=1200&q=80',
                'excerpt' => 'Charles Köprüsü’nden Eski Şehir Meydanı’na, uygun fiyatlı tramvay biletlerinden yerel fırınlara kadar Prag planı.',
                'days_ago' => 14,
                'views' => 980,
                'likes' => 76,
                'shares' => 21,
                'content' => '<h2>Eski Şehir ve Astronomik Saat</h2><p>Prag’ın kalbi Staré Město meydanında atar. 1410 yılından beri çalışan Astronomik Saat’in her saat başı gerçekleşen kısa gösterisini izledikten sonra dar ara sokaklara saparak turist kalabalığından uzaklaşabilirsiniz.</p><h2>Charles Köprüsü’nü Ne Zaman Geçmeli?</h2><p>Gündüz saatlerinde oldukça kalabalık olan köprü, sabah 07:00 civarında neredeyse tamamen sessizdir. Vltava Nehri üzerindeki sis ve heykeller bu saatte en güzel kareleri verir.</p><h2>Şehir İçi Ulaşım ve Bütçe</h2><p>Prag yürüyerek gezmesi çok kolay bir şehir. Yine de 72 saatlik toplu taşıma kartı alarak tramvaylarla Prag Kalesi’ne ve Vyšehrad tepesine yorulmadan çıkabilirsiniz.</p>',
            ],
            [
                'title' => 'Gaziantep Gastronomi Rotası: 48 Saatte Hangi Duraklarda Ne Yenir?',
                'destination' => 'Gaziantep, Türkiye',
                'best_season' => 'İlkbahar ve Sonbahar',
                'budget' => '4.000 – 6.500 TL (2 gün)',
                'categories' => ['Gastronomi', 'Türkiye Rotaları', 'Hafta Sonu Kaçamakları'],
                'tags' => ['Gaziantep', 'Yemek', 'Baklava', 'Zeugma'],
                'cover_image' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1200&q=80',
                'excerpt' => 'Sabah beyran ve katmerle başlayıp Bakırcılar Çarşısı, Zeugma Mozaik Müzesi ve fıstıklı baklava duraklarıyla dolu 2 günlük plan.',
                'days_ago' => 19,
                'views' => 1045,
                'likes' => 89,
                'shares' => 33,
                'content' => '<h2>Sabah Erken: Beyran ve Katmer</h2><p>Gaziantep’te gün erken başlar. Sabah 07:30 civarında sıcak bir kase beyran içtikten sonra incecik hamur, kaymak ve Antep fıstığıyla hazırlanan katmerle güne enerjik bir başlangıç yapabilirsiniz.</p><h2>Yemek Arasında Kültür Durakları</h2><h3>Zeugma Mozaik Müzesi</h3><p>Dünyanın en büyük mozaik müzelerinden biri olan Zeugma’da Çingene Kızı mozaiğini görmek için en az 2 saat ayırın.</p><h3>Bakırcılar Çarşısı ve Tahmis Kahvesi</h3><p>Çarşıda el işçiliği bakırları inceledikten sonra 1635’ten beri hizmet veren Tahmis Kahvesi’nde menengiç kahvesi molası verin.</p><h2>Akşam Yemeği ve Eve Dönüş Alışverişi</h2><p>Alinazik, patlıcan kebabı ve yuvalama şehrin öne çıkan tatlarıdır. Dönüşte taze çekilmiş baharat ve kuru baklava almak için Elmacı Pazarı’na uğrayabilirsiniz.</p>',
            ],
            [
                'title' => 'Likya Yolu Başlangıç Rehberi: İlk Kez Yürüyecekler İçin 5 Altın Kural',
                'destination' => 'Muğla – Antalya, Türkiye',
                'best_season' => 'Mart – Mayıs / Ekim – Kasım',
                'budget' => '2.500 – 4.500 TL (5 gün)',
                'categories' => ['Doğa ve Kamp', 'Bütçe Dostu Seyahat', 'Gezi İpuçları'],
                'tags' => ['Likya Yolu', 'Trekking', 'Kamp', 'Doğa'],
                'cover_image' => 'https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=1200&q=80',
                'excerpt' => 'Fethiye’den Antalya’ya uzanan 540 km’lik Likya Yolu’nda hangi etaptan başlamalı, çantada neler olmalı ve GPX rotası nasıl hazırlanır?',
                'days_ago' => 25,
                'views' => 875,
                'likes' => 67,
                'shares' => 19,
                'content' => '<h2>İlk Kez Yürüyecekler İçin En Uygun Etap</h2><p>Tüm parkuru tek seferde yürümek yaklaşık bir ay sürer. Başlangıç için <strong>Ovacık – Faralya – Kabak – Alınca</strong> hattı (3-4 gün) hem muhteşem Kelebekler Vadisi manzaraları hem de pansiyon imkânlarıyla en ideal seçenektir.</p><h2>Sırt Çantası Ağırlığı ve Malzeme</h2><p>Çantanızın toplam ağırlığı vücut ağırlığınızın %15’ini geçmemelidir. En az 2 litre su kapasitesi, kafa feneri, ilk yardım kiti ve güneş şapkası olmazsa olmazdır.</p><h2>Çevrimdışı Rota Verisi (GeoJSON Örneği)</h2><p>Telefonun çekmediği koylarda harita uygulamalarına aktarmak için kendi durak noktalarınızı basit bir JSON dosyasında saklayabilirsiniz:</p><pre><code class="language-json">{
  "rota": "Likya Yolu - Başlangıç Etabı",
  "toplam_mesafe_km": 38.4,
  "duraklar": [
    { "ad": "Ovacık Başlangıç", "rakim": 310, "su": true },
    { "ad": "Faralya", "rakim": 340, "su": true },
    { "ad": "Kabak Koyu", "rakim": 20, "su": true },
    { "ad": "Alınca", "rakim": 720, "su": true }
  ]
}</code></pre><h2>Su ve İşaretleme</h2><p>Kırmızı-beyaz taş işaretlemeleri takip edin. Özellikle sıcak günlerde su kaynaklarını önceden kontrol ederek yola çıkın.</p>',
            ],
            [
                'title' => 'Roma’da 4 Günde Tarih ve Lezzet: Kolezyum’dan Trastevere’ye',
                'destination' => 'Roma, İtalya',
                'best_season' => 'Nisan – Haziran / Ekim',
                'budget' => '18.000 – 26.000 TL (4 gün)',
                'categories' => ['Avrupa Şehirleri', 'Kültür ve Tarih', 'Gastronomi'],
                'tags' => ['Roma', 'İtalya', 'Avrupa', 'Müze'],
                'cover_image' => 'https://images.unsplash.com/photo-1552832230-c0197dd311b5?auto=format&fit=crop&w=1200&q=80',
                'excerpt' => 'Açık hava müzesi Roma’da bilet kuyruklarına takılmadan gezme tüyoları, ücretsiz çeşmeler ve Trastevere’nin en samimi akşamları.',
                'days_ago' => 33,
                'views' => 910,
                'likes' => 81,
                'shares' => 24,
                'content' => '<h2>Biletleri Önceden Planlayın</h2><p>Kolezyum, Roma Forumu ve Vatikan Müzeleri için online biletleri seyahatten en az 3 hafta önce almak saatler süren kuyruklardan kurtarır.</p><h2>Yürüyerek Keşfedilen Klasik Hat</h2><p>İspanyol Merdivenleri’nden başlayıp Trevi Çeşmesi, Pantheon ve Piazza Navona’yı tek bir sabah yürüyüşünde birleştirebilirsiniz. Şehrin her köşesindeki <em>nasoni</em> çeşmelerinden buz gibi içme suyu doldurabilirsiniz.</p><h2>Trastevere’de Akşam</h2><p>Tiber Nehri’nin batı yakasındaki Trastevere mahallesi, sarmaşıklı binaları ve küçük makarna dükkanlarıyla Roma’nın en sıcak yüzünü sunar.</p>',
            ],
            [
                'title' => 'Mardin’in Taş Sokaklarında Zaman Yolculuğu: Midyat ve Dara',
                'destination' => 'Mardin, Türkiye',
                'best_season' => 'Mart – Mayıs / Ekim – Kasım',
                'budget' => '4.500 – 7.000 TL (3 gün)',
                'categories' => ['Türkiye Rotaları', 'Kültür ve Tarih'],
                'tags' => ['Mardin', 'Mezopotamya', 'Midyat', 'Tarih'],
                'cover_image' => 'https://images.unsplash.com/photo-1541432901042-2d8bd64b4a9b?auto=format&fit=crop&w=1200&q=80',
                'excerpt' => 'Mezopotamya Ovası’na bakan taş teraslar, Zinciriye Medresesi, Dara Antik Kenti ve süryani kahvesi eşliğinde Mardin notları.',
                'days_ago' => 45,
                'views' => 830,
                'likes' => 72,
                'shares' => 18,
                'content' => '<h2>Eski Mardin’in Abbaraları</h2><p>Gündüz güneşten, akşam rüzgârdan koruyan taş geçitler (abbaralar) arasında kaybolmak Mardin’in en keyifli aktivitesidir. Ana caddeye paralel dar merdivenlere sapmaktan çekinmeyin.</p><h2>Dara Antik Kenti ve Deyrulzafaran</h2><p>Şehir merkezine 30 km uzaklıktaki Dara Antik Kenti’nin kaya mezarları ve dev su sarnıçları mutlaka görülmelidir. Dönüş yolunda Deyrulzafaran Manastırı’na uğrayabilirsiniz.</p><h2>Gün Batımı Noktası</h2><p>Zinciriye Medresesi’nin avlusundan altın rengine bürünen Mezopotamya Ovası’nı izlemek unutulmaz bir kapanış olur.</p>',
            ],
            [
                'title' => 'Lizbon’da Sarı Tramvaylar, Fado ve Atlantik Rüzgârı',
                'destination' => 'Lizbon, Portekiz',
                'best_season' => 'Mayıs – Eylül',
                'budget' => '16.000 – 24.000 TL (4 gün)',
                'categories' => ['Avrupa Şehirleri', 'Gastronomi'],
                'tags' => ['Lizbon', 'Portekiz', 'Avrupa', 'Okyanus'],
                'cover_image' => 'https://images.unsplash.com/photo-1555881400-74d7acaacd8b?auto=format&fit=crop&w=1200&q=80',
                'excerpt' => 'Alfama’nın dik yokuşları, Belém’de taze Pastel de Nata ve Sintra’nın renkli saraylarıyla 4 günlük Lizbon rehberi.',
                'days_ago' => 62,
                'views' => 740,
                'likes' => 63,
                'shares' => 15,
                'content' => '<h2>Alfama ve Miradouro Tepeleri</h2><p>Lizbon yedi tepe üzerine kurulu olduğu için her köşede <em>miradouro</em> adı verilen seyir terasları karşınıza çıkar. Gün batımı için Miradouro de Santa Luzia harika bir seçimdir.</p><h2>Belém Bölgesi</h2><p>Tejo Nehri kıyısındaki Belém Kulesi ve Jerónimos Manastırı’nı gezdikten sonra hemen yanındaki tarihi fırında tarçınlı Pastel de Nata tadabilirsiniz.</p><h2>Günübirlik Sintra Kaçamağı</h2><p>Rossio İstasyonu’ndan 40 dakikalık tren yolculuğuyla masal kitaplarını andıran Pena Sarayı ve Quinta da Regaleira’ya ulaşabilirsiniz.</p>',
            ],
            [
                'title' => 'Urla ve Çeşme Yarımadası: Bağ Yolu, Enginar ve Sakin Koylar',
                'destination' => 'İzmir, Türkiye',
                'best_season' => 'Nisan – Haziran / Eylül',
                'budget' => '4.000 – 6.000 TL (2 gün)',
                'categories' => ['Hafta Sonu Kaçamakları', 'Gastronomi', 'Türkiye Rotaları'],
                'tags' => ['Urla', 'İzmir', 'Ege', 'Hafta Sonu'],
                'cover_image' => 'https://images.unsplash.com/photo-1533105079780-92b9be482077?auto=format&fit=crop&w=1200&q=80',
                'excerpt' => 'Sanat Sokağı’nda sabah kahvesi, zeytinlikler arasında bisiklet ve Ege’nin dingin koylarında hafta sonu molası.',
                'days_ago' => 78,
                'views' => 690,
                'likes' => 54,
                'shares' => 14,
                'content' => '<h2>Urla Sanat Sokağı</h2><p>Hafta sonu erken saatte Sanat Sokağı’na varırsanız seramik atölyelerini ve sahafları sakin sakin gezebilirsiniz. Öğle yemeğinde mevsimine göre zeytinyağlı enginar ve Ege otları denemelisiniz.</p><h2>Demircili ve Altınköy Koyları</h2><p>Kalabalık plaj kulüpleri yerine doğayla baş başa kalmak isteyenler için Demircili Koyu berrak suyu ve taşlık sahiliyle öne çıkar.</p>',
            ],
            [
                'title' => 'Karadeniz Yaylalarında Sis ve Yeşil: Pokut, Sal ve Ayder Notları',
                'destination' => 'Rize, Türkiye',
                'best_season' => 'Temmuz – Eylül',
                'budget' => '5.500 – 8.000 TL (4 gün)',
                'categories' => ['Doğa ve Kamp', 'Türkiye Rotaları'],
                'tags' => ['Karadeniz', 'Rize', 'Yayla', 'Doğa'],
                'cover_image' => 'https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1200&q=80',
                'excerpt' => 'Fırtına Deresi’nin taş köprülerinden 2.050 metre rakımlı Pokut Yaylası’na çıkarken bilmeniz gereken yol ve hava durumu ipuçları.',
                'days_ago' => 95,
                'views' => 815,
                'likes' => 71,
                'shares' => 22,
                'content' => '<h2>Pokut ve Sal Yaylası Yürüyüşü</h2><p>Pokut’tan Sal Yaylası’na orman içinden geçen 20 dakikalık patika, Karadeniz’in en fotojenik yürüyüşlerinden biridir. Öğleden sonra sis çökmeden önce manzarayı yakalamak için sabah saatlerini değerlendirin.</p><h2>Hava Durumu ve Kıyafet</h2><p>Temmuz ayında bile akşamları sıcaklık 10 derecenin altına düşebilir. Yağmurluk, polar ve yedek çorap mutlaka çantanızda olsun.</p>',
            ],
            [
                'title' => 'Bozcaada’da Rüzgâr Gülleri ve Taş Evler: 2 Günlük Ada Planı',
                'destination' => 'Çanakkale, Türkiye',
                'best_season' => 'Mayıs – Eylül',
                'budget' => '4.500 – 7.000 TL (2 gün)',
                'categories' => ['Hafta Sonu Kaçamakları', 'Türkiye Rotaları'],
                'tags' => ['Bozcaada', 'Ada', 'Ege', 'Hafta Sonu'],
                'cover_image' => 'https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&w=1200&q=80',
                'excerpt' => 'Geyikli feribotundan Polente Feneri’ne, Ayazma Plajı’ndan Rum Mahallesi’nin sakin sokaklarına Bozcaada rehberi.',
                'days_ago' => 118,
                'views' => 640,
                'likes' => 49,
                'shares' => 11,
                'content' => '<h2>Feribot ve Ada İçi Ulaşım</h2><p>Geyikli İskelesi’nden kalkan feribot yolculuğu yaklaşık 30 dakika sürer. Yoğun yaz hafta sonlarında araç rezervasyonunu önceden yaptırmak büyük kolaylık sağlar.</p><h2>Polente Feneri’nde Gün Batımı</h2><p>Adanın en batı ucundaki rüzgâr güllerinin altında gün batımını izlemek Bozcaada’nın klasikleşmiş ritüelidir.</p>',
            ],
            [
                'title' => 'Tek Sırt Çantasıyla 7 Günlük Seyahat: Minimalist Paketleme Listesi',
                'destination' => 'Tüm Rotalar',
                'best_season' => 'Yıl Boyu',
                'budget' => 'Ekstra Bagaj Ücreti: 0 TL',
                'categories' => ['Gezi İpuçları', 'Bütçe Dostu Seyahat'],
                'tags' => ['Minimalizm', 'Sırt Çantası', 'İpuçları', 'Bütçe'],
                'cover_image' => 'https://images.unsplash.com/photo-1501555088652-021faa106b9b?auto=format&fit=crop&w=1200&q=80',
                'excerpt' => 'Kabin boyu tek bir 35 litrelik sırt çantasıyla hem uçak bagaj ücretinden kurtulun hem de şehirler arasında özgürce hareket edin.',
                'days_ago' => 145,
                'views' => 770,
                'likes' => 65,
                'shares' => 27,
                'content' => '<h2>Kapsül Gardırop Mantığı</h2><p>Birbiriyle uyumlu 2-3 renk seçmek kombin derdini bitirir. Çabuk kuruyan kumaşlar sayesinde 4 günlük kıyafetle 2 haftalık yolculuk yapabilirsiniz.</p><h2>Olmazsa Olmaz Küçük Yardımcılar</h2><ul><li>Sıkıştırma (packing cube) çantaları.</li><li>Evrensel priz dönüştürücü ve 10.000 mAh powerbank.</li><li>Katlanabilir su matarası ve mikrofiber havlu.</li></ul>',
            ],
            [
                'title' => 'Budapeşte’de Tuna Kıyısı: Termal Hamamlar ve Gece Manzaraları',
                'destination' => 'Budapeşte, Macaristan',
                'best_season' => 'İlkbahar ve Sonbahar',
                'budget' => '13.000 – 19.000 TL (3 gün)',
                'categories' => ['Avrupa Şehirleri', 'Bütçe Dostu Seyahat'],
                'tags' => ['Budapeşte', 'Macaristan', 'Avrupa', 'Tuna'],
                'cover_image' => 'https://images.unsplash.com/photo-1551867633-194f125bddfa?auto=format&fit=crop&w=1200&q=80',
                'excerpt' => 'Balıkçı Tabyası’ndan Parlamento’yu izlemek, Széchenyi Termal Hamamı’nda dinlenmek ve Buda-Peşte yakalarını keşfetmek.',
                'days_ago' => 172,
                'views' => 590,
                'likes' => 45,
                'shares' => 12,
                'content' => '<h2>Buda ve Peşte Yakası</h2><p>Tuna Nehri şehri ikiye ayırır: Tepelik ve tarihi Buda yakası ile düz, hareketli Peşte yakası. İkisini birbirine bağlayan Zincirli Köprü akşam ışıklarıyla büyüleyicidir.</p><h2>Parlamento ve Balıkçı Tabyası</h2><p>Gün batımında Balıkçı Tabyası’na çıkarak Parlamento Binası’nın aydınlatılmasını izleyebilirsiniz.</p>',
            ],
            [
                'title' => 'Amasra’da Karadeniz’e Karşı Hafta Sonu: Kale, Salata ve Küçük Liman',
                'destination' => 'Bartın, Türkiye',
                'best_season' => 'Mayıs – Ekim',
                'budget' => '2.500 – 4.000 TL (2 gün)',
                'categories' => ['Hafta Sonu Kaçamakları', 'Gastronomi', 'Bütçe Dostu Seyahat'],
                'tags' => ['Amasra', 'Karadeniz', 'Hafta Sonu', 'Balık'],
                'cover_image' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1200&q=80',
                'excerpt' => 'İstanbul ve Ankara’dan kısa sürede ulaşılabilen şirin sahil kasabası Amasra’da iki günlük huzurlu gezi planı.',
                'days_ago' => 205,
                'views' => 520,
                'likes' => 41,
                'shares' => 9,
                'content' => '<h2>Kemere Köprüsü ve Boztepe</h2><p>Roma döneminden kalma Kemere Köprüsü’nden yürüyerek Boztepe’ye geçip Ağlayan Ağaç noktasında çay içebilirsiniz.</p><h2>Meşhur Amasra Salatası</h2><p>Otuzun üzerinde taze sebze ve yeşillikle hazırlanan Amasra salatası, liman manzaralı restoranlarda mevsim balığının en iyi eşlikçisidir.</p>',
            ],
        ];

        $createdBlogs = [];

        foreach ($posts as $index => $item) {
            $slug = Str::slug($item['title']);
            $publishedAt = now()->subDays($item['days_ago']);

            $blog = Blog::updateOrCreate(
                ['slug' => $slug],
                [
                    'user_id' => $index % 3 === 0 ? $editor->id : $admin->id,
                    'title' => $item['title'],
                    'destination' => $item['destination'],
                    'best_season' => $item['best_season'],
                    'budget' => $item['budget'],
                    'tags' => $item['tags'],
                    'excerpt' => $item['excerpt'],
                    'meta_title' => $item['title'],
                    'meta_description' => $item['excerpt'],
                    'content' => $item['content'],
                    'cover_image' => $item['cover_image'],
                    'is_published' => true,
                    'published_at' => $publishedAt,
                    'views_count' => $item['views'],
                    'likes_count' => $item['likes'],
                    'dislikes_count' => max(1, (int) ($item['likes'] / 18)),
                    'shares_count' => $item['shares'],
                ]
            );

            $categoryIds = collect($item['categories'])->map(function ($name) {
                return Category::firstOrCreate(
                    ['name' => $name],
                    ['slug' => Str::slug($name)]
                )->id;
            })->all();

            $blog->categories()->sync($categoryIds);
            $createdBlogs[] = $blog;
        }

        // Örnek yorumlar (ilk 4 yazıya)
        $sampleComments = [
            'Harika bir rota olmuş! Özellikle sabah saatleri tavsiyesini not aldım.',
            'Geçen yaz benzer bir planla gitmiştik, bütçe tahmini oldukça gerçekçi.',
            'Rota bilgi kartı çok pratik, tek bakışta ne zaman gidileceğini görmek güzel.',
            'Yeni yazılarınızı merakla bekliyorum, elinize sağlık.',
        ];
        foreach (array_slice($createdBlogs, 0, 4) as $idx => $blog) {
            BlogComment::firstOrCreate(
                ['seed_key' => 'pusula-demo-comment-'.$blog->id],
                [
                    'blog_id' => $blog->id,
                    'user_id' => $reader->id,
                    'body' => $sampleComments[$idx % count($sampleComments)],
                    'status' => 'visible',
                    'created_at' => now()->subDays($idx + 1),
                    'updated_at' => now()->subDays($idx + 1),
                ]
            );
        }

        // Son 14 gün için örnek sayfa ziyaretleri (Grafikli istatistikler #38 ve Trend yazılar #15 için)
        if (PageVisit::count() < 20 && count($createdBlogs) > 0) {
            for ($day = 13; $day >= 0; $day--) {
                $visitsPerDay = 8 + (($day * 5) % 14);
                for ($v = 0; $v < $visitsPerDay; $v++) {
                    $b = $createdBlogs[($day + $v) % min(8, count($createdBlogs))];
                    PageVisit::create([
                        'user_id' => $v % 3 === 0 ? $reader->id : null,
                        'blog_id' => $b->id,
                        'path' => 'blog/'.$b->slug,
                        'route_name' => 'blogs.show',
                        'session_hash' => hash('sha256', 'seed-session-'.$day.'-'.$v),
                        'visited_at' => now()->subDays($day)->setHour(9 + ($v % 12)),
                    ]);
                }
            }
        }

        // Örnek konu önerileri (#22)
        if (TopicSuggestion::count() === 0) {
            TopicSuggestion::create([
                'user_id' => $reader->id,
                'name' => 'Kerem Yılmaz',
                'email' => 'okur@pusulagezi.test',
                'topic' => 'Safranbolu ve Kastamonu 2 Günlük Kültür Rotası',
                'message' => 'Tarihi konaklar ve kanyon yürüyüşlerini birleştiren bir hafta sonu rehberi hazırlayabilir misiniz?',
                'status' => 'bekliyor',
            ]);
            TopicSuggestion::create([
                'name' => 'Selin Demir',
                'email' => 'selin@example.test',
                'topic' => 'Balkanlar Vizesiz Tren ve Otobüs Rotası',
                'message' => 'Öğrenci bütçesiyle Saraybosna, Mostar ve Belgrad rotası çok faydalı olur.',
                'status' => 'kabul',
            ]);
        }

        // Örnek okuma listesi kaydı (#6)
        if ($reader && count($createdBlogs) >= 2) {
            $reader->readingList()->syncWithoutDetaching([$createdBlogs[0]->id, $createdBlogs[1]->id]);
        }

        // İlk etkinlik günlüğü kaydı (#40)
        if (ActivityLog::count() === 0) {
            ActivityLog::create([
                'user_id' => $admin?->id,
                'action' => 'kurulum',
                'subject_type' => 'SiteSetting',
                'subject_id' => 1,
                'description' => 'Pusula Gezi başlangıç verileri ve gezi rehberleri yüklendi.',
                'ip' => '127.0.0.1',
                'created_at' => now(),
            ]);
        }
    }
}
