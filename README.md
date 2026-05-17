# SurakshaAuth

SurakshaAuth is a secure, robust authentication platform built with PHP and MySQL. It provides essential security features, including Multi-Factor Authentication (MFA), password reset functionality, real-time password strength checking, and reCAPTCHA v3 protection.

## Features

- **Secure Authentication:** User login and registration with secure password hashing (bcrypt).
- **Registration Verification:** Email-based OTP verification required for all new account registrations.
- **Multi-Factor Authentication (MFA):** Email-based OTP login verification for enhanced account security.
- **Password Management:** Secure password reset workflow via email.
- **Password Strength Checker:** Real-time visual feedback on password complexity during registration.
- **Bot Protection:** Integrated Google reCAPTCHA v3 on login and registration forms.
- **Responsive UI:** A modern, clean, and responsive user interface.

## Tech Stack

- **Backend:** PHP (PDO for database interactions)
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, Vanilla JavaScript
- **Libraries:** PHPMailer (for sending emails)

## Prerequisites

- Local development server (e.g., XAMPP) or a web hosting environment.
- PHP 7.4 or higher.
- MySQL database.
- Composer (optional, if you need to reinstall vendor dependencies).

## Installation & Setup

1. **Clone or Extract the Project**
   Place the project folder into your local server's document root (e.g., `htdocs` for XAMPP). The folder should be named `suraksha-auth`.

2. **Database Setup**
   - Open your MySQL administration tool (like phpMyAdmin).
   - Create a new database named `suraksha_auth`.
   - Import the provided SQL file located at `config/database.sql`. This will create the necessary tables (`users`, `activity_logs`).

3. **Configuration**
   Open `config/config.php` and update the settings if necessary:
   - **Database Credentials:** Ensure `DB_USER` and `DB_PASS` match your local environment.
   - **SMTP Settings:** Update `SMTP_USER` and `SMTP_PASS` (App Password) to enable email sending for MFA and password resets.
   - **reCAPTCHA Keys:** Replace the Site and Secret keys if you are deploying to a live domain.
   - **Base URL:** Ensure `BASE_URL` points to the correct local or remote path (default is `http://localhost/suraksha-auth/`).

4. **Running the Application**
   Open your web browser and navigate to:

   http://localhost/suraksha-auth/


## Project Structure

suraksha-auth/
├── app/                  # Application core (MVC architecture)
│   ├── controllers/      # Handles business logic and routing
│   ├── models/           # Database interactions
│   └── views/            # Frontend templates (auth, pages)
├── config/               # Configuration files and database schema
│   ├── config.php        # App settings (DB, SMTP, API keys)
│   └── database.sql      # Database structure and seed data
├── public/               # Publicly accessible assets
│   ├── css/              # Stylesheets
│   ├── js/               # JavaScript files
│   └── images/           # Images and assets
├── vendor/               # Composer dependencies (PHPMailer)
└── index.php             # Main entry point for the application

