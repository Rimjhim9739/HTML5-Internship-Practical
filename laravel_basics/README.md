# Laravel Basics – Full Stack Development Internship

A Laravel application developed as part of the Full Stack Development Internship at Cynaris.

## Project Overview

This project demonstrates Laravel fundamentals, database integration, MVC architecture, Eloquent ORM, and a complete Blog CRUD application.

## Technologies Used

- PHP 8.5
- Laravel 13
- SQLite
- Blade Templates
- Eloquent ORM
- HTML5 and CSS3
- Git and GitHub

---

## Week 3 – Day 4: Database Integration

### Implemented Features

- Created Posts and Comments database tables using Laravel migrations.
- Added a foreign key relationship between comments and posts.
- Implemented Eloquent `hasMany()` and `belongsTo()` relationships.
- Created PostFactory and CommentFactory.
- Added PostCommentSeeder to generate sample records.
- Seeded 10 posts and 10 comments.
- Tested Eloquent queries using `where()`, `orderBy()`, `with()`, and `withCount()`.

### Database Structure

**Posts**
- id
- title
- body
- timestamps

**Comments**
- id
- post_id
- author
- body
- timestamps

### Verification

- Posts: 10
- Comments: 10
- Total sample records: 20
- Database migrations and Eloquent relationships verified successfully.

---

## Week 3 – Day 5: Laravel CRUD Application

### Implemented Features

- Created a complete Blog CRUD application.
- Implemented Create, Read, Update, and Delete operations for blog posts.
- Used Laravel resource routes and PostController.
- Created Blade views for listing, creating, viewing, and editing posts.
- Implemented Form Request validation using StorePostRequest and UpdatePostRequest.
- Added required, minimum length, maximum length, and unique title validation.
- Displayed validation messages using Blade `@error` directives.
- Implemented pagination using `paginate(5)`.
- Added CSRF protection using `@csrf`.
- Used method spoofing with `@method('PUT')` and `@method('DELETE')`.

### Validation Rules

| Field | Validation |
|---|---|
| Title | Required, string, min 3, max 255, unique |
| Body | Required, string, min 10, max 10000 |

### Testing and Verification

- Create, Read, Update, and Delete operations tested successfully.
- Required field validation passed.
- Minimum character validation passed.
- Maximum character validation passed.
- Duplicate title validation passed.
- Valid post submission passed.
- Pagination verified successfully.

### Run the Application

```bash
php artisan serve
```

Open `http://127.0.0.1:8000/posts` in your browser.

### Run Tests

```bash
php artisan test
```

---

## Project Structure

- `app/Models` – Eloquent models.
- `app/Http/Controllers` – Application controllers.
- `app/Http/Requests` – Form Request validation.
- `database/migrations` – Database migrations.
- `database/factories` – Model factories.
- `database/seeders` – Database seeders.
- `resources/views` – Blade templates.
- `routes/web.php` – Web application routes.

## License

This project is developed for internship learning and educational purposes.
## CIA Learning Activity – Laravel Security Best Practices

As part of the Week 3 Day 5 learning activity, I explored security best practices for Laravel CRUD applications.

### Key Learnings

1. **CSRF Protection:** Use `@csrf` in forms to protect against cross-site request forgery.
2. **Input Validation:** Use Laravel Form Request classes to validate user input on the server.
3. **SQL Injection Prevention:** Use Eloquent ORM and parameter binding instead of unsafe SQL string concatenation.
4. **Authentication:** Protect application routes using authentication middleware.
5. **Authorization:** Use Laravel Policies and Gates to control user permissions.
6. **Password Security:** Store passwords using secure hashing algorithms such as bcrypt or Argon2.
7. **Database Security:** Protect against mass assignment using `$fillable` or `$guarded`, and keep database credentials in environment variables.
8. **XSS Prevention:** Use Blade's escaped output syntax `{{ }}` to prevent unsafe HTML and JavaScript injection.

### Application of Learnings

The CRUD application uses:
- CSRF tokens in forms.
- Form Request validation for creating and updating posts.
- Eloquent ORM for database operations.
- `$fillable` to protect against mass assignment.
- Blade escaped output to help prevent XSS.

Authentication, authorization policies, password security, and additional production hardening were explored as further security practices and are not claimed as implemented features.

**Learning Outcome:** Improved understanding of securing Laravel CRUD applications and protecting user input, database operations, and application data.
---

