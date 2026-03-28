-- Uğur Kaya Portfolio Database Schema
-- XAMPP MySQL için

CREATE DATABASE IF NOT EXISTS ugurkaya_portfolio 
    CHARACTER SET utf8mb4 
    COLLATE utf8mb4_unicode_ci;

USE ugurkaya_portfolio;

-- Projects Table
CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(200) NOT NULL UNIQUE,
    description TEXT,
    full_description LONGTEXT,
    category VARCHAR(50) NOT NULL DEFAULT 'Web',
    image VARCHAR(255),
    gallery TEXT,
    video_url VARCHAR(255),
    technologies VARCHAR(500),
    demo_url VARCHAR(255),
    github_url VARCHAR(255),
    is_featured TINYINT(1) DEFAULT 0,
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Blog Posts Table
CREATE TABLE IF NOT EXISTS blog_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(200) NOT NULL UNIQUE,
    excerpt TEXT,
    content LONGTEXT,
    featured_image VARCHAR(255),
    category VARCHAR(50) DEFAULT 'Genel',
    tags VARCHAR(500),
    view_count INT DEFAULT 0,
    is_published TINYINT(1) DEFAULT 0,
    published_at DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Skills Table
CREATE TABLE IF NOT EXISTS skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    level INT DEFAULT 0,
    icon VARCHAR(100),
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Experience Table
CREATE TABLE IF NOT EXISTS experiences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    company VARCHAR(200),
    location VARCHAR(100),
    start_date DATE,
    end_date DATE,
    is_current TINYINT(1) DEFAULT 0,
    description TEXT,
    technologies VARCHAR(500),
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Contact Messages Table
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200),
    message TEXT NOT NULL,
    ip_address VARCHAR(45),
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Testimonials Table
CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    position VARCHAR(100),
    company VARCHAR(100),
    content TEXT NOT NULL,
    avatar VARCHAR(255),
    is_active TINYINT(1) DEFAULT 1,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Site Settings Table
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert Sample Data

-- Sample Skills
INSERT INTO skills (name, category, level, sort_order) VALUES
('PHP', 'Backend', 95, 1),
('Laravel', 'Backend', 90, 2),
('MySQL', 'Backend', 85, 3),
('Node.js', 'Backend', 75, 4),
('JavaScript', 'Frontend', 90, 5),
('React', 'Frontend', 85, 6),
('TypeScript', 'Frontend', 80, 7),
('Tailwind CSS', 'Frontend', 90, 8),
('HTML/CSS', 'Frontend', 95, 9),
('Git', 'Tools', 85, 10),
('Docker', 'Tools', 70, 11),
('Linux', 'Tools', 80, 12),
('AWS', 'Tools', 65, 13);

-- Sample Experience
INSERT INTO experiences (title, company, location, start_date, end_date, is_current, description, technologies, sort_order) VALUES
('Freelance Yazılımcı', 'Serbest Çalışan', 'İstanbul, Türkiye', '2023-01-01', NULL, 1, 'Farklı sektörlerden müşteriler için web uygulamaları, e-ticaret platformları ve özel yazılım çözümleri geliştiriyorum.', 'PHP, Laravel, React, MySQL', 1),
('Senior Web Developer', 'ABC Yazılım', 'İstanbul, Türkiye', '2021-06-01', '2022-12-31', 0, 'E-ticaret platformlarının backend geliştirmesini yaptım. Mikroservis mimarisi ve API entegrasyonları üzerinde çalıştım.', 'PHP, Laravel, Vue.js, Docker', 2),
('Web Developer', 'XYZ Teknoloji', 'Ankara, Türkiye', '2019-03-01', '2021-05-31', 0, 'Kurumsal web siteleri ve içerik yönetim sistemleri geliştirdim. Veritabanı optimizasyonu ve performans iyileştirmeleri yaptım.', 'PHP, JavaScript, MySQL, jQuery', 3);

