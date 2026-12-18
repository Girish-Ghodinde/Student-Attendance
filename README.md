# Student Attendance Management System

A simple web application built with **PHP** and **MySQL** to manage students, teachers, subjects and daily attendance. It runs locally on **XAMPP**.

## Features

- **Secure login** with hashed passwords and sessions
- **Dashboard** with totals for students, teachers, subjects and attendance records
- **Student registration**, list, profile and delete
- **Teacher management** (add and delete)
- **Subject management** with an assigned teacher
- **Mark attendance** by subject and date (Present / Absent). Saving again for the same date updates the record
- **Attendance reports** per student and subject, with attendance percentage. Anything below 75% is highlighted in red

## Tech Stack

- PHP (mysqli with prepared statements)
- MySQL / MariaDB
- HTML and CSS
- XAMPP (Apache + MySQL)

## Project Structure

```
StudentAttendance/
├── assets/css/style.css        Styling
├── config/
│   ├── auth.php                Login check
│   └── database.example.php    Database settings (template)
├── database/attendance.sql     Database tables
├── index.php                   Login page
├── dashboard.php               Home page after login
├── student-registration.php    Add a student
├── student-list.php            View and delete students
├── student-profile.php         One student's details and attendance
├── teacher.php                 Manage teachers
├── subject.php                 Manage subjects
├── attendance.php              Mark attendance
├── report.php                  Attendance reports
├── nav.php                     Navigation bar
└── logout.php                  Log out
```

## Setup (Windows with XAMPP)

### 1. Install and start XAMPP
Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL** from the XAMPP Control Panel.

### 2. Copy the project
Download or clone this repository and put the folder in:
```
C:\xampp\htdocs\StudentAttendance
```

### 3. Create the database
1. Open phpMyAdmin at `http://localhost/phpmyadmin`.
2. Create a database named `student_attendance`.
3. Select it, open the **SQL** tab, paste the contents of `database/attendance.sql` and click **Go**.

### 4. Add your database settings
1. In the `config` folder, copy `database.example.php` and rename the copy to `database.php`.
2. Open `database.php` and check the values. XAMPP defaults are:
   ```php
   $host     = "localhost";
   $user     = "root";
   $password = "";
   $database = "student_attendance";
   ```

> `config/database.php` is listed in `.gitignore`, so your own settings are never uploaded to GitHub.

### 5. Create the first admin user
This repository does not include a ready-made admin account. Create a temporary file named `setup_admin.php` in the project folder with this content, and choose your own password on the marked line:

```php
<?php
require_once "config/database.php";
$hash = password_hash("CHOOSE_YOUR_PASSWORD", PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES ('admin', ?, 'admin')");
$stmt->bind_param("s", $hash);
$stmt->execute();
echo "Admin created.";
```

1. Open `http://localhost/StudentAttendance/setup_admin.php` in your browser **once**.
2. **Delete `setup_admin.php` right away.**

### 6. Log in
Open `http://localhost/StudentAttendance/` and sign in with username `admin` and the password you chose.

## How to Use

1. Add a **teacher**.
2. Add a **subject** and assign the teacher.
3. Add **students**.
4. Open **Attendance**, pick a subject and date, then mark Present or Absent and save.
5. Open **Reports** to see attendance totals and percentages.

## Security Notes

- Passwords are stored as hashes, never as plain text.
- Database queries use prepared statements.
- Never upload `config/database.php`, passwords or private keys to GitHub.
- Delete `setup_admin.php` after creating your admin user.

## Author

Girish Ghodinde
