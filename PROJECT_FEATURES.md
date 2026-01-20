# Donation System for Students - Project Features

## Overview
A comprehensive web application that connects generous donors with deserving students, facilitating secure and transparent donations for educational needs. The system is built using PHP with an object-oriented approach and follows the MVC (Model-View-Controller) architectural pattern.

---

## Core Features

### 1. Authentication & User Management

#### Registration
- **Three User Roles**: Admin, Student, Donor
- Email-based registration with validation
- Password hashing using PHP's `password_hash()` with PASSWORD_DEFAULT
- Success/error feedback messages
- Duplicate email prevention

#### Login
- Email and password authentication
- Secure session management
- Role-based redirect (students → student dashboard, donors → donor dashboard, admins → admin dashboard)
- "Remember me" capability through session
- Error handling for invalid credentials

#### Logout
- Session destruction
- Redirect to login page
- Secure session termination

---

### 2. Student Features

#### Dashboard
- **Request Management**
  - Create new donation requests with amount and description
  - View all personal donation requests in a table format
  - See current status of each request (pending, completed)
  - Track remaining amount needed for each request
  - Delete pending requests (cannot delete active/completed requests)

- **Financial Tracking**
  - Total amount donated to student displayed prominently
  - Real-time calculation of total received donations
  - Remaining amount updates after each donation

- **Profile Management**
  - View and edit personal information
  - Update name and email with uniqueness validation
  - Change password with current password verification
  - Profile update confirmation messages

#### Request Features
- **Validation**
  - Amount must be greater than zero
  - Description cannot be empty
  - Form validation on both client and server side

- **Status Tracking**
  - Pending: Request is active and accepting donations
  - Completed: Request has received the full amount requested
  - Automatic status transition when fully funded

---

### 3. Donor Features

#### Dashboard
- **Browse Requests**
  - View all active donation requests
  - See student names and their request details
  - View requested amount and remaining amount
  - Read detailed request descriptions

- **Make Donations**
  - Select amount to donate
  - Choose payment method
  - Validation ensures donation doesn't exceed remaining amount
  - Confirmation of donation submission
  - Real-time remaining amount update

- **Donation History**
  - Track donations made
  - See which requests received donations
  - View payment methods used

- **Profile Management**
  - Update personal information
  - Change email with validation
  - Update password with security verification

---

### 4. Admin Features

#### Dashboard
- **User Management**
  - View all registered users
  - See user information (name, email, role)
  - Delete user accounts as needed
  - User activity monitoring

- **Financial Oversight**
  - View all donations in the system
  - See complete donation history with:
    - Donor name
    - Student name
    - Amount donated
    - Payment method used
    - Timestamp

- **System Monitoring**
  - Track all requests and donations
  - Monitor platform activity
  - Ensure system integrity

---

### 5. Security Features

#### Data Protection
- **Password Security**
  - Passwords hashed using `PASSWORD_DEFAULT` algorithm
  - No plaintext password storage
  - Current password verification before changes
  - Minimum 6-character password requirement

- **SQL Injection Prevention**
  - All queries use prepared statements
  - Parameter binding with `bind_param()`
  - No dynamic SQL construction

- **Session Management**
  - Session-based authentication
  - User role stored in session
  - Session destruction on logout
  - Automatic access control based on role

- **Input Validation**
  - Email format validation using `filter_var()`
  - Amount validation (positive numbers only)
  - Email uniqueness checks
  - Empty field validation
  - Trim whitespace for form inputs

#### Access Control
- **Role-Based Access Control (RBAC)**
  - Each dashboard accessible only by specific role
  - Admin functions restricted to admin users
  - Student functions accessible only to students
  - Donor functions accessible only to donors
  - Automatic redirect on unauthorized access

---

### 6. Data Management

#### User Data
- User ID (primary key)
- Name
- Email (unique)
- Password (hashed)
- Role (admin, student, donor)
- Registration timestamp

#### Donation Requests
- Request ID (primary key)
- Student ID (foreign key to users)
- Amount Needed
- Remaining Amount
- Description
- Status (pending, completed)
- Created timestamp

#### Donations
- Donation ID (primary key)
- Donor ID (foreign key to users)
- Request ID (foreign key to requests)
- Amount Donated
- Payment Method
- Status (completed)
- Donation timestamp

---

### 7. User Interface

#### Responsive Design
- Bootstrap 5 framework
- Mobile-friendly layouts
- Consistent styling across all pages
- Professional color scheme

#### Pages
1. **Home Page (index.php)**
   - Platform overview
   - Features explanation
   - Call-to-action buttons
   - Information for students and donors

