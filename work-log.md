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

CIA Platform Status: The AI feature was temporarily unavailable during the work session. I completed the assigned Laravel MVC Task Management CRUD implementation, tested all CRUD operations, and pushed the changes to GitHub through a feature branch. The Pull Request has been created. CIA work-log submission is pending platform availability.
---

## Week 3 â€“ Day 3: Laravel MVC Task Management CRUD
**Date:** 9 December 2026

### Work Completed
- Implemented Task Management using Laravel MVC architecture.
- Created TaskController with all CRUD operations.
- Created Task and Category models.
- Established the relationship between Tasks and Categories.
- Created database migrations for tasks and categories.
- Developed reusable Blade views for task management.
- Implemented Laravel resource routes.
- Added task validation and category selection.

### Technologies Used
- PHP
- Laravel 13
- SQLite
- Blade Templates
- HTML5
- CSS3

### Testing
- Successfully tested Create, Read, Update and Delete operations.
- Verified all 7 task routes using php artisan route:list.
- Verified all 6 database migrations using php artisan migrate:status.
- Tested task creation, editing, viewing and deletion in the browser.

### CIA Learning
**Planned activity:** Explore Laravel MVC architecture and CRUD implementation.

**Action:** Interacted with the CIA AI chatbot and studied Laravel database integration, migrations, Eloquent relationships, factories, seeders, and database queries through practical examples.

### GitHub
- Branch: feature/week-3-day-3
- Deliverable: laravel_basics/
- Commit: de3b1c6
- Commit Message: Complete Laravel MVC task management CRUD
- Pull Request: Created and awaiting review.

### Learning Outcomes
- Understood Laravel MVC architecture.
- Learned to implement resource controllers.
- Practised database migrations and Eloquent relationships.
- Learned to build reusable Blade templates.
- Implemented complete CRUD functionality.
- Practised Git branching, committing and pushing changes.

### Platform Status
CIA AI was temporarily unavailable. Development work, testing, GitHub commit and Pull Request creation were completed. CIA task update is pending platform availability.


## Week 3 â€“ Day 4: Database Integration

### Tasks Completed
- Created Posts and Comments tables using Laravel migrations.
- Added a foreign key connecting comments to posts.
- Implemented Eloquent hasMany() and belongsTo() relationships.
- Created PostFactory and CommentFactory.
- Implemented PostCommentSeeder for sample data generation.
- Generated and verified 10 posts and 10 comments.
- Tested Eloquent queries using where(), orderBy(), with() and withCount().

### Technologies Used
- PHP
- Laravel 13
- SQLite
- Eloquent ORM
- Laravel Factories and Seeders

### Testing
- Verified database migrations.
- Verified 20 sample records (10 posts and 10 comments).
- Tested Post and Comment relationships.
- Successfully tested Eloquent filtering, sorting and eager loading.

### CIA Learning
**Planned activity:** Learn Laravel database integration, Eloquent relationships, factories, seeders and queries.

**Action:** Interacted with the CIA AI chatbot and studied Laravel database integration, migrations, Eloquent relationships, factories, seeders, and database queries through practical examples.

### Learning Outcomes
- Understood Laravel database migrations.
- Learned one-to-many Eloquent relationships.
- Practised generating sample data with factories and seeders.
- Learned Eloquent filtering, sorting and eager loading.
- Improved understanding of database integration.

### Platform Status
CIA AI chatbot learning activity completed. Development, implementation, and testing were also completed.

## Day 5 â€” Friday
**Week 3 â€” Day 5: Laravel CRUD Application**
**Date:** 11 December 2026

### What did you work on today?
- Developed a complete Laravel Blog CRUD application with Create, Read, Update, and Delete functionality.
- Implemented resource routes and PostController methods.
- Created Form Request validation for storing and updating posts.
- Added required, minimum, maximum, and unique validation rules.
- Displayed validation errors using Blade `@error` directives.
- Implemented pagination using Laravel's `paginate()` method.
- Added CSRF protection to forms.
- Created Blade views for listing, creating, viewing, editing, and deleting posts.
- Captured application screenshots and updated the README with setup instructions and project documentation.
- Completed the CIA AI learning activity on security best practices for Laravel CRUD applications.

### Tools / Technologies Used
PHP, Laravel 13, SQLite, Blade, Eloquent ORM, HTML, CSS, VS Code, PowerShell, Git, GitHub, CIA AI

