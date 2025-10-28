# SwiftTix - Ticket Management System (Twig/PHP Version)

A robust ticket management web application built with PHP and Twig templating engine, providing seamless user experience for ticket creation, tracking, and management.

## 🚀 Frameworks and Technologies Used

- **PHP 8.x** - Server-side scripting language
- **Twig 3.x** - Modern template engine for PHP
- **Apache Web Server** - Web server software
- **Sessions** - PHP session management for authentication
- **CSS3** - Custom styling with CSS variables

## 📋 Setup and Execution

### Prerequisites
- PHP 7.4 or higher
- Web server with PHP support (Apache, Nginx, or PHP built-in server)
- Composer (for dependency management)

### Installation Steps

1. **Upload project files to your web server**
   - Upload all files to your web server's document root (usually `public_html`, `htdocs`, or `www`)

2. **File structure should be:**
   ```
   your-server-root/
   ├── index.php
   ├── .htaccess
   ├── composer.json
   ├── vendor/ (Twig dependencies)
   └── src/
       ├── pages/ (PHP view files)
       └── assets/css/style.css
   ```

3. **For local development:**
   ```bash
   # Start PHP built-in server
   php -S localhost:8000
   ```
   Then access: `http://localhost:8000`

### No Database Required
This application uses PHP sessions for data storage, so no database setup is required.

## 🔄 Switching Between Framework Versions

This is the **Twig/PHP** version of the SwiftTix application. Other available versions:

- **React Version** - Modern JavaScript framework with component-based architecture
- **Vue Version** - Progressive JavaScript framework with reactive data binding
- **Twig/PHP Version** - Server-side rendering with PHP and Twig templating

Each version provides identical functionality and user interface while demonstrating different technological approaches.

## 🏗️ Architecture and Structure

### Application Structure
- **Front Controller**: `index.php` handles all routing and business logic
- **View Layer**: PHP files in `src/pages/` for presentation
- **Components**: Reusable UI components in `src/pages/components/`
- **Styling**: Consistent CSS in `src/assets/css/style.css`

### Key Features
- **Session-based Authentication** - Secure user authentication
- **Template Inheritance** - DRY principle with reusable layouts
- **Form Handling** - Robust form validation and processing
- **CRUD Operations** - Full Create, Read, Update, Delete functionality
- **Protected Routes** - Authentication-required pages

## ♿ Accessibility Features

- Semantic HTML structure throughout
- ARIA labels and roles for screen readers
- Keyboard navigation support
- Focus indicators for interactive elements
- Color contrast compliance
- Responsive design for various devices

## 🐛 Known Issues

- Requires web server with PHP support (not compatible with static hosting)
- Session-based data storage (data lost on session expiration)
- No persistent data storage between server restarts

## 🔐 Test User Credentials

### Pre-configured Test Account
- **Email**: `swift@gamil.com`
- **Password**: `swift123`

### Creating New Accounts
- Users can register new accounts via the Signup form
- All user data and tickets are stored in PHP sessions

## 📱 Server Requirements

- PHP 7.4 or higher
- Session support enabled
- File write permissions (for Composer dependencies)
- Web server with URL rewriting support (for clean URLs)

## 🎨 Design Consistency

- **Max Width**: 1440px centered layout
- **Color Scheme**: Green primary theme with status-based colors
- **Status Colors**: 
  - Open: Green (#41b883)
  - In Progress: Amber (#e0a82d)
  - Closed: Gray (#9ca3af)
- **Responsive Breakpoints**: Mobile (768px), Tablet (900px)
- **Wave Hero Section**: SVG wave background design
- **Decorative Elements**: Circular design elements throughout

## 🔧 Development Notes

### Template Features
- PHP-based views with simple variable injection
- Component-based architecture with includes
- Form handling with server-side validation
- Session management for state persistence

### Deployment Considerations
- Compatible with most PHP hosting providers
- No database requirements
- Session-based data storage
- File-based dependency management

---

**Built for Stage 2 Assessment** - A demonstration of consistent UI/UX across multiple frontend frameworks with identical functionality and design language, showcasing server-side rendering capabilities with PHP and Twig.
