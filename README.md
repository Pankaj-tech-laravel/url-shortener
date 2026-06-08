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
