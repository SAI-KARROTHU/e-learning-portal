# E-Learning Portal - Capstone Project

A professional-grade e-learning platform built with PHP, MySQL, and JavaScript featuring course management, user authentication with OTP verification, enrollment tracking, and analytics dashboard.

## Features

### Core Features
- **User Authentication**: Registration and login with email OTP verification
- **Course Management**: Browse, search, and filter courses by category and difficulty
- **Enrollment System**: Students can enroll in courses and track progress
- **Student Dashboard**: View enrolled courses, progress, and continue learning
- **Admin Dashboard**: Analytics dashboard with Chart.js visualizations
- **Real-time Search**: AJAX-powered search and filtering
- **Analytics**: Track users, enrollments, revenue, and platform performance

### Technical Features
- **Email OTP Verification**: Secure authentication with one-time passwords
- **AJAX Integration**: Real-time search and filtering without page reloads
- **Chart.js Analytics**: Interactive charts for enrollment trends and revenue
- **Responsive Design**: Mobile-friendly interface
- **Role-Based Access**: Student, Admin, and Instructor roles
- **Progress Tracking**: Lesson and course completion tracking

## Technology Stack

### Backend
- **PHP 7.4+**: Server-side logic and API endpoints
- **MySQL**: Database management
- **RESTful API**: JSON-based API architecture

### Frontend
- **HTML5**: Semantic markup
- **CSS3**: Modern styling with CSS variables
- **JavaScript (ES6+):** Client-side interactivity
- **Chart.js**: Data visualization
- **Fetch API**: AJAX requests

## Project Structure

```
e-learning-portal/
├── admin/
│   └── dashboard.php          # Admin dashboard with analytics
├── api/
│   ├── analytics.php          # Analytics data endpoints
│   ├── auth.php               # Authentication endpoints
│   ├── courses.php            # Course management endpoints
│   └── enrollments.php        # Enrollment management endpoints
├── assets/
│   ├── css/
│   │   └── style.css          # Main stylesheet
│   ├── js/
│   │   ├── admin.js           # Admin dashboard JavaScript
│   │   ├── auth.js            # Authentication JavaScript
│   │   ├── dashboard.js      # Student dashboard JavaScript
│   │   └── main.js            # Main page JavaScript
│   └── images/                # Image assets
├── includes/
│   └── config.php             # Database configuration and helpers
├── admin/
│   └── dashboard.php          # Admin dashboard
├── database.sql               # Database schema
├── ER_DIAGRAM.md              # Entity Relationship documentation
├── index.php                  # Home page
├── login.php                  # Login page
├── register.php               # Registration page
├── dashboard.php              # Student dashboard
└── README.md                  # This file
```

## Database Schema

The application uses 8 main tables:

1. **users**: User accounts and authentication
2. **categories**: Course categories
3. **courses**: Course information and details
4. **enrollments**: Student course enrollments
5. **lessons**: Individual course lessons
6. **lesson_progress**: Student lesson progress
7. **reviews**: Course reviews and ratings
8. **analytics**: Platform analytics data

See `ER_DIAGRAM.md` for detailed entity relationships.

## Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)
- Web browser (Chrome, Firefox, Safari, Edge)

### Setup Instructions

1. **Clone or download the project**
   ```bash
   cd e-learning-portal
   ```

2. **Create the database**
   ```bash
   # Import the database schema
   mysql -u root -p < database.sql
   ```

3. **Configure database connection**
   Edit `includes/config.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'your_username');
   define('DB_PASS', 'your_password');
   define('DB_NAME', 'elearning_portal');
   ```

4. **Start the web server**
   ```bash
   # Using PHP built-in server
   php -S localhost:8000
   ```

5. **Access the application**
   - Open browser: `http://localhost:8000`
   - Default admin: `admin@elearning.com` / `password`

## Usage

### For Students

1. **Register**: Create an account with email verification
2. **Browse Courses**: Explore available courses
3. **Enroll**: Sign up for courses of interest
4. **Learn**: Access enrolled courses from dashboard
5. **Track Progress**: Monitor learning progress

