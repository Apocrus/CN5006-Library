# Municipal Library Management System — CN5006 (Part A)

A full-stack web application built for the **Web & Mobile Applications Development (CN5006)** coursework at the University of East London. Part A establishes the public library portal, user authentication, full relational database schema, and Role-Based Access Control (RBAC) dashboard skeleton.

---

## Tech Stack
* **Frontend:** HTML5, CSS3 (Responsive UI), Vanilla JavaScript
* **Mapping:** Leaflet.js (OpenStreetMap)[cite: 1]
* **Backend:** PHP (Object-Oriented with PDO)[cite: 1]
* **Database:** MySQL / MariaDB[cite: 1]

---

## Core Features (Part A)
* **Public Library Portal (`index.php`):** Library overview, image gallery, and an interactive Leaflet.js location map with custom marker[cite: 1].
* **Role-Based Registration (`register.php`):** Supports **Member** and **Librarian** sign-ups gated by institutional registration codes, dual client/server validation, and `password_hash()` storage[cite: 1].
* **Session Authentication (`login.php` / `logout.php`):** Manages PHP sessions (`user_id`, `username`, `role_id`) and cleanly destroys session state on logout[cite: 1].
* **Shared RBAC Dashboard (`dashboard.php`):** Dynamically renders role-specific navigation menus and enforces route isolation, returning a `Forbidden Action` response on unauthorized access[cite: 1].
* **Complete Database Schema (`library_db.sql`):** Pre-structured for both Part A and Part B (`roles`, `users`, `books`, `reservations`, `loans`)[cite: 1].

---

## Local Setup & Installation

### 1. Prerequisites
* PHP 8.1+ (with `pdo_mysql` enabled)
* MySQL 8.0+ or MariaDB 10.6+
* Local web server (Apache, Nginx, or PHP's built-in development server)

### 2. Database Setup
1. Create a new database named `library_db` (or your chosen name).
2. Import the SQL schema and seed data:
   ```bash
   mysql -u root -p library_db < prototype/database/library_db.sql