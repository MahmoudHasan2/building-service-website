# Building service website with its own admin dashboard

A German-language website for a construction and facility service company, built without a framework or CMS.

![Home page](docs/home.jpg)

## Features
- PHP 8 and SQLite, no external dependencies
- Admin dashboard: services, pages, gallery, testimonials, inquiries, navigation, SEO and design settings
- Contact form with spam protection and mail delivery (SMTP or `mail()`)
- Security: CSRF tokens, strict Content Security Policy with nonces, login rate limiting, forced password change
- SEO: meta tags, JSON-LD, sitemap
- Responsive layout, self-hosted fonts, automatic WebP image sizes
- Versioned database migrations

## Run locally
    cd public_html
    cp .env.example .env        # set ADMIN_INITIAL_PASSWORD
    php -S localhost:8000 index.php

Requires PHP 8.1+ with pdo_sqlite, mbstring and gd.

Contact details and credentials in this copy are placeholders. Brand name and logo belong to their owner; shown as a portfolio sample.
