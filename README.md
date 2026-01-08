# AUREX - Premium Watch E-Commerce Website

A fully functional, luxury watch e-commerce application built with PHP, MySQL, and Bootstrap 5.

## Features

### User Features
- **User Authentication**: Secure Login & Registration.
- **Browse & Shop**: View featured products, filter by brand/price.
- **Product Details**: High-quality product views with descriptions.
- **Shopping Cart**: Add, remove, and update item quantities.
- **Secure Checkout**: Place orders with shipping/payment details.
- **Order History**: Track past orders and statuses.

### Admin Features
- **Dashboard**: View sales stats, total orders, and user counts.
- **Product Management**: Add, edit, and delete products with image uploads.
- **Order Management**: Update order status (Pending -> Shipped -> Delivered).
- **User Management**: View registered users.

## Setup Instructions (XAMPP/WAMP)

1.  **Place Files**:
    - Copy the `watch-website` folder to your server's root directory (e.g., `C:\xampp\htdocs\`).

2.  **Database Setup**:
    - Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
    - Import the `database.sql` file located in the project root.
    - *Note: The script attempts to create the database `watch_store` automatically.*

3.  **Configuration**:
    - Check `config/db.php` if your MySQL credentials differ from the default (`root` / `empty password`).

4.  **Access the Site**:
    - **Website**: [http://localhost/watch-website/](http://localhost/watch-website/)
    - **Admin Panel**: [http://localhost/watch-website/admin/](http://localhost/watch-website/admin/)

## Default Credentials

### Admin
- **Email**: `admin@example.com`
- **Password**: `password123`

### User
- **Email**: `john@example.com`
- **Password**: `password123`

## Tech Stack
- **Frontend**: HTML5, CSS3, Bootstrap 5, JavaScript
- **Backend**: Native PHP (PD0)
- **Database**: MySQL


