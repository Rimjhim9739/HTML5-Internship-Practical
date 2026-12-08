## Week 3 - Day 1: PHP Fundamentals

### Project: PHP Basics

**Description:** Practised PHP fundamentals and built server-side scripts demonstrating PHP programming concepts, form handling and session management.

### Features
- Demonstrated PHP variables and data types.
- Used indexed and associative arrays.
- Implemented conditional statements and loops.
- Created reusable PHP functions with parameters and return values.
- Built a student registration form using POST.
- Implemented server-side validation for name, email and course.
- Used htmlspecialchars() to prevent XSS when displaying user input.
- Implemented PHP sessions using $_SESSION.
- Used $_GET to handle session logout.

### Technologies Used
- PHP 8.5.13
- HTML5
- Visual Studio Code

### Testing
- Checked all four PHP files using php -l.
- Confirmed no PHP syntax errors.
- Tested the registration form in the browser.
- Tested session creation and logout functionality.

### CIA Learning
**Planned query:**
"What PHP security vulnerabilities should every beginner developer know and prevent?"

**Action:** Pending until CIA becomes available.

**Career Tab:** PHP Fundamentals skill exploration pending CIA availability.

### GitHub
- Branch: feature/week-3-day-1
- Deliverable: php_basics/
- Commit: Pending

### Learning Outcomes
- Understood PHP syntax, variables, arrays and functions.
- Practised loops and conditional statements.
- Learned server-side form processing and validation.
- Practised input sanitisation and XSS prevention.
- Understood PHP sessions and GET/POST superglobals.
- Practised PHP development using the local PHP server.

## Week 3 - Day 2: Laravel Basics

### Project: Laravel Basics

**Description:** Installed and configured Laravel and built a multi-page website demonstrating routing, controllers, Blade templating and form validation.

### Features
- Installed Laravel 13 using Composer.
- Configured the local development environment using `.env`.
- Configured SQLite for local database development.
- Created five GET/POST routes.
- Created PageController and ContactController.
- Built reusable Blade layouts using @extends, @section and @yield.
- Used @include to create a reusable navigation bar.
- Passed controller data to views using compact().
- Built Home, About, Services and Contact pages.
- Implemented contact form submission and server-side validation.
- Displayed a success page after successful form submission.

### Technologies Used
- PHP 8.5.13
- Laravel 13.45.0
- Composer 2.11.3
- SQLite
- HTML5
- CSS3

### Testing
- Verified all five application routes using php artisan route:list.
- Checked both controllers using php -l.
- Tested the website in the browser.
- Tested contact form submission successfully.
- Verified validation errors for empty form fields.
- Confirmed successful form submission displays the submitted name.
- Verified sensitive and generated files are ignored by Git.

### CIA Learning
**Planned query:**
"What makes Laravel the most popular PHP framework and what are its key advantages?"

**Action:** CIA platform unavailable. Independent learning notes:
- Laravel provides expressive syntax and an MVC architecture.
- It offers routing, middleware and Blade templating.
- Eloquent ORM simplifies database operations.
- Built-in validation and security features improve development.
- Its documentation, ecosystem and developer community support productivity.

**Career Tab:** Laravel Basics skill exploration pending CIA availability.

### GitHub
- Branch: feature/week-3-day-2
- Deliverable: laravel_basics/
- Commit: Pending

### Learning Outcomes
- Understood Laravel installation and configuration.
- Learned how to define GET and POST routes.
- Practised controller creation and methods.
- Understood Blade layouts and reusable components.
- Learned how to pass data from controllers to views using compact().
- Practised form submission and server-side validation.
- Understood basic Laravel project structure and Git ignore rules.
