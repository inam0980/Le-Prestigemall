# 📊 Le Prestige Mall - Database Changes Required

## Summary
Based on your project files and the recent features we added (store gallery, event modals, etc.), here's exactly what needs to be done in MySQL.

---

## ✅ Required Database Tables

### 1. **stores** Table
```sql
CREATE TABLE IF NOT EXISTS stores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    category VARCHAR(100),
    floor VARCHAR(50),
    phone VARCHAR(50),
    website VARCHAR(255),
    image VARCHAR(255),
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```
**Purpose**: Main stores directory
**Used By**: stores.php, store_detail.php, admin/stores.php

---

### 2. **store_media** Table (🆕 NEW for Gallery)
```sql
CREATE TABLE IF NOT EXISTS store_media (
    id INT AUTO_INCREMENT PRIMARY KEY,
    store_id INT NOT NULL,
    media_type ENUM('image','video') DEFAULT 'image',
    media_path VARCHAR(255) NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (store_id) REFERENCES stores(id) ON DELETE CASCADE
);
```
**Purpose**: Store gallery images and videos
**Used By**: admin/stores.php (upload), store_detail.php (display)
**Note**: This is what we just added!

---

### 3. **events** Table
```sql
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    event_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    location VARCHAR(255),
    category ENUM('sale','promotion','entertainment','seasonal','special','workshop') DEFAULT 'promotion',
    status ENUM('upcoming','ongoing','completed','cancelled') DEFAULT 'upcoming',
    max_participants INT DEFAULT NULL,
    registration_required BOOLEAN DEFAULT FALSE,
    image_url VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```
**Purpose**: Mall events and activities
**Used By**: events.php, admin/events.php

---

### 4. **offers** Table
```sql
CREATE TABLE IF NOT EXISTS offers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    discount_percentage INT,
    valid_from DATE,
    valid_until DATE,
    store_name VARCHAR(255),
    image_url VARCHAR(500),
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```
**Purpose**: Discounts and special offers
**Used By**: offers.php, admin/offers.php

---

### 5. **categories** Table
```sql
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE,
    description TEXT,
    icon VARCHAR(100),
    store_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```
**Purpose**: Store categories (Fashion, Electronics, etc.)
**Used By**: admin/categories.php, index.php

---

### 6. **gallery** Table
```sql
CREATE TABLE IF NOT EXISTS gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    image_path VARCHAR(255) NOT NULL,
    category VARCHAR(100),
    sort_order INT DEFAULT 0,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```
**Purpose**: Mall gallery and promotional images
**Used By**: gallery.php

---

### 7. **admin_users** Table
```sql
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE,
    full_name VARCHAR(100),
    role ENUM('super_admin','admin','moderator') DEFAULT 'admin',
    status ENUM('active','inactive') DEFAULT 'active',
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```
**Purpose**: Admin user management
**Used By**: admin/login.php, admin/admin_management.php

---

### 8. **admin_messages** Table
```sql
CREATE TABLE IF NOT EXISTS admin_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```
**Purpose**: Contact form messages
**Used By**: contact.php, admin/messages.php

---

## 🔧 Implementation Steps

### Option 1: Auto-Create (Easy) ✅
1. Visit: http://localhost/newleprestige/setup_database.php
2. Click "Create Missing Tables" button
3. All tables created automatically!

### Option 2: Manual SQL (Advanced)
1. Open phpMyAdmin
2. Select database: `leprestige_mall`
3. Run each CREATE TABLE statement above
4. Verify all tables are created

### Option 3: Import SQL File
1. Download the database.sql file from your project
2. In phpMyAdmin, go to Import
3. Select database.sql file
4. Click Import

---

## 📋 Verification Checklist

After creating tables, verify:
- [ ] `stores` table exists
- [ ] `store_media` table exists (NEW!)
- [ ] `events` table exists
- [ ] `offers` table exists
- [ ] `categories` table exists
- [ ] `gallery` table exists
- [ ] `admin_users` table exists
- [ ] `admin_messages` table exists

---

## 🆕 What's New (Recently Added)

These features require the tables mentioned above:

1. **Store Gallery System** (store_media table)
   - Upload multiple images per store
   - Admin: admin/stores.php
   - View: store_detail.php

2. **Event Modal Popups** (events table)
   - Click event buttons to see details in modal
   - Admin: admin/events.php
   - View: events.php

3. **Store Modal Popups** (stores table)
   - Click "Store Details" button on stores.php
   - Shows store info in modal popup
   - No page reload!

---

## ⚠️ Important Notes

1. **Database Name**: `leprestige_mall` (as per config.php)
2. **Charset**: UTF8MB4 (recommended for international characters)
3. **Foreign Keys**: Some tables reference others (use InnoDB)
4. **Auto-increment**: All IDs are auto-incremented

---

## 📞 Troubleshooting

**Q: I see "Database connection error" on homepage?**
A: MySQL service is not running. Start it from XAMPP Control Panel.

**Q: Tables exist but data not showing?**
A: Check if sample data was inserted. Visit admin pages to add data.

**Q: "Table already exists" error when importing?**
A: The table creation script is safe and won't cause errors on re-run.

---

## ✅ Current Status

**Database Tables**: Need to be created
**Project Files**: All updated and ready ✅
**Admin Panel**: Ready to add content ✅
**Features**: All working once DB is set up ✅

---

**Next Step**: Run the setup script or create tables manually using the SQL above!
