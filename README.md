# 🚗 Supervised Driving Log

A comprehensive full-stack web application for tracking and analyzing supervised driving experiences. Built with PHP, MySQL, and modern CSS, this system helps learner drivers log their practice sessions, monitor progress, and prepare for their driver's license test.

## ✨ Features

### Core Functionality
- **User Authentication**: Secure registration and login system with password hashing
- **Driving Experience Logging**: Record detailed information for each driving session
  - Date and time tracking (start/end times)
  - Distance traveled (kilometers)
  - Weather conditions
  - Traffic density levels
  - Road types (Highway, City, Rural, Residential)
  - Road surface quality
  - Personal notes

### Analytics & Reporting
- **Dashboard Statistics**: Real-time overview of total trips, kilometers, and averages
- **Visual Charts**: Interactive charts powered by Chart.js showing data distribution
- **Detailed Statistics**: Comprehensive breakdowns by:
  - Weather conditions
  - Traffic density
  - Road types
  - Surface quality
- **Summary Table**: Complete list of all driving experiences with sorting and filtering

### User Experience
- **Dark Theme Design**: Modern, professional dark mode interface
- **Responsive Layout**: Mobile-first design that works on all devices
- **Client-Side Validation**: Real-time form validation with helpful feedback
- **DataTables Integration**: Advanced table features (sorting, searching, pagination)
- **Print Support**: Print-friendly summary reports

## 🛠️ Technologies Used

### Backend
- **PHP 7.4+**: Server-side logic and OOP architecture
- **MySQL/MySQLi**: Database management with prepared statements
- **Object-Oriented Design**: Clean architecture with models and inheritance

### Frontend
- **HTML5**: Semantic markup
- **CSS3**: Modern styling with Grid, Flexbox, and CSS Variables
- **JavaScript (ES6+)**: Client-side interactivity and validation
- **Chart.js 4.4.1**: Data visualization
- **DataTables 1.13.7**: Enhanced table functionality
- **jQuery 3.7.1**: DOM manipulation (required for DataTables)

### Design Patterns
- **Singleton Pattern**: Database connection management
- **MVC Architecture**: Separation of concerns
- **Repository Pattern**: Data access abstraction

## 📋 Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- Modern web browser

## 🚀 Installation

### 1. Clone the Repository
```bash
git clone <repository-url>
cd Backend-Project-Ughur
```

### 2. Database Setup

1. Create a new MySQL database:
```sql
CREATE DATABASE driving_log;
```

2. Import the database schema:
```bash
mysql -u username -p driving_log < database/database.sql
```

3. Import the users table:
```bash
mysql -u username -p driving_log < database/database_users.sql
```

### 3. Configure Database Connection

1. Copy the example configuration file:
```bash
cp includes/config.example.php includes/config.php
```

2. Edit `includes/config.php` with your database credentials:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
define('DB_NAME', 'driving_log');
```

### 4. Set Permissions

Ensure your web server has read access to all files:
```bash
chmod -R 755 .
```

### 5. Start the Application

- If using built-in PHP server:
```bash
php -S localhost:8000
```

- If using Apache/Nginx, configure your virtual host to point to the project directory

### 6. Access the Application

Open your browser and navigate to:
```
http://localhost:8000
```

## 📁 Project Structure

```
Backend-Project-Ughur/
├── index.php                 # Main dashboard
├── login.php                 # User login page
├── logout.php                # Logout handler
├── register.php              # User registration page
├── assets/
│   ├── css/
│   │   └── style.css         # Main stylesheet (dark theme)
│   ├── images/               # Image assets
│   └── js/
│       ├── form-validation.js    # Client-side validation
│       └── table-features.js     # Table enhancements
├── database/
│   ├── database.sql          # Main database schema
│   └── database_users.sql    # Users table schema
├── includes/
│   ├── config.example.php    # Configuration template
│   ├── config.php            # Database configuration (create from example)
│   ├── functions.php         # Helper functions
│   └── classes/
│       ├── BaseModel.php         # Base model class
│       ├── Database.php          # Database singleton
│       ├── DrivingExperience.php # Driving experience model
│       ├── Models.php            # Additional models
│       └── User.php              # User model
└── pages/
    ├── add-experience.php        # Add new driving experience
    ├── edit-experience.php       # Edit existing experience
    ├── update-experience.php     # Update handler
    ├── delete-experience.php     # Delete handler
    ├── process-experience.php    # Form processing
    ├── statistics.php            # Statistics page with charts
    └── summary.php               # Full summary table
```

## 💡 Usage

### Getting Started

1. **Register an Account**: Create a new user account on the registration page
2. **Login**: Access your personal dashboard
3. **Add Experience**: Log your first driving session with all relevant details
4. **View Summary**: Browse all your recorded experiences in a sortable table
5. **Analyze Statistics**: Review charts and statistics to track your progress

### Key Features Usage

**Adding a Driving Experience:**
- Navigate to "Add Experience"
- Fill in date, start/end times, kilometers
- Select weather, traffic, road type, and surface quality
- Add optional notes
- Submit the form

**Viewing Statistics:**
- Navigate to "Statistics"
- View interactive charts for different categories
- Analyze your driving patterns and progress

**Managing Records:**
- Use the Summary page to view all experiences
- Edit any record by clicking the edit icon (✏️)
- Delete records with the delete icon (🗑️)
- Search and filter using the DataTable features

## 🎨 Strong Sides

- **Clean OOP Architecture**: Well-structured code following SOLID principles
- **Security First**: Prepared statements, password hashing, input sanitization
- **Modern Design**: Professional dark theme with smooth animations
- **Responsive**: Works seamlessly on desktop, tablet, and mobile
- **Rich Analytics**: Multiple chart types and statistical breakdowns
- **User-Friendly**: Intuitive interface with real-time validation
- **Maintainable**: Clear separation of concerns and organized file structure
- **Scalable**: Easy to extend with new features and functionality

## 🔒 Security Features

- Password hashing with PHP's `password_hash()`
- Prepared statements to prevent SQL injection
- Session management for user authentication
- Input sanitization on all user inputs
- CSRF protection through session validation
- Secure login/logout functionality

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📝 License

This project is open source and available under the [MIT License](LICENSE).

## 👤 Author

**Ughur**

## 🙏 Acknowledgments

- Chart.js for beautiful charts
- DataTables for enhanced table functionality
- Font Awesome for icons (if used)
- The PHP and MySQL communities

---

Made with ❤️ for learner drivers everywhere
