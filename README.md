# Invisiline Invisible Grills & Safety Nets — Standalone SEO-Optimized PHP Website

## Overview
A fast, standalone PHP 8+ multi-page business website for **Invisiline Invisible Grills & Safety Nets** (`https://www.invisiline.in` | `+91 83747 18353` | `enquiry@invisiline.in` | `invisilinegrills@gmail.com`) covering:
- **8 Core Services + Dedicated AC & Duct Solution:** Safety Nets, Pigeon Nets, Invisible Grills, Cloth Hangers, Sports Nets, Bird Nets, Bird Spikes, Shade Nets, plus `/services/ac-duct-protection`.
- **3 Engagement Models:** Material Supply Only, Installation Only, and Complete Material + Installation.
- **Pan-India Coverage (16 Regional & City SEO Pages + 52 Bengaluru Localities):** Bengaluru (Yeshwanthpur office + 52 locality zones), Hyderabad, Chennai, Pune, Mumbai, Kerala, Visakhapatnam, Vijayawada, Guntur, Tirupati, Nellore, Delhi NCR, Ahmedabad, Kolkata, Coimbatore, and All Other Indian Cities (Pan-India).
- **Knowledge Centre (`/blog`):** 22 buying, pricing-factor, maintenance and comparison guides mapped to search intent clusters with `Article` JSON-LD.
- **Technical SEO & Analytics:** Per-page unique `<title>`, `<meta name="description">`, `geo.region`/`geo.placename`, canonical URLs (`https://www.invisiline.in/`), `hreflang="en-in"`, `301` redirect handling, `/sitemap.xml`, `/robots.txt`, Schema.org `@graph` JSON-LD (`Organization`, `HomeAndConstructionBusiness`, `WebSite`, `WebPage`, `BreadcrumbList`, `Service`, `Article`, `ItemList`, `VideoObject`, `FAQPage`), and privacy-safe GA4/GSC hooks.
- **Lead Capture & Instant Quote Estimator:** Interactive area calculator (`sq. ft.`), dynamic sub-service filtering, WhatsApp message builder, optional site photo upload, CSRF + honeypot anti-spam, and persistent JSONL lead storage in `storage/leads/enquiries.jsonl`.

## Local Setup (XAMPP)
1. Place this folder inside `D:\Xampp\htdocs\nivas-enterprises`.
2. Start Apache in XAMPP Control Panel.
3. Open `http://localhost/nivas-enterprises/` in your browser.
4. Or run with PHP's built-in server: `php -S 127.0.0.1:8080 router.php`

## Production Deployment
1. Set `PRODUCTION_URL` in `config/config.php` or Vercel Environment Variables to `'https://www.invisiline.in'` (and configure optional `GA4_MEASUREMENT_ID` / `GSC_SITE_VERIFICATION` env vars).
2. Verify `SITE_PHONE_RAW` (`8374718353`), `SITE_EMAIL` (`enquiry@invisiline.in`), `SITE_EMAIL_SECONDARY` (`invisilinegrills@gmail.com`), and `SITE_OFFICE_FULL` in `config/config.php`.
3. Upload all project files (or push to `main` for container deployment) and verify Google Search Console by submitting `/sitemap.xml`.
