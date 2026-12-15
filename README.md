# E-Commerce Site

A full e-commerce storefront and admin dashboard built with Laravel, Blade and MySQL, with Stripe checkout and a dark-mode UI.

**Live demo:** https://ecommerce-site.kesug.com
![Store homepage](photo_2026-12-15_11-41-31.jpg)

![Product grid](photo_2026-12-15_11-46-07.jpg)

![Products in dark mode](photo_2026-12-15_11-50-12.jpg)
## Features

**Storefront**
- Product listing with search, categories and product detail pages
- Shopping cart: add, update quantity, remove, clear
- Checkout with Stripe payment, success and cancel pages
- Order confirmation email to the customer
- User registration and login
- Dark mode toggle and responsive layout

**Admin dashboard**
- Protected admin area (role-based middleware)
- Product management: create, edit, delete and toggle visibility
- Order management: list orders and update their status

## Tech stack

- PHP 8.3 / Laravel 13
- MySQL
- Blade templates, Bootstrap, Vite
- Stripe PHP SDK (checkout + webhook)
- Pest for tests

## Getting started

```bash
git clone https://github.com/FilopaterRaafat/ecommerce-site.git
cd ecommerce-site

composer install
cp .env.example .env
php artisan key:generate

# set your database credentials in .env, then:
php artisan migrate --seed

npm install
npm run build

php artisan serve
```

Add your Stripe keys to `.env`:

```
STRIPE_KEY=
STRIPE_SECRET=
```

The site runs at `http://127.0.0.1:8000` and the admin dashboard at `/admin`.

## Project structure

```
app/Http/Controllers/Site   storefront controllers (home, products, cart, checkout, auth)
app/Http/Controllers/Admin  dashboard controllers (products, orders)
app/Models                  Product, Category, CartItem, Order, OrderItem, User
resources/views/site        storefront Blade views
resources/views/admin       dashboard Blade views
routes/web.php              all web routes
```

## Author

Filopater Raafat
- GitHub: https://github.com/FilopaterRaafat
