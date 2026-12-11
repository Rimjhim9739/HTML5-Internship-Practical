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
