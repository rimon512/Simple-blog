# Simple Blog Platform

A full-stack blog application built with Laravel. Users can register, log in, create posts, and leave comments.

## Tech Stack
- **Framework:** Laravel (PHP)
- **Database:** MySQL
- **Frontend:** Blade, HTML, CSS

## Features
- User Authentication (Register/Login/Logout)
- Create, Read, Update, Delete (CRUD) Posts
- Comment system on posts
- Relationship mapping (User -> Posts -> Comments)

## How to Run Locally
1. Clone the repo: `git clone https://github.com/rimon512/Simple-blog.git`
2. Install dependencies: `composer install`
3. Copy `.env.example` to `.env` and configure your MySQL database credentials.
4. Run migrations: `php artisan migrate`
5. Start the server: `php artisan serve`
