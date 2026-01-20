# Changelog

All notable changes to the Donation System for Students project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2026-01-21

### Added
- Initial project release with complete donation management system
- User authentication system with three roles: Admin, Student, and Donor
- User registration with email validation and password hashing
- User login with role-based session management
- Student dashboard for creating and managing donation requests
- Donor dashboard for browsing requests and making donations
- Admin dashboard for managing users and viewing all donations
- Secure database connection with MySQLi prepared statements
- Profile management for students and donors with password verification
- Request creation with validation for amount and description
- Donation processing with payment method selection
- Automatic request status management (pending → completed)
- Remaining amount tracking for donation requests
- User management (view all users, delete users)
- Email uniqueness validation
- Bootstrap-based responsive UI
- Client-side form validation
- Session-based access control
- CSS styling for all pages (login, register, dashboards, profiles)
- JavaScript validation for forms
- Database configuration file
- Error handling and user feedback with alert messages

### Features
- **User Authentication**
  - Registration with role selection
  - Secure login with password verification
  - Session management
  - Logout functionality

- **Student Features**
  - Create donation requests
  - View all personal requests with status and remaining amount
  - Delete pending requests
  - Track total donations received
  - Edit profile information
  - Change password

- **Donor Features**
  - Browse all active donation requests
  - View request details (amount, description, student name)
  - Make donations to requests
  - Select payment method
  - View donation confirmation
  - Edit profile information
  - Change password

- **Admin Features**
  - View all users in the system
  - Delete user accounts
  - View complete donation history
  - Monitor all requests and donations
  - System oversight

- **Security Features**
  - Password hashing with PASSWORD_DEFAULT
  - SQL injection prevention with prepared statements
  - Session-based authentication
  - Email validation
  - Current password verification before changes
  - Role-based access control

- **Data Validation**
  - Positive amount validation
  - Email format validation
  - Empty field validation
  - Password length requirements (minimum 6 characters)
  - Donation amount cannot exceed remaining amount

### Technical Details
- Built with PHP (OOP approach)
- MySQLi database connection
- Bootstrap 5 for responsive design
- MVC architectural pattern
- Prepared statements for SQL queries
- Client-side and server-side validation

---

## Future Enhancements

### Planned for v1.1.0
- Email notifications for donations
- Request categories (tuition, books, accommodation, etc.)
- Advanced search and filtering for requests
- Donation history export (CSV/PDF)
- User profile pictures
- Request comments/discussions
- Social sharing of requests

### Planned for v1.2.0
- Payment gateway integration (Stripe, PayPal)
- Anonymous donations option
- Donation goals with progress bars
- Request recommendations based on needs
- Admin analytics dashboard
- Donation receipts for tax purposes

### Planned for v2.0.0
- Mobile app (iOS/Android)
- Real-time notifications with WebSockets
- Advanced reporting system
- Multi-language support
- Two-factor authentication
- API for third-party integrations
- Blockchain transaction verification

---

## Known Issues
- None currently documented

## Support
For issues or questions, please contact the development team.
