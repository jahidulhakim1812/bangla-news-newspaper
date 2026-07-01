-- =====================================================
-- BanglaNews - Full Database Schema
-- =====================================================

SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+06:00";

CREATE DATABASE IF NOT EXISTS banglanews_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE banglanews_db;

-- =====================================================
-- Table: admin_users (Admin / Editor / Author roles)
-- =====================================================
CREATE TABLE admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    username VARCHAR(60) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','editor','author') NOT NULL DEFAULT 'author',
    avatar VARCHAR(255) DEFAULT NULL,
    bio TEXT,
    status ENUM('active','suspended') NOT NULL DEFAULT 'active',
    last_login DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- Table: categories (bilingual)
-- =====================================================
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name_en VARCHAR(100) NOT NULL,
    name_bn VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE,
    icon VARCHAR(50) DEFAULT NULL,
    color VARCHAR(20) DEFAULT '#c0392b',
    display_order INT DEFAULT 0,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- Table: tags
-- =====================================================
CREATE TABLE tags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name_en VARCHAR(80) NOT NULL,
    name_bn VARCHAR(80) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- Table: news (bilingual articles with SEO fields)
-- =====================================================
CREATE TABLE news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    author_id INT NOT NULL,
    title_en VARCHAR(255) NOT NULL,
    title_bn VARCHAR(255) NOT NULL,
    slug VARCHAR(280) NOT NULL UNIQUE,
    excerpt_en TEXT,
    excerpt_bn TEXT,
    content_en LONGTEXT NOT NULL,
    content_bn LONGTEXT NOT NULL,
    featured_image VARCHAR(255) DEFAULT NULL,
    image_caption VARCHAR(255) DEFAULT NULL,
    is_breaking TINYINT(1) NOT NULL DEFAULT 0,
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    is_trending TINYINT(1) NOT NULL DEFAULT 0,
    status ENUM('draft','published','scheduled','archived') NOT NULL DEFAULT 'draft',
    views INT NOT NULL DEFAULT 0,
    -- SEO fields
    meta_title VARCHAR(255) DEFAULT NULL,
    meta_description VARCHAR(500) DEFAULT NULL,
    meta_keywords VARCHAR(500) DEFAULT NULL,
    og_image VARCHAR(255) DEFAULT NULL,
    canonical_url VARCHAR(255) DEFAULT NULL,
    published_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT,
    FOREIGN KEY (author_id) REFERENCES admin_users(id) ON DELETE RESTRICT,
    FULLTEXT KEY ft_search_en (title_en, excerpt_en, content_en),
    FULLTEXT KEY ft_search_bn (title_bn, excerpt_bn, content_bn),
    INDEX idx_status (status),
    INDEX idx_published (published_at),
    INDEX idx_breaking (is_breaking),
    INDEX idx_featured (is_featured)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- Table: news_tags (many-to-many)
