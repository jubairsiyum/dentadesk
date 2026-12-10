# DentaDesk

**DentaDesk** is a dental clinic management system built with Laravel. It combines a public clinic website with a secure admin panel for running day-to-day practice operations — from appointments and patient records to treatments, prescriptions, and billing.

## Features

### Public website
- Clinic home page with services and doctor profiles
- Online appointment request form
- Service catalogue with detail pages
- Contact page and contact information
- Responsive, Tailwind-based design

### Admin panel
- Dashboard with clinic overview
- Doctor, service, and patient management
- Appointment scheduling and status updates
- Treatment records and clinical notes
- Prescriptions with printable PDF-ready layout
- Invoices, itemised billing, payment recording, and printing
- Interactive dental (tooth) chart per patient
- Contact messages and clinic contact settings

## Tech stack

- PHP 8.3+ / Laravel 13
- Blade templates, Tailwind CSS, Alpine.js
- Vite
- SQLite by default (MySQL/PostgreSQL supported)

## Getting started

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
composer run dev
```

The seeded admin account is:

- **Email:** `admin@dentadesk.com`
- **Password:** `password`

> Change the seeded credentials before deploying to production.

## Testing

```bash
composer test
```
