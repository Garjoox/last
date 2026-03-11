# Database & Data Analysis Portfolio Website

A professional portfolio website built with PHP and MySQL for showcasing database and data analysis projects.

## Features

- **Responsive Design**: Modern, mobile-friendly interface
- **Admin Panel**: Secure backend for managing projects
- **Project Management**: Add, edit, delete projects with file uploads
- **Search & Filter**: Dynamic project search and technology filtering
- **Contact Form**: Professional contact page with validation
- **Security**: Session-based authentication, prepared statements, file upload security

## Technology Stack

- **Backend**: PHP (Core PHP, no frameworks)
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript
- **CSS Framework**: Bootstrap 5
- **Icons**: Font Awesome 6
- **Server**: XAMPP (Local development)

## Installation

### Prerequisites
- XAMPP (or similar PHP/MySQL environment)
- PHP 7.4 or higher
- MySQL 5.7 or higher

### Setup Instructions

1. **Download/Clone the Project**
   ```bash
   git clone <repository-url>
   cd portfolio-website
   ```

2. **Database Setup**
   - Start XAMPP and launch phpMyAdmin
   - Create a new database named `portfolio_db`
   - Import the `database.sql` file:
     - In phpMyAdmin, select the `portfolio_db` database
     - Click "Import" tab
     - Choose the `database.sql` file and click "Go"

3. **File Permissions**
   Ensure the following directories are writable:
   - `/uploads/thumbnails/`
   - `/uploads/projects/`

4. **Access the Website**
   - Open your browser and navigate to: `http://localhost/last/`

## Default Admin Credentials

- **Username**: `admin`
- **Password**: `admin123`

## Directory Structure

```
portfolio-website/
├── admin/                  # Admin panel files
│   ├── login.php          # Admin login page
│   ├── dashboard.php      # Admin dashboard
│   ├── add-project.php    # Add new project
│   ├── manage-projects.php # Manage existing projects
│   ├── edit-project.php   # Edit existing project
│   └── logout.php         # Admin logout
├── assets/                # Static assets
│   ├── css/
│   │   └── style.css      # Main stylesheet
│   ├── js/
│   │   └── script.js      # JavaScript file
│   └── images/            # Image files
├── includes/              # Reusable PHP files
│   ├── db.php            # Database connection
│   ├── header.php        # Header template
│   └── footer.php        # Footer template
├── uploads/               # User uploaded files
│   ├── thumbnails/        # Project thumbnails
│   └── projects/          # Project files
├── index.php              # Home page
├── about.php              # About page
├── projects.php           # Projects listing
├── project-details.php    # Individual project details
├── contact.php            # Contact page
├── database.sql           # Database schema and sample data
└── README.md              # This file
```

## Database Schema

### Tables

1. **admins**
   - `id` (INT, AUTO_INCREMENT, PRIMARY KEY)
   - `username` (VARCHAR(50), UNIQUE)
   - `password` (VARCHAR(255), hashed)
   - `created_at` (TIMESTAMP)

2. **projects**
   - `id` (INT, AUTO_INCREMENT, PRIMARY KEY)
   - `title` (VARCHAR(255))
   - `short_description` (TEXT)
   - `full_description` (TEXT)
   - `technologies` (VARCHAR(500))
   - `thumbnail` (VARCHAR(255))
   - `project_file` (VARCHAR(255))
   - `created_at` (TIMESTAMP)
   - `updated_at` (TIMESTAMP)

## Features Overview

### Frontend Features
- **Home Page**: Hero section with call-to-action, featured projects, skills showcase
- **About Page**: Professional profile, experience timeline, education, certifications
- **Projects Page**: Grid layout with search and filter functionality
- **Project Details**: Individual project pages with full descriptions and file downloads
- **Contact Page**: Contact form with validation, FAQ section, service information

### Admin Panel Features
- **Secure Login**: Session-based authentication with password hashing
- **Dashboard**: Statistics overview, recent projects, quick actions
- **Project Management**: CRUD operations for projects
- **File Upload**: Secure file upload for thumbnails and project files
- **Search & Filter**: Admin-side project search functionality

### Security Features
- **SQL Injection Prevention**: Prepared statements for all database queries
- **XSS Protection**: Input sanitization and output escaping
- **File Upload Security**: File type validation, size limits, secure file naming
- **Session Security**: Secure session management and timeout
- **Password Security**: Password hashing using PHP's password_hash()

## Customization

### Changing Colors
Edit the CSS variables in `assets/css/style.css`:
```css
:root {
    --primary-color: #0056b3;
    --secondary-color: #17a2b8;
    --accent-color: #007bff;
    /* ... other colors */
}
```

### Adding New Pages
1. Create the PHP file in the root directory
2. Include the header and footer:
   ```php
   <?php
   $page_title = 'Page Title';
   include 'includes/header.php';
   ?>
   
   <!-- Your page content here -->
   
   <?php include 'includes/footer.php'; ?>
   ```

### Modifying the Database
1. Update the `database.sql` file
2. Run the updated SQL in phpMyAdmin
3. Update PHP code to handle new columns/tables

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Ensure MySQL is running in XAMPP
   - Check database credentials in `includes/db.php`
   - Verify the database `portfolio_db` exists

2. **File Upload Issues**
   - Check directory permissions for `/uploads/` folders
   - Ensure PHP upload limits are sufficient in `php.ini`
   - Verify file types and sizes match validation rules

3. **Admin Login Issues**
   - Check if session is working properly
   - Verify admin credentials in database
   - Clear browser cookies and try again

4. **404 Errors**
   - Ensure XAMPP is configured correctly
   - Check file permissions
   - Verify .htaccess (if used)

### Error Logs
- PHP errors: Check XAMPP logs at `C:\xampp\apache\logs\error.log`
- MySQL errors: Check XAMPP MySQL logs

## Support

For issues and questions:
1. Check this README file
2. Review the code comments
3. Test with the provided sample data
4. Ensure all prerequisites are met

## License

This project is open source and available under the MIT License.

## Future Enhancements

- Blog system for technical articles
- Project categories and tags
- Multi-language support
- Email notifications for contact form
- Image optimization and CDN integration
- API endpoints for mobile app integration
- Advanced analytics dashboard
- Project collaboration features
