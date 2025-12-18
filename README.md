READ ME FOR HOTEL SYSTEM

Great 👍
Here’s an expanded, professional GitHub-ready README.md with installation steps, database setup, and usage, while still keeping it clean and readable.


---

Smart Guest Check-in System

Overview

The Smart Guest Check-in System is a multi-role hotel management application designed to streamline and automate the guest check-in process. The system helps hotels efficiently manage guest records, room availability, and daily operations while improving accuracy and customer experience.

Features

Multi-role access (Admin, Front Desk Staff)

Guest check-in and check-out management

Room availability tracking and allocation

Guest visit history and record management

Responsive user interface

Secure and structured database design

Easy-to-use dashboard for hotel staff
Analytics and reporting dashboard


Tech Stack

Backend

PHP (Core PHP)

MySQL


Frontend

HTML

CSS

Bootstrap

JavaScript


System Requirements

PHP 7.4 or higher

MySQL 5.7 or higher

Apache Server (XAMPP, WAMP, or LAMP)

Web browser (Chrome, Firefox, Edge)


Installation Guide

1. Clone or download the project:

git clone https://github.com/your-username/smart-guest-checkin-system.git


2. Move the project to your server directory:

XAMPP: htdocs/

WAMP: www/



3. Start Apache and MySQL services.


4. Create a new database in phpMyAdmin:

CREATE DATABASE smart_guest_checkin;


5. Import the database file:

Open phpMyAdmin

Select smart_guest_checkin

Import the provided .sql file



6. Configure database connection:

Open the database config file (e.g. api/model/dbcon.php)

Update credentials:

$host = "localhost";
$user = "root";
$password = "";
$database = "sgcs";



7. Run the application:

http://localhost/smart-guest-checkin-system



User Roles

Admin

Manage rooms and room types

Manage staff accounts

View reports and guest history


Front Desk Staff

Register guests

Assign rooms

Check-in and check-out guests



Project Structure

smart-guest-checkin-system/
│── api
│   ├── model
│   ├── routes
│   └── controllers
│── public
│   └──Receptionist|Admin|asset|css|js
│── staf
│── database/
│   └── sgcs.sql
│── index.php
└── README.md

Security Notes

Use password hashing for user authentication

Validate and sanitize all user inputs

Restrict access based on user roles


Future Enhancements

Online reservation integration

Payment and invoice management

Email/SMS notifications




Author

John Ndifon

License

This project is open-source and available for learning and development purposes.

