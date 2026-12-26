# VisionCraft Eyewear — Laravel + Neon PostgreSQL

A 10-page eyeglasses e-commerce website scaffold built with **Laravel 11 (PHP)**, **Blade + Tailwind CSS + Alpine.js**, and **Neon Serverless PostgreSQL**.

## 10 Pages Included
1. **Home** (`/`)
2. **Products & Category Types** (`/products`)
3. **Product Detail** (`/products/{slug}`)
4. **Shopping Cart** (`/cart`)
5. **Checkout** (`/checkout`)
6. **About Us** (`/about`)
7. **Contact Us** (`/contact`)
8. **Eye Exam & Styling Consultation** (`/eye-exam`)
9. **My Account / Orders / Prescriptions** (`/account`, `/account/orders`, `/account/prescriptions`)
10. **FAQ, Care & Sizing Guide** (`/faq`)

Supporting auth pages: `/login`, `/register`.

## Setup Instructions

### Prerequisites
- PHP **8.2+** with `pdo_pgsql`, `pgsql`, `openssl`, `mbstring`, `fileinfo` enabled
- [Composer](https://getcomposer.org/)
- Node.js **18+** & npm (already installed on this machine)
- A [Neon PostgreSQL](https://neon.tech/) project

### Steps
```bash
# 1. Install PHP & JS dependencies
composer install
npm install

# 2. Configure environment
cp .env.example .env
php artisan key:generate
```

Edit `.env` with your **Neon PostgreSQL** URLs:
- `DB_URL` → Neon **pooled** connection string (`-pooler` hostname, `?sslmode=require`)
- `DB_DIRECT_URL` → Neon **direct** connection string (`?sslmode=require`)

```bash
# 3. Run migrations on the direct Neon connection & seed sample catalog
php artisan migrate --database=pgsql_direct
php artisan db:seed

# 4. Build assets & start servers
npm run dev
php artisan serve
```

Visit `http://127.0.0.1:8000`.

## Seeded Defaults
- **Admin account:** `admin@visioncraft.example` / `password123`
- **Coupon code:** `FIRST15` (15% off orders over `$50`)
- **Categories:** Eyeglasses, Sunglasses, Blue-Light Glasses, Computer Glasses, Reading Glasses, Kids Eyewear
- **Lens packages:** Frame Only, Single Vision, Blue-Light Shield, Progressive Lenses
