=================================================================
                  SmartTrade - Installation Guide
=================================================================

PROJECT INFORMATION
-------------------
Name: SmartTrade
Version: 1.0.0
Description: Advanced Trading Setup & Plan Management System
Tech Stack: PHP 8.3+, MySQL, Tailwind CSS, MVC Architecture
Author: Development Team
License: MIT

=================================================================
SYSTEM REQUIREMENTS
=================================================================

1. PHP 8.3 or higher
   - Extensions: pdo_mysql, mbstring, json, openssl

2. MySQL 5.7 or higher (or MariaDB 10.2+)

3. Composer (PHP Dependency Manager)
   - Download from: https://getcomposer.org/download/

4. Git (Optional, but recommended)
   - Download from: https://git-scm.com/download/

5. Laragon (Recommended for local development)
   - Download from: https://laragon.org/download/

=================================================================
INSTALLATION STEPS
=================================================================

STEP 1: Extract Project Files
-------------------------------
1. Extract the smarttrade-1.0.0.zip file to your desired location
2. Navigate to the extracted folder:
   cd smarttrade

STEP 2: Install Dependencies
------------------------------
1. Open terminal/command prompt in the project root
2. Run Composer to install PHP dependencies:
   composer install

3. If composer.lock exists, use:
   composer install --no-dev

STEP 3: Configure Environment
------------------------------
1. Copy the .env.example file to .env:
   Windows: copy .env.example .env
   Linux/Mac: cp .env.example .env

2. Edit the .env file with your configuration:
   
   APP_NAME=SmartTrade
   APP_ENV=local
   APP_DEBUG=true
   APP_URL=http://localhost:8000
   
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=smarttrade
   DB_USERNAME=root
   DB_PASSWORD=                    (Leave empty for local dev with no password)
   
   MAIL_DRIVER=smtp
   MAIL_HOST=smtp.mailtrap.io      (Use Mailtrap for testing)
   MAIL_PORT=465
   MAIL_USERNAME=your_username
   MAIL_PASSWORD=your_password
   MAIL_FROM_ADDRESS=noreply@smarttrade.local
   
   SESSION_DRIVER=file
   SESSION_LIFETIME=120
   
   JWT_SECRET=your-secret-key-here-change-in-production

STEP 4: Create Database
------------------------
1. Open your MySQL client (MySQL Workbench, phpMyAdmin, or CLI)
2. Create a new database:
   CREATE DATABASE smarttrade;

3. Run migrations (create tables):
   - If using CLI tool: php migrations
   - Or manually run SQL files in app/Database/Migrations/ folder

STEP 5: Set Permissions (Linux/Mac Only)
-----------------------------------------
1. Make storage folder writable:
   chmod -R 755 storage/
   chmod -R 755 storage/logs
   chmod -R 755 storage/uploads

STEP 6: Start Development Server
---------------------------------

OPTION A: Using PHP Built-in Server
1. Open terminal in project root
2. Run:
   php -S localhost:8000 -t public

3. Access application at: http://localhost:8000

OPTION B: Using Laragon
1. Place the project folder in: C:\laragon\www\smarttrade
2. Start Laragon
3. Right-click on project → Open in Browser
4. URL will be: http://smarttrade.local

OPTION C: Using Apache/Nginx
1. Configure virtual host to point to /public directory
2. Ensure .htaccess is enabled (Apache)
3. Clear browser cache and access the site

STEP 7: First Time Setup
------------------------
1. Register a new account:
   - Go to http://localhost:8000/auth/register
   - Fill in email, password, and name
   - Click Register

2. Login with your credentials:
   - Go to http://localhost:8000/auth/login
   - Enter email and password

3. Dashboard will appear after login

=================================================================
DIRECTORY STRUCTURE
=================================================================

smarttrade/
├── public/                 # Web root - only this is accessible
│   ├── index.php          # Application entry point
│   ├── css/               # CSS stylesheets
│   └── js/                # JavaScript files
│
├── app/                   # Application code (MVC)
│   ├── Controllers/       # Request handlers
│   ├── Models/            # Database models
│   ├── Middleware/        # Request filters (Auth, CSRF, etc)
│   ├── Services/          # Business logic
│   ├── Database/          # Database configuration & migrations
│   └── Helpers/           # Utility functions
│
├── views/                 # HTML templates
│   ├── layouts/           # Master layouts
│   ├── auth/              # Authentication pages
│   ├── setup/             # Setup module pages
│   ├── market/            # Market overview pages
│   ├── plan/              # Plan management pages
│   ├── position/          # Position tracking pages
│   ├── journal/           # Trading journal pages
│   ├── analysis/          # Analytics dashboard
│   └── components/        # Reusable components
│
├── config/                # Configuration files
│   ├── app.php            # App configuration
│   ├── database.php       # Database settings
│   └── routes.php         # Route definitions
│
├── storage/               # Writable directories
│   ├── logs/              # Application logs
│   └── uploads/           # User uploads
│
├── tests/                 # Test files
│   ├── Feature/           # Feature tests
│   └── Unit/              # Unit tests
│
├── vendor/                # Composer packages (auto-generated)
├── .env                   # Environment configuration (DO NOT COMMIT)
├── .env.example          # Environment template (commit this)
├── .gitignore            # Git ignore file
├── composer.json         # Composer configuration
├── composer.lock         # Composer lock file
└── README.md             # Project documentation

=================================================================
MODULES OVERVIEW
=================================================================

