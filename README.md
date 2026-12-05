<p align="center">
    <h1 align="center">🍽️ Food Ordering System</h1>
    <p align="center">
        A web-based food ordering and management system.
    </p>
</p>

<p align="center">
    <img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white" alt="Laravel">
    <img src="https://img.shields.io/badge/PHP-8.4-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP">
    <img src="https://img.shields.io/badge/Livewire-4-FB70A9?style=flat-square&logo=livewire&logoColor=white" alt="Livewire">
    <img src="https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white" alt="Tailwind CSS">
    <img src="https://img.shields.io/badge/PostgreSQL-17-4169E1?style=flat-square&logo=postgresql&logoColor=white" alt="PostgreSQL">
    <img src="https://img.shields.io/badge/Status-In_Development-orange?style=flat-square" alt="Project Status">
</p>

## About Food Ordering System

Food Ordering System is a web-based platform designed for restaurants, food delivery businesses, and takeaway services.

The platform allows customers to browse food menus, add products to their shopping cart, place orders, make manual payments, and track their order status without requiring account registration.

Business owners can manage orders, products, categories, pricing, promotions, payment methods, delivery areas, and website content through a centralized admin panel.

The system operates independently without requiring third-party ordering platforms, payment gateway integration, or commission fees per order.

## Planned Features

### Customer Website

- Responsive website for desktop and mobile devices.
- Food menu and product categories.
- Product details, images, variations, and pricing.
- Promotional banners and special offers.
- Shopping cart and guest checkout.
- Delivery and self-pickup options.
- Automatic delivery fee calculation.
- Manual bank transfer and QR code payments.
- Payment receipt upload.
- Secure order tracking without login.
- Business information and operating hours.

### Admin Panel

- Secure admin authentication.
- Dashboard and sales overview.
- Order management.
- Manual payment verification.
- Order status management.
- Product and category management.
- Product image and price management.
- Product availability and sold-out management.
- Promotion management.
- Delivery area and fee management.
- Payment method configuration.
- Website and business settings.
- Sales reports.

## Customer Order Flow

Browse Menu → Select Products → Shopping Cart → Checkout → Delivery Information → Manual Payment → Upload Payment Receipt → Submit Order → Payment Verification → Order Processing → Order Completion.

Customers are not required to register or log in. Each order is assigned a unique order number and secure tracking token.

## Order Status

- Pending
- Confirmed
- Preparing
- Out for Delivery
- Ready for Pickup
- Completed
- Cancelled

## Payment Status

- Pending Verification
- Paid
- Rejected
- Refunded

Payment status and order status are managed independently.

## Technology Stack

| Technology | Description |
|---|---|
| Laravel 13 | Full-stack application framework |
| PHP 8.4 | Backend programming language |
| Blade | Frontend template engine |
| Livewire 4 | Dynamic frontend components |
| Alpine.js | Client-side interactions |
| Tailwind CSS 4 | User interface styling |
| PostgreSQL 17 | Relational database |
| Vite | Frontend asset management |
| Composer | PHP dependency management |
| Node.js 22 | Frontend development environment |
| Git | Version control |

## System Architecture

The application follows a Laravel Monolithic Architecture, where both the customer website and admin panel are maintained within a single Laravel application.

- **Frontend:** Blade, Livewire, Alpine.js and Tailwind CSS.
- **Backend:** Laravel Controllers, Models, Services and Middleware.
- **Database:** PostgreSQL.
- **Authentication:** Laravel Session Authentication.
- **File Storage:** Laravel Storage.
- **Customer Checkout:** Guest Checkout.

## Local Development Environment

| Software | Version |
|---|---|
| Laragon | 6.0 |
| PHP | 8.4.28 |
| Laravel | 13.45.0 |
| Livewire | 4.4.11 |
| Composer | 2.11.3 |
| Node.js | 22.23.5 |
| NPM | 10.9.9 |
| PostgreSQL | 17.12 |
| Database Management | Beekeeper Studio |
| Code Editor | Visual Studio Code |

## Installation

Clone the repository:

```bash
git clone <repository-url>
cd food_ordering
```

Install dependencies:

```bash
composer install
npm install
```

Configure the environment:

```bash
cp .env.example .env
php artisan key:generate
```

Configure the PostgreSQL database connection in the `.env` file:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=food_ordering
DB_USERNAME=postgres
DB_PASSWORD=
```

Run database migrations:

```bash
php artisan migrate
```

Create the storage symbolic link:

```bash
php artisan storage:link
```

Start the development server:

```bash
php artisan serve
```

Start Vite in a separate terminal:

```bash
npm run dev
```

For Laragon users, the application can also be accessed through the configured local virtual host.

## Production Environment

| Component | Configuration |
|---|---|
| Hosting | Hostinger VPS KVM 2 |
| Operating System | Ubuntu |
| Server Management | aaPanel |
| Web Server | Nginx |
| PHP Runtime | PHP-FPM |
| Database | PostgreSQL |
| DNS Management | Cloudflare |
| SSL Certificate | Let's Encrypt |

## Development Roadmap

- [x] Local development environment setup
- [x] Laravel project initialization
- [x] PostgreSQL database connection
- [x] Livewire installation
- [x] Tailwind CSS and Vite configuration
- [ ] Database design
- [ ] Admin authentication
- [ ] Admin dashboard
- [ ] Category management
- [ ] Product management
- [ ] Promotion management
- [ ] Business settings
- [ ] Delivery settings
- [ ] Payment settings
- [ ] Customer website
- [ ] Shopping cart
- [ ] Guest checkout
- [ ] Order management
- [ ] Order tracking
- [ ] Sales reports
- [ ] Security testing
- [ ] Production deployment

## Project Status

This project is currently under active development.

## License

This application is a private project. Third-party frameworks and dependencies remain subject to their respective licenses.