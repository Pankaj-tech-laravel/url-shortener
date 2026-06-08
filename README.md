<<<<<<< HEAD
<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
=======
# URL Shortener Service

A multi-tenant URL Shortener application built with Laravel 12.

## Features

### Authentication & Authorization

- Login / Logout
- Role Based Access Control
- Roles:
  - SuperAdmin
  - Admin
  - Member

### Company Management

- Multiple Companies
- Multiple Users per Company
- SuperAdmin can create new companies by inviting an Admin
- Admin can invite Admins and Members within their company

### URL Shortener

- Admin and Member can create short URLs
- SuperAdmin cannot create short URLs
- Public short URL redirection
- Visit tracking

### Dashboard Access

#### SuperAdmin

- View all companies
- View all users
- View all short URLs
- Invite Admins

#### Admin

- View company URLs
- View company team members
- Invite Admins and Members
- Create short URLs

#### Member

- View own URLs
- Create short URLs

---

## Tech Stack

- PHP 8.2+
- Laravel 12
- MySQL
- Bootstrap 5
- Blade Templates
- Laravel Breeze Authentication

---

## Installation

### Clone Repository

bash
git clone <repository-url>
cd url-shortener


### Install PHP Dependencies

bash
composer install


### Install Node Dependencies

bash
npm install


### Environment Setup

bash
cp .env.example .env


Update database credentials inside .env

Example:

env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=url_shortener
DB_USERNAME=root
DB_PASSWORD=


### Generate Application Key

bash
php artisan key:generate


### Run Migrations & Seeders

bash
php artisan migrate --seed


### Build Frontend Assets

bash
npm run build


For development:

bash
npm run dev


### Start Application

bash
php artisan serve


Application URL:


http://127.0.0.1:8000


---

## Mail Configuration (Mailpit)

Install and run Mailpit.

Update .env

env
MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="noreply@example.com"
MAIL_FROM_NAME="${APP_NAME}"


Start Mailpit:

bash
mailpit


Mailpit UI:


http://127.0.0.1:8025


---

## Default SuperAdmin Account

Created using Seeder.

Email:

text
superadmin@gmail.com

Password:

text
12345678


> Update these credentials if modified in the seeder.

---

## Public URL Redirection

Generated short URLs are publicly accessible.

Example:

text
http://127.0.0.1:8000/s/abc123


The application:

- Finds the short code
- Increments visit count
- Redirects to the original URL

---

## Running Tests

bash
php artisan test


---

## Project Structure

### Controllers

- DashboardController
- ShortUrlController
- InvitationController
- RedirectController
- CompanyController
- TeamMemberController
- UrlListingController

### Models

- User
- Company
- Invitation
- ShortUrl

---

## AI Usage Disclosure

The following AI tools were used during development:

### ChatGPT

Used for:

- Laravel architecture guidance
- Eloquent relationship discussions
- RBAC implementation guidance
- Feature testing examples
- Debugging assistance

All business logic, implementation decisions, testing, and integration were reviewed and implemented manually.

---

## Author

Pankaj Kumar Singh
>>>>>>> 295979fd68768b7e2327839d5f0dcb80de418cd6
