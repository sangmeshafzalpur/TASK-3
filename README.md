# User Management System

A complete, production-ready User Management System built with PHP 8, MySQL, and Bootstrap 5. This project demonstrates professional backend development standards, clean architecture, and secure coding practices.

## 🚀 Features

### Core Functionality
- **Authentication**: Secure Login, Registration, and Logout system.
- **Role-Based Access Control (RBAC)**: Differentiates between 'Admin' (full access) and 'User' (profile-only access).
- **CRUD Operations**: Admins can Create, Read, Update, and Delete users.
- **Profile Management**: Users can view their profiles, update information, change passwords, and upload profile pictures.
- **Admin Dashboard**: Displays statistics (Total, Active, Inactive, Admin users) and a list of recently registered users.

### Security Enhancements
- **SQL Injection Prevention**: 100% usage of MySQLi Prepared Statements (`$conn->prepare()`).
- **Cross-Site Scripting (XSS) Prevention**: All user outputs are sanitized using `htmlspecialchars()`.
- **Secure Passwords**: Passwords hashed securely using BCRYPT via `password_hash()` and verified with `password_verify()`.
- **Session Security**: Prevents Session Fixation using `session_regenerate_id(true)` upon login. Strict access controls across all pages.

### UI / UX
- **Responsive Design**: Mobile-first architecture using Bootstrap 5.
- **Dark Mode**: Integrated Dark/Light mode toggle utilizing CSS Variables and LocalStorage.
- **Notifications**: Elegant toast notifications using SweetAlert2.
- **Delete Confirmations**: Client-side SweetAlert2 prompts prevent accidental deletion of user accounts.
- **Image Previews**: Client-side JavaScript validation (size & format) and live preview for profile picture uploads.

## 💻 Technologies Used

- **Frontend**: HTML5, CSS3, JavaScript (ES6), Bootstrap 5, Bootstrap Icons, SweetAlert2.
- **Backend**: PHP 8+
- **Database**: MySQL (MySQLi Object-Oriented Interface)

## 📁 Folder Structure

```text
User-Management-System/
│
├── admin/                  # Admin exclusive CRUD & Dashboard
├── assets/                 # CSS, JS, Images, and Uploads directory
├── auth/                   # Login, Register, Logout scripts
├── config/                 # Database configuration (database.php)
├── database/               # SQL schema and seed data
├── includes/               # Reusable layout partials (header, footer, navbar, sidebar)
├── profile/                # User profile management scripts
├── index.php               # Landing Page
└── README.md
```

## ⚙️ Installation & Setup

1. **Clone the repository:**
   ```bash
   git clone https://github.com/your-username/User-Management-System.git
   cd User-Management-System
   ```

2. **Server Environment Setup:**
   - Ensure you have a local server environment like **XAMPP**, **WAMP**, or **MAMP** installed and running.
   - Move the project folder into your server's root directory (`htdocs` for XAMPP, `www` for WAMP).

3. **Database Setup:**
   - Open phpMyAdmin (usually `http://localhost/phpmyadmin`).
   - Create a new database named `user_management` (optional if using the script directly).
   - Import the SQL file located at `database/user_management.sql`.

4. **Configuration:**
   - Open `config/database.php`.
   - Update `DB_USER` and `DB_PASS` if your local MySQL credentials differ from the defaults (user: `root`, pass: ``).

5. **Run the Application:**
   - Open your browser and navigate to `http://localhost/TASK3` (or whatever you named the folder).

## 🔑 Default Admin Account
After importing the database, you can log in with the default admin account:
- **Email:** admin@gmail.com
- **Password:** Admin@123

## 📸 Screenshots
*(Add screenshots of your Dashboard, Login Page, and Profile Page here)*

## 🔮 Future Enhancements
- Export Users to CSV/PDF.
- Password Reset functionality via Email (PHPMailer).
- CSRF Token implementation for form submissions.
- Data sorting via AJAX.
