# Employee Management System (Laravel CRUD)
A simple and clean **Employee Management System** built with **Laravel 13**, **MySQL**, and **Bootstrap 5**. This web application allows users to perform complete **CRUD** (Create, Read, Update, Delete) operations on employee records.
---
## Features
* **Add Employee:** Create new employee records with Name, Email, Department, and Salary.
* **View Employees:** Display all employees in a clean, responsive table.
* **Edit Employee:** Update existing employee details easily.
* **Delete Employee:** Remove employee records with a confirmation alert.
* **Form Validation:** Server-side validation for required fields, email format, and numeric salary.
---
## Tech Stack
* **Backend:** PHP 8.3, Laravel 13
* **Frontend:** HTML5, Blade Templates, Bootstrap 5
* **Database:** MySQL (via XAMPP)
---
## Installation & Setup Guide
1. **Clone the repository**
   ```bash
   git clone https://github.com
   cd employee-crud
   ```
2. **Install PHP dependencies**
   ```bash
   composer install
   ```
3. **Configure environment file**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. **Set up MySQL Database**
   * Create a database named `employee_crud` in phpMyAdmin.
   * Update `.env` with your database credentials:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=employee_crud
     DB_USERNAME=root
     DB_PASSWORD=
     ```
5. **Run Migrations**
   ```bash
   php artisan migrate
   ```
6. **Start the Server**
   ```bash
   php artisan serve
   ```
   Open `http://127.0.0` in your browser.