### Challenges / Blockers
- Resolved Blade template formatting and PHP file syntax issues.
- Fixed application loading issues and verified CRUD operations.
- Tested form validation, including required fields, minimum and maximum lengths, and duplicate titles.
- No outstanding blockers.

### Testing & GitHub
- Successfully tested Create, Read, Update, and Delete operations.
- Verified form validation and pagination.
- Ran `php artisan test` successfully (2 tests passed).
- Committed and pushed changes to `feature/week-3-day-5`.
- Created a Pull Request and updated it with the final README security notes.

### CIA Learning Activity
Studied CSRF protection, input validation, SQL injection prevention, authentication, authorization, password security, database security, and XSS prevention.
---

## Week 4 - Day 1: Laravel Authentication

**Date:** 14 December 2026

### Description
Implemented Laravel authentication using Laravel Breeze. Added user registration, login, logout, email verification, password reset and profile management functionality. Added phone number validation and database migration while preserving the existing application routes and features.

### Tasks Completed
- Installed and configured Laravel Breeze.
- Implemented user registration with name, phone number, email and password.
- Added login and logout functionality.
- Implemented email verification and password reset.
- Created protected dashboard and profile routes.
- Added profile editing, password updating and account deletion.
- Added phone number validation and database migration.
- Completed the CIA AI chatbot learning activity.

### Tools Used
PHP 8.5.13, Laravel 13.45.0, Laravel Breeze 2.4.3, SQLite, Blade, Tailwind CSS 3, Vite 8.4.3, PHPUnit, Composer, npm, VS Code, PowerShell, Git, GitHub, CIA AI

### Challenges / Blockers
- Integrated Breeze while preserving existing routes and layouts.
- Added phone number support to the existing User model.
- Fixed registration test and profile deletion route issues.
- Resolved frontend dependency configuration.
- No outstanding blockers.

### Testing
- All 25 automated tests passed.
- Vite production build completed successfully.
- Verified authentication and profile functionality.

### GitHub
- Branch: `feature/week-4-day-1`
- Commit: `5eced56`
- Changes pushed successfully.
- Pull Request created and submitted for review.

### Learning Outcomes
- Understood Laravel authentication scaffolding.
- Learned registration, login and logout workflows.
- Practised email verification and password reset.
- Understood authentication middleware and protected routes.
- Learned profile management and account deletion.

### Status
Completed. Pull Request submitted and awaiting review.
---

## Week 4 - Day 2: API Integration

### Work Completed
- Created RESTful API endpoints for post management using Laravel API resource routes.
- Implemented GET, POST, PUT, PATCH and DELETE operations.
- Created PostResource for structured JSON responses.
- Added request validation and appropriate HTTP status codes.
- Integrated Laravel Sanctum token-based authentication.
- Implemented a protected authenticated-user endpoint.
- Configured CORS for API routes.
- Built a frontend using HTML, CSS and JavaScript Fetch API.
- Integrated frontend post listing, creation, editing and deletion.
- Documented API endpoints and authentication in the Laravel README.

### Tools Used
PHP 8.5.13, Laravel 13.46.0, Laravel Sanctum 4.5.0, SQLite, Blade, HTML5, CSS3, JavaScript Fetch API, Composer, PHPUnit, VS Code, PowerShell, Git, GitHub

### Challenges / Blockers
- Configured Sanctum token authentication.
- Resolved PHP namespace formatting issues.
- Configured CORS for API requests.
- Integrated frontend requests with Laravel API endpoints.
- No outstanding technical blockers.

### Testing
- All 25 automated tests passed.
- Verified API CRUD operations.
- Verified frontend GET, POST, PUT and DELETE operations.
- Verified Sanctum token generation and protected route access.
- Verified API response codes.

### Learning Outcomes
- Understood REST API architecture and HTTP methods.
- Learned Laravel API Resources and JSON responses.
- Practised token-based authentication using Sanctum.
- Understood CORS configuration and HTTP status codes.
- Learned frontend-backend integration using JavaScript Fetch API.

### Status
Technical implementation and testing completed. CIA AI chatbot was unavailable during this session; learning activity remains pending. GitHub submission pending.
---

## Week 4 - Day 3: Laravel Deployment

### Work Completed
- Created `.env.production.example` with production environment settings.
- Configured production template with `APP_ENV=production` and `APP_DEBUG=false`.
- Resolved duplicate route names between web and API post resources.
- Successfully cleared and generated Laravel optimization caches.
- Added a shared hosting deployment checklist to the Laravel README.
- Verified 50 registered application routes.

