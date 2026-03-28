-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Anamakine: localhost:3306
-- Üretim Zamanı: 29 Mar 2026, 01:16:26
-- Sunucu sürümü: 10.11.15-MariaDB-cll-lve
-- PHP Sürümü: 8.4.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `ugurkaya_web`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `email`, `password_hash`, `full_name`, `avatar`, `is_active`, `last_login`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Uğur Kaya', NULL, 1, NULL, '2026-03-28 23:38:04', '2026-03-28 23:38:04');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `excerpt` text DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `tags` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`tags`)),
  `author_id` int(11) DEFAULT NULL,
  `view_count` int(11) DEFAULT 0,
  `is_published` tinyint(1) DEFAULT 0,
  `published_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `message` text NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `ip_address`, `is_read`, `created_at`) VALUES
(2, 'Ali göl', 'aligol3434@gmail.com', 'Merhaba', 'Merhaba', '88.225.213.121', 1, '2026-03-29 01:12:48');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `experiences`
--

CREATE TABLE `experiences` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `company` varchar(200) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `is_current` tinyint(1) DEFAULT 0,
  `description` text DEFAULT NULL,
  `technologies` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`technologies`)),
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `experiences`
--

INSERT INTO `experiences` (`id`, `title`, `company`, `location`, `start_date`, `end_date`, `is_current`, `description`, `technologies`, `sort_order`, `is_active`, `created_at`) VALUES
(1, 'Freelance Yazılımcı', 'Serbest Çalışan', 'İstanbul, Türkiye', '2023-01-01', NULL, 1, 'Farklı sektörlerden müşteriler için web uygulamaları, e-ticaret platformları ve özel yazılım çözümleri geliştiriyorum.', '[\"PHP\", \"Laravel\", \"React\", \"MySQL\"]', 1, 1, '2026-03-28 23:38:04'),
(2, 'Senior Web Developer', 'SANK  Yazılım', 'İstanbul, Türkiye', '2021-06-01', '2022-12-31', 0, 'E-ticaret platformlarının backend geliştirmesini yaptım. Mikroservis mimarisi ve API entegrasyonları üzerinde çalıştım.', '[\"PHP\", \"Laravel\", \"Vue.js\", \"Docker\"]', 2, 1, '2026-03-28 23:38:04'),
(3, 'Web Developer', 'Bulut Teknoloji', 'Ankara, Türkiye', '2019-03-01', '2021-05-31', 0, 'Kurumsal web siteleri ve içerik yönetim sistemleri geliştirdim. Veritabanı optimizasyonu ve performans iyileştirmeleri yaptım.', '[\"PHP\", \"JavaScript\", \"MySQL\", \"jQuery\"]', 3, 1, '2026-03-28 23:38:04');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `projects`
--

CREATE TABLE `projects` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `full_description` longtext DEFAULT NULL,
  `category` varchar(50) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `gallery` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`gallery`)),
  `video_url` varchar(255) DEFAULT NULL,
  `technologies` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`technologies`)),
  `demo_url` varchar(255) DEFAULT NULL,
  `github_url` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `projects`
--

INSERT INTO `projects` (`id`, `title`, `slug`, `description`, `full_description`, `category`, `image`, `gallery`, `video_url`, `technologies`, `demo_url`, `github_url`, `is_featured`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'FULL SYSTEM - SATIŞ PANELİ', 'mt2-full-system', 'FULL SYSTEM - SATIŞ PANELİ', 'TJA Satış Paneli: Kapsamlı Dijital Ticaret ve Yönetim Platformu​\r\nBu sistem; kullanıcı yönetimi, ilan pazarlama, abonelik takibi ve finansal işlemlerin tek bir merkezden yönetilmesi için özel olarak geliştirilmiş bir altyapıya sahiptir.\r\n\r\n1. Üyelik ve Abonelik Ekosistemi​\r\nSistemin kalbinde, kullanıcıların sadakatini ve sürekliliğini sağlayan gelişmiş bir abonelik yapısı bulunur:\r\n\r\nAbonelik Yönetimi: Kullanıcılar sistemden farklı paketler satın alabilir. abonelikler.php üzerinden bu aboneliklerin başlangıç, bitiş ve aktiflik durumları anlık olarak takip edilir.\r\nKullanıcı Paneli: Müşteriler kendi profillerini yönetebilir, geçmiş satın alımlarını görebilir ve mevcut yetkilerini kontrol edebilirler.\r\n2. Pazar Yeri (Marketplace) ve İlan Sistemi​\r\nSistem, sadece sizin ürün satmanıza değil, bir platform oluşturmanıza olanak tanır:\r\n\r\nİlan Kategorizasyonu: Satışa sunulan ürünler veya hizmetler pazar-yeri/ilanlar.php modülü üzerinden yönetilir.\r\nGörsel Sunucu Desteği: İlanlara ait görseller, sistemin uploads/ilanlar dizininde optimize edilerek saklanır. Bu, sitenin hızlı yüklenmesini ve görsel kalitesinin korunmasını sağlar.\r\nEsnek Satış Modeli: Ürünler hem doğrudan satış hem de ilan usulü sergilenebilir.\r\n3. Küresel Pazara Uygunluk: Çok Dilli Yapı​\r\nSistem, yerel bir sınırda kalmayıp dünya geneline açılmak isteyenler için güçlü bir dil altyapısına sahiptir:\r\n\r\nDinamik Dil Seçimi: dil-secimi.php dosyası ile kullanıcılar tek tıkla site dilini değiştirebilir.\r\nMerkezi Çeviri Sistemi: ceviri.php üzerinden tüm site içeriği farklı dillere kolayca entegre edilebilir. Bu sayede her buton ve her metin hedef kitleye göre özelleşir.\r\n4. İletişim ve Müşteri İlişkileri (CRM)​\r\nMüşterilerle bağı koparmamak için tasarlanmış modüller:\r\n\r\nAnlık Bildirimler: bildirimler.php sayesinde kullanıcılara kampanya, güncelleme veya işlem onayı gibi konularda anlık bildirimler gönderilebilir.\r\nDestek ve Geri Bildirim: Sistem, kullanıcıdan gelen talepleri yönetebilecek bir yapı sunar.\r\n5. Finansal Güvenlik ve Geri Alım Mekanizması​\r\nTicaretin en kritik noktası olan \"güven\" ve \"iade\" süreçleri unutulmamış:\r\n\r\nGeri Alım (Back-order/Recovery): geri-alim.php modülü, özellikle dijital hizmetlerde veya hatalı işlemlerde sürecin profesyonelce yönetilmesini sağlar.\r\nİşlem Kayıtları: Yapılan tüm satışlar ve ödemeler veritabanında loglanarak muhasebe kolaylığı sağlar.\r\n6. Teknik Altyapı ve Güvenlik​\r\nYedekleme Sistemi: Dosya yapısında gördüğümüz yedekkk klasörleri, sistemin veri kaybına karşı tedbirli olduğunu gösterir. Düzenli yedekleme altyapısı ile sistem güvenliği ön plandadır.\r\nPHP/MySQL Mimarisi: Güçlü ve hızlı bir veritabanı etkileşimi ile yüksek trafikli anlarda bile stabil çalışma vaat eder.\r\nÖzetle Neden Bu Sistem?​\r\nEğer elindeki bu paneli kurup işletirsen;\r\n\r\nOtomatikleşmiş bir satış sürecine sahip olursun (Abonelikler kendi kendine döner).\r\nKendi pazar yerini kurabilir, başkalarının ürünlerini sergilemesine olanak tanıyabilirsin.\r\nDünya geneline hitap edebilirsin (Çeviri ve dil desteği sayesinde).\r\nGüvenli bir ticaret ortamı sunarsın (Geri alım ve bildirim sistemleri ile).\r\n\r\n\r\nYüklediğin dosya yapısını (klasörler, dosya isimleri ve yedek içerikleri) daha derinlemesine analiz ettiğimde, sistemin sadece bir \"satış sitesi\" değil, aslında bir Bayi ve Tedarikçi Platformu (B2B / B2C Hybrid) olduğunu görüyorum.\r\n\r\nİşte az önce bahsettiklerime ek olarak, sistemin diğer teknik ve işlevsel detaylarıyla \"baştan sona\" tam tanıtımı:\r\n\r\nITJA Gelişmiş Satış ve Operasyon Merkezi​\r\nBu sistem, dijital ürünlerin (lisanslar, oyun içi öğeler, üyelikler veya dijital kodlar) seri bir şekilde pazarlanması ve yönetilmesi için optimize edilmiştir.\r\n\r\n1. Katmanlı Mağaza Yapısı (Pazar Yeri)​\r\nSistem tek bir mağaza gibi değil, çok satıcılı bir yapıya uygun tasarlanmış:\r\n\r\nİlan Döngüsü: Bir kullanıcı ilan eklediğinde bu ilan doğrudan yayına alınabilir veya yönetici onayına düşebilir (pazar-yeri/ilanlar.php).\r\nGörsel Optimizasyonu: 69a0d4181a5a8.jpg gibi benzersiz isimlendirme mantığı, binlerce ürün yüklense bile çakışmayı önleyen ve SEO dostu bir yapı sunar.\r\nKategori Bazlı Listeleme: Ürünler türlerine göre (Oyun, Yazılım, Hizmet vb.) ayrıştırılabilir.\r\n2. Finansal Güvenlik ve Geri Alım (Back-Order) Sistemi​\r\nBu özellik genellikle profesyonel scriptlerde bulunur:\r\n\r\nGeri Alım (Recovery) Yönetimi: Satılan bir dijital ürünle ilgili sorun çıktığında veya tedarikçiyle bir uyuşmazlık olduğunda, geri-alim.php modülü üzerinden süreç yasal ve teknik bir zeminde takip edilir.\r\nCüzdan Sistemi: (Dosya yapısındaki abonelik ve işlem mantığından anlaşıldığı üzere) Kullanıcılar sistem içerisindeki bakiyelerini yönetebilir, kazançlarını çekebilirler.\r\n\r\n4. Yerelleştirme ve Global Vizyon​\r\nDil Motoru: Sadece kelime çevirisi değil, dil-secimi.php ve ceviri.php dosyaları gösteriyor ki sistemin tüm arayüzü (sağdan sola veya soldan sağa diller dahil) dinamik olarak değiştirilebilir. Bu da yabancı pazarlara satış yapmanıza imkan tanır.\r\n5. Veri Güvenliği ve Arşivleme​\r\nYedekleme (Backup) Mimarisi: Dosya içeriğindeki yedekkk/yedekkk/ yapısı, sistemin kendi içinde bir \"felaket kurtarma\" planı olduğunu gösterir. Veritabanı ve ilan görselleri katmanlı bir şekilde yedeklenir. Bu, sunucu taraflı bir sorun yaşandığında işinizin dakikalar içinde geri ayağa kalkmasını sağlar.\r\n6. Kullanıcı Deneyimi ve Bildirimler​\r\nEtkileşim: bildirimler.php dosyası, müşteriye sadece e-posta değil, site içi \"pop-up\" veya \"anlık push\" bildirimleri gönderecek şekilde kurgulanmıştır. Bir ürün satıldığında veya bir ilan onaylandığında kullanıcı anında uyarılır.\r\nSistemin İş Modeli Özeti:​\r\nÜrün Tedariği: Tedarikçiler veya siz ürünleri girersiniz.\r\nPazarlama: Ürünler pazar yerinde sergilenir, dil desteğiyle dünyaya açılır.\r\nSatış: Abonelik veya tekil satış modelleriyle ödeme alınır.\r\nKontrol: Geri alım, bildirim ve yönetim paneliyle tüm süreç denetlenir.\r\nGüvenlik: Yedekleme sistemleriyle tüm emekleriniz korunur.\r\n\r\nAnladım, sistemi daha da derinlemesine, teknik detaylarından kullanıcı deneyimine kadar en ince ayrıntısıyla analiz edelim. Bu ITJA Satış Paneli, aslında bir \"Dijital Varlık Yönetim ve Satış Otomasyonu\" olarak kurgulanmış.\r\n\r\nİşte önceki anlattıklarıma ek olarak, sistemin diğer gizli kalmış ve güçlü yönleri:\r\n\r\nYetki Seviyeleri: Sistemde sadece \"Yönetici\" ve \"Müşteri\" değil; muhtemelen \"Moderatör\", \"Tedarikçi\" ve \"VİP Müşteri\" gibi ara roller bulunuyor. Bu sayede büyük bir ekibi tek bir panelden yönetebilirsin.\r\nSQL Enjeksiyon Koruması: PHP altyapısı, veritabanı sorgularını güvenli katmanlar üzerinden yürütecek şekilde yapılandırılmış.\r\n8. Operasyonel Hız ve Otomasyon​\r\nBu panelin en büyük farkı, yöneticiyi yormadan işleri yürütmesidir:\r\n\r\nOtomatik Bildirim Sistemi: bildirimler.php sadece mesaj göndermez; aynı zamanda sistemdeki kritik olayları (stok bitmesi, yeni üyelik, hatalı ödeme denemesi) yöneticiye anlık raporlar.\r\nToplu İşlem Yeteneği: Abonelikler ve ilanlar klasöründeki kod yapısı, yüzlerce ilanı veya kullanıcıyı aynı anda pasife alma, silme veya güncelleme yeteneğine sahip olduğunu fısıldıyor.\r\n9. İçerik ve Görsel Yönetim Standardı​\r\npazar-yeri/uploads/ilanlar/ altındaki dosyaların isimlendirme biçimi (69a0e2498281d.jpg gibi), sistemin profesyonel bir dosya işleme kütüphanesi kullandığını kanıtlıyor:\r\n\r\nDosya Karmaşasına Son: Resimler yüklenirken otomatik olarak yeniden boyutlandırılıyor ve sunucuyu yormayacak şekilde isimlendiriliyor.\r\nVeri Bütünlüğü: Her ilan görseli, veritabanındaki benzersiz ID ile eşleşiyor. Bu da sitenin binlerce ürün olsa bile takılmadan çalışmasını sağlıyor.\r\n10. Esnek Finans ve İade Modülü (Back-Order Derinliği)​\r\nSıradan satış sitelerinde iade süreci zordur, ancak bu sistemde geri-alim.php özel bir yer tutar:\r\n\r\nGüvenli Ticaret: Alıcı ve satıcı arasındaki uyuşmazlıklarda sistem bir hakem gibi davranabilir.\r\nBakiye Koruma: İptal edilen işlemler anında kullanıcı bakiyesine (cüzdanına) geri dönebilir, böylece nakit çıkışı olmadan müşteri memnuniyeti sağlanır.\r\n11. Yedekleme ve Felaket Kurtarma Stratejisi​\r\nDosyaların içinde karşılaştığımız yedekkk/yedekkk/ klasör yapısı tesadüf değil:\r\n\r\nKatmanlı Yedekleme: Sistem hem dosyaları hem de veritabanını belirli periyotlarla yedekliyor.\r\nHızlı Geri Dönüş: Herhangi bir siber saldırı veya sunucu hatasında, elindeki bu yedek yapısı sayesinde siteyi 5-10 dakika içinde en güncel haline geri döndürebilirsin.\r\n12. SEO ve Google Uyumluluğu​\r\nSistemin PHP yapısı ve ilanların listelenme mantığı, arama motorlarının (Google, Bing) içeriği kolayca tarayabileceği şekilde optimize edilmiş.\r\n\r\nClean URL Yapısı: İlan başlıklarının URL\'lere yansıtılması için gerekli altyapı kodlarda mevcut. Bu da ilanlarının Google\'da üst sıralarda çıkmasını sağlar.\r\nSonuç Olarak Bu Sistem Sana Ne Sağlar?​\r\nBu panel ile sadece bir site kurmazsın, bir ekosistem yönetirsin:\r\n\r\nAz İş, Çok Kazanç: Abonelik ve otomasyon sayesinde sistem kendi kendini döndürür.\r\nÖlçeklenebilirlik: Bugün 10 ürünle başlarsın, yarın 10.000 ürün ve 100 farklı satıcıyı (pazaryeri mantığıyla) sisteme dahil edebilirsin.\r\nGlobal Güç: Dil desteğiyle Türkiye\'den oturup Brezilya\'ya veya Almanya\'ya dijital ürün satabilirsin.\r\n\r\n//', 'Web', 'https://dosya.turkmmo.com/2026/02/292573_f53eca3a6a3f6148ac6b1fb84ee978c3.png', NULL, NULL, '[\"PHP\", \"CSS\", \"JS\", \"MYSQL\"]', 'https://ugurkaya.work/pazar/', 'https://dosya.turkmmo.com/2026/02/292573_f53eca3a6a3f6148ac6b1fb84ee978c3.png', 1, 1, 1, '2026-03-28 23:38:04', '2026-03-29 00:57:52'),
(2, 'FİLEZİLLA ARTIK WEBSİTENİZDE', 'filezilla-sistemi', 'FİLEZİLLA ARTIK WEBSİTENİZDE', 'Tanıtım (Yapay Zeka)​\r\nÖzellikler​\r\nTable\r\nCopy\r\nÖzellik​\r\nAçıklama​\r\nSFTP Bağlantısı​\r\nGüvenli SSH üzerinden dosya transferi​\r\nTarayıcı Tabanlı​\r\nHerhangi bir kurulum gerektirmez, web tarayıcısından erişim​\r\nGerçek Zamanlı Düzenleme​\r\nDosyaları doğrudan tarayıcıda düzenleyin​\r\nÇoklu İşlem​\r\nYükleme, indirme, silme, yeniden adlandırma​\r\nDizin Gezintisi​\r\nKlasörler arasında kolay gezinme​\r\nPuTTY Entegrasyonu​\r\nWindows sistemlerinde plink/pscp kullanımı​\r\nKurulum Kılavuzu​\r\nGereksinimler:\r\nPHP 7.4+ çalışan bir web sunucusu\r\nWindows: PuTTY (plink.exe ve pscp.exe)\r\nLinux/Mac: OpenSSH istemcisi\r\nAdımlar:\r\nDosyaları web sunucunuza yükleyin\r\nincludes/ klasörünü oluşturun ve SFTPExec.php dosyasını içine taşıyın\r\nPuTTY\'yi yükleyip plink.exe ve pscp.exe dosyalarını sistem yoluna ekleyin\r\nindex.php üzerinden SFTP bağlantı bilgilerinizi girin\r\nGüvenlik Özellikleri​\r\n✅ Şifreler oturum bazlı saklanır, veritabanında tutulmaz\r\n✅ HTML özel karakter filtreleme (XSS koruması)\r\n✅ SFTP/SSH şifreleme ile güvenli veri transferi\r\n✅ Oturum zaman aşımı ve güvenli çıkış\r\nDosya Yöneticisi:\r\nBreadcrumb navigasyon\r\nSürükle-bırak dosya yükleme\r\nSıralanabilir dosya listesi\r\nSatır içi dosya düzenleyici\r\nKod Editörü:\r\nSözdizimi vurgulama desteği\r\nTam ekran düzenleme modu\r\nOtomatik kaydetme özelliği\r\n\r\nDesteklenen Platformlar​\r\n​\r\nİşletim Sistemi​\r\nDurum​\r\nNotlar​\r\nWindows Server​\r\n✅ Tam Destek​\r\nPuTTY gereklidir​\r\nWindows 10/11​\r\n✅ Tam Destek​\r\nPuTTY gereklidir​\r\nLinux​\r\n⚠️ Kısmi​\r\nOpenSSH komutları modifiye edilmeli​\r\nmacOS​\r\n⚠️ Kısmi​\r\nOpenSSH komutları modifiye edilmeli​\r\n​\r\nSoru: PHP uzantısı gerekiyor mu?C: Hayır, SFTPExec sınıfı sistem komutlarını (plink/pscp) kullanır.\r\nS: Şifreler güvenli mi?C: Şifreler PHP oturumunda geçici olarak saklanır, kalıcı veritabanı yoktur.\r\nS: Büyük dosya transferi yapılabilir mi?C: Evet, sunucu zaman aşımı ayarlarına bağlı olarak GB boyutunda dosyalar aktarılabilir.', 'Web', 'https://dosya.turkmmo.com/2026/02/291637_b2234200598e54e58ad0c95e270a3a3c.png', NULL, NULL, '[\"PHP\", \"Vue.js\", \"MySQL\"]', 'https://forum.turkmmo.com/konu/3942169-itja-filezilla-artik-websitenizde/', 'https://forum.turkmmo.com/konu/3942169-itja-filezilla-artik-websitenizde/', 1, 2, 1, '2026-03-28 23:38:04', '2026-03-29 00:59:29'),
(3, 'ZOMBİ EVENT SİSTEMİ', 'mt2-entegrasyonu', 'ZOMBİ EVENT SİSTEMİ', 'METİN2 ZOMBİ ETKİNLİĞİ SİSTEMİ\r\n\r\nHayatta Kal – Enfekte Et – İyileştir​\r\n\r\n\r\nAMAÇ:​\r\n\r\nSunucudaki oyuncuların rastgele roller aldığı bir hayatta kalma mücadelesi.\r\nOyuncular zombiye dönüşmemek, zombi olanlar ise herkesi enfekte etmek için savaşır. Doktorlar ise bu kaosu iyileştirmeye çalışır.\r\n\r\nSİSTEMİN GENEL YAPISI:​\r\n\r\nGM KOMUTLARI:​\r\n\r\n\r\nKomut	Açıklama\r\n/zombie_event_start	Etkinliği başlatır. 3 rastgele oyuncu zombi olur.\r\n/zombie_event_end	Etkinliği sonlandırır, tüm oyuncular iyileştirilir.\r\n/zombie_event_cure	Etkinlik devam ederken herkesi temizler.\r\n/zombiliste	Zombi, doktor ve insan listesini; kill sayılarıyla birlikte gösterir.\r\n\r\nZOMBİ MEKANİĞİ​\r\n\r\nEtkinlik başladığında sistem rasgele 3 oyuncuyu zombiye dönüştürür.\r\nZombi olan oyuncular, diğer oyuncuları keserse onlar da zombiye dönüşür.\r\nHer başarılı enfekte:\r\nZombi olan oyuncuya +1 kill sayısı verir.\r\nHareket ve saldırı hızında artış sağlar (progressive buff).\r\nZombiler sonsuza dek ölümsüz değildir, doktorlar tarafından iyileştirilebilir.\r\n\r\nDOKTOR MEKANİĞİ​\r\n\r\nGM tarafından özel olarak atanabilir ya da rastgele seçilir.\r\nZombilerden etkilenmez, bağışıktır.\r\nYakınındaki oyunculara etkileşimle iyileştirme yapabilir.\r\nHer iyileştirme:\r\nHeal sayısına +1 ekler.\r\nEtkinlik sonunda en çok iyileştiren doktor ödüllendirilebilir.\r\n\r\nİNSANLAR​\r\n\r\nEtkinliğe normal oyuncu olarak başlarlar.\r\nZombilerden kaçmalı veya doktorlardan yardım almalıdırlar.\r\nEn uzun süre hayatta kalan \"insan\", etkinliğin hayatta kalma şampiyonu olabilir.\r\n\r\nF10 ZOMBİ PANELİ – TAKİP PANELİ​\r\n\r\nTuş: F10​\r\n\r\nKullanımı: Aç/Kapat yapar\r\n\r\n\r\nPanel, 3 sütuna ayrılmıştır:\r\n\r\n\r\nZombiler	Doktorlar	İnsanlar\r\nKill sayılarıyla listelenir	Heal sayıları ile gösterilir	Enfekte olmayan oyuncular görünür\r\n\r\n\r\nÜst Bilgi Alanı:​\r\n\r\nKalan Süre: (dakika/saniye)\r\nLider Zombi: En çok kişiyi enfekte eden zombi\r\nHayatta Kalan: İnsan sayısı\r\n\r\nPanel Özellikleri:​\r\n\r\nPanel sade ui.TextLine altyapısı ile hazırlanmıştır\r\n.mse / .dds gibi dış dosya gerekmez\r\nDinamik olarak 5 saniyede bir güncellenir\r\nScroll desteği ile uzun listeleri destekler\r\n\r\n\r\nPAKET İLETİŞİMİ (220 / 221)​\r\n\r\nHEADER_GC_ZOMBIE_HUD (220):\r\nSüre, lider zombi, hayatta kalan sayısI\r\n\r\nHEADER_GC_ZOMBIE_PANEL (221):\r\nTüm oyuncuların:\r\nAdı Rolü (zombi / doktor / insan)\r\nKill/heal sayısı\r\n\r\nClient tarafında bu paketler net.RegisterGamePacketHandler() ile doğrudan interfaceModule.py içinde karşılanır.\r\n\r\nGÖRSEL DETAYLAR​\r\n\r\nZombi olan karakterler yeşil vücut rengine bürünür (shader veya renk efekti)\r\nDoktor karakterlere özel efekt (isteğe bağlı)\r\nOyuncu rütbeleri (örneğin: İlk Zombi, Baş Doktor) etiket olarak gösterilebilir\r\nHerkes tarafından kolayca takip edilebilecek sade UI\r\nETKİNLİK SONU SIRALAMALARI​\r\n\r\nEtkinlik sona erdiğinde aşağıdaki bilgiler /zombiliste komutuyla GM tarafından görülebilir:\r\n\r\n\r\nEn çok kill alan zombi\r\nEn çok iyileştirme yapan doktor\r\nEn uzun süre hayatta kalan insan\r\n\r\nBu bilgilere göre ödüller dağıtılabilir.\r\n\r\nTEKNİK ÖZELLİKLER​\r\n\r\nÖzellik	Açıklama\r\nServer-side	C++ ile yazılmış, char.h, cmd.cpp, char_battle.cpp, event.cpp entegreli\r\nClient-side	Python tabanlı, game.py, interfacemodule.py, networkmodule.py, uiZombieEvent.py\r\nPerformans	Optimize edilmiş, düşük yük\r\nDosya Gereksinimi	Harici .mse, .dds, .tga dosyası gerektirmez\r\nUI Genişletilebilir	Kolayca efekt, ikon, scroll bar eklenebilir\r\n\r\n\r\n\r\n\r\nTEST/DEBUG DESTEKLERİ​\r\n\r\nKomutla test edilebilir yapı\r\nLoglama, traceback desteği\r\nPanel, oyun açıldığında yüklenir ve hata vermez\r\nException korumaları sayesinde client çökmez\r\n\r\n\r\nAVANTAJLAR​\r\n\r\n✔ Tamamen özelleştirilebilir\r\n✔Çok oyunculu PvE/PvP etkinliği\r\n✔ Rol sistemli yapısı ile RPG atmosferi\r\n✔ GUI paneliyle herkes takip edebilir\r\n✔ Sunucu logları ile GM kontrolü yüksek\r\n✔ Hiçbir dış bağımlılık gerekmez (.mse, icon, simge)\r\n\r\n\r\n\r\n🔚SONUÇ​\r\n\r\nBu sistem sayesinde Metin2 sunucunuzda:\r\n\r\n\r\nSürekli kullanılabilecek eğlenceli bir etkinlik kazanırsınız\r\nTopluluk etkileşimi artar\r\nZombi temalı sezon etkinlikleri yapılabilir\r\nFarklı sınıflar (doktor vs zombi) ile PvE dengesi güçlenir\r\nRP sunucular için bile kullanılabilecek özgün bir oyun mekaniği oluşur', 'Backend', 'https://dosya.turkmmo.com/2025/07/253896_6c45064944c68765dd39b731221f8e3b.png', NULL, NULL, '[\"C++\", \"C#\", \"PYTHON\"]', 'https://forum.turkmmo.com/konu/3923743-itja-zombi-event-sistemi-veda-sistemi/', 'https://forum.turkmmo.com/konu/3923743-itja-zombi-event-sistemi-veda-sistemi/', 1, 3, 1, '2026-03-28 23:38:04', '2026-03-29 01:04:45'),
(4, 'MYSQL SYSTEM', 'MYSQL-uygulama', 'MYSQL SYSTEM', '📁 Ana Modüller ve Özellikler​\r\n1. 🔐 Giriş ve Bağlantı Sistemi (index.php)​\r\nplain\r\nCopy\r\nÖzellikler:\r\n├── MySQL root kullanıcısı ile çoklu veritabanı erişimi\r\n├── Host/Port/Kullanıcı/Şifre ile esnek bağlantı\r\n├── Session tabanlı oturum yönetimi\r\n├── Bağlantı testi ve hata raporlama\r\n└── Güvenli giriş ekranı (modern dark tema)\r\n\r\n2. 📊 Dashboard (dashboard.php)​\r\nAna Kontrol Paneli:\r\nTable\r\nCopy\r\nBileşen​\r\nİşlev​\r\nVeritabanı İstatistikleri​\r\nToplam DB sayısı, tablo sayısı, toplam boyut (MB)​\r\nMetin2 Özet​\r\nToplam hesap, karakter, online oyuncu, guild sayısı​\r\nHızlı Erişim​\r\nTek tıkla hesaplar, karakterler, itemler, SQL sorgusu​\r\nVeritabanı Listesi​\r\nTüm DB\'lerin boyut ve tablo sayısı görünümü​\r\nDinamik Sidebar​\r\nMetin2 tabloları algılandığında özel menüler açılır​\r\n3. 🗄️ Veritabanı Yöneticisi (database_manager.php)​\r\nNavicat\'in Temel Özelliklerinin Tamamı:\r\nA. Veritabanı İşlemleri​\r\nplain\r\nCopy\r\n├── Tüm veritabanlarını listeleme\r\n├── DB boyut analizi (data + index ayrıntılı)\r\n├── Tablo listesi (satır sayısı, boyut, oluşturma tarihi)\r\n├── Tablo yapısı görüntüleme (kolonlar, tipler, indexler)\r\n├── Tablo verilerini görüntüleme (sayfalama ile)\r\n├── CRUD işlemleri (Create, Read, Update, Delete)\r\n└── CSV Export/Import\r\n\r\nB. SQL Editörü​\r\nplain\r\nCopy\r\n├── Renklendirilmiş syntax highlighting\r\n├── Sorgu geçmişi otomatik kaydetme\r\n├── Snippet kütüphanesi (hazır sorgular)\r\n├── Çoklu sorgu desteği\r\n├── Sonuç tablosu görünümü\r\n└── Hata ayıklama ve raporlama\r\n\r\nC. Gelişmiş Araçlar (?action=tools)​\r\nTable\r\nCopy\r\nAraç​\r\nAçıklama​\r\nGlobal Arama​\r\nTüm DB\'de metin arama​\r\nGlobal Replace​\r\nToplu metin değiştirme (dry-run destekli)​\r\nYedekleme​\r\nSeçili tabloları/tüm DB\'yi SQL olarak yedekle​\r\nSorgu Geçmişi​\r\nÇalıştırılan tüm SQL\'lerin logu​\r\nSQL Snippets​\r\nKaydedilmiş sorgu şablonları​\r\nÇöp Kutusu​\r\nSoft delete ile geri yükleme​\r\nD. Tablo Bakım Araçları​\r\nplain\r\nCopy\r\n├── OPTIMIZE TABLE - Tablo optimizasyonu\r\n├── REPAIR TABLE - Tablo onarımı\r\n├── ANALYZE TABLE - İndeks istatistikleri\r\n├── CHECK TABLE - Bütünlük kontrolü\r\n└── AUTO_INCREMENT düzeltme\r\n\r\nE. ER Diyagram (?action=er_diagram)​\r\nForeign key ilişkilerini görselleştirme\r\nTablo bağlantılarını otomatik çizme\r\nF. Canlı Monitör (?action=monitor)​\r\nplain\r\nCopy\r\n├── Aktif MySQL bağlantı sayısı\r\n├── Thread durumları (connected/running)\r\n├── Process list (çalışan sorgular)\r\n├── Yavaş sorgu tespiti\r\n└── Bağlantı havuzu izleme\r\n\r\nG. Güvenlik & Anti-Cheat (?action=security)​\r\nTable\r\nCopy\r\nÖzellik​\r\nDetay​\r\nAnomali Tespiti​\r\nBüyük tablolar, inactive hesaplar, orphan kayıtlar​\r\nAnti-Cheat Taraması​\r\nÇoklu hesap, imkansız item, şüpheli yang​\r\nAnlık Uyarılar​\r\nOtomatik tespit edilen riskli işlemler​\r\n4. 👤 Hesap Yönetimi (accounts.php)​\r\nplain\r\nCopy\r\nÖzellikler:\r\n├── Tüm hesapları listeleme (arama, sayfalama)\r\n├── Hesap detayı görüntüleme\r\n├── Ban/Unban işlemleri (status 0/1)\r\n├── Email ve kayıt tarihi bilgisi\r\n├── Son giriş ve IP adresi takibi\r\n└── Hesaba bağlı karakterleri görme\r\n\r\n40250 Uyumlu: Status TINYINT (0=ban, 1=active)\r\n5. ⚔️ Karakter Yönetimi (players.php)​\r\nplain\r\nCopy\r\nÖzellikler:\r\n├── Karakter listesi (level, job, yang, son giriş)\r\n├── Detaylı karakter bilgisi:\r\n│ ├── Temel bilgiler (ID, isim, hesap, level, exp)\r\n│ ├── Job bilgisi (Warrior, Ninja, Sura, Shaman)\r\n│ ├── Yang miktarı (0-2B arası validasyon)\r\n│ ├── Oynama süresi (saat cinsinden)\r\n│ ├── Son giriş ve IP\r\n│ └── Konum bilgisi (X, Y, harita)\r\n├── Hızlı düzenleme:\r\n│ ├── Yang güncelleme (güvenli limit kontrolü)\r\n│ ├── Level/EXP güncelleme (1-250 arası)\r\n│ └── Otomatik validasyon\r\n├── Envanter görüntüleme (son 20 item)\r\n└── Oyuncu arama ve filtreleme\r\n\r\n6. 🎒 Envanter & Depo Yöneticisi (inventory_manager.php)​\r\nplain\r\nCopy\r\nModüller:\r\n├── Item Arama (sunucu genelinde)\r\n│ ├── Item adı veya VNUM ile arama\r\n│ ├── Sahip bilgisi ve konum\r\n│ ├── Efsun (socket) göstergeleri\r\n│ └── Hızla envantere gitme\r\n├── Oyuncu Envanteri\r\n│ ├── 90 slot görsel envanter grid\r\n│ ├── Slot numaraları ve boş/dolu durumu\r\n│ ├── Item detay modalı (vnum, adet, socketler)\r\n│ └── Hover efektleri\r\n├── Depo (Safebox) Görüntüleme\r\n│ ├── Account bazlı depo erişimi\r\n│ ├── Item listesi tablo görünümü\r\n│ └── Miktar ve pozisyon bilgisi\r\n└── Değerli Itemler\r\n├── Efsunlu itemleri otomatik tespit\r\n├── Son eklenen nadir itemler\r\n└── Sahip bilgisi ile listeleme\r\n\r\n7. 🎯 Canlı Oyuncu Takip (player_tracker.php)​\r\nGerçek Zamanlı İzleme Sistemi:\r\nplain\r\nCopy\r\nÖzellikler:\r\n├── Canlı Harita Görünümü\r\n│ ├── Grid tabanlı harita arayüzü\r\n│ ├── Oyuncuları renkli noktalar olarak gösterme\r\n│ ├── Mesleklere göre renk kodları:\r\n│ │ 🔴 Warrior (Savaşçı)\r\n│ │ 🟢 Ninja\r\n│ │ 🟣 Sura\r\n│ │ 🔵 Shaman\r\n│ ├── Koordinat bazlı konumlandırma (X,Y)\r\n│ ├── Tooltip ile detay bilgi (isim, level, HP)\r\n│ └── Harita göstergesi (legend)\r\n├── Liste Görünümü\r\n│ ├── Tüm online oyuncular\r\n│ ├── Detaylı bilgi kartları\r\n│ ├── Level, job, HP, harita, IP, oynama süresi\r\n│ ├── Durum badge\'leri (Online/PvP/Zindan)\r\n│ └── Hızlı işlem butonları\r\n├── Hareket Geçmişi\r\n│ ├── Oyuncunun konum değişimleri\r\n│ ├── Eski/Yeni koordinat takibi\r\n│ ├── Harita ve zaman bilgisi\r\n│ └── Eylem tipi (hareket, savaş, vs.)\r\n├── Zindan Geçmişi\r\n│ ├── Giriş/çıkış zamanları\r\n│ ├── Kalınan süre\r\n│ └── Tamamlanma durumu\r\n└── Parti Bilgisi\r\n├── Parti üyeleri\r\n└── Lider bilgisi\r\n\r\nHarita Desteği: 40+ harita (Köyler, ormanlar, zindanlar, PvP alanı)\r\n8. 💰 Ekonomi Monitörü (economy_monitor.php)​\r\nplain\r\nCopy\r\nModüller:\r\n├── Genel Ekonomi İstatistikleri\r\n│ ├── Toplam yang (tüm sunucu)\r\n│ ├── Dolaşımdaki yang (son 7 gün aktif)\r\n│ ├── Oyuncu başına ortalama yang\r\n│ └── Risk skoru (şüpheli işlem sayısı)\r\n├── En Zengin Oyuncular\r\n│ ├── Top 10 liste\r\n│ ├── Level ve son giriş bilgisi\r\n│ └── Online/offline durumu\r\n├── Yang Transferleri\r\n│ ├── Gönderen/Alan bilgisi\r\n│ ├── Transfer miktarı ve sebep\r\n│ ├── Zaman damgası\r\n│ └── Şüpheli transfer vurgulama (>10M)\r\n├── Offline Shop Satışları\r\n│ ├── Satıcı ve alıcı bilgisi\r\n│ ├── Item adı ve VNUM\r\n│ ├── Satış fiyatı ve tarihi\r\n│ └── Market aktivitesi takibi\r\n├── Şüpheli İşlemler\r\n│ ├── Büyük transferler (>100M)\r\n│ ├── Aynı IP\'den çoklu transfer\r\n│ ├── Negatif/Max aşımı yang\r\n│ └── Riskli IP adresleri\r\n└── Enflasyon Analizi\r\n├── Günlük yang üretimi grafiği\r\n├── 7 günlük trend analizi\r\n└── Ekonomik sağlık göstergeleri\r\n\r\nZaman Filtreleri: 1 saat, 24 saat, 7 gün, 30 gün\r\n9. 🎁 Otomatik Etkinlik Sistemi (event_manager.php)​\r\nplain\r\nCopy\r\nÖzellikler:\r\n├── Etkinlik Oluşturma\r\n│ ├── İsim ve tip seçimi (yang/item/exp/level)\r\n│ ├── Hedef kitle belirleme:\r\n│ │ ├── Tüm oyuncular\r\n│ │ ├── Sadece online\r\n│ │ ├── Level aralığı (örn: 1-50)\r\n│ │ └── Belirli oyuncu\r\n│ ├── Ödül yapılandırması:\r\n│ │ ├── Yang miktarı\r\n│ │ ├── Item (VNUM seçimi)\r\n│ │ ├── Item adedi\r\n│ │ └── EXP miktarı\r\n│ ├── Zamanlama (başlangıç/bitiş)\r\n│ └── Otomatik tablo oluşturma\r\n├── Etkinlik Yönetimi\r\n│ ├── Aktif/Pasif durum\r\n│ ├── Manuel çalıştırma\r\n│ ├── Etkinlik silme\r\n│ └── Ödül dağıtım logu\r\n├── Etkinlik Listesi\r\n│ ├── Durum badge\'leri (Aktif/Süresi Doldu/Pasif)\r\n│ ├── Ödül özetleri\r\n│ └── Son çalıştırma tarihi\r\n└── Item Seçimi\r\n└── Dropdown\'dan item_proto listesi\r\n\r\n10. 👑 GM (Game Master) Yönetimi (gm_manager.php)​\r\nplain\r\nCopy\r\nÖzellikler:\r\n├── GM Listesi\r\n│ ├── Tüm yetkili kullanıcılar\r\n│ ├── Yetki seviyelerine göre renklendirme:\r\n│ │ 🔴 IMPLEMENTOR (Tam yetki)\r\n│ │ 🟣 HIGH_WIZARD (Yüksek yetki)\r\n│ │ 🔵 GOD (Orta yetki)\r\n│ │ 🟢 LOW_WIZARD (Sınırlı yetki)\r\n│ │ ⚪ PLAYER (Sadece izleme)\r\n│ ├── Hesap ve karakter bilgisi\r\n│ ├── Son giriş takibi\r\n│ └── Hızla yetki değiştirme\r\n├── Yeni GM Ekleme\r\n│ ├── Hesap login ile arama\r\n│ ├── GM karakter adı\r\n│ └── Yetki seviyesi seçimi\r\n├── Yetki Matrisi\r\n│ ├── Her seviyenin yetki detayı\r\n│ ├── İzin listesi görünümü\r\n│ └── Karşılaştırma tablosu\r\n└── İşlem Logları\r\n├── GM eylem kayıtları\r\n├── Tarih, hedef ve detay bilgisi\r\n└── IP adresi takibi\r\n\r\nTablo: common.gmlist (standart 40250 yapısı)\r\n11. 🛡️ Güvenlik Duvarı (security_firewall.php)​\r\nplain\r\nCopy\r\nModüller:\r\n├── Güvenlik Dashboard\r\n│ ├── Tehdit seviyesi göstergesi (Düşük/Orta/Yüksek)\r\n│ ├── Aktif ban sayısı\r\n│ ├── Bugünkü banlar\r\n│ └── Şüpheli IP sayısı\r\n├── IP Ban Yönetimi\r\n│ ├── IP adresi yasaklama\r\n│ ├── Geçici veya kalıcı ban\r\n│ ├── Süre seçimi (1 saat - 30 gün)\r\n│ ├── Ban sebebi kaydı\r\n│ └── Ban kaldırma\r\n├── Ban Listesi\r\n│ ├── Tüm yasaklı IP\'ler\r\n│ ├── Aktif/Pasif durum\r\n│ ├── Ban tarihi ve bitiş\r\n│ ├── Banlayan admin bilgisi\r\n│ └── Hızlı kaldırma butonu\r\n├── Şüpheli IP Tespiti\r\n│ ├── Çoklu hesap tespiti (5+ hesap)\r\n│ ├── IP başına hesap sayısı\r\n│ └── Hızlı ban butonu\r\n└── Bölgesel Dağılım\r\n├── Ülke/bölge istatistikleri\r\n├── Pasta grafik görünümü\r\n└── IP range analizi\r\n\r\n12. 📡 Canlı İşlem Monitörü (live_monitor.php)​\r\nMySQL Trigger Entegrasyonu:\r\nplain\r\nCopy\r\nÖzellikler:\r\n├── Otomatik Yenileme (10 saniyede bir)\r\n│ ├── Toggle ile açıp kapatma\r\n│ ├── Canlı gösterge (yeşil nokta)\r\n│ └── Son güncelleme zamanı\r\n├── Yang Hareketleri\r\n│ ├── Trigger\'dan gelen loglar\r\n│ ├── Oyuncu adı ve level\r\n│ ├── IP adresi ve harita\r\n│ ├── Değişim miktarı (+/-)\r\n│ └── Şüpheli işlem vurgulama (>500M)\r\n├── Item Hareketleri\r\n│ ├── Alım/satım/drop işlemleri\r\n│ ├── Item adı ve VNUM\r\n│ ├── Eylem tipi ve hedef\r\n│ └── Zaman damgası\r\n├── Şüpheli İşlem Uyarıları\r\n│ ├── Otomatik tespit\r\n│ ├── Animasyonlu uyarı kutusu\r\n│ └── Detaylı liste\r\n└── İstatistik Kartları\r\n├── Son 10dk yang işlemi\r\n├── Son 10dk item hareketi\r\n└── Toplam şüpheli işlem\r\n\r\n13. 🛒 Market/Pazar Yöneticisi (market_manager.php)​\r\nplain\r\nCopy\r\nModüller:\r\n├── Fiyat Analizi\r\n│ ├── Item bazlı fiyat geçmişi\r\n│ ├── Ortalama, min, max fiyat\r\n│ ├── Toplam satış sayısı\r\n│ └── Fiyat trend göstergesi (↑↓)\r\n├── En Çok Satan Itemler\r\n│ ├── Satış sayısına göre sıralama\r\n│ ├── Ortalama fiyat bilgisi\r\n│ ├── Fiyat aralığı (min-max)\r\n│ └── Trend yüzdesi\r\n├── Item Detay Sayfası\r\n│ ├── Fiyat istatistikleri (4 kart)\r\n│ ├── Son satışlar tablosu\r\n│ └── Tarihsel fiyat değişimi\r\n├── Fiyat Trendleri\r\n│ ├── 7 günlük değişim analizi\r\n│ ├── Yükselen/düşen itemler\r\n│ └── Yüzdelik değişimler\r\n└── Nadir Itemler\r\n├── Az satılan değerli itemler\r\n└── Piyasa analizi\r\n\r\n14. 📊 İstatistik & Raporlama (statistics.php)​\r\nGelişmiş Analiz ve Grafikler:\r\nplain\r\nCopy\r\nÖzellikler:\r\n├── Oyuncu Tutundurma (Retention)\r\n│ ├── 1 günlük retention (%)\r\n│ ├── 7 günlük retention (%)\r\n│ ├── 30 günlük retention (%)\r\n│ ├── Kayıt sayısı ve dönen oyuncu\r\n│ └── Detaylı kart görünümü\r\n├── Günlük Online Grafiği\r\n│ ├── Çift eksenli grafik:\r\n│ │ ├── Online oyuncu sayısı (mor)\r\n│ │ └── Ortalama level (yeşil)\r\n│ ├── Tarih seçimi (7/30/90 gün)\r\n│ └── Chart.js entegrasyonu\r\n├── Saatlik Online Dağılımı\r\n│ ├── 24 saatlik bar grafik\r\n│ ├── Pik saat tespiti\r\n│ └── Zamanlı yoğunluk analizi\r\n├── Meslek Dağılımı\r\n│ ├── Pasta grafik görünümü\r\n│ ├── Yüzde ve oyuncu sayısı\r\n│ ├── Ortalama level (meslek bazlı)\r\n│ └── Renkli segmentler\r\n├── Popüler Haritalar\r\n│ ├── Progress bar görünümü\r\n│ ├── Oyuncu yoğunluğu\r\n│ └── Ortalama level (harita bazlı)\r\n└── Günlük Yeni Kayıt\r\n├── Bar grafik görünümü\r\n├── Kayıt trendi\r\n└── Tarih aralığı filtresi\r\n\r\n15. 👹 Mob Yönetimi (mobs.php)​\r\nplain\r\nCopy\r\nÖzellikler:\r\n├── Mob Kartları Grid\r\n│ ├── İsim ve VNUM\r\n│ ├── Level ve HP/SP\r\n│ ├── Saldırı gücü (min-max)\r\n│ ├── Savunma ve hız\r\n│ ├── Verdiği EXP ve yang\r\n│ └── Hover animasyonları\r\n├── Arama ve Filtreleme\r\n│ ├── Mob adı ile arama\r\n│ ├── VNUM ile arama\r\n│ └── Sonuç limiti (50 varsayılan)\r\n└── Hızlı Bilgi\r\n└── Tüm temel istatistikler kart üzerinde\r\n\r\n16. ✨ Skill Yönetimi (skills.php)​\r\nplain\r\nCopy\r\nÖzellikler:\r\n├── Skill Protolari\r\n│ ├── VNUM ve isim\r\n│ ├── Meslek bazlı filtreleme\r\n│ ├── Max level ve gereken level\r\n│ ├── SP maliyet formülü\r\n│ └── Passive/Active/Toggle tipi\r\n├── Job Filtreleme\r\n│ ├── Warrior, Ninja, Sura, Şaman, Lycan\r\n│ ├── Buton ile hızlı filtre\r\n│ └── Tümü görünümü\r\n├── Arama\r\n│ ├── Skill adı ile arama\r\n│ └── VNUM ile arama\r\n└── Oyuncu Skill\'leri\r\n├── Belirli oyuncunun skill\'leri\r\n├── Skill group ve level\r\n├── Affect type ve value\r\n└── Duration bilgisi\r\n\r\n🔧 Yardımcı Fonksiyonlar (functions.php)​\r\nMetin2Functions Sınıfı:\r\nTable\r\nCopy\r\nKategori​\r\nMetodlar​\r\nHesap​\r\ngetAllAccounts, getAccountById, banAccount, unbanAccount​\r\nOyuncu​\r\ngetAllPlayers, getPlayerById, updatePlayerGold, updatePlayerLevel​\r\nItem​\r\ngetItemProto, getPlayerItems, addItemToPlayer​\r\nMob​\r\ngetMobProto​\r\nGuild​\r\ngetAllGuilds, getGuildMembers​\r\nGM​\r\ngetGMList, addGM, updateGMAuthority, removeGM​\r\nİstatistik​\r\ngetDashboardStats, getEconomyStats, getPlayerMovementHistory​\r\nVeritabanı​\r\nbackupDatabase, restoreDatabase, globalSearch, globalReplace​\r\nBakım​\r\noptimizeTable, repairTable, analyzeTable, checkTable​\r\nGüvenlik​\r\ndetectAnomalies, antiCheatScan, softDelete, restoreFromTrash​\r\nAraçlar​\r\nexportToCSV, importFromCSV, getERDiagram, saveSnippet​\r\n\r\n\r\nŞİMDİ BAZI ARKADAŞLAR DER BU CANLI TİCARET VS HARİTA VS KAYITLARINI NASIL KAYDECEK ATTIĞIM SQL DE PLAYER VERİTABANINA SQL LERİ OKUTACAKSIN DİĞER YANG DEĞİŞİMİ VS DİĞER ANLIK GELİŞMELERİ Trigger mantığı kısacası Sistemi entegreli olacak üzümü yiyin bağını sormayın.\r\n\r\nSQL TARAFI\r\n\r\n\r\nSistem Genel Bakış​\r\nplain\r\nCopy\r\n┌─────────────────────────────────────────────────────────┐\r\n│ METIN2 GELİŞMİŞ İZLEME SİSTEMİ │\r\n├─────────────────────────────────────────────────────────┤\r\n│ 1. Oyuncu Hareket Takibi → Konum ve harita logları │\r\n│ 2. Ekonomi Monitörü → Yang akışı takibi │\r\n│ 3. Market Analizi → Offline shop satışları │\r\n│ 4. Zindan Yönetimi → Giriş/çıkış kontrolü │\r\n│ 5. Otomatik Etkinlikler → Yang/item/exp dağıtımı │\r\n│ 6. GM Güvenlik Sistemi → Yetki ve IP yönetimi │\r\n│ 7. Canlı Trigger Sistemi → Anlık veri yakalama │\r\n│ 8. Raporlama Prosedürleri → Hazır SQL sorguları │\r\n└─────────────────────────────────────────────────────────┘\r\n\r\n1. 🎯 OYUNCU TAKİP SİSTEMİ TABLOLARI​\r\nA. player_movement_log - Oyuncu Hareket Logu​\r\nsql\r\nCopy\r\nNE İŞE YARAR?\r\n├── Oyuncuların haritadaki her hareketini kaydeder\r\n├── Koordinat değişimlerini (X,Y) takip eder\r\n├── Harita değişimlerini (warp) loglar\r\n├── Ölüm, binek kullanımı gibi olayları yakalar\r\n└── Hileci teleport tespiti için kullanılır\r\n\r\nKULLANIM ALANLARI:\r\n✓ Bot/hile tespiti (imkansız hızda hareket)\r\n✓ Oyuncu yoğunluk analizi (hangi haritalar popüler)\r\n✓ Stuck/bug report doğrulama\r\n✓ PvP alanı aktivite takibi\r\n\r\nÖrnek Veri:\r\nTable\r\nCopy\r\nplayer_id​\r\nold_x​\r\nold_y​\r\nnew_x​\r\nnew_y​\r\nmap_index​\r\naction_type​\r\ncreated_at​\r\n12345​\r\n100​\r\n200​\r\n5000​\r\n6000​\r\n43​\r\nwarp​\r\n2024-01-15 14:30:22​\r\n12345​\r\n5000​\r\n6000​\r\n5100​\r\n6100​\r\n43​\r\nmove​\r\n2024-01-15 14:30:25​\r\n🚨 Şüpheli: 2 saniyede 100 birim hareket = teleport hilesi şüphesi!\r\nB. yang_transfer_log - Yang Transfer Logu​\r\nsql\r\nCopy\r\nNE İŞE YARAR?\r\n├── Tüm yang transferlerini kaydeder (trade, drop, shop)\r\n├── Gönderen ve alan oyuncu bilgisi\r\n├── Transfer miktarı ve sebep\r\n├── IP adresi takibi (çoklu hesap tespiti)\r\n└── Şüpheli ekonomik aktivite yakalama\r\n\r\nKULLANIM ALANLARI:\r\n✓ Real money trade (RMT) tespiti\r\n✓ Yang satıcısı hesaplarını bulma\r\n✓ Çalıntı yang takibi\r\n✓ Ekonomi balans analizi\r\n\r\nÖrnek Senaryo:\r\nplain\r\nCopy\r\nOyuncu A → Oyuncu B: 500.000.000 Yang (Sebep: \"Borç\")\r\nOyuncu B → Oyuncu C: 500.000.000 Yang (Sebep: \"Hediye\")\r\nOyuncu C → Oyuncu D: 500.000.000 Yang (Sebep: \"Ticaret\")\r\n\r\n🚨 TESPİT: Zincirleme transfer = Yang satışı şüphesi!\r\n\r\nC. offline_shop_sale - Offline Shop Satış Logu​\r\nsql\r\nCopy\r\nNE İŞE YARAR?\r\n├── Offline shop satışlarını kaydeder\r\n├── Satıcı ve alıcı bilgisi\r\n├── Item VNUM ve satış fiyatı\r\n├── Piyasa fiyat analizi için kullanılır\r\n└── Enflasyon/ekonomi takibi\r\n\r\nKULLANIM ALANLARI:\r\n✓ Item fiyat geçmişi (trend analizi)\r\n✓ En çok satan itemler\r\n✓ Piyasa manipülasyonu tespiti\r\n✓ Oyuncu ticaret aktivitesi\r\n\r\nD. dungeon_log - Zindan Logu​\r\nsql\r\nCopy\r\nNE İŞE YARAR?\r\n├── Zindan giriş/çıkışlarını kaydeder\r\n├── Kalınan süreyi hesaplar\r\n├── Zindan tamamlama oranları\r\n└── Boost/yardım hizmeti tespiti\r\n\r\nKULLANIM ALANLARI:\r\n✓ Nemere/Razador/Beran-Setaou takibi\r\n✓ \"Boost hizmeti\" satanları tespit (çok hızlı çıkış)\r\n✓ Zindan zorluk ayarı için istatistik\r\n✓ Oyuncu ilerleme takibi\r\n\r\n2. 🎁 ETKİNLİK SİSTEMİ (auto_events)​\r\nsql\r\nCopy\r\nNE İŞE YARAR?\r\n├── Otomatik etkinlik oluşturma ve yönetme\r\n├── Belirli kriterlere göre ödül dağıtımı\r\n├── Zamanlanmış görevler\r\n└── Toplu ödül operasyonları\r\n\r\nETKİNLİK TİPLERİ:\r\n┌─────────────┬────────────────────────────────────────┐\r\n│ yang │ Belirli oyunculara yang gönderme │\r\n│ item │ Item ödülü (VNUM + adet) │\r\n│ exp │ Deneyim puanı verme │\r\n│ level │ Level atlama (doğrudan level ayarlama) │\r\n└─────────────┴────────────────────────────────────────┘\r\n\r\nHEDEF KİTLE SEÇENEKLERİ:\r\n├── all → Tüm oyuncular\r\n├── online → Şu an online olanlar\r\n├── level_range → Belirli level aralığı (örn: 30-50)\r\n└── specific → Belirli bir oyuncu (ID ile)\r\n\r\nÖrnek Kullanım:\r\nplain\r\nCopy\r\nEtkinlik: \"Haftasonu Yang Yağmuru\"\r\n├── Tip: yang\r\n├── Hedef: online (şu an oyunda olanlar)\r\n├── Ödül: 1.000.000 Yang\r\n├── Zaman: Cumartesi 20:00 - 22:00\r\n└── Sonuç: Otomatik olarak 150 oyuncuya 1M yang\r\n\r\n3. 👑 GM GÜVENLİK SİSTEMİ​\r\nA. gm_action_log - GM İşlem Logu​\r\nsql\r\nCopy\r\nNE İŞE YARAR?\r\n├── Tüm GM eylemlerini kaydeder\r\n├── Yetki kötüye kullanımını önler\r\n├── Hesap verebilirlik sağlar\r\n└── Hukuki/sorumsuzluk koruması\r\n\r\nLOGLANAN EYLEMLER:\r\n├── Hesap ban/unban\r\n├── Item/yang verme\r\n├── Level değiştirme\r\n├── GM ekleme/çıkarma\r\n└── Tüm admin panel işlemleri\r\n\r\nÖrnek Log:\r\nTable\r\nCopy\r\ngm_account​\r\naction_type​\r\ntarget​\r\ndetails​\r\nip_address​\r\ncreated_at​\r\n1​\r\nBAN_ACCOUNT​\r\n12345​\r\nSebep: Hile kullanımı​\r\n192.168.1.1​\r\n2024-01-15 10:30:00​\r\n1​\r\nADD_ITEM​\r\n67890​\r\nItem: 11971 (Kılıç) x1​\r\n192.168.1.1​\r\n2024-01-15 11:15:22​\r\nB. ip_bans - IP Ban Sistemi​\r\nsql\r\nCopy\r\nNE İŞE YARAR?\r\n├── IP adreslerini yasaklama\r\n├── Geçici veya kalıcı ban\r\n├── Ban sebebi ve tarih kaydı\r\n└── Otomatik ban açma (süreli banlar için)\r\n\r\nBAN TİPLERİ:\r\n├── temporary → Süreli (1 saat - 30 gün)\r\n└── permanent → Kalıcı (manuel açılır)\r\n\r\nKULLANIM ALANLARI:\r\n✓ Çoklu hesap (multi-account) banı\r\n✓ DDoS/saldırı kaynağı engelleme\r\n✓ Yasaklı bölge/ülke engelleme\r\n✓ Hile/bot IP\'lerini bloklama\r\n\r\n4. ⚡ TRIGGER SİSTEMİ (Canlı Yakalama)​\r\nA. trg_player_gold_change - Yang Değişim Trigger\'ı​\r\nsql\r\nCopy\r\nÇALIŞMA MANTIĞI:\r\n┌─────────────────┐ ┌─────────────────┐ ┌─────────────────┐\r\n│ Oyuncu yang │────→│ Trigger ateşle │────→│ Log tablosuna │\r\n│ alır/verir │ │ (AFTER UPDATE) │ │ kaydet │\r\n└─────────────────┘ └─────────────────┘ └─────────────────┘\r\n\r\nYAKALANAN BİLGİLER:\r\n├── Eski yang miktarı (old_gold)\r\n├── Yeni yang miktarı (new_gold)\r\n├── Fark (difference: + veya -)\r\n├── IP adresi (account tablosundan)\r\n├── Harita ve koordinat (X,Y)\r\n└── Zaman damgası\r\n\r\nÖrnek Senaryolar:\r\nplain\r\nCopy\r\nSenaryo 1: Normal Mob Kesme\r\n├── +50.000 Yang (Mob drop)\r\n├── Log: increase, 50000, map: 43\r\n└── ✅ Normal aktivite\r\n\r\nSenaryo 2: Şüpheli Transfer\r\n├── +500.000.000 Yang (Bilinmeyen kaynak)\r\n├── Log: increase, 500000000, map: 1 (Köy)\r\n└── 🚨 ALARM: Anormal miktar!\r\n\r\nB. trg_item_insert - Yeni Item Trigger\'ı​\r\nsql\r\nCopy\r\nNE İŞE YARAR?\r\n├── Oyuncuya yeni item eklendiğinde çalışır\r\n├── Item kaynağını belirler (drop, GM verdi, vb.)\r\n├── Envanter hareketlerini izler\r\n└── Yasa dışı item tespiti\r\n\r\nYAKALANAN BİLGİLER:\r\n├── Item ID ve VNUM\r\n├── Sahip (owner_id)\r\n├── Kaynak pencere (INVENTORY, SAFEBOX, GROUND)\r\n├── Adet ve konum\r\n└── Harita bilgisi\r\n\r\nC. trg_item_delete - Item Silme Trigger\'ı​\r\nsql\r\nCopy\r\nNE İŞE YARAR?\r\n├── Item silindiğinde çalışır (drop to ground)\r\n├── Item kaybını loglar\r\n├── Yanlışlıkla silme tespiti\r\n└── Hileli item temizleme takibi\r\n\r\nD. trg_player_login - Giriş/Çıkış Trigger\'ı​\r\nsql\r\nCopy\r\nNE İŞE YARAR?\r\n├── Oyuncu giriş yaptığında session başlatır\r\n├── Çıkış yaptığında session kapatır\r\n├── Oynama süresini hesaplar\r\n└── Çoklu hesap tespiti (aynı IP, farklı account)\r\n\r\nÖZELLİKLER:\r\n├── 5 dakika kuralı: 5dk\'dan az ara = aynı session\r\n├── IP adresi kaydı\r\n├── Harita ve koordinat\r\n├── Çıkış sebebi (normal, kick, ban, crash)\r\n└── Toplam oynama süresi (saniye)\r\n\r\n5. 📊 LOG TABLOLARI (Detaylı)​\r\nA. log_yang_changes - Detaylı Yang Logu​\r\nsql\r\nCopy\r\nKOLONLAR VE ANLAMLARI:\r\n┌─────────────┬─────────────────────────────────────────┐\r\n│ player_id │ Oyuncu ID │\r\n│ player_name │ Oyuncu adı (JOIN yerine cache) │\r\n│ old_gold │ Eski yang miktarı │\r\n│ new_gold │ Yeni yang miktarı │\r\n│ difference │ Fark (pozitif/negatif) │\r\n│ change_type │ Otomatik: increase/decrease/unknown │\r\n│ ip_address │ Oyuncunun IP adresi │\r\n│ map_index │ Hangi haritada │\r\n│ x, y │ Koordinatlar │\r\n│ created_at │ Zaman damgası │\r\n└─────────────┴─────────────────────────────────────────┘\r\n\r\nINDEX\'LER:\r\n├── Hızlı oyuncu sorgusu (player_id)\r\n├── Zaman aralığı sorgusu (created_at)\r\n├── Tip filtresi (change_type)\r\n└── Miktar sıralaması (difference)\r\n\r\nB. log_item_moves - Item Hareket Logu​\r\nsql\r\nCopy\r\nKULLANIM ALANLARI:\r\n├── Item ticareti takibi\r\n├── Çalıntı item tespiti\r\n├── Envanter yönetimi\r\n└── Market/shop analizi\r\n\r\nWINDOW TİPLERİ:\r\n├── INVENTORY → Ana envanter (45 slot)\r\n├── SAFEBOX → Depo (safebox)\r\n├── GROUND → Yerden alma/bırakma\r\n├── SHOP │ Offline shop veya NPC\r\n├── TRADE → Oyuncu ticareti\r\n└── UNKNOWN → Belirsiz kaynak\r\n\r\nC. log_player_sessions - Oturum Logu​\r\nsql\r\nCopy\r\nHESAPLANAN METRİKLER:\r\n├── Günlük aktif kullanıcı (DAU)\r\n├── Aylık aktif kullanıcı (MAU)\r\n├── Ortalama oynama süresi\r\n├── Retention oranları (1g, 7g, 30g)\r\n└── Pik saatler (en çok online olan saatler)\r\n\r\nD. log_pvp_deaths - PvP/Ölüm Logu​\r\nsql\r\nCopy\r\nKULLANIM ALANLARI:\r\n├── PvP istatistikleri\r\n├── Intentional feeding tespiti\r\n├── Level kasma/ düşürme tespiti\r\n├── Harita dengesi (hangi harita ölümcül)\r\n└── Klan/Guild savaş analizi\r\n\r\n6. 🔧 PROSEDÜRLER (Hazır Sorgular)​\r\nA. sp_get_recent_yang_changes - Son Yang Değişimleri​\r\nsql\r\nCopy\r\nNE İŞE YARAR?\r\n├── Son 5 dakikadaki tüm yang hareketlerini getirir\r\n├── Admin panel \"Canlı Monitör\" için kullanılır\r\n├── Otomatik yenileme ile anlık takip\r\n└── Büyük miktarları öne çıkarır\r\n\r\nKULLANIM:\r\nCALL sp_get_recent_yang_changes();\r\n\r\nB. sp_get_suspicious_yang - Şüpheli Yang Hareketleri​\r\nsql\r\nCopy\r\nNE İŞE YARAR?\r\n├── 100M üzeri yang değişimlerini bulur\r\n├── Son 24 saatlik zaman aralığı\r\n├── Hile/yasa dışı ticaret tespiti\r\n└── Otomatik alarm sistemi için\r\n\r\nKULLANIM:\r\nCALL sp_get_suspicious_yang();\r\n\r\nC. sp_get_ip_yang_patterns - IP Bazlı Pattern Analizi​\r\nsql\r\nCopy\r\nNE İŞE YARAR?\r\n├── Aynı IP\'den çoklu işlem tespiti\r\n├── 1 saatte 5+ işlem = şüpheli\r\n├── Çoklu hesap + yang transferi = RMT şüphesi\r\n└── Bot ağı tespiti\r\n\r\nÇIKTI KOLONLARI:\r\n├── ip_address → Şüpheli IP\r\n├── transaction_count → İşlem sayısı\r\n├── unique_players → Kaç farklı oyuncu\r\n└── total_volume → Toplam yang hacmi\r\n\r\n7. 🎮 TÜM SİSTEMİN ÇALIŞMA AKIŞI​\r\nplain\r\nCopy\r\n┌─────────────────────────────────────────────────────────────┐\r\n│ OYUNCU OYUNDA │\r\n└─────────────────────────────────────────────────────────────┘\r\n│\r\n▼\r\n┌─────────────────────────────────────────────────────────────┐\r\n│ 1. HAREKET (X,Y değişimi) │\r\n│ └──► player_movement_log\'a kaydet │\r\n│ │\r\n│ 2. YANG DEĞİŞİMİ (mob kesme, trade, drop) │\r\n│ └──► trg_player_gold_change ► log_yang_changes │\r\n│ │\r\n│ 3. ITEM ALMA (drop, trade, GM) │\r\n│ └──► trg_item_insert ► log_item_moves │\r\n│ │\r\n│ 4. GİRİŞ/ÇIKIŞ │\r\n│ └──► trg_player_login ► log_player_sessions │\r\n│ │\r\n│ 5. ZİNDAN │\r\n│ └──► Manuel INSERT ► dungeon_log │\r\n│ │\r\n│ 6. SHOP SATIŞ │\r\n│ └──► Manuel INSERT ► offline_shop_sale │\r\n└─────────────────────────────────────────────────────────────┘\r\n│\r\n▼\r\n┌─────────────────────────────────────────────────────────────┐\r\n│ ADMIN PANEL GÖRÜNÜMÜ │\r\n├─────────────────────────────────────────────────────────────┤\r\n│ 📡 Canlı Monitör → sp_get_recent_yang_changes │\r\n│ 💰 Ekonomi → yang_transfer_log analizi │\r\n│ 🎯 Oyuncu Takip → player_movement_log harita üzerinde │\r\n│ 🎁 Etkinlikler → auto_events ile otomatik ödül │\r\n│ 👑 GM Logları → gm_action_log denetim │\r\n│ 🛡️ Güvenlik → ip_bans + şüpheli işlem alarmı │\r\n│ 📊 İstatistikler → Tüm log tablolarının analizi │\r\n└───────────────────────────────────', 'Web', 'https://dosya.turkmmo.com/2026/02/291887_0c7d9594257c0b4588af4cc957943807.png', NULL, NULL, '[\"mysql\", \"php\"]', 'https://forum.turkmmo.com/konu/3942289-itja-migo-piyasaya-darbe-paneli-mis-full-system/', 'https://forum.turkmmo.com/konu/3942289-itja-migo-piyasaya-darbe-paneli-mis-full-system/', 1, 4, 1, '2026-03-28 23:38:04', '2026-03-29 01:06:32');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `site_settings`
--

CREATE TABLE `site_settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_type` varchar(20) DEFAULT 'string',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `site_settings`
--

INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `created_at`, `updated_at`) VALUES
(1, 'site_title', 'Uğur Kaya - Yazılımcı', 'string', '2026-03-28 23:38:04', '2026-03-28 23:38:04'),
(2, 'site_description', 'Dijital deneyimleri kodlayan bir yazılım geliştiricisi', 'string', '2026-03-28 23:38:04', '2026-03-28 23:38:04'),
(3, 'site_email', 'ugur@example.com', 'string', '2026-03-28 23:38:04', '2026-03-28 23:38:04'),
(4, 'site_phone', '+90 555 123 45 67', 'string', '2026-03-28 23:38:04', '2026-03-28 23:38:04'),
(5, 'site_location', 'İstanbul, Türkiye', 'string', '2026-03-28 23:38:04', '2026-03-28 23:38:04'),
(6, 'github_url', 'https://github.com/ugurkaya', 'string', '2026-03-28 23:38:04', '2026-03-28 23:38:04'),
(7, 'linkedin_url', 'https://linkedin.com/in/ugurkaya', 'string', '2026-03-28 23:38:04', '2026-03-28 23:38:04'),
(8, 'twitter_url', 'https://twitter.com/ugurkaya', 'string', '2026-03-28 23:38:04', '2026-03-28 23:38:04'),
(9, 'about_text', 'Merhaba! Ben Uğur Kaya, dijital dünyada kodlarla şekillenen projeler üreten bir yazılım geliştiricisiyim.', 'string', '2026-03-28 23:38:04', '2026-03-28 23:38:04');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `skills`
--

CREATE TABLE `skills` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` varchar(50) NOT NULL,
  `level` int(11) DEFAULT 0,
  `icon` varchar(100) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `skills`
