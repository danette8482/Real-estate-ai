# EstateVault — Real Estate Listing Website with AI Integration

A premium real-estate listing platform built with **PHP**, **MySQL**, **Bootstrap 5**, and **Google Gemini AI** for automatic property description generation.

## Features

### Public Website
- Responsive property listing grid (Bootstrap cards)
- Search by city and filter by property type
- Property detail page with full description
- AJAX enquiry form (Bootstrap modal, no page reload)
- Mobile-friendly UI

### Admin Panel
- Secure login with `password_hash()` and sessions
- Full property CRUD (add, edit, delete, list)
- Image upload with validation and preview
- AI-powered description generator (Gemini API)
- Enquiry management table

### Security
- Environment variables via `.env` (API keys never in source code)
- PDO prepared statements
- Session-based admin authentication
- Input validation on all forms
- Image MIME type and size validation

---

## Requirements

- PHP 8.0+ (with `curl`, `pdo_mysql`, `fileinfo`)
- MySQL 5.7+ / MariaDB
- Apache (XAMPP recommended)
- Google Gemini API key ([Get one free](https://aistudio.google.com/apikey))

---

## Installation (XAMPP)

### 1. Place project files

Copy the project to:

```
C:\xampp\htdocs\real-estate-ai\
```

### 2. Create database

1. Open **phpMyAdmin**: http://localhost/phpmyadmin
2. Import `database.sql` OR run the SQL manually
3. Database name: `real_estate_ai`

### 3. Configure environment

```bash
# Copy example and edit
copy .env.example .env
```

Edit `.env`:

```env
DB_HOST=localhost
DB_NAME=real_estate_ai
DB_USER=root
DB_PASS=

GEMINI_API_KEY=your_actual_gemini_api_key
```

### 4. Admin password (if login fails)

Visit once in browser:

```
http://localhost/real-estate-ai/setup-admin.php
```

Then **delete** `setup-admin.php` for security.

### 5. Uploads folder permissions

Ensure `assets/uploads/` is writable by Apache.

### 6. Access the site

| Page | URL |
|------|-----|
| Home | http://localhost/real-estate-ai/ |
| Admin Login | http://localhost/real-estate-ai/admin/login.php |

---

## Default Admin Credentials

| Field | Value |
|-------|-------|
| Username | `admin` |
| Password | `admin@123` |

> Change the password after first login in production.

---

## AI API Setup (Gemini)

1. Go to [Google AI Studio](https://aistudio.google.com/apikey)
2. Create an API key
3. Add to `.env`:

```env
GEMINI_API_KEY=AIzaSy...
```

4. In admin panel → **Add Property** or **Edit Property**
5. Fill **Title**, **City**, and **Property Type**
6. Click **Generate AI Description**
7. Description auto-fills in the textarea

The endpoint used: `gemini-2.0-flash` via REST API in `ajax/ai-generate.php`.

---

## Project Structure

```
real-estate-ai/
├── admin/           # Admin panel (login, CRUD, enquiries)
├── ajax/            # AJAX endpoints (enquiry, AI)
├── assets/
│   ├── css/         # Custom styles
│   ├── js/          # Enquiry AJAX, AI, image preview
│   └── uploads/     # Property images
├── config/
│   ├── db.php       # PDO database connection
│   └── env.php      # .env loader
├── includes/        # Header, footer, auth, upload helper
├── index.php        # Property listing
├── property.php     # Property details + enquiry modal
├── database.sql     # Schema + seed data
├── .env             # Secrets (not in git)
└── README.md
```

---

## Database Tables

| Table | Purpose |
|-------|---------|
| `admin_users` | Admin authentication |
| `properties` | Property listings |
| `enquiries` | Customer enquiries |
| `property_types` | Apartment, Villa, House, Land |

---

## Evaluation Checklist

| Feature | Status |
|---------|--------|
| Responsive listing page | ✅ |
| Property detail page | ✅ |
| Bootstrap enquiry modal | ✅ |
| AJAX enquiry submission | ✅ |
| Admin login / logout | ✅ |
| Property CRUD | ✅ |
| Image upload + validation | ✅ |
| Enquiry management | ✅ |
| Gemini AI description | ✅ |
| Search by city | ✅ |
| Property type filter | ✅ |
| Delete confirmation | ✅ |
| Image preview | ✅ |
| password_hash + prepared statements | ✅ |

---

## Troubleshooting

**Database connection failed**  
Check `.env` credentials and that MySQL is running in XAMPP.

**Admin login not working**  
Run `setup-admin.php` once to reset the password hash.

**AI generation fails**  
Verify `GEMINI_API_KEY` in `.env` and that `curl` is enabled in PHP.

**Images not showing**  
Confirm files are in `assets/uploads/` and folder is writable.

---

## License

Educational / assignment project.
