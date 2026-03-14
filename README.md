# 🍔 Food Ordering App

> [!TIP]
> **🚀 Experience the project live:** [View Live Demo](https://metinayin.com/projects/food-ordering-app/)

## 📖 About The Project
This project is a modern, responsive, and dynamic **B2C Food Delivery and Ordering Application**. Built as a comprehensive full-stack learning project, it focuses on delivering a seamless user experience (UX) from menu browsing to checkout, mimicking real-world e-commerce mechanics.

The application features a custom-built shopping cart, asynchronous price calculations, and a secure authentication system, allowing both registered users and guests to place orders smoothly.

## ✨ Key Features
* **Dynamic Shopping Cart:** Real-time, JavaScript-powered cart updates, item removal, and total price calculation without page reloads (SPA feel).
* **Smart Checkout System:** * **Guest Checkout:** Allows unauthenticated users to place orders effortlessly.
  * **Member Benefits:** Automatically applies a **20% discount** for registered users on orders over $20.
* **Modern UI/UX:** Clean, intuitive interface featuring custom Toast notifications, dynamic modal pop-ups for product details, and interactive CSS animations.
* **Secure Authentication:** PHP & PDO driven secure user registration and login system utilizing modern password hashing.
* **Order History Tracking:** Registered users can view their detailed past orders, including delivery addresses, payment methods, and applied discounts directly from the database.

## 💻 Tech Stack
* PHP • JavaScript • HTML • CSS • MySQL

## 🚀 Installation & Setup Guide
To run this project locally on your machine, follow these steps:

1. **Clone the repository:**
   ```bash
   git clone https://github.com/metinayingit/food-ordering-app.git
   ```

2. **Environment Setup:** Ensure you have a local server environment installed (like XAMPP, WAMP, or MAMP).

3. **Move Files:** Move the cloned project folder to your local server's root directory (e.g., `htdocs` for XAMPP).

4. **Database Setup:**
   * Open phpMyAdmin (`http://localhost/phpmyadmin`).
   * Create a new database named `food_order_db`.
   * Import the provided `.sql` file into this database.

5. **Configuration:** If your local MySQL credentials differ from the defaults, update the `php/db.php` file:
   ```php
   $host = "localhost";
   $db_name = "food_order_db";
   $username = "root"; 
   $password = "";     
   ```

6. **Run:** Open your browser and navigate to the project folder (e.g., `http://localhost/food-ordering-app`).

## ⚠️ Disclaimer
* **Open Source:** Feel free to fork, use, modify, and reference this code for your own portfolio projects.
* **Mock Data:** All menu items, prices, and visual assets are sample data generated purely for demonstration purposes. 
* **Security Notice:** This project was built to demonstrate core full-stack mechanics. While it includes password hashing and PDO, it lacks advanced production-level security (e.g., real payment gateway integrations, CSRF tokens). It is *not recommended* for real-world commercial deployment without further security layers.

## 👨‍💻 Author
**Metin AYIN**
* Website: [metinayin.com](https://metinayin.com)
* LinkedIn: [Metin AYIN](https://linkedin.com/in/metinayin)

---
*Released under the MIT License.*
