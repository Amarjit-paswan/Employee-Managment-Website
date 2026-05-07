# Employee Management System

A role-based Employee Management System built with Laravel.

This project includes:

* Authentication (Login / Registration)
* Role-Based Access Control (Admin & User)
* Employee CRUD Operations
* Employee Search & Filter
* Profile Photo Upload
* Excel Export
* Middleware Protection
* Form Request Validation
* Department Management using Seeder

---

# Tech Stack

* Laravel
* PHP
* MySQL
* Bootstrap 5
* Laravel Excel (maatwebsite/excel)

---

# Features

## Authentication

* User Registration
* User Login
* Secure Logout
* Password Hashing
* Session-Based Authentication

## Role-Based Access

### Admin

* Create Employee
* Edit Employee
* Delete Employee
* Export Employees to Excel
* View Employee List
* Search & Filter Employees

### User

* View Employee List
* Search Employees
* Filter Employees

---

# Employee Features

* Add Employee
* Update Employee
* Delete Employee
* Upload Profile Photo
* Department Relation
* Employee Status
* Joining Date
* Search by Name or Email
* Filter by Department
* Filter by Status
* Pagination
* Excel Export

---

# Project Setup Instructions

## Step 1 — Clone Repository

```bash
git clone <repository-url>
```

---

## Step 2 — Move Into Project

```bash
cd employee_management
```

---

## Step 3 — Install Dependencies

```bash
composer install
```

---

## Step 4 — Install Node Modules

```bash
npm install
```

---

## Step 5 — Create Environment File

```bash
cp .env.example .env
```

If `.env` already exists, skip this step.

---

## Step 6 — Configure Database

Update `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=employee_management
DB_USERNAME=root
DB_PASSWORD=
```

---

## Step 7 — Generate Application Key

```bash
php artisan key:generate
```

---

## Step 8 — Run Migration and Seeder

```bash
php artisan migrate --seed
```

This will:

* Create all database tables
* Insert department data

---

## Step 9 — Create Storage Link

```bash
php artisan storage:link
```

Required for profile photo display.

---

## Step 10 — Build Frontend Assets

```bash
npm run build
```

For development:

```bash
npm run dev
```

---

## Step 11 — Start Development Server

```bash
php artisan serve
```

Application URL:

```text
http://127.0.0.1:8000
```

---

# Default Roles

## Admin

* Full CRUD Access
* Export Access
* Employee Management Access

## User

* View Employee List
* Search & Filter Employees

---

# Validation Features

Implemented using Laravel Form Requests.

Includes:

* Required Validation
* Email Validation
* Unique Validation
* Password Confirmation
* File Validation
* Custom Error Messages

---

# File Upload

Employee profile photos are stored using Laravel Storage.

Storage Path:

```text
storage/app/public/employees
```

---

# Excel Export

Employee data can be exported into Excel using:

* Laravel Excel Package
* Bold Headings
* Auto-Sized Columns

---

# Security Features

* CSRF Protection
* Password Hashing
* Middleware-Based Authorization
* Auth Middleware
* Admin Middleware
* Session Invalidation on Logout

---

# Route Structure

## Public Routes

* Login
* Registration

## Protected Routes

* Employee CRUD
* Export
* Dashboard

---

# Database Tables

## users

* id
* name
* email
* password
* role

## departments

* id
* name

## employees

* id
* department_id
* name
* email
* phone
* designation
* salary
* joining_date
* status
* profile_photo

---

# Packages Used

## Laravel Excel

```bash
composer require maatwebsite/excel
```

---

# Important Commands

## Run Migration

```bash
php artisan migrate
```

## Run Seeder

```bash
php artisan db:seed
```

## Clear Cache

```bash
php artisan optimize:clear
```

## Route List

```bash
php artisan route:list
```

---

# Notes

* Admin middleware is used for protected actions.
* Blade layouts and reusable components are implemented.
* Employee filters use query parameters.
* Images are automatically deleted during update/delete operations.
* Laravel Eloquent Relationships are used.

---

# Developed By

Amarjit Paswan
