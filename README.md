# EduLMS – Learning Management System

A full-featured Learning Management System built with **Laravel 13** and **MySQL/SQLite**. Supports role-based access for admins, instructors, and students with course management, student enrollment, and dashboard summaries.

## Features

- **Role-based authentication** – Admin, Instructor, and Student roles
- **Course management** – Create, edit, publish, and archive courses
- **Student enrollment** – Browse and enroll in published courses, track progress
- **Dashboard summaries** – Role-specific dashboards with live stats
- **Responsive UI** – Built with Bootstrap 5 and Bootstrap Icons
- **Secure** – CSRF protection, password hashing, input validation, auth middleware

## Quick Start

### Requirements
- PHP >= 8.2
- Composer
- MySQL 8.0+ (or SQLite for development)

### Installation

```bash
# Clone the repository
git clone <repo-url>
cd Learning-Management-System

# Install PHP dependencies
composer install

# Copy and configure environment
cp .env.example .env
php artisan key:generate

# Configure your database in .env
# DB_CONNECTION=mysql
# DB_DATABASE=lms_db
# DB_USERNAME=root
# DB_PASSWORD=your_password

# Run migrations and seed demo data
php artisan migrate --seed

# Start development server
php artisan serve
```

Visit `http://localhost:8000` in your browser.

## Demo Accounts

After running `php artisan migrate --seed`:

| Role       | Email               | Password |
|------------|---------------------|----------|
| Admin      | admin@lms.test      | password |
| Instructor | instructor@lms.test | password |
| Student    | student@lms.test    | password |

## Project Structure

```
app/
├── Http/Controllers/
│   ├── AuthController.php        # Login, register, logout
│   ├── CourseController.php      # Course CRUD
│   ├── DashboardController.php   # Role-specific dashboards
│   └── EnrollmentController.php  # Enrollment management
├── Models/
│   ├── User.php                  # User with role helpers
│   ├── Course.php                # Course with scopes
│   └── Enrollment.php            # Enrollment progress tracking
database/
├── migrations/                   # Database schema
└── seeders/
    └── DatabaseSeeder.php        # Demo data
resources/views/
├── layouts/app.blade.php         # Main layout (sidebar + nav)
├── auth/                         # Login & Register pages
├── dashboard/                    # Role-specific dashboards
├── courses/                      # Course CRUD pages
└── enrollments/                  # Enrollment management page
routes/web.php                    # All application routes
```

## Roles & Permissions

| Action                     | Admin | Instructor | Student  |
|----------------------------|-------|------------|----------|
| View published courses     | Yes   | Yes        | Yes      |
| Create / edit courses      | Yes   | Yes (own)  | No       |
| Delete courses             | Yes   | Yes (own)  | No       |
| Enroll in courses          | No    | No         | Yes      |
| Update progress            | No    | No         | Yes      |
| View all enrollments       | Yes   | Yes (own)  | Yes (own)|
| View admin dashboard stats | Yes   | No         | No       |

## Security

- All routes except login/register require authentication
- Passwords are hashed with bcrypt
- CSRF tokens on all forms
- Input validation on all controllers
- Authorization checks prevent unauthorized access to resources
- Password validation enforces strong passwords

## Running Tests

```bash
php artisan test
```

## License

MIT