1. AUTHENTICATION MODULE
   - User Registration & Login
   - Password Reset & Recovery
   - Session Management
   - IP-based Throttling
   - CSRF Protection
   Routes: /auth/*

2. SETUP MODULE
   - Create & Manage Trading Setups
   - Setup Templates
   - Watchlist Management
   - Hot Stocks & Trending Data
   Routes: /setup/*

3. MARKET OVERVIEW MODULE
   - Global Market Snapshot
   - Indices & Commodities
   - Trend Analysis
   - Sector Strength Analysis
   Routes: /market/*

4. PLAN MODULE
   - Create Trading Plans
   - Entry/Exit Rules
   - Risk Management
   - Plan Event Logging
   Routes: /plan/*

5. POSITION MODULE
   - Track Open Positions
   - Partial Close Options
   - Position Adjustments
   - Event Logging
   Routes: /position/*

6. JOURNAL MODULE
   - Auto-journaling from Positions
   - Trade Analysis & Tagging
   - Performance Metrics
   Routes: /journal/*

7. ANALYSIS MODULE
   - Performance Dashboard
   - Pattern Recognition
   - Custom Analytics
   - Metrics & Statistics
   Routes: /analysis/*

=================================================================
IMPORTANT CONFIGURATION NOTES
=================================================================

DATABASE SETUP
- Create your database BEFORE running the application
- Default connection in .env assumes local MySQL on port 3306
- Update DB credentials if using different setup

ENVIRONMENT VARIABLES
- Never commit .env file to Git
- Always use .env.example as template
- Change JWT_SECRET in production
- Set APP_ENV=production in live environment

CSRF PROTECTION
- All forms include CSRF tokens automatically
- Validate tokens in all POST/PUT/DELETE requests
- Middleware handles token verification

SECURITY
- Enable HTTPS in production
- Use strong passwords (min 8 characters)
- Keep dependencies updated: composer update
- Review logs in storage/logs/ for errors

DARK MODE
- Toggle in top navigation
- Preference saved in browser localStorage
- All components support both light & dark themes

=================================================================
TROUBLESHOOTING
=================================================================

ISSUE: "Class not found" errors
SOLUTION: Run `composer dump-autoload`

ISSUE: Database connection failed
SOLUTION: 
1. Verify MySQL is running
2. Check DB credentials in .env
3. Ensure database exists: CREATE DATABASE smarttrade;

ISSUE: Permission denied on storage folder
SOLUTION: chmod -R 755 storage/ (Linux/Mac)

ISSUE: 404 errors on routes
SOLUTION:
1. Check .htaccess in public folder
2. Verify routes.php configuration
3. Clear browser cache

ISSUE: CSRF token validation failed
SOLUTION:
1. Clear browser cookies & cache
2. Check session_start() is called
3. Verify _token field in forms

ISSUE: Dark mode not working
SOLUTION:
1. Clear localStorage: localStorage.clear()
2. Enable JavaScript in browser
3. Check browser console for errors

=================================================================
DEVELOPMENT GUIDELINES
=================================================================

CODE STRUCTURE
- Follow PSR-4 autoloading standards
- Use namespaces consistently
- Controllers: handles requests
- Models: database interactions
- Services: business logic
- Middleware: request filtering

GIT WORKFLOW
1. Create feature branch: git checkout -b feature/module-name
2. Commit changes: git commit -m "Description"
3. Push: git push origin feature/module-name
4. Create pull request for review

NAMING CONVENTIONS
- Classes: PascalCase (UserController)
- Methods: camelCase (getUserById)
- Functions: snake_case (get_user_by_id)
- Variables: camelCase (userName)
- Constants: UPPER_CASE (MAX_ATTEMPTS)
- Tables: snake_case plural (users, trading_plans)

DATABASE
- Use migrations for schema changes
- Always add timestamps to tables
- Use soft deletes where appropriate
- Maintain referential integrity

TESTING
- Write tests for critical functionality
- Run: composer test
- Aim for >80% code coverage

=================================================================
DEPLOYMENT CHECKLIST
=================================================================

Before going to production:

[ ] Change APP_ENV to "production" in .env
[ ] Set APP_DEBUG to "false"
[ ] Generate strong JWT_SECRET
[ ] Update DATABASE credentials
[ ] Configure email service (SMTP)
[ ] Set file permissions (755)
[ ] Enable HTTPS/SSL certificate
[ ] Configure proper logging
[ ] Backup database setup
[ ] Test all modules thoroughly
[ ] Set up automated backups
[ ] Configure error monitoring
[ ] Update security headers
[ ] Remove .env from version control

=================================================================
SUPPORT & DOCUMENTATION
=================================================================

For additional help:
- Check view files in /views for examples
- Review /config/routes.php for route definitions
- See /app/Services for business logic examples
- Check /tests for testing examples

Documentation:
- PHP: https://www.php.net/docs.php
- Tailwind: https://tailwindcss.com/docs
- MySQL: https://dev.mysql.com/doc/

=================================================================
VERSION HISTORY
=================================================================

v1.0.0 - Initial Release
- Core MVC Architecture
- Authentication Module
- Setup Management
- Market Overview
- Plan Management
- Position Tracking
- Trading Journal
- Analysis Dashboard
- Dark/Light Theme Toggle
- CSRF Protection
- Responsive Design

=================================================================
LICENSE
=================================================================

SmartTrade is licensed under the MIT License. See LICENSE file
for details.

=================================================================
CONTACT
=================================================================

For support or inquiries, contact the development team.

=================================================================
Last Updated: November 2025
=================================================================