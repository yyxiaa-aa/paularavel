# PaulaLaravel

A web application built with the Laravel PHP framework as a coursework project for the Bachelor of Science in Computer Science program at the Polytechnic University of the Philippines (PUP) – College of Computer and Information Sciences.

---

## Overview

PaulaLaravel is a demonstration web application that showcases core full-stack web development concepts using the Laravel framework. The application features a posts management system with full CRUD functionality, relational database design, and a custom-styled user interface using a pink, fuchsia, and violet color theme.

---

## Features

- **Posts Management** – Create, read, update, and delete (CRUD) posts through a clean and intuitive interface
- **Relational Database** – Structured database with table relationships managed via Laravel Eloquent ORM and migrations
- **Custom UI Design** – Styled with a cohesive pink/fuchsia/violet theme using CSS and Blade templating
- **MVC Architecture** – Follows Laravel's Model-View-Controller pattern for organized and maintainable code
- **Routing & Controllers** – RESTful routing with dedicated controllers for each resource

---

## Tech Stack

| Layer | Technology |
|---|---|
| Backend Framework | Laravel (PHP) |
| Frontend | Blade Templates, CSS |
| Database | MySQL |
| ORM | Eloquent |
| Package Manager | Composer |

---

## Project Structure

```
paularavel/
├── app/
│   ├── Http/Controllers/     # Application controllers
│   └── Models/               # Eloquent models
├── database/
│   └── migrations/           # Database schema definitions
├── resources/
│   └── views/                # Blade template files
├── routes/
│   └── web.php               # Application routes
└── public/                   # Publicly accessible assets
```

---

## Setup Instructions

### Prerequisites

- PHP >= 8.1
- Composer
- MySQL
- Node.js & NPM (for asset compilation)

### Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/yourusername/paularavel.git
   cd paularavel
   ```

2. Install PHP dependencies:
   ```bash
   composer install
   ```

3. Copy the environment file and configure your database:
   ```bash
   cp .env.example .env
   ```
   Open `.env` and update the following fields:
   ```
   DB_DATABASE=your_database_name
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

4. Generate application key:
   ```bash
   php artisan key:generate
   ```

5. Run database migrations:
   ```bash
   php artisan migrate
   ```

6. Start the development server:
   ```bash
   php artisan serve
   ```

   Visit `http://localhost:8000` in your browser.

---

## Academic Context

| Field | Details |
|---|---|
| School | Polytechnic University of the Philippines |
| College | College of Computer and Information Sciences |
| Program | Bachelor of Science in Computer Science |
| Course | Web Development (PHP/Laravel) |
| Developer | Paula |

---

## Notes

- The `.env` file is excluded from this repository for security purposes. Use `.env.example` as reference.
- The `/vendor` directory is excluded from version control. Run `composer install` after cloning.

---

*Polytechnic University of the Philippines – CCIS*
