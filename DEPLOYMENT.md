# 🚀 Le Prestige Mall - Deployment Guide

## Pre-Deployment Checklist

### ✅ **Domain & Hosting**
- [ ] Register domain name (e.g., leprestigemall.com)
- [ ] Choose hosting provider (recommended: Hostinger, SiteGround, or AWS)
- [ ] Get SSL certificate (Let's Encrypt or paid)
- [ ] Set up email hosting (Gmail, Outlook, or custom)

### ✅ **Server Requirements**
- [ ] PHP 8.0+ with PDO MySQL extension
- [ ] MySQL 5.7+ or MariaDB 10.0+
- [ ] Apache/Nginx web server
- [ ] FTP/SFTP access
- [ ] SSH access (optional but recommended)

### ✅ **Database Setup**
- [ ] Create MySQL database on hosting server
- [ ] Create database user with proper permissions
- [ ] Import `leprestige_clean.sql` to set up tables
- [ ] Update `config.php` with production database credentials

### ✅ **File Upload & Configuration**
- [ ] Upload all project files to web root
- [ ] Set proper file permissions (755 for directories, 644 for files)
- [ ] Configure email settings in contact form
- [ ] Update SITE_URL and other constants in config.php

## Deployment Steps

### 1. **Prepare Production Config**
```bash
# Copy production config template
cp config.production.php config.php
# Edit config.php with your production settings
```

### 2. **Database Migration**
```sql
-- Run in phpMyAdmin or MySQL client
SOURCE leprestige_clean.sql;
```

### 3. **File Permissions**
```bash
# Set proper permissions
chmod 755 /path/to/your/website
chmod 644 /path/to/your/website/*.php
chmod 755 /path/to/your/website/uploads/
chmod 755 /path/to/your/website/image/
```

### 4. **Email Configuration**
- Set up SMTP credentials in contact.php
- Test contact form functionality
- Configure domain email forwarding

## Security Checklist

### ✅ **Before Going Live**
- [ ] Remove all debug/test files
- [ ] Update database credentials (no root user)
- [ ] Enable HTTPS (SSL certificate)
- [ ] Set up proper error logging
- [ ] Configure backup system
- [ ] Set up monitoring/alerts
- [ ] Test all forms and functionality
- [ ] Check mobile responsiveness
- [ ] Verify email sending works

## Recommended Hosting Options

### 🏆 **Best for Beginners: Hostinger**
- Shared hosting with cPanel
- PHP/MySQL included
- Free SSL certificate
- 24/7 support
- ~$3-8/month

### 🏆 **Best for Performance: SiteGround**
- Managed WordPress/PHP hosting
- SSD storage, CDN included
- Excellent support
- ~$6-15/month

### 🏆 **Best for Scalability: DigitalOcean**
- VPS/cloud hosting
- Full server control
- Pay-as-you-go pricing
- ~$6-50/month

## Post-Deployment Tasks

1. **Set up backups** (daily database + files)
2. **Configure monitoring** (uptime, performance)
3. **Set up analytics** (Google Analytics)
4. **SEO optimization** (meta tags, sitemap)
5. **Performance optimization** (caching, CDN)

## Troubleshooting

### Common Issues:
- **500 Internal Server Error**: Check file permissions, PHP version
- **Database Connection Failed**: Verify credentials in config.php
- **Emails Not Sending**: Check SMTP settings, firewall
- **Images Not Loading**: Check file paths, permissions

### Debug Mode:
Temporarily enable debugging in config.php:
```php
define('DEBUG_MODE', true);
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

## Support

Need help with deployment? Check:
- Hosting provider documentation
- PHP/MySQL error logs
- Browser developer tools
- Contact form functionality

---
**Ready to deploy?** Your Le Prestige Mall website is production-ready! 🎉