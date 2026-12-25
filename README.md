# Hearth & Whisk — Admin-Controlled Magazine, Recipe & Blog App

A full-stack, SEO-friendly, 100% admin-controlled magazine, recipe, and blog web application built with **Laravel 12**, **Inertia.js**, **Vue 3** (`<script setup>`), **Tailwind CSS**, and **TipTap**.

## Features

- **Public Magazine Layout**:
  - White header with dynamic site title/logo & tagline (`site_settings`).
  - Full-width primary-colored horizontal navbar loaded from `menu_items` (supports Home, Categories, Static Pages, Custom URLs, and mobile menu).
  - Warm cream/beige background with a responsive **3-column grid** of rounded white article cards (`rounded-xl`), featured image, title, excerpt, and pill-shaped **READ MORE** button.
  - Article detail page (`/article/{slug}`) with category badge, published date, formatted HTML content, related articles, and dynamic `<title>`, meta description, and Open Graph tags.
  - Dynamic static pages (`/{slug}`) including a working **Contact Us** form saved to `contact_messages`.
  - Optional Ad Slots (`header_banner`, `left_sidebar`, `right_sidebar`, `in_article`, `bottom_sticky`) controlled from Admin.
  - Dynamic `/sitemap.xml` generated from published articles, active categories, and active pages.

- **Full Admin Panel (`/admin`)**:
  - Dashboard overview with quick stats & recent activity.
  - Site Settings Manager (branding, logo, theme colors, footer copyright, social links, SEO defaults, head/body scripts).
  - Navbar / Menu Builder with up/down reordering, link types, visibility & new-tab toggles.
  - Articles Manager with TipTap rich text editor, featured image upload, draft/published status, featured toggle, and per-article SEO meta tags.
  - Categories & Static Pages CRUD managers.
  - Ad Slots Manager with individual enable/disable switches.
  - Contact Messages Inbox with read/unread toggle and modal viewer.

## Setup Instructions

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

## Default Admin Credentials

- **URL:** `/login` (redirects to `/admin`)
- **Email:** `admin@example.com`
- **Password:** `password`
