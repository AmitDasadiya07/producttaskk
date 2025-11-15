# Laravel Product & Category API

Simple **Laravel API** for Product & Category management with authentication, validation, and optional image upload.

---

## Setup

1. Clone repo & install dependencies:

```bash
git clone <repo-url>
cd laravel-api-demo
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan storage:link
php artisan serve