2. **Registration (register.php)**
   - User role selection
   - Email input with validation
   - Password creation
   - Form validation

3. **Login (login.php)**
   - Email and password fields
   - Error messages for failed attempts
   - Success messages after registration
   - Link to registration

4. **Student Dashboard**
   - Request creation form
   - Personal requests table
   - Total donations card
   - Delete request option

5. **Donor Dashboard**
   - Browse requests
   - Donation form
   - Payment method selection
   - Active requests list

6. **Admin Dashboard**
   - User management table
   - Delete user option
   - Donation history table
   - Complete system overview

7. **Profile (profile.php)**
   - Personal information edit
   - Email update with validation
   - Password change with verification
   - Success/error notifications

---

### 8. Validation & Error Handling

#### Client-Side Validation
- JavaScript form validation
- Real-time input checking
- User-friendly error messages
- Required field validation
- Email format validation
- Amount range validation

#### Server-Side Validation
- PHP form validation
- Email format verification with `filter_var()`
- Positive amount validation
- Empty field checking
- Email uniqueness verification
- Password strength validation
- Request ownership verification

#### Error Messages
- Invalid email or password
- Empty fields
- Duplicate email
- Invalid amount
- Amount exceeds remaining
- Profile update errors
- Request not found
- Unauthorized access attempts

---

### 9. Business Logic

#### Request Lifecycle
1. Student creates request with amount and description
2. Status set to "pending"
3. Remaining amount = requested amount
4. Donors view and donate to request
5. Each donation decrements remaining amount
6. When remaining amount ≤ 0.01, status changes to "completed"
7. Request no longer appears in donor list

#### Donation Process
1. Donor selects request
2. Enters donation amount
3. Chooses payment method
4. System validates amount ≤ remaining amount
5. Donation recorded in database
6. Remaining amount updated
7. Request status may change to completed
8. Confirmation message displayed

#### Profile Update Process
1. User selects profile update
2. Enters new information
3. System validates changes
4. If changing password, verifies current password
5. Checks email uniqueness
6. Updates database if validation passes
7. Updates session with new data
8. Displays success message

---

### 10. Database Operations

#### CRUD Operations
- **Create**: User registration, request creation, donation recording
- **Read**: Login verification, dashboard data retrieval, user/request listing
- **Update**: Profile updates, remaining amount updates, request status changes
- **Delete**: User deletion, request deletion, potential donation cancellation

#### Optimized Queries
- Prepared statements for security
- Joins for combining related data
- Aggregation functions for totals
- Filtered queries based on user role

---

## Technical Stack

| Component | Technology |
|-----------|------------|
| Backend | PHP 7+ (OOP) |
| Database | MySQL/MariaDB |
| Frontend | HTML5, CSS3, JavaScript |
| Framework | Bootstrap 5 |
| Architecture | MVC Pattern |
| Database Driver | MySQLi |
| Hashing | PHP password_hash() |

---

## File Structure

```
donation_system/
├── index.php                          # Landing page
├── profile.php                        # User profile management
├── config/
│   ├── Database.php                   # Database connection
│   └── setup_database.php             # Database initialization
├── controllers/
│   ├── DonationController.php         # Donation logic
│   └── UserController.php             # User authentication
├── models/
│   ├── Donation.php                   # Donation data operations
│   ├── DonationRequest.php            # Request data operations
│   └── User.php                       # User data operations
├── public/
│   ├── css/
│   │   ├── admin_dashboard.css
│   │   ├── donor_dashboard.css
│   │   ├── index.css
│   │   ├── login.css
│   │   ├── profile.css
│   │   ├── register.css
│   │   ├── student_dashboard.css
│   │   └── style.css
│   ├── images/
│   └── js/
│       └── validation.js
└── views/
    ├── admin_dashboard.php
    ├── donor_dashboard.php
    ├── edit_user.php
    ├── login.php
    ├── register.php
    └── student_dashboard.php
```

---

## Key Achievements

✅ Complete user authentication system with three roles
✅ Secure password handling with hashing
✅ SQL injection prevention with prepared statements
✅ Role-based access control
✅ Real-time data updates for donations
✅ Automatic request status management
✅ Comprehensive input validation
✅ Professional responsive UI
✅ Error handling and user feedback
✅ Clean MVC architecture
✅ Scalable design for future enhancements

---

## Performance Considerations

- Efficient database queries with prepared statements
- Minimal session data stored
- CSS and JavaScript files for frontend optimization
- Proper database indexing on primary and foreign keys
- Error logging for debugging

---

## Accessibility

- Semantic HTML structure
- Form labels associated with inputs
- Error messages clearly displayed
- Responsive design for all devices
- Clear navigation and user guidance

