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