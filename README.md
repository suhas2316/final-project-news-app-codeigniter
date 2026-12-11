# TECHNEWS — News App (CodeIgniter 4)

A simple, clean news portal web application built using **CodeIgniter 4 (PHP)** and **MySQL**, featuring user authentication, article publishing, keyword search, and category filtering.

---

## Student Details

- **Name:** Suhas S
- **Registration Number:** `24UG00382`
- **University:** Chanakya University
- **Faculty / Submission Email:** `ganesh.vf@chanakyauniversity.edu.in`

---

## Project Overview

**TECHNEWS** is a final project news portal web application built on the MVC architecture of CodeIgniter 4. It provides a clean white news-portal layout with a featured **HEADLINE** section, a **Recommendations** grid, category navigation, search functionality, and user authentication.

### Key Features

- **User Authentication:**
  - Create Account (`/register`) with input validation and `password_hash()` security.
  - Login (`/login`) and Logout (`/logout`) with session management.
- **News & Article Publishing:**
  - View the featured **HEADLINE** and **Recommendations** article cards on `/` and `/news`.
  - Read full articles (`/news/<slug>`).
  - Post new articles (`/news/new`) with title, category, optional image URL, and body content.
  - Edit (`/news/edit/<id>`) and delete (`/news/delete/<id>`) articles when logged in.
- **Search & Category Filtering:**
  - Search articles by title, body, or category using the header search bar (`?q=...`).
  - Filter news by category: `ALL`, `SCI-TECH`, `SCIENCE`, `TECHNOLOGY`, `HEALTH`, and `GADGETS` (`?category=...`).

---

## Tech Stack

- **Backend:** PHP 8.2+, CodeIgniter 4
- **Database:** MySQL (`ci4tutorial`)
- **Frontend:** HTML5, CSS3 (`public/css/style.css`)
- **Server:** PHP built-in dev server (`php spark serve`) or XAMPP Apache

---

## Project Structure

```text
app/
├── Controllers/
│   ├── Home.php          # Landing page controller
│   ├── News.php          # Article listing, search, create, view, edit, delete
│   ├── Login.php         # User login and logout
│   └── Register.php      # User registration
├── Models/
│   ├── NewsModel.php     # News database queries, search, category filter, unique slugs
│   └── UserModel.php     # Users table model
└── Views/
    ├── templates/        # Header (navigation + search) & footer
    ├── news/             # Portal index, article view, post & edit forms
    └── auth/             # Login & Create Account forms
database/
└── setup.sql             # Database schema and sample articles
public/
└── css/style.css         # Minimal white portal stylesheet
```

---

## Setup & Installation

1. **Clone the repository:**
   ```bash
   git clone https://github.com/suhas2316/final-project-news-app-codeigniter.git
   cd final-project-news-app-codeigniter
   ```

2. **Install dependencies (if `vendor/` is not present):**
   ```bash
   composer install
   ```

3. **Set up the MySQL database:**
   - Start MySQL (e.g., via XAMPP Control Panel).
   - Import `database/setup.sql` into phpMyAdmin or MySQL CLI to create the `ci4tutorial` database, `users` and `news` tables, and the three sample articles.

4. **Configure environment (`.env`):**
   - Copy `env` to `.env` and configure your database settings:
     ```ini
     CI_ENVIRONMENT = development
     database.default.hostname = localhost
     database.default.database = ci4tutorial
     database.default.username = root
     database.default.password =
     database.default.DBDriver = MySQLi
     database.default.port = 3306
     ```

5. **Run the application:**
   ```bash
   php spark serve
   ```
   Open `http://localhost:8080/` in your browser.
