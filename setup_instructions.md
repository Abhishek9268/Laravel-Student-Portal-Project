# Setup Instructions - Student Management System (SMS)

Follow these step-by-step instructions to get the Student Management System up and running on your local machine.

## System Prerequisites
Ensure you have the following installed on your system:
- **PHP** (>= 8.2, PHP 8.5 is fully supported)
- **Composer** (PHP Package Manager)
- **Node.js & npm** (for asset compiling if needed, though CDN is used for styling)

---

## 1. Setup & Installation Steps

### Step 1: Clone or Navigate to the Project Directory
Open your terminal (PowerShell, Command Prompt, or Git Bash) and navigate to the project directory:
```bash
cd "C:\Users\Abhishek\Desktop\Laravel Project"
```

### Step 2: Install Dependencies
Run Composer to install all required PHP packages:
```bash
composer install
```

### Step 3: Environment Setup
1. Copy the `.env.example` file to create a `.env` file:
   ```bash
   copy .env.example .env
   ```
2. Generate the unique Application Key:
   ```bash
   php artisan key:generate
   ```

### Step 4: Initialize and Migrate the Database
1. Clear config cache to initialize the new environment variables:
   ```bash
   php artisan config:clear
   ```
2. Run database migrations to construct the tables schema (`users`, `students`, `sessions`, etc.):
   ```bash
   php artisan migrate
   ```
3. Run the database seeders to populate mock data for immediate testing:
   ```bash
   php artisan db:seed --class=StudentSeeder
   ```

### Step 5: Connect Storage Symlink
Link the storage directory to the public directory so that uploaded student profile photos can be retrieved by the browser:
```bash
php artisan storage:link
```

### Step 6: Launch the Application Dev Server
Start Laravel's local development server:
```bash
php artisan serve
```

Once running, open your web browser and navigate to:
**[http://127.0.0.1:8000](http://127.0.0.1:8000)**

---

## 2. Using the System

### Create a User Account
1. Since the database is freshly seeded, no user accounts exist yet. Click on **Register here** at the login page.
2. Enter your Name, Email, and Password (minimum 6 characters), then submit.
3. You will be automatically logged in and redirected to the **Dashboard**.

### Login Credentials
If you log out, you can sign back in using the credentials you registered:
- **Email**: `[your-registered-email]`
- **Password**: `[your-registered-password]`

---

## 3. SQL Database Import Option (Optional)
If you wish to host this project on a server utilizing **MySQL/MariaDB** instead of SQLite:
1. Create a MySQL database (e.g. `students_system`).
2. Update the `.env` file database block as follows:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=students_system
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Import the structure and seed data directly using the provided SQL file:
   ```bash
   mysql -u root -p students_system < database/students_system.sql
   ```
