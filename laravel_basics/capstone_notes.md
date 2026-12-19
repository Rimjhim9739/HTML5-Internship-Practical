\# Full Stack Capstone – Presentation Notes



\## Project Overview

Laravel Basics is a full-stack web application developed using Laravel. It demonstrates authentication, post management, database relationships, REST API integration, and responsive user interfaces.



\## 1. Technology Stack

\- Backend: PHP and Laravel 13

\- Frontend: HTML5, CSS3, Blade, Alpine.js

\- Database: SQLite

\- API: Laravel REST API and Sanctum

\- Build Tool: Vite

\- Testing: PHPUnit



\## 2. Key Features

\- User registration and login.

\- Create, read, update, and delete posts.

\- Post and comment database relationships.

\- Form validation and error handling.

\- REST API endpoints for post management.

\- Sanctum API token authentication.

\- Responsive navigation for mobile and desktop.



\## 3. Database Relationships

\- One Post has many Comments.

\- One Comment belongs to one Post.

\- Laravel Eloquent ORM manages these relationships.



\## 4. Testing

\- Five feature tests covering homepage, registration, login, post creation, and post deletion.

\- Full test suite: 30 tests passed.



\## 5. Responsive UI

\- Added a mobile hamburger navigation menu.

\- Used Alpine.js to toggle navigation links.

\- Added responsive CSS media queries.

\- Verified the mobile layout in browser device emulation.



\## 6. API Endpoints

\- GET /api/posts

\- POST /api/posts

\- GET /api/posts/{post}

\- PUT/PATCH /api/posts/{post}

\- DELETE /api/posts/{post}

\- POST /api/token

\- GET /api/user (protected)



\## 7. Conclusion

This project demonstrates practical full-stack development skills, including Laravel backend development, frontend integration, database management, API development, authentication, responsive design, and automated testing.



\## 8. Deployment

Live deployment URL: Pending verification.



