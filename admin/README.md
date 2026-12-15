# Shri Kamachi Catering & Call Taxi — Admin Panel

Professional, responsive PHP + MySQL admin panel with a premium **White + Teal** design.

```
admin/
├── index.php            Login (glassmorphism, remember me, forgot password)
├── dashboard.php        Stat cards, charts, latest bookings
├── reports.php          Analytics / monthly breakdown / exports
├── profile.php          Admin profile
├── settings.php         Profile, password & company details
├── logout.php
├── database.sql         Schema + demo data (import first)
├── bookings/
│   ├── index.php        List / search / filter / pagination / export
│   ├── view.php         Full details (+ modal view)
│   ├── edit.php         Update booking
│   └── delete.php       Delete (with confirmation)
├── includes/            db.php, auth.php, header, sidebar, navbar, footer
├── css/  js/            Styles & scripts
└── assets/              logo, images, icons
```

---

## 1. Requirements

- PHP **5.5+** (5.6 recommended), works on PHP 7.x and 8.x
- MySQL **5.5+** / MariaDB 10.1+
- Apache / Nginx / XAMPP / WAMP / Laragon / cPanel shared hosting

## 2. Install

1. Copy the whole `admin/` folder into your web root
   (e.g. `htdocs/shri-meenachi/admin/` or `public_html/admin/`).
 2. **Database (already have one, e.g. `shrikamachi_db`):**
    - Import `admin/admin_setup.sql` **into your existing database** in
      phpMyAdmin. It only:
      - adds the columns the login/profile needs to your existing `admins`
        table (`name`, `email`, `phone`, `photo`, `remember_token`),
      - creates the `settings` table (company / bank / UPI details),
      - creates the default `admin` login,
      - and **never touches your existing `bookings` table or its data**.
    - The panel already matches your live `bookings` table columns:
      `id, name, phone, email, service (Taxi/Catering), bank_name, bank_account,
      bank_ifsc, bank_upi, event_date, guests, pickup_location, drop_location,
      message, status (Pending/Confirmed/Completed/Cancelled), created_at`.
    - **Fresh install instead?** Import `admin/database.sql` (creates the full
      `shri_kamachi_admin` database with demo data).
3. Check the DB credentials in `admin/includes/db.php`
   (already set to `shrikamachi_db` / `shrikamachi_user`).
4. Visit `http://your-domain/admin/`.

### Default login

| Field    | Value     |
|----------|-----------|
| Username | `admin`   |
| Password | `admin123`|

> **Security note:** the seeded password is upgraded to a bcrypt hash
> automatically on your first successful login. Change it afterwards
> from **Settings → Password**.

## 3. Features

- Secure PHP sessions; every page redirects to login when not authenticated
- CSRF-protected forms + AJAX delete
- Login: show/hide password, remember me (30-day token), forgot-password modal
- Collapsible sidebar (persisted), mobile off-canvas drawer
- Top navbar: live clock/date, search, notifications (pending count), profile menu
- Dashboard: 6 stat cards, monthly Chart.js chart, service-wise doughnut,
  status breakdown, latest bookings table
- Bookings: search (name/phone/email/id), service + status filters,
  "Today" quick filter, pagination (10/page), chips
- Actions: View (modal + page), Edit, Delete (SweetAlert2 confirm), Print
- Exports: **Excel (.xls)** and **PDF** (print-ready report page) honour the
  current search/filter
- Reports: trends, service share, monthly breakdown table, exports
- Settings: profile + photo upload, password change with strength meter,
  company/bank/UPI details with live preview

## 4. Bookmarks & status values

- `service`: `Taxi`, `Catering`
- `status`: `Pending`, `Confirmed`, `Completed`, `Cancelled`

## 5. Customisation

- Theme colour: edit `--teal` in `admin/css/style.css`
- Company name/phones/address/bank details: **Settings → Company Details**
  (stored in the `settings` table, reused across the panel)
- Sidebar links, branding text: `admin/includes/sidebar.php`
- Logo: replace `admin/assets/logo.png`

## 6. Folder usage tips

- Everything user-driven uses **PDO prepared statements**.
- Session `admin_id` is stored on login; `includes/auth.php` guards all pages.
- Export files are generated server-side from the current filters — no extra
  PHP libraries required.
