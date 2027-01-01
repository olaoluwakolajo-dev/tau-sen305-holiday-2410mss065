# TAU SEN 305 – Multi-User Blog Platform

A full-stack university blog platform built with Laravel 13, MySQL, and JWT authentication. Developed for the TAU-SEN 305 Advanced Web Application Development Holiday Practical Assignment.

**GitHub Repository:**
https://github.com/olaoluwakolajo-dev/tau-sen305-holiday-2410mss065

## 1. Project Overview

TAU Blog is a multi-user blogging platform that allows registered users to create, publish, edit, and delete articles, organise posts into categories, and participate in discussions through comments.

The application provides both a browser-based interface and a RESTful API secured with JSON Web Token (JWT) authentication.

## 2. Technologies Used

- PHP 8.3
- Laravel 13
- MySQL
- Laravel Eloquent ORM
- Bootstrap 5
- Blade Templates
- JavaScript
- RESTful API
- JWT Authentication
- `php-open-source-saver/jwt-auth`
- Postman
- Git and GitHub

## 3. Main Features

### User Authentication
- User registration and login.
- Secure password hashing.
- Session-based website authentication.
- JWT-based API authentication.
- Token refresh and logout.

### Blog Management
- Create, read, update, and delete blog posts.
- Publish posts or save them as drafts.
- Assign posts to categories.
- Search and filter published articles.
- Paginated article listings.

### Categories
- Display available blog categories.
- Organise articles by category.
- Filter articles using category slugs.

### Comments
- Authenticated users can comment on published articles.
- Users can delete their own comments.
- Users cannot delete comments belonging to other users.

### Access Control
- Users can modify and delete only their own posts.
- Protected API endpoints require valid JWT tokens.
- Public endpoints remain accessible without authentication.

## 4. Installation and Setup

### Requirements

- PHP 8.3 or later.
- Composer.
- MySQL.
- Laragon or another compatible local development environment.
- Postman for API testing.

### Step 1: Clone the Repository

```bash
git clone https://github.com/olaoluwakolajo-dev/tau-sen305-holiday-2410mss065.git
cd tau-sen305-holiday-2410mss065
```

### Step 2: Install Dependencies

```bash
composer install
```

### Step 3: Configure Environment

Copy `.env.example` to `.env` and configure your database connection.

```env
APP_NAME="TAU Blog"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tau_sen305_blog
DB_USERNAME=root
DB_PASSWORD=
```

Use your own local MySQL credentials.

### Step 4: Generate Application Key

```bash
php artisan key:generate
```

### Step 5: Create the Database

Create a MySQL database named:

```text
tau_sen305_blog
```

### Step 6: Run Migrations

```bash
php artisan migrate
```

### Step 7: Seed Sample Campus Content

Run the database seeder:

```bash
php artisan db:seed
```

The campus demonstration content can also be seeded using:

```bash
php artisan db:seed --class=CampusContentSeeder
```

### Step 8: Configure JWT Authentication

The JWT package is installed through Composer.

Publish its configuration:

```bash
php artisan vendor:publish --provider="PHPOpenSourceSaver\JWTAuth\Providers\LaravelServiceProvider"
```

Generate the JWT secret:

```bash
php artisan jwt:secret
```

Keep the generated secret private in your `.env` file.

### Step 9: Start the Development Server

```bash
php artisan serve
```

Visit:

http://127.0.0.1:8000

## 5. RESTful API Documentation

All API endpoints use the following base URL:

```text
http://127.0.0.1:8000/api/v1
```

### API Health Check

| Method | Endpoint | Access |
|---|---|---|
| GET | `/health` | Public |

### Authentication Endpoints

| Method | Endpoint | Access |
|---|---|---|
| POST | `/auth/register` | Public |
| POST | `/auth/login` | Public |
| GET | `/auth/me` | JWT |
| POST | `/auth/refresh` | JWT |
| POST | `/auth/logout` | JWT |

### Category Endpoints

| Method | Endpoint | Access |
|---|---|---|
| GET | `/categories` | Public |

### Post Endpoints

| Method | Endpoint | Access |
|---|---|---|
| GET | `/posts` | Public |
| GET | `/posts/{id}` | Public |
| POST | `/posts` | JWT |
| PUT | `/posts/{post}` | JWT |
| PATCH | `/posts/{post}` | JWT |
| DELETE | `/posts/{post}` | JWT |

Post listing supports search, category filtering, and pagination.

Examples:

```text
GET /posts?search=library
GET /posts?category=academics
GET /posts?per_page=5
```

### Comment Endpoints

| Method | Endpoint | Access |
|---|---|---|
| POST | `/posts/{post}/comments` | JWT |
| DELETE | `/comments/{comment}` | JWT |

### API Authentication

Protected endpoints require a valid JWT access token.

Include the following HTTP header:

```text
Authorization: Bearer YOUR_ACCESS_TOKEN
```

Also include:

```text
Content-Type: application/json
Accept: application/json
```

## 6. Postman API Collection

The exported Postman collection is included in the project root:

```text
TAU-SEN305-Blog-API.postman_collection.json
```

Import this file into Postman to access the API requests.

The collection contains:

- Authentication requests.
- Public endpoint requests.
- Post management requests.
- Comment management requests.

Use a valid locally generated JWT token when testing protected endpoints.

## 7. Testing

The application has been manually tested using the browser and Postman.

Tests performed include:

- User registration and login.
- User authentication and profile retrieval.
- JWT token generation, refresh, and logout.
- Invalidated token rejection.
- Public category and post retrieval.
- Post search and category filtering.
- Post creation, updating, and deletion.
- Comment creation and deletion.
- Post and comment ownership protection.
- Individual post retrieval.
- Required-field validation.

## 8. Project Structure

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Web/
│   │   └── Api/
│   │       └── V1/
│   └── Resources/
│       └── Api/
│           └── V1/
├── Models/

bootstrap/
config/
database/
├── factories/
├── migrations/
└── seeders/

resources/
└── views/

routes/
├── web.php
└── api.php

tests/

TAU-SEN305-Blog-API.postman_collection.json
```

## 9. Security Notes

- Passwords are hashed before storage.
- JWT authentication protects API management endpoints.
- Users cannot modify or delete other users' posts.
- Users cannot delete comments belonging to other users.
- Environment secrets are excluded from version control.
- Never commit `.env` files or expose JWT secrets and access tokens.

For production deployment, set `APP_DEBUG=false` and use appropriate production credentials.

## 10. Author and Assignment

Developed as part of the:

**TAU-SEN 305: Advanced Web Application Development – Holiday Practical Assignment.**

Repository: [tau-sen305-holiday-2410mss065](https://github.com/olaoluwakolajo-dev/tau-sen305-holiday-2410mss065)