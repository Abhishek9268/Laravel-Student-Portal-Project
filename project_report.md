# Project Report: Student Management System (SMS)
**A Laravel MVC Web Application**

---

## 1. Executive Summary
The **Student Management System (SMS)** is a web-based administrative system designed to streamline student registration, tracking, and profile management for educational institutions. Built using the Laravel MVC (Model-View-Controller) framework and PHP, this project provides a secure authentication barrier, visual data insights via a dashboard, and a complete Create-Read-Update-Delete (CRUD) interface for managing student files. The system incorporates responsive Bootstrap 5 styling, dark/light theme switching, profile photo uploads, dynamic course distributions charts, and robust pagination and search.

---

## 2. Technical Stack
The system is constructed using standard modern web architectures:
- **Backend Framework**: Laravel 11/12 (PHP >= 8.2)
- **Database Engine**: SQLite (default for zero-config portability) & MySQL (compatible SQL dump provided)
- **Frontend Layer**: Blade templating engine, HTML5, CSS3, JavaScript (ES6)
- **CSS Styling Framework**: Bootstrap 5.3 (Clean, responsive layout structure)
- **Icon Library**: FontAwesome v6
- **Analytics Visualization**: Chart.js (interactive, canvas-based charts)

---

## 3. System Architecture & MVC Design
The application strictly follows the Model-View-Controller architecture:

```
                  ┌────────────────┐
                  │   Web Browser  │
                  └───────┬────────┘
             HTTP Request │ ▲ HTTP Response
                          ▼ │ (HTML/JS/CSS)
                  ┌───────┴────────┐
                  │  routes/web.php│
                  └───────┬────────┘
                          ▼ Route Match
               ┌──────────────────────┐
               │     Controllers      │
               │ (Auth, Student, Dash)│
               └────┬────────────▲────┘
       Query / Read │            │ Return HTML View
                    ▼            │
         ┌────────────┐        ┌─┴───────────┐
         │   Models   │        │ Blade Views │
         │ (Student,  │        │ (layouts,   │
         │   User)    │        │ CRUD, auth) │
         └─────┬──────┘        └─────────────┘
  DB Write/Read│
               ▼
       ┌──────────────┐
       │ SQLite / SQL │
       └──────────────┘
```

- **Models (`app/Models`)**: Define data schemas, fillable columns for security, and date formatting.
  - `User.php`: Represents administrative accounts. Handles authentication credentials.
  - `Student.php`: Represents student files. Enables mass assignment and casts date of birth fields.
- **Views (`resources/views`)**: Contain the markup files rendered to users.
  - `layouts/app.blade.php`: The primary container view containing sidebar navigation, user account session triggers, alerts, and theme configurations.
  - `auth/`: Clean views for registration and logging in.
  - `students/`: CRUD forms and listing directories.
- **Controllers (`app/Http/Controllers`)**: Contain the core logical flow of the system.
  - `AuthController.php`: Registers users, verifies login requests, and manages active sessions.
  - `DashboardController.php`: Loads count aggregates and course distribution lists for Chart.js.
  - `StudentController.php`: Manages directory listings, validations, search filters, pagination offsets, profile picture uploads, and record modifications.

---

## 4. Database Schema Design

### Users Table (`users`)
Used to authenticate managers/administrators.
| Column | Type | Constraints | Description |
|---|---|---|---|
| `id` | BIGINT | Primary Key, Auto-increment | Internal user ID |
| `name` | VARCHAR(255) | Required | Full name of admin |
| `email` | VARCHAR(255) | Required, Unique | Login email address |
| `password` | VARCHAR(255) | Required | Encrypted password hash |
| `remember_token`| VARCHAR(100) | Nullable | Login persistence token |
| `created_at` | TIMESTAMP | Nullable | Record creation time |
| `updated_at` | TIMESTAMP | Nullable | Record modification time |

### Students Table (`students`)
Stores enrolled student records.
| Column | Type | Constraints | Description |
|---|---|---|---|
| `id` | BIGINT | Primary Key, Auto-increment | Internal record ID |
| `student_id` | VARCHAR(50) | Required, Unique | Student registration ID (e.g. STU-1001) |
| `name` | VARCHAR(255) | Required | Full name of student |
| `email` | VARCHAR(255) | Required, Unique | Active email address |
| `phone` | VARCHAR(15) | Required | Numbers-only telephone number |
| `gender` | VARCHAR(20) | Required (Male/Female/Other) | Gender identification |
| `dob` | DATE | Required | Date of Birth |
| `course` | VARCHAR(255) | Required | Registered academic course |
| `address` | TEXT | Required | Residential address details |
| `photo` | VARCHAR(255) | Nullable | Path to uploaded profile picture |
| `created_at` | TIMESTAMP | Nullable | Record creation time |
| `updated_at` | TIMESTAMP | Nullable | Record modification time |

---

## 5. Security Implementations

1. **Authentication Barrier**: Secured using Laravel's session-based auth engine. All application pages (dashboard, student profiles, forms) are isolated under the `auth` middleware. Access attempts by unauthenticated users trigger a redirection to `/login`.
2. **CSRF (Cross-Site Request Forgery) Protection**: Every form submission utilizes the `@csrf` directive. Laravel validates the session token on each POST request, protecting users against malicious cross-site command executions.
3. **Mass Assignment Protection**: Enabled via `$fillable` arrays on the models, preventing attackers from injecting columns during store/update actions.
4. **Input Sanitization and Validation**: Strict validations are enforced in controllers:
   - Email format verification and unique constraint validations.
   - Numbers-only check for phone numbers using `regex:/^[0-9]+$/`.
   - Gender constraints (`in:Male,Female,Other`).
   - Profile photo uploads are restricted to actual images (`image`) under 2MB (`max:2048`) with safe file-type constraints (`jpeg,png,jpg,gif`).
5. **Password Encryption**: All password hashes are created using BCRYPT encryption (`Hash::make`) and verified securely via Laravel's Auth facade.

---

## 6. Key Application Features Walkthrough

### Dynamic Dashboard Analytics
The Dashboard displays summary statistics (Total, Male, Female students) using Bootstrap cards. It fetches student counts grouped by courses (`Student::select('course', DB::raw('count(*) as total'))->groupBy('course')`) and renders a doughnut chart using Chart.js. The page automatically adapts its text colors based on the user's Dark/Light mode selection.

### Student Management CRUD with Photo Uploads
- **Create**: Admins can register students and upload optional profile pictures. The file is uploaded to `storage/app/public/student_photos` using unique hashes to prevent collisions.
- **Read**: Renders students in a table format with pagination (5 items per page) and interactive sorting (newest first). The listing supports global searches across Name, Student ID, and Course, and calculates global serial numbers across pages.
- **Update**: Admins can update profile attributes and select new profile photos (which deletes the old photo from disk to free storage space).
- **Delete**: Selecting delete triggers a Bootstrap modal window prompting "Are you sure?". Clicking confirm navigates to the GET delete controller which removes the database record and deletes the corresponding profile photo from local storage.

### Client-Side Theme Engine (Dark Mode)
A toggle switch in the navbar allows users to toggle between Light and Dark mode. Theme values are stored in `localStorage` and read immediately when pages load (including registration and login screens), ensuring consistent aesthetic experiences.

---

## 7. Conclusion
The Laravel Student Management System represents a secure, scalable, and responsive application adhering to professional software engineering patterns. The separation of concerns via MVC makes the codebase maintainable and easily extensible for future iterations (such as grade booklets, attendance logs, or fee structures).
