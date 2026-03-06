# PureSoft E-commerce

A fully functional, native PHP & MySQL e-commerce platform built with an emphasis on visual excellence, security, and a seamless shopping experience. Designed with a premium dark glassmorphism theme to provide a modern interface.

## 🚀 Features

### Frontend & UI
- **Premium Glassmorphism Design:** Dark, modern, and sleek UI using customized Bootstrap 5 and vanilla CSS.
- **Dynamic 3D Animations:** Interactive product cards with 3D tilt effects mapping to user mouse movements.
- **Responsive Layout:** fully optimized for both desktop and mobile devices.
- **Dynamic Cart & Checkout:** Real-time quantity updates and an interactive multi-step checkout experience including payment method selection.

### Backend & Architecture
- **Native PHP & PDO:** Secure database interactions using PHP Data Objects (PDO) for prepared statements, defending against SQL Injection.
- **Hybrid Cart System:** Intelligent cart management that stores items in Cookies for guests, and automatically synchronizes them to Sessions upon login/checkout.
- **Role-Based Authentication:** Distinct roles for Buyers, Sellers, and Administrators. Registration enforces unique National ID checks per role.

### Security
- **Advanced Image Validation (Magic Bytes):** Comprehensive 5-layer security check for product image uploads to prevent malicious files:
  1. Size Limit
  2. Extension Whitelist
  3. MIME type inspection via `finfo`
  4. Image Header Verification via `getimagesize()`
  5. **Magic Bytes Verification** (Reads physical file content to verify formatting)
- **Password Hashing:** Secure password storage using `password_hash()`.
- **Atomic Transactions:** Order placements utilize MySQL transactions to ensure stock deductions and order logs are processed securely and atomically.

## ⚙️ Installation

1. Import the database schema `schema.sql` into your MySQL server, or simply run `migrate.php` in your browser.
2. Configure your database settings in `config.php`.
3. Ensure the `uploads/` directory has proper write permissions.
4. Launch the application via your local server (e.g., XAMPP/WAMP).

## 🛠️ Tech Stack
- **Language:** PHP
- **Database:** MySQL
- **Frontend Framework:** Bootstrap 5
- **Styling:** Custom CSS (Glassmorphism & animations)
- **Icons:** Bootstrap Icons

## 🤝 Contributing
Contributions, issues, and feature requests are welcome! 

---
*Built with ❤️ for visual excellence by PureSoft.*