### Tools Used
PHP 8.5.13, Laravel 13.46.0, SQLite, Composer, PHPUnit, VS Code, PowerShell, Git, GitHub

### Challenges / Blockers
- Resolved duplicate route names affecting route caching.
- Cleared cached configuration to resolve test environment issues.
- Actual hosting deployment requires hosting account and domain access.

### Testing
- All 25 automated tests passed.
- 61 assertions passed.
- Route registration verified using `php artisan route:list`.
- Laravel optimization commands completed successfully.

### Learning Outcomes
- Learned production environment configuration.
- Understood Laravel configuration, route and view caching.
- Learned shared hosting deployment structure and file permissions.
- Understood the importance of protecting production environment credentials.

### Status
Local deployment preparation and documentation completed. Actual hosting deployment and live URL verification pending.
## Week 4 - Day 5: Full Stack Capstone

### Tasks Completed
- Reviewed the existing Laravel full-stack application.
- Verified user authentication and post CRUD functionality.
- Verified REST API endpoints for post management.
- Verified Sanctum token generation and protected API access.
- Verified the Post–Comment one-to-many database relationship.
- Improved mobile responsiveness by implementing a hamburger navigation menu using Alpine.js.
- Added responsive CSS styling for mobile and desktop layouts.
- Updated the Laravel application layout to load the JavaScript bundle using Vite.
- Created `capstone_notes.md` with project presentation notes.
- Updated the project README with capstone features and technical details.

### Testing Results
- Existing feature tests cover homepage loading, registration, login, post creation, and post deletion.
- Full test suite: 30 tests passed.
- Vite production build completed successfully.
- Mobile navigation manually verified in browser device emulation.

### GitHub
- Branch: `feature/week-4-day-5`
- Capstone changes prepared for commit and push.

### Deployment
- Live deployment URL: Pending verification.

### CIA Learning Activity
- CIA README review: Pending.
- Career tab search: Full Stack Capstone (pending).
- CIA insights: To be added after completing the activity.

### CIA README Review – Developer Portfolio Insights

The capstone README demonstrates practical full-stack Laravel development skills.

**Key strengths identified:**
- Laravel authentication and CRUD functionality.
- REST API development with Sanctum authentication.
- Eloquent ORM and Post–Comment database relationships.
- Frontend integration using Blade, JavaScript, and Alpine.js.
- Responsive mobile navigation and desktop layouts.
- Automated testing with 30 passing tests.
- Production asset compilation using Vite.

**Recommended README improvements:**
1. Add clear screenshots of the homepage, dashboard, post management, and mobile navigation.
2. Include a project architecture overview.
3. Document database relationships and API request examples.
4. Explain installation and local setup instructions.
5. Add a verified live deployment link when hosting is completed.
6. Include testing instructions and sample test results.
7. Highlight the technical skills demonstrated in a dedicated section.

**Portfolio improvement:** Present the project as a full-stack Laravel application and clearly explain the technologies, implementation decisions, and practical development skills demonstrated.

**Note:** These are prepared review insights, not feedback generated by a completed CIA AI review.
### Live Deployment

- **Platform:** Render
- **Live Demo:** https://html5-internship-practical.onrender.com
- **Status:** Successfully deployed and accessible.
- **Verification:** Homepage, navigation, responsive layout, and CSS styling verified on the live deployment.

## Week 4 – Day 6: CI/CD with GitHub Actions & Docker

### Work Description
- Created a multi-stage Dockerfile using Node.js 22 and PHP 8.4.
- Configured Docker Compose with PostgreSQL.
- Added PostgreSQL support to the Laravel application.
- Implemented GitHub Actions for automated testing.
- Configured automatic Docker image building and publishing.
- Added Docker Hub credentials using GitHub repository secrets.
- Successfully deployed the Dockerized application on Render.
- Verified the live application.

### Submission Links

1. **GitHub Repository:** https://github.com/Rimjhim9739/HTML5-Internship-Practical
2. **GitHub Actions:** https://github.com/Rimjhim9739/HTML5-Internship-Practical/actions
3. **Docker Hub:** https://hub.docker.com/r/rimjhiimm/laravel-internship
4. **Pull Requests:** https://github.com/Rimjhim9739/HTML5-Internship-Practical/pulls
5. **Render Live URL:** [Paste your actual public Render URL here]

### Outcome
Successfully implemented CI/CD automation, Docker image publishing, PostgreSQL configuration, and live deployment.