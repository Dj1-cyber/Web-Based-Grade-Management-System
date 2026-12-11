# University Grade Management System

A web-based academic management system developed using Laravel to manage students, teachers, courses, enrollments, academic grades, and student performance.

## Project Overview

The **University Grade Management System** is designed to simplify and organize academic activities within a university.

The system provides role-based access for administrators, registrars, teachers, and students. It supports academic record management, course assignments, grade submission and approval, GPA/CGPA calculation, and transcript generation.

## User Roles

The system supports four main user roles:

| Role | Responsibilities |
|---|---|
| Admin | Manages users, academic structures, and system operations. |
| Registrar | Manages academic records, enrollments, and grade approvals. |
| Teacher | Views assigned courses and students and submits grades. |
| Student | Views enrolled courses, grades, GPA/CGPA, and academic results. |

## Main Features

- **User Management:** Role-based authentication and access control.
- **Student Management:** Create, update, view, and manage student records.
- **Teacher Management:** Manage teacher accounts and information.
- **Department and Program Management:** Organize academic departments and programs.
- **Section Management:** Manage student sections and academic periods.
- **Course Management:** Create and manage courses and credit hours.
- **Course Offerings:** Assign courses, teachers, and sections for academic periods.
- **Student Enrollment:** Manage student course registrations.
- **Grade Management:** Teachers submit student grades for approval.
- **Grade Approval:** Admins and registrars review and approve submitted grades.
- **GPA and CGPA Calculation:** Calculate student academic performance using course credit hours.
- **Transcript Generation:** Generate and download academic transcripts in PDF format.
- **Dashboards:** Separate dashboards for each user role.
- **Profile Management:** Update account and password information.

## Dashboard Screenshots

The following screenshots provide an overview of the system dashboard and its main interface.

<p align="center">
  <img src="public/images/dashboard-1.png" width="90%" alt="Dashboard Screenshot 1">
</p>

<p align="center">
  <img src="public/images/dashboard-2.png" width="90%" alt="Dashboard Screenshot 2">
</p>

<p align="center">
  <img src="public/images/dashboard-3.png" width="90%" alt="Dashboard Screenshot 3">
</p>

## Technologies Used

| Technology | Purpose |
|---|---|
| PHP 8.5 | Backend programming |
| Laravel 13 | Web application framework |
| SQLite | Database |
| Blade | Server-side templating |
| Bootstrap 5 | User interface |
| JavaScript | Frontend interactions |
| Chart.js | Academic performance charts |
| Vite | Frontend asset management |
| DomPDF | PDF report generation |

## System Requirements

- PHP 8.5 or compatible version
- Composer
- Node.js and npm
- SQLite
- Git

## Installation Guide

### 1. Clone the Repository

```bash
git clone https://github.com/Dj1-cyber/Grade-Management-System.git
```

### 2. Navigate to the Project Directory

```bash
cd Grade-Management-System
```

### 3. Install PHP Dependencies

```bash
composer install
```

### 4. Install Frontend Dependencies

```bash
npm install
```

### 5. Configure Environment

Copy the example environment file:

```bash
copy .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 6. Configure SQLite Database

Create an empty SQLite database file at:

```text
database/database.sqlite
```

Ensure that the database connection in `.env` is configured for SQLite.

### 7. Run Database Migrations

```bash
php artisan migrate
```

### 8. Build Frontend Assets

```bash
npm run build
```

### 9. Start the Development Server

```bash
php artisan serve
```

Open the application in your browser:

```text
http://127.0.0.1:8000
```

## Academic Grading Scale

The system uses the following grading scale:

| Score Range | Letter Grade |
|---|---|
| Above 90 | A+ |
| 86–90 | A |
| 81–85 | A- |
| 76–80 | B+ |
| 71–75 | B |
| 66–70 | B- |
| 61–65 | C+ |
| 51–60 | C |
| 46–50 | C- |
| 41–45 | D |
| 0–40 | F |

GPA and CGPA calculations consider course credit hours and grade points.

## Security Notes

- The `.env` file contains local environment configuration and must not be committed.
- The actual SQLite database and its records are excluded from the repository.
- `.env.example` provides a configuration template.
- Role-based middleware restricts access to authorized users.

## Repository

GitHub: https://github.com/Dj1-cyber/Grade-Management-System

## Developer

**Dejene Wendimu**

- GitHub: https://github.com/Dj1-cyber
- LinkedIn: https://www.linkedin.com/in/djo-wandimu-2108a0433/

---

*University Grade Management System — Academic Management Made Easier.*