-- =====================================================
CREATE TABLE news_tags (
    news_id INT NOT NULL,
    tag_id INT NOT NULL,
    PRIMARY KEY (news_id, tag_id),
    FOREIGN KEY (news_id) REFERENCES news(id) ON DELETE CASCADE,
    FOREIGN KEY (tag_id) REFERENCES tags(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- Table: comments (with moderation)
-- =====================================================
CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    news_id INT NOT NULL,
    parent_id INT DEFAULT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    comment TEXT NOT NULL,
    ip_address VARCHAR(45) DEFAULT NULL,
    status ENUM('pending','approved','spam','trash') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (news_id) REFERENCES news(id) ON DELETE CASCADE,
    FOREIGN KEY (parent_id) REFERENCES comments(id) ON DELETE CASCADE,
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- Table: newsletter_subscribers
-- =====================================================
CREATE TABLE newsletter_subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL UNIQUE,
    status ENUM('subscribed','unsubscribed') NOT NULL DEFAULT 'subscribed',
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- Table: site_settings (key-value config)
-- =====================================================
CREATE TABLE site_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- Table: news_views_log (for analytics charting)
-- =====================================================
CREATE TABLE news_views_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    news_id INT NOT NULL,
    view_date DATE NOT NULL,
    view_count INT NOT NULL DEFAULT 1,
    UNIQUE KEY uniq_news_date (news_id, view_date),
    FOREIGN KEY (news_id) REFERENCES news(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- Table: ad_banners (simple ad management)
-- =====================================================
CREATE TABLE ad_banners (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    position ENUM('header','sidebar','in_article','footer') NOT NULL,
    image VARCHAR(255) NOT NULL,
    link_url VARCHAR(255) DEFAULT NULL,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    clicks INT NOT NULL DEFAULT 0,
    impressions INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================
-- SEED DATA
-- =====================================================

-- Default admin (username: admin / password: Admin@123)
INSERT INTO admin_users (full_name, username, email, password, role) VALUES
('Site Administrator', 'admin', 'admin@banglanews.com', '$2b$10$VZaL0rZSMnKsHbg5v4ecd.TvFspXuF/outLezenIHE0DOVuW5hX2G', 'admin');
-- Login: admin / Admin@123  (CHANGE THIS PASSWORD after first login)

INSERT INTO categories (name_en, name_bn, slug, icon, color, display_order) VALUES
('National', 'জাতীয়', 'national', 'flag', '#c0392b', 1),
('International', 'আন্তর্জাতিক', 'international', 'globe', '#2980b9', 2),
('Politics', 'রাজনীতি', 'politics', 'landmark', '#8e44ad', 3),
('Sports', 'খেলাধুলা', 'sports', 'trophy', '#27ae60', 4),
('Entertainment', 'বিনোদন', 'entertainment', 'film', '#e67e22', 5),
('Business', 'অর্থনীতি', 'business', 'briefcase', '#16a085', 6),
('Technology', 'প্রযুক্তি', 'technology', 'cpu', '#2c3e50', 7),
('Opinion', 'মতামত', 'opinion', 'message-square', '#d35400', 8),
('Lifestyle', 'জীবনযাপন', 'lifestyle', 'heart', '#e84393', 9),
('Education', 'শিক্ষা', 'education', 'book', '#0984e3', 10);

INSERT INTO tags (name_en, name_bn, slug) VALUES
('Election', 'নির্বাচন', 'election'),
('Cricket', 'ক্রিকেট', 'cricket'),
('Economy', 'অর্থনীতি', 'economy'),
('Climate', 'জলবায়ু', 'climate'),
('AI', 'এআই', 'ai'),
('Dhaka', 'ঢাকা', 'dhaka'),
('Health', 'স্বাস্থ্য', 'health'),
('Football', 'ফুটবল', 'football');

INSERT INTO news (category_id, author_id, title_en, title_bn, slug, excerpt_en, excerpt_bn, content_en, content_bn, featured_image, is_breaking, is_featured, is_trending, status, views, meta_title, meta_description, meta_keywords, published_at) VALUES
(1, 1, 'Government Announces New Infrastructure Plan for Rural Bangladesh',
 'গ্রামীণ বাংলাদেশের জন্য নতুন অবকাঠামো পরিকল্পনা ঘোষণা সরকারের',
 'government-announces-new-infrastructure-plan-rural-bangladesh',
 'The government has unveiled a major infrastructure development plan targeting rural connectivity and economic growth.',
 'সরকার গ্রামীণ যোগাযোগ ও অর্থনৈতিক প্রবৃদ্ধির লক্ষ্যে একটি বড় অবকাঠামো উন্নয়ন পরিকল্পনা উন্মোচন করেছে।',
 '<p>The government today announced a comprehensive infrastructure development plan aimed at improving rural connectivity across Bangladesh. The plan includes new road networks, bridges, and digital connectivity projects.</p><p>Officials stated that the initiative will create thousands of jobs and significantly boost the rural economy over the next five years. The first phase will begin in the northern districts.</p><p>Experts have welcomed the move, noting it could reduce the urban-rural development gap considerably.</p>',
 '<p>সরকার আজ বাংলাদেশ জুড়ে গ্রামীণ যোগাযোগ ব্যবস্থার উন্নয়নের লক্ষ্যে একটি ব্যাপক অবকাঠামো উন্নয়ন পরিকল্পনা ঘোষণা করেছে। পরিকল্পনায় নতুন সড়ক নেটওয়ার্ক, সেতু এবং ডিজিটাল সংযোগ প্রকল্প অন্তর্ভুক্ত রয়েছে।</p><p>কর্মকর্তারা জানিয়েছেন যে এই উদ্যোগ আগামী পাঁচ বছরে হাজার হাজার কর্মসংস্থান সৃষ্টি করবে এবং গ্রামীণ অর্থনীতিকে উল্লেখযোগ্যভাবে চাঙ্গা করবে। প্রথম পর্যায় শুরু হবে উত্তরাঞ্চলীয় জেলাগুলোতে।</p><p>বিশেষজ্ঞরা এই পদক্ষেপকে স্বাগত জানিয়েছেন, উল্লেখ করেছেন যে এটি শহর-গ্রাম উন্নয়ন ব্যবধান উল্লেখযোগ্যভাবে কমাতে পারে।</p>',
 NULL, 1, 1, 1, 'published', 1542, 'Government Infrastructure Plan for Rural Bangladesh | BanglaNews', 'Government unveils major rural infrastructure development plan covering roads, bridges and digital connectivity.', 'bangladesh, infrastructure, rural development, government', NOW() - INTERVAL 2 HOUR),

(4, 1, 'Bangladesh Cricket Team Wins Thrilling Series Decider',
 'রোমাঞ্চকর সিরিজ নির্ণায়ক ম্যাচে জয় পেল বাংলাদেশ ক্রিকেট দল',
 'bangladesh-cricket-team-wins-thrilling-series-decider',
 'In a nail-biting finish, the national cricket team secured victory in the final match of the series.',
 'রুদ্ধশ্বাস সমাপ্তিতে, জাতীয় ক্রিকেট দল সিরিজের শেষ ম্যাচে জয় নিশ্চিত করেছে।',
 '<p>Bangladesh secured a memorable victory in the series decider, chasing down a challenging target in the final over. The match kept fans on the edge of their seats until the very last ball.</p><p>The captain praised the team''s resilience and composure under pressure, calling it one of the best wins in recent memory.</p><p>Fans across the country celebrated late into the night as the team returns home as series champions.</p>',
 '<p>বাংলাদেশ সিরিজ নির্ণায়ক ম্যাচে একটি স্মরণীয় জয় নিশ্চিত করেছে, শেষ ওভারে একটি কঠিন লক্ষ্য তাড়া করে। ম্যাচটি শেষ বল পর্যন্ত ভক্তদের রোমাঞ্চিত রেখেছিল।</p><p>অধিনায়ক দলের সহনশীলতা ও চাপের মধ্যে স্থিরতার প্রশংসা করেছেন, এটিকে সাম্প্রতিক স্মৃতিতে অন্যতম সেরা জয় বলে অভিহিত করেছেন।</p><p>দল সিরিজ চ্যাম্পিয়ন হিসেবে দেশে ফেরার সাথে সাথে সারাদেশে ভক্তরা গভীর রাত পর্যন্ত উদযাপন করেছে।</p>',
 NULL, 1, 1, 1, 'published', 3201, 'Bangladesh Wins Cricket Series Decider | BanglaNews', 'Bangladesh national cricket team clinches a thrilling series-deciding victory in the final over.', 'cricket, bangladesh, sports, series win', NOW() - INTERVAL 5 HOUR),

(7, 1, 'Local Startups Embrace AI to Transform Agriculture',
 'কৃষি রূপান্তরে এআই গ্রহণ করছে স্থানীয় স্টার্টআপগুলো',
 'local-startups-embrace-ai-transform-agriculture',
 'A new wave of Bangladeshi tech startups is using artificial intelligence to help farmers increase crop yields.',
 'বাংলাদেশি প্রযুক্তি স্টার্টআপগুলোর একটি নতুন ঢেউ কৃষকদের ফসলের ফলন বাড়াতে কৃত্রিম বুদ্ধিমত্তা ব্যবহার করছে।',
 '<p>Several startups based in Dhaka are deploying AI-powered tools to help farmers predict weather patterns, detect crop diseases early, and optimize irrigation schedules.</p><p>One company reported a 30% increase in yield for partner farms after a single growing season using their mobile app.</p><p>Industry watchers say this could mark a turning point for agri-tech adoption in the region.</p>',
 '<p>ঢাকা ভিত্তিক বেশ কয়েকটি স্টার্টআপ কৃষকদের আবহাওয়ার ধরণ পূর্বাভাস দিতে, ফসলের রোগ আগেভাগে শনাক্ত করতে এবং সেচ সময়সূচী অপ্টিমাইজ করতে এআই-চালিত সরঞ্জাম মোতায়েন করছে।</p><p>একটি কোম্পানি তাদের মোবাইল অ্যাপ ব্যবহার করে একটি মাত্র চাষ মৌসুমের পরে অংশীদার খামারগুলিতে ৩০% ফলন বৃদ্ধির কথা জানিয়েছে।</p><p>শিল্প পর্যবেক্ষকরা বলছেন এটি এই অঞ্চলে কৃষি-প্রযুক্তি গ্রহণের একটি টার্নিং পয়েন্ট হতে পারে।</p>',
 NULL, 0, 1, 1, 'published', 987, 'AI Transforms Agriculture in Bangladesh | BanglaNews', 'Bangladeshi startups use artificial intelligence to boost crop yields and help farmers nationwide.', 'ai, agriculture, startups, technology', NOW() - INTERVAL 1 DAY),

(6, 1, 'Stock Market Sees Record Trading Volume Amid Economic Optimism',
 'অর্থনৈতিক আশাবাদের মধ্যে রেকর্ড লেনদেনের পরিমাণ দেখলো শেয়ারবাজার',
 'stock-market-record-trading-volume-economic-optimism',
 'The national stock exchange recorded its highest trading volume this year as investor confidence grows.',
 'বিনিয়োগকারীদের আস্থা বাড়ার সাথে সাথে জাতীয় শেয়ারবাজার এই বছরের সর্বোচ্চ লেনদেনের পরিমাণ রেকর্ড করেছে।',
 '<p>The Dhaka Stock Exchange witnessed unprecedented trading activity this week, with volumes reaching the highest levels recorded this year.</p><p>Analysts attribute the surge to positive economic indicators and renewed foreign investment interest.</p><p>Market regulators say they are closely monitoring the situation to ensure stability.</p>',
 '<p>ঢাকা স্টক এক্সচেঞ্জ এই সপ্তাহে অভূতপূর্ব লেনদেন কার্যক্রম প্রত্যক্ষ করেছে, যেখানে পরিমাণ এই বছরের সর্বোচ্চ স্তরে পৌঁছেছে।</p><p>বিশ্লেষকরা এই উল্লম্ফনকে ইতিবাচক অর্থনৈতিক সূচক এবং বিদেশী বিনিয়োগের নতুন আগ্রহের জন্য দায়ী করেছেন।</p><p>বাজার নিয়ন্ত্রকরা বলছেন তারা স্থিতিশীলতা নিশ্চিত করতে পরিস্থিতি ঘনিষ্ঠভাবে পর্যবেক্ষণ করছেন।</p>',
 NULL, 0, 0, 1, 'published', 654, 'Stock Market Record Trading Volume | BanglaNews', 'Dhaka Stock Exchange records highest trading volume of the year amid growing investor confidence.', 'stock market, economy, business, dhaka exchange', NOW() - INTERVAL 8 HOUR),

(5, 1, 'Award-Winning Film Director Announces New Project Set in Old Dhaka',
 'পুরান ঢাকায় নতুন প্রকল্প ঘোষণা করলেন পুরস্কারপ্রাপ্ত চলচ্চিত্র পরিচালক',
 'award-winning-director-new-project-old-dhaka',
 'The celebrated filmmaker revealed details of an upcoming film exploring the heritage and culture of Old Dhaka.',
 'বিখ্যাত চলচ্চিত্র নির্মাতা পুরান ঢাকার ঐতিহ্য ও সংস্কৃতি নিয়ে আসন্ন একটি চলচ্চিত্রের বিবরণ প্রকাশ করেছেন।',
 '<p>The acclaimed director announced at a press conference that their next project will be a period drama set in the narrow lanes of Old Dhaka, exploring three generations of a trading family.</p><p>Casting is currently underway, with filming expected to begin early next year.</p><p>The project has already generated significant buzz among cinema enthusiasts.</p>',
 '<p>প্রশংসিত পরিচালক এক সংবাদ সম্মেলনে ঘোষণা করেছেন যে তাদের পরবর্তী প্রকল্পটি হবে পুরান ঢাকার সরু গলিতে স্থাপিত একটি পিরিয়ড ড্রামা, যা একটি ব্যবসায়ী পরিবারের তিন প্রজন্মের গল্প তুলে ধরবে।</p><p>বর্তমানে কাস্টিং চলছে, এবং আগামী বছরের শুরুতে চিত্রগ্রহণ শুরু হওয়ার কথা রয়েছে।</p><p>প্রকল্পটি ইতিমধ্যে চলচ্চিত্রপ্রেমীদের মধ্যে যথেষ্ট আলোড়ন সৃষ্টি করেছে।</p>',
 NULL, 0, 0, 0, 'published', 432, 'New Film Project Set in Old Dhaka | BanglaNews', 'Award-winning director announces a new period drama film set in the historic lanes of Old Dhaka.', 'film, entertainment, old dhaka, director', NOW() - INTERVAL 1 DAY),

(2, 1, 'Global Leaders Convene for Climate Summit Amid Rising Concerns',
 'ক্রমবর্ধমান উদ্বেগের মধ্যে জলবায়ু শীর্ষ সম্মেলনে বিশ্বনেতারা',
 'global-leaders-convene-climate-summit-rising-concerns',
 'World leaders gathered this week to discuss urgent climate action as scientists warn of accelerating change.',
 'বিজ্ঞানীরা ত্বরান্বিত জলবায়ু পরিবর্তনের ব্যাপারে সতর্ক করার মধ্যে বিশ্বনেতারা এই সপ্তাহে জরুরি পদক্ষেপ নিয়ে আলোচনার জন্য মিলিত হয়েছেন।',
 '<p>Representatives from over 100 countries gathered this week for an emergency climate summit, with scientists presenting new data on accelerating sea level rise.</p><p>Bangladesh''s delegation emphasized the disproportionate impact on low-lying delta nations and called for increased climate financing.</p><p>Negotiations are expected to continue through the week with a final communique anticipated on Friday.</p>',
 '<p>১০০টিরও বেশি দেশের প্রতিনিধিরা এই সপ্তাহে একটি জরুরি জলবায়ু শীর্ষ সম্মেলনের জন্য একত্রিত হয়েছেন, যেখানে বিজ্ঞানীরা সমুদ্রপৃষ্ঠের ত্বরান্বিত উচ্চতা বৃদ্ধি সম্পর্কে নতুন তথ্য উপস্থাপন করেছেন।</p><p>বাংলাদেশের প্রতিনিধি দল নিম্নভূমি বদ্বীপ দেশগুলোর উপর অসামঞ্জস্যপূর্ণ প্রভাবের উপর জোর দিয়েছে এবং জলবায়ু অর্থায়ন বৃদ্ধির আহ্বান জানিয়েছে।</p><p>আলোচনা সপ্তাহজুড়ে চলবে বলে আশা করা হচ্ছে এবং শুক্রবার একটি চূড়ান্ত ইশতেহার প্রত্যাশিত।</p>',
 NULL, 0, 1, 0, 'published', 1120, 'Global Climate Summit 2026 | BanglaNews', 'World leaders gather for urgent climate summit as Bangladesh calls for increased climate financing.', 'climate, summit, international, environment', NOW() - INTERVAL 3 DAY);

INSERT INTO news_tags (news_id, tag_id) VALUES
(1, 6), (2, 2), (3, 5), (3, 6), (4, 3), (5, 6), (6, 4);

INSERT INTO comments (news_id, name, email, comment, status, ip_address) VALUES
(2, 'Rahim Ahmed', 'rahim@example.com', 'What an incredible match! Proud of our boys in green.', 'approved', '103.45.22.10'),
(2, 'Fatima Khan', 'fatima@example.com', 'I was at the stadium, the atmosphere was electric!', 'approved', '103.45.22.11'),
(1, 'Karim Hossain', 'karim@example.com', 'Hope this plan actually gets implemented this time.', 'pending', '103.45.22.12'),
(3, 'Nusrat Jahan', 'nusrat@example.com', 'This is exactly the kind of innovation our farmers need.', 'approved', '103.45.22.13');

INSERT INTO site_settings (setting_key, setting_value) VALUES
('site_name_en', 'BanglaNews'),
('site_name_bn', 'বাংলা নিউজ'),
('site_tagline_en', 'Trusted News, Every Moment'),
('site_tagline_bn', 'নির্ভরযোগ্য সংবাদ, প্রতি মুহূর্তে'),
('site_email', 'contact@banglanews.com'),
('site_phone', '+880 1234-567890'),
('site_address_en', 'Dhaka, Bangladesh'),
('site_address_bn', 'ঢাকা, বাংলাদেশ'),
('facebook_url', 'https://facebook.com/banglanews'),
('twitter_url', 'https://twitter.com/banglanews'),
('youtube_url', 'https://youtube.com/banglanews'),
('default_language', 'bn'),
('articles_per_page', '12'),
('footer_text_en', 'All rights reserved.'),
('footer_text_bn', 'সর্বস্বত্ব সংরক্ষিত।');
