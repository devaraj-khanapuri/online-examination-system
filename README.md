<p align="center">
  <img src="./banner.png.jpeg" alt="Onlin Examination System Banner">
</p>

# Online Examination System

A PHP and MySQL based web application for conducting online examinations, managing subjects and questions, and viewing student results.

## Features

### Student
- Student login
- Student dashboard and profile
- Subject selection
- Timed online examination
- Multiple-choice and theory questions
- Automatic result calculation/display
- Examination history

### Admin
- Admin login
- Admin dashboard
- Add subjects
- Add questions
- View student results

## Technology Stack

- PHP
- MySQL / MariaDB
- HTML5
- CSS3
- JavaScript
- Bootstrap-style responsive UI / custom CSS
- Font Awesome icons

## Project Structure

```text
.
├── admin/
├── assets/
│   └── css/
├── config/
│   └── db.php
├── includes/
│   └── navbar.php
├── student/
├── index.php
└── logout.php
```

## Local Setup

1. Install XAMPP, WAMP, or another PHP + MySQL environment.
2. Copy the project folder into the web server document root (for example, `htdocs`).
3. Create a MySQL database named `mca_pro_exam`.
4. Configure the database connection using the variables shown in `.env.example`.
5. Import/create the required tables for `admin`, `students`, `subjects`, `questions`, and `results`.
6. Start Apache and MySQL.
7. Open the project through your local server, for example:

```text
http://localhost/mca_pro_exam/
```

> The supplied project archive did not include a database SQL dump. The database schema must therefore be created/imported separately before the application can run.

## Security Note

This is an academic/demo project. The original source uses direct SQL queries and plain-text credential comparison in some places. It should **not** be deployed publicly without adding prepared statements, password hashing, input validation, CSRF protection, and proper session/security controls.

The database configuration has been cleaned so local credentials are read from environment variables rather than being hard-coded into the repository.

## Project Type

Academic MCA project / Web Application.
