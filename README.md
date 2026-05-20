# Event Booking System (EBS)

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Tailwind](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![Vercel](https://img.shields.io/badge/Vercel-000000?style=for-the-badge&logo=vercel&logoColor=white)

A modern, responsive, and robust Event Booking System built with Laravel. Manage events, book tickets, handle payments, and track attendance seamlessly.

### 🚀 Live Demo
**👉 [View Live Project on Vercel](https://event-booking-system-ebs225-jp43m77ax.vercel.app)**

## Features
- **User Authentication:** Secure login and registration.
- **Event Discovery:** Browse, search, and filter upcoming events.
- **Ticket Booking:** Dynamic ticket selection with real-time pricing and availability tracking.
- **Admin Dashboard:** Manage events, capacity, pricing, and view all bookings.
- **Serverless Ready:** Fully configured for deployment on Vercel with automated SQLite `/tmp` workarounds.

## Installation (Local)

1. Clone the repository:
```bash
git clone https://github.com/MohammedRiyaz225/EVENT-BOOKING-SYSTEM-EBS-.git
```

2. Install dependencies:
```bash
composer install
npm install
```

3. Setup environment and database:
```bash
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
```

4. Run the development server:
```bash
php artisan serve
npm run dev
```

## Deployment (Vercel)

This project is pre-configured for Vercel deployment. Click the button below to deploy your own instance instantly!

[![Deploy with Vercel](https://vercel.com/button)](https://vercel.com/new/clone?repository-url=https%3A%2F%2Fgithub.com%2FMohammedRiyaz225%2FEVENT-BOOKING-SYSTEM-EBS-)
