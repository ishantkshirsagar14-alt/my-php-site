# 🚀 RB Designer - Fashion Designer Collection System

## 📁 Included Files
This project includes the full frontend and backend code for the Fashion Designer Collection System.

## 🛠️ Setup Guide

Follow these simple steps to run the project on your local machine using XAMPP:

### 1. Requirements
* XAMPP installed on your PC (Apache & MySQL).
* PHP 7.4 or higher.

### 2. Move Files to XAMPP
* Copy the entire `webdesgine` folder to your XAMPP `htdocs` directory (`C:\xampp\htdocs\webdesgine`).

### 3. Start Servers
* Open **XAMPP Control Panel**.
* Click **Start** next to **Apache** and **MySQL**.

### 4. Setup Database
1. Open your browser and go to `http://localhost/phpmyadmin/`
2. Click on the **Import** tab at the top.
3. Click **Choose File** and select the `database.sql` file located in the `webdesgine` folder.
4. Scroll down and click **Go** (or **Import**).
5. The `fashion_designer_db` database and all tables will be created automatically.

### 5. Run the Website
* Open your browser and go to `http://localhost/webdesgine/`

---

## 🔐 Default Admin Account
* **Username/Email:** `admin@fashion.local` (or login by typing `Rutuja`)
* **Password:** `12345`

*To access the Admin Panel, click "Admin Sign In" in the navigation bar!*

## ✨ Key Features Implemented:
* **Fully Responsive UI:** Built with Bootstrap 5, custom CSS.
* **Complete System:** Users, Designers, Admins roles with protected routes.
* **Dynamic Cart & Checkout:** AJAX likes, views counters, fully functional cart.
* **Security Measures:** Password hashing with bcrypt, PDO Prepared Statements against SQL Injection.
* **Admin Dashboard:** Beautiful, elegant UI to manage catalog, users, and engagement.