### For Administrators

1. **Login**: Access admin dashboard
2. **View Analytics**: Monitor platform performance
3. **Manage Courses**: Add, edit, or remove courses
4. **Track Users**: View user activity and enrollments

## API Endpoints

### Authentication (`api/auth.php`)
- `POST ?action=register` - Register new user
- `POST ?action=login` - User login
- `POST ?action=send_otp` - Send OTP to email
- `POST ?action=verify_otp` - Verify OTP
- `GET ?action=logout` - User logout
- `GET ?action=check` - Check authentication status

### Courses (`api/courses.php`)
- `GET ?action=get_all` - Get all courses with filters
- `GET ?action=get_by_id&id=X` - Get course by ID
- `GET ?action=search&q=query` - Search courses
- `POST ?action=create` - Create new course (admin)
- `POST ?action=update` - Update course (admin)
- `GET ?action=delete&id=X` - Delete course (admin)
- `GET ?action=get_categories` - Get all categories

### Enrollments (`api/enrollments.php`)
- `POST ?action=enroll` - Enroll in course
- `GET ?action=get_user_enrollments` - Get user's enrollments
- `GET ?action=get_course_enrollments&id=X` - Get course enrollments (admin)
- `POST ?action=update_progress` - Update enrollment progress
- `POST ?action=unenroll` - Unenroll from course

### Analytics (`api/analytics.php`)
- `GET ?action=get_dashboard_stats` - Get dashboard statistics
- `GET ?action=get_enrollment_chart` - Get enrollment chart data
- `GET ?action=get_category_distribution` - Get category distribution
- `GET ?action=get_revenue_chart` - Get revenue chart data
- `GET ?action=get_user_activity` - Get user activity data

## Features Implementation

### Email OTP Verification
- 6-digit OTP generated on registration/login
- OTP expires in 10 minutes
- Resend OTP functionality
- Secure password hashing with bcrypt

### AJAX Search & Filtering
- Real-time course search
- Filter by category and difficulty
- Sort by price and date
- No page reloads required

### Analytics Dashboard
- Total users, courses, enrollments
- Revenue tracking
- Enrollment trends (line chart)
- Category distribution (doughnut chart)
- Revenue trends (bar chart)

## Security Features

- Password hashing with PHP's `password_hash()`
- Prepared statements to prevent SQL injection
- Session-based authentication
- OTP-based email verification
- Role-based access control
- Input validation and sanitization

## Browser Compatibility

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers

## Deployment

### Free Hosting Options

1. **000webhost**
   - Upload files via FTP
   - Import database via phpMyAdmin
   - Update config.php with hosting credentials

2. **InfinityFree**
   - Similar process to 000webhost
   - Free MySQL database included

### Deployment Steps

1. **Prepare files**
   - Exclude development files
   - Update database credentials

2. **Upload to hosting**
   - Use FTP or file manager
   - Upload all files to public_html

3. **Import database**
   - Create database in hosting panel
   - Import database.sql

4. **Configure**
   - Update includes/config.php
   - Test all functionality

## Future Enhancements

- Video hosting integration
- Payment gateway integration
- Certificate generation
- Discussion forums
- Live chat support
- Mobile app (React Native)
- Advanced analytics
- Instructor dashboard
- Course reviews and ratings

## Troubleshooting

### Common Issues

**Database Connection Error**
- Check MySQL credentials in config.php
- Ensure MySQL server is running
- Verify database exists

**OTP Not Sending**
- Check error logs for OTP value
- In production, configure SMTP settings
- Verify email configuration

**Charts Not Displaying**
- Ensure Chart.js CDN is accessible
- Check browser console for errors
- Verify API responses

## License

This project is created for educational purposes as a capstone project.

## Author

Created as a capstone project demonstrating full-stack web development skills.

## Acknowledgments

- Chart.js for data visualization
- PHP community for documentation
- Open source contributors
#   e - l e a r n i n g - p o r t a l  
 