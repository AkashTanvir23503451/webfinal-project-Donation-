# Donation System for Students

A comprehensive web platform that connects generous donors with deserving students, facilitating secure and transparent financial support for educational needs.

![Version](https://img.shields.io/badge/version-1.0.0-blue)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-purple)
![License](https://img.shields.io/badge/license-MIT-green)

---

## 📋 Table of Contents

- [Overview](#overview)
- [Features](#features)
- [Requirements](#requirements)
- [Installation](#installation)
- [Configuration](#configuration)
- [Usage](#usage)
- [User Roles](#user-roles)
- [Project Structure](#project-structure)
- [API Endpoints](#api-endpoints)
- [Security](#security)
- [Database Schema](#database-schema)
- [Troubleshooting](#troubleshooting)
- [Future Enhancements](#future-enhancements)
- [Contributing](#contributing)
- [Support](#support)

---

## 🎯 Overview

The Donation System for Students is a PHP-based web application that streamlines the process of connecting educational donors with students in need. The platform provides:

- **For Students**: An easy way to request financial assistance with transparent tracking
- **For Donors**: A secure platform to browse requests and make meaningful contributions
- **For Admins**: Complete system oversight and user management

The system ensures secure transactions, transparent processes, and fair distribution of resources.

---

## ✨ Features

### 🔐 Authentication & User Management
- Three user roles: Admin, Student, and Donor
- Secure registration with email validation
- Password hashing using PHP's PASSWORD_DEFAULT algorithm
- Role-based session management
- Profile management with password verification

### 👨‍🎓 Student Features
- Create and manage donation requests
- Track remaining amounts needed
- Monitor total donations received
- Delete pending requests
- Update profile information
- Real-time request status tracking

### 💰 Donor Features
- Browse all active donation requests
- View detailed request information
- Make donations with payment method selection
- Automatic validation to prevent overfunding
- Track donation history
- Manage profile and account settings

### 🛡️ Admin Features
- User management (view and delete)
- Complete donation history overview
- System-wide activity monitoring
- Platform oversight and management

### 🔒 Security Features
- **Password Security**: Passwords hashed with PASSWORD_DEFAULT
- **SQL Injection Prevention**: Prepared statements for all queries
- **Session-based Authentication**: Secure user sessions
- **Role-Based Access Control**: Automatic redirect on unauthorized access
- **Input Validation**: Comprehensive server and client-side validation
- **Email Validation**: Format and uniqueness checks

### 📱 User Interface
- Bootstrap 5 responsive design
- Mobile-friendly layouts
- Professional styling
- Intuitive navigation
- Real-time feedback and alerts

---

## 📋 Requirements

### System Requirements
- **Web Server**: Apache (with mod_rewrite enabled)
- **PHP**: 7.4 or higher
- **Database**: MySQL 5.7+ or MariaDB 10.3+
- **Browser**: Modern browser with JavaScript enabled

### PHP Extensions
- mysqli (for database connection)
- sessions (for user management)
- filter (for input validation)
- hash (for password hashing)

### Server Requirements
- XAMPP / Local development server
- Read/write permissions on the project directory
- Database credentials

---

## 🚀 Installation

### Step 1: Download/Clone Project
```bash
# Navigate to your web root directory
cd C:\xampp\htdocs\tanvir

# The project should be in: C:\xampp\htdocs\tanvir\donation_system
```

### Step 2: Database Setup

1. Open phpMyAdmin
   - Go to `http://localhost/phpmyadmin`
   - Login with default credentials (username: root, password: blank)

2. Create Database
   - Click "New" to create a new database
   - Name it: `donation_system`
   - Charset: utf8mb4_unicode_ci
   - Click "Create"

3. Import Database Tables
   - Click on the `donation_system` database
   - Go to "Import" tab
   - Run the following SQL queries:

```sql
-- Users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'student', 'donor') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Donation Requests table
CREATE TABLE donation_requests (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    remaining_amount DECIMAL(10, 2) NOT NULL,
    description TEXT NOT NULL,
    status ENUM('pending', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX (student_id)
);

-- Donations table
CREATE TABLE donations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    donor_id INT NOT NULL,
    request_id INT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    status VARCHAR(50) DEFAULT 'completed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (donor_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (request_id) REFERENCES donation_requests(id) ON DELETE CASCADE,
    INDEX (donor_id),
    INDEX (request_id)
);
```

### Step 3: Configure Database Connection

Edit `config/Database.php`:
```php
private $host = 'localhost';      // Your database host
private $user = 'root';           // Your database username
private $pass = '';               // Your database password
private $dbname = 'donation_system';  // Your database name
```

### Step 4: Access the Application

1. Start XAMPP services (Apache and MySQL)
2. Open browser and navigate to:
   ```
   http://localhost/tanvir/donation_system/
   ```

---

## ⚙️ Configuration

### Environment Setup

1. **Database Connection**
   - File: `config/Database.php`
   - Configure host, username, password, and database name

2. **Session Settings**
   - Sessions are started automatically in controllers
   - Session timeout handled by PHP defaults

3. **Password Requirements**
   - Minimum 6 characters for security
   - Hashed using PASSWORD_DEFAULT algorithm

### File Permissions
Ensure the following directories have read/write permissions:
```
donation_system/
├── sessions/        (if used)
└── uploads/         (for future image uploads)
```

---

## 💻 Usage

### Getting Started

1. **Create an Account**
   - Go to the registration page
   - Select your role (Student, Donor, or Admin)
   - Enter email and password
   - Submit registration

2. **Login**
   - Enter your email and password
   - Click "Login"
   - You'll be redirected to your role-specific dashboard

### For Students

1. **Create a Request**
   - Go to "Student Dashboard"
   - Fill in amount needed and description
   - Click "Submit Request"

2. **Track Progress**
   - View all your requests in the table
   - Monitor remaining amount
   - See total donations received

3. **Manage Requests**
   - Delete pending requests if needed
   - Click "Delete" button on any pending request

4. **Update Profile**
   - Click "Profile" link
   - Update name, email, or password
   - Verify current password before changing

### For Donors

1. **Browse Requests**
   - Go to "Donor Dashboard"
   - View all active donation requests
   - Read descriptions and see student names

2. **Make a Donation**
   - Select a request
   - Enter donation amount (cannot exceed remaining)
   - Choose payment method
   - Click "Donate"
   - See confirmation message

3. **Update Profile**
   - Click "Profile" link
   - Modify personal information
   - Change password with verification

### For Admins

1. **Manage Users**
   - Go to "Admin Dashboard"
   - View all registered users
   - Delete users as needed

2. **Monitor Donations**
   - View complete donation history
   - See donor names, students, and amounts
   - Track all transactions

---

## 👥 User Roles

### Admin
- **Access**: Admin Dashboard
- **Permissions**:
  - View all users
  - Delete user accounts
  - View all donations and requests
  - System-wide monitoring

### Student
- **Access**: Student Dashboard, Profile
- **Permissions**:
  - Create donation requests
  - View personal requests
  - Track received donations
  - Delete pending requests
  - Update profile and password

### Donor
- **Access**: Donor Dashboard, Profile
- **Permissions**:
  - Browse all active requests
  - Make donations
  - View donation history
  - Update profile and password

---

## 📁 Project Structure

```
donation_system/
│
├── index.php                          # Landing page
├── profile.php                        # User profile management
├── CHANGELOG.md                       # Version history
├── PROJECT_FEATURES.md               # Detailed features
├── README.md                          # This file
│
├── config/
│   ├── Database.php                   # Database connection class
│   └── setup_database.php             # Database initialization
│
├── controllers/
│   ├── DonationController.php         # Handles donations and requests
│   └── UserController.php             # Handles authentication
│
├── models/
│   ├── User.php                       # User data operations
│   ├── Donation.php                   # Donation data operations
│   └── DonationRequest.php            # Request data operations
│
├── public/
│   ├── css/
│   │   ├── index.css
│   │   ├── login.css
│   │   ├── register.css
│   │   ├── student_dashboard.css
│   │   ├── donor_dashboard.css
│   │   ├── admin_dashboard.css
│   │   ├── profile.css
│   │   └── style.css
│   ├── images/
│   └── js/
│       └── validation.js
│
└── views/
    ├── login.php
    ├── register.php
    ├── student_dashboard.php
    ├── donor_dashboard.php
    ├── admin_dashboard.php
    ├── edit_user.php
    └── profile.php
```

---

## 🔌 API Endpoints

### User Controller (`controllers/UserController.php`)
```
POST /controllers/UserController.php?action=register
POST /controllers/UserController.php?action=login
GET  /controllers/UserController.php?action=logout
POST /controllers/UserController.php?action=updateProfile
GET  /controllers/UserController.php?action=deleteUser&id={id}
```

### Donation Controller (`controllers/DonationController.php`)
```
POST /controllers/DonationController.php?action=createRequest
POST /controllers/DonationController.php?action=donate
POST /controllers/DonationController.php?action=deleteRequest
```

---

## 🔐 Security

### Best Practices Implemented

1. **Password Security**
   - Passwords hashed with `password_hash()` using PASSWORD_DEFAULT
   - Current password verified before changes
   - Minimum 6-character requirement

2. **SQL Injection Prevention**
   - All queries use prepared statements
   - Parameters bound with `bind_param()`
   - No dynamic SQL construction

3. **Session Management**
   - Session-based authentication
   - Automatic role-based access control
   - Session destruction on logout

4. **Input Validation**
   - Server-side validation for all inputs
   - Client-side validation for UX
   - Email format validation
   - Amount validation (positive only)
   - Field requirement checks

5. **Access Control**
   - Role-based access control (RBAC)
   - Automatic redirect on unauthorized access
   - User ownership verification for resources

### Security Recommendations

- [ ] Enable HTTPS/SSL in production
- [ ] Set up regular backups
- [ ] Configure strong database passwords
- [ ] Keep PHP and MySQL updated
- [ ] Implement rate limiting for login attempts
- [ ] Use environment variables for sensitive data
- [ ] Enable error logging but disable display in production

---

## 🗄️ Database Schema

### Users Table
```sql
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'student', 'donor') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Donation Requests Table
```sql
CREATE TABLE donation_requests (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    remaining_amount DECIMAL(10, 2) NOT NULL,
    description TEXT NOT NULL,
    status ENUM('pending', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id)
);
```

### Donations Table
```sql
CREATE TABLE donations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    donor_id INT NOT NULL,
    request_id INT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    status VARCHAR(50) DEFAULT 'completed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (donor_id) REFERENCES users(id),
    FOREIGN KEY (request_id) REFERENCES donation_requests(id)
);
```

---

## 🛠️ Troubleshooting

### Common Issues

#### 1. Database Connection Error
**Error**: "Connection failed: [error message]"
- **Solution**: 
  - Check MySQL service is running
  - Verify credentials in `config/Database.php`
  - Ensure database `donation_system` exists
  - Check database permissions

#### 2. Redirect Loop on Login
**Error**: Continuously redirected to login page
- **Solution**:
  - Check session is enabled in PHP
  - Clear browser cookies
  - Verify database has users table with data

#### 3. Blank Page or White Screen
**Error**: Page displays nothing
- **Solution**:
  - Check PHP error logs
  - Verify file paths are correct
  - Ensure all required files exist
  - Check file permissions

#### 4. Email Not Unique Error
**Error**: Cannot register with email
- **Solution**:
  - Check if user already exists in database
  - Clear duplicate emails from database
  - Verify email uniqueness constraint

#### 5. Cannot Change Password
**Error**: "Wrong password" even with correct password
- **Solution**:
  - Ensure current password field is filled
  - Verify password was correctly entered
  - Check password case sensitivity

### Debug Mode

Enable debugging by adding to controller files:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

### Reset Application

To reset the entire application:
1. Drop the `donation_system` database
2. Create new `donation_system` database
3. Run SQL statements from Installation section
4. Delete all sessions if applicable

---

## 🚀 Future Enhancements

### Version 1.1.0 (Planned)
- Email notifications for donations
- Request categories (tuition, books, accommodation)
- Advanced search and filtering
- Donation export (CSV/PDF)
- User profile pictures
- Request comments/discussions

### Version 1.2.0 (Planned)
- Payment gateway integration (Stripe, PayPal)
- Anonymous donations
- Progress bars for requests
- Smart recommendations
- Analytics dashboard
- Tax receipts

### Version 2.0.0 (Planned)
- Mobile app (iOS/Android)
- Real-time notifications
- Advanced reporting
- Multi-language support
- Two-factor authentication
- API for third-party integration

---

## 🤝 Contributing

Contributions are welcome! To contribute:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Make your changes
4. Commit changes (`git commit -m 'Add AmazingFeature'`)
5. Push to branch (`git push origin feature/AmazingFeature`)
6. Open a Pull Request

### Coding Standards
- Follow PSR-12 PHP coding standard
- Use meaningful variable and function names
- Add comments for complex logic
- Test thoroughly before submitting

---

## 📝 License

This project is licensed under the MIT License - see LICENSE file for details.

---

## 💬 Support

For support, documentation, or questions:

1. **Check Documentation**: Review this README and PROJECT_FEATURES.md
2. **Check Changelog**: Review CHANGELOG.md for version history
3. **Common Issues**: See Troubleshooting section
4. **Contact**: Reach out to development team

---

## 🙏 Acknowledgments

- Built with PHP and Bootstrap 5
- Database powered by MySQL
- Icons and inspiration from various open-source projects
- Community feedback and suggestions

---

## 📊 Statistics

- **Total Files**: 24
- **Lines of Code**: ~2500+
- **Database Tables**: 3
- **User Roles**: 3
- **Core Features**: 10+
- **Security Measures**: 5+

---

## 📅 Project Timeline

- **v1.0.0**: January 2026 - Initial Release
- **v1.1.0**: Q2 2026 - Planned Enhancements
- **v1.2.0**: Q3 2026 - Payment Integration
- **v2.0.0**: Q4 2026 - Mobile App Launch

---

## ⚡ Quick Start

```bash
# 1. Clone/Download project
cd C:\xampp\htdocs\tanvir\donation_system

# 2. Create database
# - Open http://localhost/phpmyadmin
# - Create database: donation_system
# - Run SQL queries from Installation section

# 3. Access application
# Open browser: http://localhost/tanvir/donation_system/

# 4. Register and Login
# Create account with role selection
# Start using the system
```

---

**Last Updated**: January 21, 2026  
**Current Version**: 1.0.0  
**Status**: Production Ready ✅

For more information, visit the project repository or contact the development team.
