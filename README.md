📘 README.md — ArchRide Real-Time Bus/Taxi Booking & Tracking System


---

🚍 ArchRide – Real-Time Bus & Taxi Booking + Tracking System

A complete transport automation system built for Isaac Arch using HTML inline CSS JavaScript PHP and MySQL.


---

⭐ Project Overview

ArchRide is a real-time bus and taxi booking platform that allows passengers to book available buses, drivers to update their travel status, and admins to monitor activities.

The system features:

✔ Real-time seat availability

✔ Route selection

✔ Simulated GPS tracking

✔ Driver update panel

✔ User booking history

✔ Admin panel & login

✔ Clean UI suitable for mobile & desktop

✔ PHP + MySQL backend

✔ External style.css & script.js

✔ Reusable header & footer


This project is designed for fast deployment on XAMPP and very easy for clients to use.


---

🛠 Technologies Used

Component	Tools

Frontend	HTML, Inline CSS, External CSS, JavaScript
Backend	PHP
Database	MySQL
Server	XAMPP (Apache + MySQL)
Tracking	JavaScript Simulation



---

📂 Project Structure

ArchRide/
│
├── header.php
├── footer.php
├── index.php
├── booking.php
├── routes.php
├── track.php
├── driver_update.php
│
├── admin_login.php
├── admin_dashboard.php
├── admin_bookings.php
├── admin_drivers.php
├── admin_logout.php
│
├── style.css
├── script.js
│
├── db.php
├── archride_db.sql   (optional export)
│
└── README.md


---

🗄 Database Setup (MySQL)

Create database:

CREATE DATABASE archride_db;
USE archride_db;

Create tables:

admin

bookings

buses

driver_status

tracking


(Default admin login)

admin@archride.com
password: admin123

You can import all SQL using phpMyAdmin.


---

🚀 Installing & Running Project (XAMPP Guide)

1️⃣ Install XAMPP

Download & install XAMPP from:
https://www.apachefriends.org/

2️⃣ Start Server

Open XAMPP Control Panel → Start:

Apache

MySQL


3️⃣ Move Project to htdocs

Copy full project folder to:

C:\xampp\htdocs\ArchRide

4️⃣ Create Database

Go to:

http://localhost/phpmyadmin

Create database: archride_db

Import SQL file

Or manually run the SQL bundle provided


5️⃣ Visit Website

Open browser:

http://localhost/ArchRide

6️⃣ Admin Login

Go to:

http://localhost/ArchRide/admin_login.php

Login:

Email: admin@archride.com
Password: admin123


---

✨ Features Breakdown

👥 User Features

Book a bus

Select route

Choose available seats

See seat capacity live

Track bus position (simulated GPS)

View booking confirmation



---

🚗 Driver Features

Update bus number

Mark status (On the way, Arrived, Delayed)

System records update time

Auto-display to all users



---

👑 Admin Panel

Admin can:

Monitor all bookings

View all driver activity

Track buses

See all routes

Manage system



---

📍 GPS Simulation

The system uses JavaScript to generate moving map markers:

Random speed

Random latitude/longitude changes

Works without internet or API

Displays real-time updates



---

🎨 UI/UX

Clean modern look

Blue-and-white themed color

Fast-loading mobile responsive design

Simple navigation bar

Footer with branding for Isaac Arch



---

📦 Additional Notes

Project does not require login for users (as requested)

Admin login is available for system management

You can expand with:

Payment gateway

SMS alerts

Email ticket system

Live maps using Leaflet API




---

🏁 Conclusion

ArchRide is a complete, deployable, and professional bus booking & tracking platform built for Isaac Arch.

It combines:

Real-time simulation

Professional admin control

Modern UI

Clean backend

Complete MySQL setup


It is ideal for:

Transport companies

Taxi startups

Dispatch centers

College projects

Client delivery