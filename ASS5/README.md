# InvestHub - Event Registration System (Assignment 5)

## Description
This is a PHP-based event registration system with MySQL database integration for storing registration form data.

## Files Included
1. **registration.php** - Main registration form page
2. **submit.php** - Server-side PHP script to handle form submission
3. **setup_database.php** - Database and table creation script
4. **view_registrations.php** - View all registered participants
5. **style.css** - Styling for all pages
6. **README.md** - This file

## Database Configuration
- **Database Name:** investhub_db
- **Table Name:** registrations
- **Database User:** root
- **Password:** (empty by default)

## Table Structure
```sql
CREATE TABLE registrations (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    mobile VARCHAR(10) NOT NULL,
    event VARCHAR(200) NOT NULL,
    company VARCHAR(100),
    registration_date DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
```

## Setup Instructions

### Prerequisites
1. Install XAMPP/WAMP/LAMP (Apache + PHP + MySQL)
2. Start Apache and MySQL services

### Step 1: Place Files
Copy all files from ASS5 folder to:
- Windows (XAMPP): `C:\xampp\htdocs\ASS5\`
- Windows (WAMP): `C:\wamp64\www\ASS5\`
- Linux (LAMP): `/var/www/html/ASS5/`

### Step 2: Setup Database
1. Open browser and go to: `http://localhost/ASS5/setup_database.php`
2. This will automatically create the database and table
3. You should see: "Database setup completed!"

### Step 3: Use the System
1. Registration Form: `http://localhost/ASS5/registration.php`
2. View Registrations: `http://localhost/ASS5/view_registrations.php`

## Features
- Form validation (client-side HTML5 validation)
- Server-side data processing with PHP
- MySQL database storage
- Success/Error message display
- View all registrations in table format
- Mobile number validation (10 digits)
- Email validation
- Registration date/time tracking

## Form Fields
1. **Full Name** (Required) - VARCHAR(100)
2. **Email Address** (Required) - VARCHAR(100)
3. **Mobile Number** (Required) - VARCHAR(10) - Must be 10 digits
4. **Event** (Required) - VARCHAR(200) - Dropdown selection
5. **Company Name** (Optional) - VARCHAR(100)

## Security Notes
- Uses mysqli_real_escape_string() for SQL injection prevention
- Form validation on both client and server side
- POST method for secure data transmission

## Testing the System
1. Go to registration form
2. Fill in all required fields
3. Submit the form
4. Check for success message
5. Visit view_registrations.php to see stored data

## Troubleshooting
- **Database connection error:** Check MySQL service is running
- **Page not found:** Verify correct folder location in htdocs/www
- **Permission denied:** Check folder permissions on Linux systems

## Database Credentials
If you need to modify database credentials, edit these files:
- submit.php (lines 3-6)
- setup_database.php (lines 3-6)
- view_registrations.php (lines 3-6)

## Author
Created for Lab Practical - Assignment 5
Date: November 2025