-- Sample Projects
INSERT INTO projects (title, slug, description, full_description, category, image, technologies, is_featured, sort_order) VALUES
('E-Ticaret Platformu', 'e-ticaret-platformu', 'Modern e-ticaret çözümü', 'Laravel ve React ile geliştirilmiş, ödeme entegrasyonu, stok yönetimi ve admin paneli içeren tam kapsamlı bir e-ticaret platformu. Stripe ve PayTR ödeme altyapıları entegre edildi.', 'Web', 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=800&h=600&fit=crop', 'Laravel, React, MySQL, Stripe', 1, 1),
('Blog Sistemi', 'blog-sistemi', 'İçerik yönetim sistemi', 'SEO dostu, hızlı ve güvenli bir blog platformu. Markdown desteği, yorum sistemi ve sosyal medya entegrasyonu içerir. Admin paneli ile kolay içerik yönetimi.', 'Web', 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?w=800&h=600&fit=crop', 'PHP, Vue.js, MySQL', 1, 2),
('API Entegrasyonu', 'api-entegrasyonu', 'RESTful API servisi', 'Üçüncü parti servislerle entegrasyon sağlayan, güvenli ve ölçeklenebilir bir API gateway çözümü. JWT authentication ve rate limiting özellikleri.', 'Backend', 'https://images.unsplash.com/photo-1555949963-aa79dcee981c?w=800&h=600&fit=crop', 'Node.js, Express, MongoDB', 0, 3),
('Mobil Uygulama', 'mobil-uygulama', 'React Native ile mobil app', 'Cross-platform mobil uygulama. Gerçek zamanlı bildirimler, offline mod ve kullanıcı dostu arayüz. Firebase backend kullanıldı.', 'Mobil', 'https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?w=800&h=600&fit=crop', 'React Native, Firebase', 0, 4),
('Dashboard Paneli', 'dashboard-paneli', 'Veri görselleştirme', 'Gerçek zamanlı veri analizi ve görselleştirme sağlayan, özelleştirilebilir dashboard paneli. D3.js ile interaktif grafikler.', 'Web', 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800&h=600&fit=crop', 'React, D3.js, Node.js', 0, 5),
('Chat Uygulaması', 'chat-uygulamasi', 'Gerçek zamanlı mesajlaşma', 'WebSocket tabanlı, gerçek zamanlı mesajlaşma uygulaması. Grup sohbetleri, dosya paylaşımı ve bildirimler.', 'Web', 'https://images.unsplash.com/photo-1611746872915-64382b5c76da?w=800&h=600&fit=crop', 'Socket.io, Express, MongoDB', 0, 6);

-- Sample Blog Posts
INSERT INTO blog_posts (title, slug, excerpt, content, category, featured_image, is_published, published_at) VALUES
('PHP ile Modern Web Uygulamaları Geliştirme', 'php-ile-modern-web-uygulamalari', 'PHP dilinin modern özelliklerini kullanarak ölçeklenebilir web uygulamaları nasıl geliştirilir?', '<h2>PHP Nedir?</h2><p>PHP, sunucu tarafında çalışan bir betik dilidir...</p><h2>Modern PHP Özellikleri</h2><p>PHP 8 ile gelen yeni özellikler...</p>', 'PHP', 'https://images.unsplash.com/photo-1599507593499-a3f7d7d97663?w=800&h=400&fit=crop', 1, NOW()),
('Laravel Framework ile Hızlı Prototipleme', 'laravel-framework-ile-hizli-prototipleme', 'Laravel\'in sağladığı araçlar ve özelliklerle hızlı prototip geliştirme teknikleri.', '<h2>Laravel Nedir?</h2><p>Laravel, PHP için popüler bir web uygulama çerçevesidir...</p>', 'Laravel', 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=800&h=400&fit=crop', 1, NOW()),
('JavaScript ES6+ Yenilikleri', 'javascript-es6-yenilikleri', 'Modern JavaScript\'in getirdiği yenilikler ve en iyi pratikler.', '<h2>ES6 Nedir?</h2><p>ECMAScript 2015, JavaScript diline birçok yeni özellik getirdi...</p>', 'JavaScript', 'https://images.unsplash.com/photo-1579468118864-1b9ea3c0db4a?w=800&h=400&fit=crop', 1, NOW());

-- Sample Testimonials
INSERT INTO testimonials (name, position, company, content, is_active, sort_order) VALUES
('Ahmet Yılmaz', 'Proje Müdürü', 'ABC Şirketi', 'Uğur ile çalışmak harikaydı. Projeyi zamanında ve eksiksiz teslim etti. Kesinlikle tekrar çalışmak isterim.', 1, 1),
('Mehmet Kaya', 'CEO', 'StartupX', 'Teknik bilgisi ve problem çözme yeteneği ile projemizi bir üst seviyeye taşıdı. Harika bir geliştirici.', 1, 2),
('Ayşe Demir', 'Ürün Yöneticisi', 'TechCorp', 'Profesyonel yaklaşımı ve iletişim becerileri ile projemizin başarısında önemli rol oynadı.', 1, 3);

-- Default Settings
INSERT INTO settings (setting_key, setting_value) VALUES
('site_title', 'Uğur Kaya | Yazılımcı'),
('site_description', 'Dijital deneyimleri kodlayan bir yazılım geliştiricisi'),
('about_text', 'Merhaba! Ben Uğur Kaya, dijital dünyada kodlarla şekillenen projeler üreten bir yazılım geliştiricisiyim. 5+ yıllık deneyimim boyunca web uygulamaları, API entegrasyonları ve veritabanı yönetimi alanlarında çalıştım.'),
('about_detailed', 'PHP ve Laravel ekosisteminde uzmanlaşmış olup, modern JavaScript framework\'leri ile de projeler geliştiriyorum. Her projede temiz kod, performans ve kullanıcı deneyimini ön planda tutuyorum. Sürekli öğrenmeye ve kendimi geliştirmeye inanıyorum.'),
('email', 'ugur@example.com'),
('phone', '+90 555 123 45 67'),
('location', 'İstanbul, Türkiye'),
('github', 'https://github.com/ugurkaya'),
('linkedin', 'https://linkedin.com/in/ugurkaya'),
('twitter', 'https://twitter.com/ugurkaya'),
('instagram', 'https://instagram.com/ugurkaya');
