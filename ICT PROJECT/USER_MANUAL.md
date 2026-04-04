# 🍴 The Hungry Fork - User Guide (Updated 2026)

Welcome to **The Hungry Fork**! This updated guide will help you set up and use the latest version of our restaurant platform.

## 🚀 Quick Setup

1.  **Move Files**: Ensure the `ICT PROJECT` folder is in your `C:\xampp\htdocs\` directory.
2.  **Start Services**: Open **XAMPP Control Panel** and **Start** both **Apache** and **MySQL**.
3.  **Setup Database**: 
    Open your browser and visit:  
    `http://localhost/ICT%20PROJECT/backend/setup_db.php`  
    *Wait for the "Success" message to automatically create your database and sample menu.*

## 🌐 Accessing the Site
Go to: **[http://localhost/ICT%20PROJECT/index.html](http://localhost/ICT%20PROJECT/index.html)**

---

## ✨ Key Features

### 🔐 1. User Accounts (New!)
*   **Register**: Create an account to track your orders.
*   **Login**: Access your profile and saved details.
*   **Logout**: Securely sign out from the top navigation bar.

### 🍔 2. Browse & Search (Refined)
*   **Smart Filter**: Choose categories like **Breakfast, Lunch, Dinner, or Fast Food**.
*   **Search**: Use the magnifying glass icon to find specific food items instantly.

### 🛒 3. Effortless Ordering
*   **Add to Cart**: Pick your favorites; the red badge tracks your items.
*   **Order Tracking**: Registered users can view their order history (coming soon).

### 💳 4. Flexible Checkout
*   **Multiple Options**: Support for **Cash on Delivery** and **Card Payments**.
*   **Order Confirmation**: Get an instant **Order ID** upon successful placement.

## 📁 Admin & Backend
To view orders manually:
1.  Visit **[phpMyAdmin](http://localhost/phpmyadmin)**.
2.  Select the `hungry_fork_db` database.
3.  Check the `orders` table for customer info and `order_items` for specific dishes.

---
*Last Updated: 2026-01-18*
