# Uğur Kaya - Yazılımcı Portföy Sitesi

Modern, responsive ve sadece PHP tabanlı bir yazılımcı portföy sitesi.

## Özellikler

### Frontend
- ⚡ **Tamamen PHP** - React yok, sadece PHP + HTML + CSS + JS
- 🎨 **Modern Dark Theme** - Neon yeşil vurgu rengi
- 🌙 **Dark/Light Mode** - Otomatik tema desteği
- 📱 **Responsive Design** - Mobil ve masaüstü uyumlu
- ✨ **Animasyonlar** - Yükleme ekranı, scroll efektleri
- 🎯 **SEO Uyumlu** - Meta etiketleri, temiz URL'ler

### Admin Paneli
- 🔐 **Güvenli Giriş** - Session tabanlı kimlik doğrulama
- 💼 **Proje Yönetimi** - Ekleme, düzenleme, silme
- 📝 **Blog Yönetimi** - Yazı yayınlama
- 🎯 **Yetenek Yönetimi** - Yetenek seviyeleri
- 💼 **Deneyim Yönetimi** - Kariyer geçmişi
- 📧 **Mesaj Yönetimi** - İletişim mesajları
- ⚙️ **Ayarlar** - Site yapılandırması

## Kurulum

### Gereksinimler
- XAMPP (Apache + MySQL + PHP 7.4+)

### Adım 1: Veritabanını Oluşturun

1. XAMPP Control Panel'den Apache ve MySQL'i başlatın
2. Tarayıcıdan `http://localhost/phpmyadmin` adresine gidin
3. Yeni veritabanı oluşturun: `ugurkaya_portfolio`
4. `includes/database.sql` dosyasını içe aktarın

### Adım 2: Projeyi Kopyalayın

```
C:\xampp\htdocs\ugurkaya-portfolio\
```

### Adım 3: Yapılandırma

`includes/config.php` dosyasını düzenleyin:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // XAMPP varsayılan şifre boş
define('DB_NAME', 'ugurkaya_portfolio');
```

### Adım 4: Çalıştırın

Tarayıcıda açın:
```
http://localhost/ugurkaya-portfolio
```

## Admin Paneli

- **URL:** `http://localhost/ugurkaya-portfolio/admin`
- **Kullanıcı adı:** `admin`
- **Şifre:** `admin123`

> ⚠️ **Güvenlik:** İlk girişten sonra şifrenizi değiştirin!

## Proje Yapısı

```
ugurkaya-portfolio/
├── index.php              # Ana sayfa
├── includes/
│   ├── config.php        # Yapılandırma
│   ├── database.sql      # Veritabanı şeması
│   ├── header.php        # Header şablonu
│   └── footer.php        # Footer şablonu
├── pages/
│   ├── about.php         # Hakkımda
│   ├── portfolio.php     # Portföy
│   ├── project.php       # Proje detay
│   ├── blog.php          # Blog
│   ├── blog-post.php     # Blog yazı detay
│   ├── contact.php       # İletişim
│   └── tech-stack.php    # Teknolojiler
├── admin/
│   ├── index.php         # Dashboard
│   ├── login.php         # Giriş
│   ├── logout.php        # Çıkış
│   ├── projects.php      # Proje yönetimi
│   ├── project-form.php  # Proje formu
│   ├── blog.php          # Blog yönetimi
│   ├── blog-form.php     # Blog formu
│   ├── skills.php        # Yetenek yönetimi
│   ├── skill-form.php    # Yetenek formu
│   ├── experiences.php   # Deneyim yönetimi
│   ├── experience-form.php # Deneyim formu
│   ├── messages.php      # Mesaj yönetimi
│   ├── settings.php      # Ayarlar
│   └── includes/
│       ├── header.php    # Admin header
│       └── footer.php    # Admin footer
├── assets/
│   ├── css/
│   │   └── style.css     # Ana stil dosyası
│   ├── js/
│   │   └── main.js       # Ana JavaScript
│   ├── images/           # Görseller
│   └── uploads/          # Yüklenen dosyalar
└── README.md
```

## Veritabanı Tabloları

- `projects` - Projeler
- `blog_posts` - Blog yazıları
- `skills` - Yetenekler
- `experiences` - Deneyimler
- `contact_messages` - İletişim mesajları
- `testimonials` - Referanslar
- `settings` - Site ayarları

## Özelleştirme

### Renkler
`assets/css/style.css` dosyasında CSS değişkenlerini düzenleyin:

```css
:root {
    --accent: #C7FC77;        /* Ana vurgu rengi */
    --bg-primary: #050505;    /* Arka plan */
    --bg-secondary: #0a0a0a;  /* İkincil arka plan */
    --text-primary: #ffffff;  /* Ana metin */
    --text-secondary: #a0a0a0;/* İkincil metin */
}
```

## Lisans

Bu proje MIT lisansı altında lisanslanmıştır.

## İletişim

Uğur Kaya - [ugur@example.com](mailto:ugur@example.com)
