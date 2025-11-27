# 🎯 Task Manager - Modern Web Application

A beautiful, modern task management web application built with PHP and modern web technologies. Organize your tasks efficiently with an intuitive interface and powerful features.

## 🚀 Technologies Used

### **Backend Technologies**
- **PHP 8.0+** - Server-side scripting language
- **MySQL/MariaDB** - Relational database management
- **PDO** - Database abstraction layer for secure connections
- **Session Management** - Secure user authentication

### **Frontend Technologies**
- **HTML5** - Semantic markup structure
- **CSS3** - Modern styling with CSS Grid and Flexbox
- **JavaScript (ES6+)** - Interactive functionality
- **Bootstrap 5.1.3** - Responsive UI framework
- **Bootstrap Icons** - Icon library for consistent design

### **Development & Security**
- **CSRF Protection** - Cross-site request forgery prevention
- **Password Hashing** - Secure bcrypt password storage
- **Input Sanitization** - XSS prevention
- **Prepared Statements** - SQL injection prevention

## 📋 Project Overview

Task Manager is a comprehensive web application designed to help users organize and manage their daily tasks efficiently. Built with modern web standards and security best practices, it provides an intuitive interface for creating, editing, and tracking tasks with various priority levels and due dates.

### **Core Functionality**
- User authentication and registration
- Task creation, editing, and deletion
- Priority-based task organization
- Due date tracking and notifications
- Status management (pending/completed)
- Search and filtering capabilities
- Responsive design for all devices

## ✨ Key Features

### **🎨 Modern User Interface**
- **Glassmorphism Design** - Beautiful semi-transparent elements
- **Gradient Backgrounds** - Eye-catching purple-to-blue gradients
- **Smooth Animations** - 60fps transitions and hover effects
- **Responsive Layout** - Works perfectly on desktop, tablet, and mobile
- **Dark/Light Theme Support** - CSS variables for easy theming

### **📱 Task Management**
- **Create Tasks** - Add new tasks with title, description, and due date
- **Edit Tasks** - Modify existing task details
- **Delete Tasks** - Remove completed or unnecessary tasks
- **Status Toggle** - Mark tasks as completed or pending
- **Priority Levels** - High, Medium, Low priority indicators
- **Due Date Tracking** - Visual indicators for overdue tasks

### **🔍 Search & Filter**
- **Real-time Search** - Find tasks by title or description
- **Status Filtering** - View all, pending, or completed tasks
- **Sort Options** - Sort by creation date, due date, or priority
- **Quick Actions** - One-click task status changes

### **👤 User Management**
- **User Registration** - Create new accounts with email validation
- **Secure Login** - Password-protected access
- **Session Management** - Automatic logout and security
- **Profile Management** - User-specific task organization

### **📊 Dashboard Analytics**
- **Task Statistics** - Total, pending, completed, and overdue counts
- **Visual Indicators** - Color-coded priority and status badges
- **Progress Tracking** - Monitor task completion rates
- **Quick Overview** - At-a-glance task summary

## 👥 User Roles

### **Guest Users**
- View login and registration pages
- Create new user accounts
- Access demo functionality

### **Registered Users**
- **Full Task Management** - Create, edit, delete tasks
- **Personal Dashboard** - View and manage personal tasks
- **Search & Filter** - Find and organize tasks
- **Profile Management** - Update account information
- **Secure Logout** - End sessions safely

### **Demo User**
- **Username**: `demo_user`
- **Password**: `password123`
- **Access**: Full application features for testing

## 📁 Project Structure

```
task-manager/
├── 📄 index.php                 # Main entry point & routing
├── 📄 README.md                 # Project documentation
├── 📁 pages/                    # Application pages
│   ├── 📄 dashboard.php         # Main dashboard interface
│   ├── 📄 login.php            # User authentication
│   ├── 📄 register.php         # User registration
│   ├── 📄 add_task.php         # Create new tasks
│   ├── 📄 edit_task.php        # Edit existing tasks
│   └── 📄 logout.php           # Session termination
├── 📁 includes/                 # Core functionality
│   ├── 📄 functions.php        # Helper functions & utilities
│   └── 📄 TaskManager.php      # Task management class
├── 📁 config/                   # Configuration files
│   └── 📄 database.php         # Database connection settings
├── 📁 assets/                   # Frontend assets
│   ├── 📁 css/
│   │   └── 📄 style.css        # Main stylesheet
│   └── 📁 js/
│       └── 📄 dashboard.js     # Dashboard interactions
└── 📁 sql/                      # Database schema
    └── 📄 setup.sql            # Database structure & sample data
```

## 🛠️ Setup Instructions

