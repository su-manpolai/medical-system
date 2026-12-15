# MediCare – Medical Management System (PHP + MySQL)

A beginner-friendly, database-backed hospital website built with:
- HTML5, custom CSS and Bootstrap 5.3
- Core PHP (no framework)
- MySQL / MariaDB
- PHP sessions and password hashing

## Features
- Patient registration and login (name, mobile, age, email, password)
- Patient dashboard
- Doctor directory with specialties and consultation fees
- Appointment booking with doctor/date/time-slot conflict checking
- Patient appointment history and cancellation
- Live room/bed availability from MySQL
- Simple admin login and dashboard
- Admin can add doctors, add rooms/beds, and update appointment status

> This is a learning/demo application. Do not use it for real patient care or store real medical records until it has been professionally security-reviewed, privacy-reviewed, tested, and deployed with HTTPS, backups, access controls and applicable legal compliance.

## Requirements
- Windows
- XAMPP (Apache + MySQL + PHP)
- VS Code
- Browser

## Setup
1. Install and open XAMPP.
2. Start **Apache** and **MySQL**.
3. Copy the `medical-management-system` folder into:
   `C:\xampp\htdocs\`
4. Open phpMyAdmin: `http://localhost/phpmyadmin`
5. Create/import the database:
   - Click **Import**
   - Choose `database/medical_management.sql`
   - Click **Import**
6. Check `config/database.php`. Default XAMPP settings are:
   - host: `127.0.0.1`
   - database: `medical_management`
   - username: `root`
   - password: empty
   Change these if your MySQL password is different.
7. Open:
   `http://localhost/medical-management-system/`

## Demo admin
- URL: `http://localhost/medical-management-system/admin/login.php`
- Mobile: `9999999999`
- Password: `Admin@123`

Change the demo password before using this outside your local machine.

## Important notes
- Appointment slots are fixed in `config/app.php`.
- Room availability is calculated from active admissions in the `admissions` table. The demo starts with sample rooms/beds and no occupied beds.
- The admin panel can add doctors and beds and update appointment status.
- This project is intentionally plain PHP so you can learn each file and request flow.
