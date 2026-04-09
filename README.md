# Library Management System

A comprehensive Library Management System built with Laravel 12, featuring a JWT-authenticated RESTful API and a modern SPA-style frontend.

##  Features

- **Authentication**: Secure JWT-based login and registration.
- **Books Management**: Full CRUD for books with photo upload support.
- **Author & Publisher Management**: Manage library contributors and sources.
- **Filtering & Search**: Robust search and filter capabilities for books.
- **Modern UI**: Responsive dashboard built with Tailwind CSS and Vite.

##  Tech Stack

- **Backend**: Laravel 12 (PHP 8.2+)
- **Frontend**: Blade Templates, Tailwind CSS 4, Axios, Vite
- **Database**: SQLite (Default) / MySQL / PostgreSQL
- **Security**: JWT (Tymon JWT-auth)

---

##  Project Structure

### Backend
- `app/Http/Controllers`: API Logic (Auth, Book, Author, Publisher).
- `app/Models`: Database Models.
- `database/migrations`: Schema definitions.
- `database/seeders`: Initial data including default admin user.
- `routes/api.php`: RESTful API endpoints.

### Frontend
- `resources/views`: Blade templates (Dashboard, Auth).
- `resources/js`: Frontend logic and Axios configuration.
- `package.json`: Vite and Frontend dependencies.

---

##  Setup Instructions

### 1. Clone the Repository
```bash
git clone <repository-url>
cd library-app
```

### 2. Backend Setup
```bash
# Install PHP dependencies
composer install

# Create environment file
cp .env.example .env

# Generate Application Key
php artisan key:generate

# Generate JWT Secret
php artisan jwt:secret

# Setup Database (SQLite)
touch database/database.sqlite
php artisan migrate --seed
```

### 3. Frontend Setup
```bash
# Install NPM dependencies
npm install

# Build assets
npm run build
```

### 4. Run Locally
```bash
# Start the development server
php artisan serve
```
The application will be available at `http://localhost:8000`.

---

##  API Documentation

The project includes a Postman collection for testing the API endpoints.
- **Postman Collection**: `library_app_postman_collection.json` (Inside the root directory)

### Default Admin Credentials
- **Email**: `admin@example.com`
- **Password**: `password`

---

##  Demo Walkthrough

A short video walkthrough of the features can be found here:
[View Demo Video](https://drive.google.com/file/d/1PClu4RFj3wZFlFB0nHDM0O7isayfpbjt/view?usp=sharing)

---

##  License

This project is open-source software licensed under the [MIT license](https://opensource.org/licenses/MIT).