### **Prerequisites**
- **Web Server**: Apache/Nginx with PHP support
- **PHP**: Version 8.0 or higher
- **MySQL**: Version 5.7 or higher
- **XAMPP/WAMP/MAMP**: For local development

### **Installation Steps**

1. **Clone or Download**
   ```bash
   # Download the project files to your web server directory
   # Example: C:\xampp\htdocs\task-manager\
   ```

2. **Database Setup**
   ```bash
   # Start your MySQL server
   # Create a new database named 'task_manager'
   # Import the SQL file: sql/setup.sql
   ```

3. **Configuration**
   ```php
   # Edit config/database.php
   # Update database credentials:
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'task_manager');
   define('DB_USER', 'root');        // Your MySQL username
   define('DB_PASS', '');            // Your MySQL password
   ```

4. **Web Server Configuration**
   ```apache
   # Ensure PHP is enabled
   # Set document root to project directory
   # Enable URL rewriting if needed
   ```
   
   **Note**: The application uses absolute paths for redirects to ensure proper URL handling. All redirects will automatically use `http://localhost/project_name` format without port numbers.

5. **Access Application**
   ```
   # Open your browser and navigate to:
   http://localhost/task-manager/
   ```
   
   **Important**: Use `http://localhost/task-manager/` (without port number). The application will automatically handle redirects correctly.

### **Demo Access**
- **URL**: `http://localhost/task-manager/`
- **Username**: `demo_user`
- **Password**: `password123`

## 📖 Usage

### **Getting Started**
1. **Register Account** - Create a new user account
2. **Login** - Access your personal dashboard
3. **Create Tasks** - Add your first task using the "Add Task" button
4. **Organize** - Set priorities and due dates for better organization
5. **Track Progress** - Monitor your task completion status

### **Task Management**
- **Adding Tasks**: Click "Add Task" → Fill form → Submit
- **Editing Tasks**: Click three dots → Edit → Modify → Save
- **Completing Tasks**: Click the green check button
- **Deleting Tasks**: Click three dots → Delete → Confirm
- **Searching**: Use the search bar to find specific tasks
- **Filtering**: Use status buttons to view different task types

### **Best Practices**
- **Use Descriptive Titles** - Make tasks easy to identify
- **Set Realistic Due Dates** - Avoid overwhelming yourself
- **Prioritize Wisely** - Use priority levels to focus on important tasks
- **Regular Updates** - Mark completed tasks to track progress
- **Search Regularly** - Use search to find specific tasks quickly

## 🎯 Intended Use

### **Personal Task Management**
- **Daily To-Do Lists** - Organize daily activities and goals
- **Project Planning** - Break down projects into manageable tasks
- **Goal Tracking** - Monitor progress toward personal objectives
- **Time Management** - Prioritize tasks based on importance and urgency

### **Small Team Collaboration**
- **Task Assignment** - Assign tasks to team members
- **Progress Monitoring** - Track team task completion
- **Deadline Management** - Ensure timely project delivery
- **Workload Balancing** - Distribute tasks evenly among team members

### **Educational Purposes**
- **Learning PHP** - Study modern PHP development practices
- **Web Development** - Understand full-stack web application structure
- **Database Design** - Learn relational database concepts
- **UI/UX Design** - Explore modern web design principles

### **Business Applications**
- **Small Business Management** - Organize business operations
- **Client Project Tracking** - Manage client deliverables
- **Employee Task Management** - Assign and monitor employee tasks
- **Meeting Preparation** - Track action items from meetings

## 🔒 Security Features

- **Password Hashing** - Bcrypt encryption for secure storage
- **CSRF Protection** - Prevents cross-site request forgery attacks
- **SQL Injection Prevention** - Prepared statements for database queries
- **XSS Protection** - Input sanitization and output escaping
- **Session Security** - Secure session management and regeneration
- **Input Validation** - Comprehensive form validation and sanitization

## 🌟 Performance Features

- **Responsive Design** - Optimized for all screen sizes
- **Fast Loading** - Optimized CSS and JavaScript
- **Efficient Queries** - Indexed database for quick searches
- **Caching Ready** - Structure supports future caching implementation
- **Mobile Optimized** - Touch-friendly interface for mobile devices

---

# 📄 License

**License for RiverTheme**

RiverTheme makes this project available for demo, instructional, and personal use. You can ask for or buy a license from [RiverTheme.com](https://RiverTheme.com) if you want a Pro website, sophisticated features, or expert setup and assistance. A Pro license is needed for production deployments, customizations, and commercial use.

**Disclaimer**

The free version is offered "as is" with no warranty and might not function on all devices or browsers. It might also have some coding or security flaws. For additional information or to get a Pro license, please get in touch with [RiverTheme.com](https://RiverTheme.com).

---