--

INSERT INTO `skills` (`id`, `name`, `category`, `level`, `icon`, `sort_order`, `is_active`, `created_at`) VALUES
(1, 'PHP', 'DevOps', 98, NULL, 1, 1, '2026-03-28 23:38:04'),
(2, 'C++', 'DevOps', 97, NULL, 2, 1, '2026-03-28 23:38:04'),
(3, 'MySQL', 'Backend', 85, NULL, 3, 1, '2026-03-28 23:38:04'),
(4, 'C#', 'Backend', 90, NULL, 4, 1, '2026-03-28 23:38:04'),
(5, 'JavaScript', 'Frontend', 90, NULL, 5, 1, '2026-03-28 23:38:04'),
(6, 'React', 'Frontend', 85, NULL, 6, 1, '2026-03-28 23:38:04'),
(7, 'TypeScript', 'Frontend', 80, NULL, 7, 1, '2026-03-28 23:38:04'),
(8, 'Tailwind CSS', 'Frontend', 90, NULL, 8, 1, '2026-03-28 23:38:04'),
(9, 'Git', 'Tools', 85, NULL, 9, 1, '2026-03-28 23:38:04'),
(10, 'Docker', 'Tools', 70, NULL, 10, 1, '2026-03-28 23:38:04'),
(11, 'Linux', 'Tools', 80, NULL, 11, 1, '2026-03-28 23:38:04'),
(12, 'AWS', 'Tools', 65, NULL, 12, 1, '2026-03-28 23:38:04');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Tablo için indeksler `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `author_id` (`author_id`);

--
-- Tablo için indeksler `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `experiences`
--
ALTER TABLE `experiences`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Tablo için indeksler `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Tablo için indeksler `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`id`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Tablo için AUTO_INCREMENT değeri `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Tablo için AUTO_INCREMENT değeri `experiences`
--
ALTER TABLE `experiences`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Tablo için AUTO_INCREMENT değeri `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Tablo için AUTO_INCREMENT değeri `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Tablo için AUTO_INCREMENT değeri `skills`
--
ALTER TABLE `skills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Dökümü yapılmış tablolar için kısıtlamalar
--

--
-- Tablo kısıtlamaları `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD CONSTRAINT `blog_posts_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `admin_users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
