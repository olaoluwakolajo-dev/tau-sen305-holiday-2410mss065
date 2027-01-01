# TAU SEN 305 – Multi-User Blog Platform

A full-stack university blog platform built with Laravel 13, PHP 8.3, MySQL, and JWT authentication. Developed for the **TAU-SEN 305 Advanced Web Application Development Holiday Practical Assignment**.

**GitHub Repository:** https://github.com/olaoluwakolajo-dev/tau-sen305-holiday-2410mss065

## 1. Project Overview

TAU Blog is a multi-user blogging platform that allows registered users to create, publish, edit, and delete articles; organise posts into categories; and participate in discussions through comments.

The application provides:

- A responsive, browser-based blog interface built with Laravel Blade and Bootstrap 5.
- A RESTful API secured with JSON Web Token (JWT) authentication for protected endpoints.
- Public access to published articles and categories.
- Ownership controls for managing posts and comments.
- A premium dark university-themed interface for desktop and mobile screens.

## 2. Technologies Used

- PHP 8.3+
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
- Restrict post updates and deletion to the post owner.

### Categories

- Display available blog categories.
- Organise articles by category.
- Filter articles using category slugs.

### Comments

- Authenticated users can comment on published articles.
- Users can delete their own comments.
- Users cannot delete comments belonging to other users.

### User Interface

- Premium dark-themed university blog design.
- Responsive layouts for desktop and mobile devices.
- Dedicated article-reading pages and comment sections.
- Styled login, registration, category, create-post, and edit-post pages.

### Access Control

- Users can modify and delete only their own posts.
- Users can delete only their own comments.
- Protected API endpoints require valid JWT access tokens.
- Public API endpoints remain accessible without authentication.

## 4. Installation and Setup

### Requirements

- PHP 8.3 or later.
- Composer.
- MySQL.
- Laragon or another compatible local development environment.
- Postman (for API testing).

### Step 1: Clone the Repository

```bash
git clone https://github.com/olaoluwakolajo-dev/tau-sen305-holiday-2410mss065.git
cd tau-sen305-holiday-2410mss065
```

### Step 2: Install Dependencies

```bash
composer install
```

### Step 3: Configure the Environment

Copy `.env.example` to `.env`.

On Windows Command Prompt:

```bat
copy .env.example .env
```

On macOS, Linux, or Git Bash:

```bash
cp .env.example .env
```

Open `.env` and configure your local application and database settings. For example:

```dotenv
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

Use the database username and password configured in your own local MySQL installation. Do not commit your `.env` file or put real credentials in this README.

### Step 4: Generate the Application Key

```bash
php artisan key:generate
```

### Step 5: Create the Database

Create a MySQL database named:

```text
tau_sen305_blog
```

The database name must match `DB_DATABASE` in your `.env` file.

### Step 6: Run Migrations

```bash
php artisan migrate
```

### Step 7: Seed Sample Campus Content

Run the default database seeder:

```bash
php artisan db:seed
```

The default `DatabaseSeeder` runs the campus content seeder as part of the sample-data setup. This creates demonstration users, campus categories, published and draft articles, and comments.

The seeding workflow has automated tests for sample-data creation, repeat execution, and preservation of unrelated records. Avoid running `php artisan migrate:fresh` against a database containing data you want to keep, because that command drops and recreates tables.

### Step 8: Configure JWT Authentication

Generate the JWT secret and keep it private in your local `.env` file:

```bash
php artisan jwt:secret
```

The project uses the `php-open-source-saver/jwt-auth` package. The JWT configuration file is included in the project under `config/jwt.php`.

### Step 9: Start the Development Server

```bash
php artisan serve
```

Open the website at:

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

Examples using the API base URL:

```text
GET /api/v1/posts?search=library
GET /api/v1/posts?category=academics
GET /api/v1/posts?per_page=5
```

### Comment Endpoints

| Method | Endpoint | Access |
|---|---|---|
| POST | `/posts/{post}/comments` | JWT |
| DELETE | `/comments/{comment}` | JWT |

### API Authentication

Protected endpoints require a valid JWT access token. Include the following HTTP header:

```http
Authorization: Bearer YOUR_ACCESS_TOKEN
```

Also include these headers when sending JSON requests:

```http
Content-Type: application/json
Accept: application/json
```


## 6. Postman API Collection and Screenshots

The exported Postman API collection is included in the `docs` folder:

`docs/TAU-SEN305-Blog-API.postman_collection.json`

Import this file into Postman to access and test the API endpoints.

The collection contains:

- Authentication requests.
- Public endpoint requests.
- Post management requests.
- Comment management requests.


### API Testing Screenshots

Screenshots demonstrating successful API requests and responses are included in `docs/screenshots/`.

| Screenshot | Description |
|---|---|
| [01-api-health.png](docs/screenshots/01-api-health.png) | API Health Check |
| [02-user-registration.png](docs/screenshots/02-user-registration.png) | User Registration |
| [03-user-login.png](docs/screenshots/03-user-login.png) | User Login |
| [04-get-all-posts.png](docs/screenshots/04-get-all-posts.png) | Retrieve All Posts |
| [05-post-management.png](docs/screenshots/05-post-management.png) | Create Post |
| [06-comment-management.png](docs/screenshots/06-comment-management.png) | Create Comment |


These screenshots demonstrate successful API operations using Postman.


## 7. Testing

The application has been tested using automated Laravel tests, browser testing, and Postman.

### Running Automated Tests

Run the complete test suite from the project root:

```bash
php artisan test
```

At the latest recorded full test run, the result was:

- **27 tests passed.**
- **88 assertions passed.**
- **0 test failures.**

These figures describe the recorded development test run; run the command above to verify the current checkout.

### Automated Test Coverage

- User registration and JWT authentication.
- Login, logout, and token refresh.
- Protected endpoint authorization.
- Public API health and category endpoints.
- Post creation, retrieval, updating, and deletion.
- Post search and category filtering.
- Comment creation and deletion.
- Post and comment ownership protection.
- Required-field validation.
- Database seeding and duplicate prevention.
- Preservation of unrelated database records during the tested seeding workflow.

The browser and Postman were also used to verify website functionality and API responses.

## 8. Project Structure

The main application folders are organised as follows:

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
├── css/
├── js/
└── views/
    ├── auth/
    ├── categories/
    ├── layouts/
    └── posts/

routes/
├── web.php
└── api.php

tests/
└── Feature/

TAU-SEN305-Blog-API.postman_collection.json
```

## 9. Security Notes

- Passwords are hashed before storage.
- JWT authentication protects API management endpoints.
- Users cannot modify or delete other users' posts.
- Users cannot delete comments belonging to other users.
- Keep `.env` files out of version control.
- Never expose database passwords, JWT secrets, or access tokens.
- Use appropriate credentials and disable debugging for production deployment.

For production deployment, set `APP_DEBUG=false`, configure secure production credentials, and use HTTPS.

## 10. Author and Assignment

Developed as part of the:

**TAU-SEN 305: Advanced Web Application Development – Holiday Practical Assignment.**

**Repository:** [tau-sen305-holiday-2410mss065](https://github.com/olaoluwakolajo-dev/tau-sen305-holiday-2410mss065)
