# BanglaNews — Full PHP/MySQL Newspaper Website

A professional, fully-functional bilingual (English/Bengali) newspaper website with a complete admin dashboard.

---

## Features

### Public Site
- 🗞️ Broadsheet-style professional design (red masthead, newsprint palette)
- 🔴 Breaking news ticker (auto-scrolling, pausable)
- 🌐 Bilingual toggle — English / Bengali (বাংলা)
- 📱 Fully responsive (mobile, tablet, desktop)
- 🏠 Homepage with featured hero, latest news grid, trending sidebar
- 📰 Category pages with pagination
- 📄 Full article pages with image, tags, related articles
- 💬 Comments section (submitted to moderation queue)
- 🔍 Full-text + LIKE search
- 📧 Newsletter subscription form
- About, Contact, Privacy pages

### Admin Dashboard (`/admin`)
- 🔐 Secure login (bcrypt password hashing, CSRF protection)
- 📊 Dashboard with live stats (articles, views, comments, subscribers) + 7-day chart
- 📈 Analytics page with 30-day view trend + top articles + category breakdown
- ✍️ Add / Edit / Delete news with:
  - Bilingual content tabs (EN + BN)
  - Featured image upload
  - Breaking / Featured / Trending toggles
  - Category & tag assignment
  - SEO fields (meta title, description, keywords)
  - Auto slug generation
- 📋 News list with filters (status, category, search) + pagination
- 🗂️ Category management (add, edit, delete with color picker)
- 🏷️ Tag management
- 💬 Comments moderation (Approve / Spam / Trash / Delete)
- 📧 Newsletter subscribers list + CSV export
- 🖼️ Ad banner management (per position: header/sidebar/in-article/footer)
- 👤 Staff user management (Admin / Editor / Author roles)
- ⚙️ Site settings (name, tagline, contact, social, language)
- 🔒 My Profile with password change

---

## Requirements

- PHP 8.0+
- MySQL 5.7+ (or MariaDB 10.3+)
- Apache/Nginx with mod_rewrite enabled
- XAMPP / WAMP / Laragon (for local development)

---

## Installation

### Step 1 — Import the Database
1. Open phpMyAdmin (or MySQL CLI)
2. Create a new database: `banglanews_db`
3. Import `database/banglanews.sql`

### Step 2 — Configure Database Connection
Edit `includes/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'banglanews_db');
define('DB_USER', 'root');      // your MySQL username
define('DB_PASS', '');          // your MySQL password
define('SITE_URL', 'http://localhost/banglanews');
define('ADMIN_URL', SITE_URL . '/admin');
```

### Step 3 — Place Files
Copy the entire `banglanews` folder to your web server root:
- XAMPP: `C:\xampp\htdocs\banglanews\`
- WAMP: `C:\wamp64\www\banglanews\`
- Laragon: `C:\laragon\www\banglanews\`
- Linux: `/var/www/html/banglanews/`

### Step 4 — Set Permissions (Linux only)
```bash
chmod 755 uploads/
chmod 755 uploads/news/
```

### Step 5 — Access the Site
- **Public site:** http://localhost/banglanews
- **Admin panel:** http://localhost/banglanews/admin/login.php
  - Username: `admin`
  - Password: `Admin@123`
  - ⚠️ Change this password immediately after first login!

---

## Directory Structure

```
banglanews/
├── index.php              # Homepage
├── news.php               # Single article
├── category.php           # Category listing
├── search.php             # Search results
├── about.php
├── contact.php
├── privacy.php
├── subscribe.php          # Newsletter handler
├── .htaccess
│
├── includes/
│   ├── config.php         # DB config & constants ← EDIT THIS
│   ├── functions.php      # Shared PHP helpers
│   ├── header.php
│   └── footer.php
│
├── assets/
│   ├── css/style.css      # Public site stylesheet
│   └── js/main.js
│
├── uploads/
│   └── news/              # Article image uploads (writable)
│
├── admin/
│   ├── login.php
│   ├── logout.php
│   ├── index.php          # Dashboard
│   ├── analytics.php
│   ├── news_list.php
│   ├── news_form.php      # Add/Edit article
│   ├── categories.php
│   ├── tags.php
│   ├── comments.php
│   ├── subscribers.php
│   ├── ads.php
│   ├── users.php
│   ├── settings.php
│   ├── profile.php
│   ├── includes/
│   │   ├── auth.php
│   │   ├── admin_header.php
│   │   └── admin_footer.php
│   └── assets/
│       ├── css/admin.css
│       └── js/admin.js
│
└── database/
    └── banglanews.sql     # Full DB schema + demo data
```

---

## Default Login Credentials

| Field    | Value       |
|----------|-------------|
| Username | admin       |
| Password | Admin@123   |
| Role     | Admin       |

**Change the password immediately after first login via Admin → My Profile.**

---

## Demo Data Included

The SQL includes:
- 10 categories (National, International, Politics, Sports, Entertainment, Business, Technology, Opinion, Lifestyle, Education)
- 6 sample news articles (bilingual EN + BN)
- 4 sample comments
- 8 tags
- All site settings pre-configured

---

## Tech Stack

| Layer       | Technology                      |
|-------------|---------------------------------|
| Backend     | PHP 8.0+ (PDO, bcrypt)          |
| Database    | MySQL 8 / MariaDB               |
| Frontend    | HTML5, CSS3, Vanilla JS         |
| Fonts       | Google Fonts (Playfair Display, Tiro Bangla, Inter) |
| Icons       | Unicode / SVG                   |
| Charts      | Custom Canvas (no dependencies) |

---

Built for AR Tech Solution · BanglaNews v1.0