## Week 4 - Day 2: API Integration

### Implemented Features
- Created Laravel REST API endpoints for posts.
- Implemented GET, POST, PUT, PATCH, and DELETE operations.
- Created PostResource for JSON responses.
- Added request validation.
- Integrated Laravel Sanctum token authentication.
- Added protected user endpoint.
- Configured CORS for API routes.
- Integrated frontend using JavaScript Fetch API.
- Implemented frontend post listing, creation, editing, and deletion.

### API Endpoints

| Method | Endpoint | Description |
|---|---|---|
| GET | /api/posts | List posts |
| POST | /api/posts | Create post |
| GET | /api/posts/{post} | View post |
| PUT/PATCH | /api/posts/{post} | Update post |
| DELETE | /api/posts/{post} | Delete post |
| POST | /api/token | Generate authentication token |
| GET | /api/user | Get authenticated user |

### Authentication
Sanctum generates bearer tokens through the /api/token endpoint. The protected /api/user endpoint requires an Authorization Bearer token.

### Frontend
Frontend URL: http://127.0.0.1:8001/api-demo

The frontend uses JavaScript Fetch API to perform CRUD operations.

### CORS
Configured API CORS settings in config/cors.php. Wildcard origins are currently intended for local development.

### Testing
- Verified all CRUD API operations.
- Tested frontend GET, POST, PUT, and DELETE operations.
- Verified Sanctum token generation and protected route access.
- Verified HTTP response codes including 200, 201, 401, and 404.

### Learning Outcome
Learned REST API design, Laravel API resources, Sanctum authentication, CORS configuration, HTTP status codes, and frontend-backend integration.

---

## Week 4 - Day 3: Laravel Deployment

### Production Configuration
- Created `.env.production.example` with production environment settings.
- Set `APP_ENV=production` and `APP_DEBUG=false` in the template.
- Production `APP_KEY`, HTTPS `APP_URL`, and database credentials must be configured on the hosting server.
- The actual `.env` file must never be committed.

### Deployment Checklist
1. Upload the Laravel application using FTP or SSH.
2. Point the domain document root to Laravel's `public` directory.
3. Configure the production environment and database.
4. Run database migrations.
5. Ensure `storage` and `bootstrap/cache` are writable.
6. Use 755 directory and 644 file permissions where supported.
7. Enable HTTPS and verify live routes.

### Laravel Optimization
- `php artisan optimize:clear`
- `php artisan config:cache`
- `php artisan route:cache`
- `php artisan view:cache`
- `php artisan optimize`

### Verification
- 50 routes registered successfully.
- 25 automated tests passed with 61 assertions.
- Local Laravel optimization completed successfully.
- Actual hosting deployment and live URL verification remain pending.

### Learning Outcome
Learned production configuration, Laravel optimization, route caching, deployment structure, file permissions, and shared hosting deployment practices.
---

## Week 4 - Day 5: Full Stack Capstone

### Project Overview
Laravel Basics is a full-stack web application demonstrating backend development, frontend integration, database management, authentication, and REST API functionality.

### Technology Stack
- PHP 8.5
- Laravel 13
- SQLite
- HTML5 and CSS3
- Blade Templates
- Alpine.js
- JavaScript Fetch API
- Laravel Sanctum
- Vite
- PHPUnit

### Key Features
- User registration and authentication.
- Complete post CRUD operations.
- Form validation and error handling.
- One-to-many Post and Comment relationship.
- REST API with CRUD endpoints.
- Sanctum API token authentication.
- Protected API routes.
- Responsive mobile navigation using Alpine.js.
- Responsive CSS media queries.

### Testing
- Five feature tests covering homepage, registration, login, post creation, and post deletion.
- Full automated test suite: 30 tests passed.
- Vite production build completed successfully.

### Responsive Design
- Mobile hamburger navigation.
- Expandable navigation links.
- Desktop and mobile layout support.
- Verified using browser device emulation.

### Project Verification
- Laravel application runs locally.
- REST API routes registered.
- Database relationships implemented.
- Production frontend assets built successfully.

### Deployment
Live deployment URL: Pending verification.

### Learning Outcome
Applied full-stack development concepts through Laravel authentication, CRUD operations, Eloquent relationships, REST API development, automated testing, and responsive frontend implementation.
