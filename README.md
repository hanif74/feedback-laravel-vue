# Product Feedback POC

A **full-stack Product Feedback Proof-of-Concept** built with:

-   **Laravel 12** (API backend)
-   **Vue 3 + Vite**
-   **Pinia** for state management
-   **Bootstrap 5** for styling
-   **Laravel Sanctum** for authentication

This app allows users to submit feedback, comment on feedback, mention other users, and manage notifications.

---

## Features

### Core
-   **Authentication** with Laravel Sanctum (Register, Login, Logout)
-   **Submit feedback** (feature requests, bug reports, improvements)
-   **Comment on feedback** with **@mention** support
-   **User notifications** when mentioned in comments
-   **Delete own comments** (permission-controlled)
-   **Categories & filters** (`bug`, `feature`, `improvement`)
-   **Pagination** for feedback lists
-   **Seeders** for demo data (users, feedback, comments)
-   **Responsive UI** with Bootstrap 5
-   **Developer-friendly API** (JSON resources)

---

## Installation

### 1. Backend (Laravel API)

**Requirements**
-   PHP >= 8.3
-   Composer
-   PostgreSQL (or adjust `.env` for MySQL)
-   Node.js (for frontend build if serving via Laravel)

```bash
# Clone repo
git clone https://github.com/your/repo.git
cd repo/backend

# Install PHP dependencies
composer install

# Copy .env and update DB credentials
cp .env.example .env

# Generate app key
php artisan key:generate

# Migrate and seed database
php artisan migrate --seed

# Serve API
php artisan serve
```

**.env example (PostgreSQL)**
```bash
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=feedback_poc
DB_USERNAME=postgres
DB_PASSWORD=yourpassword```
```

### 2. Frontend (Vue 3 SPA)

**Requirements**
-   Node.js >= 20
-   npm or yarn

```bash
cd ../frontend

# Install dependencies
npm install

# Start dev server
npm run dev

# Build for production
npm run build
```
---

## Authentication Flow

1. **User Registration or Login**  
   The user registers or logs in via `/auth/register` or `/auth/login`.

2. **Backend Response**  
   The backend returns:
   ```json
   { "token": "JWT_TOKEN", "user": { ... } }
3. **Token Storage**  
   The `token` is stored in `localStorage` by the Pinia auth store.

4. **Session Persistence**  
   On page reload, `auth.me()` fetches the current user if a token exists.

5. **Route Protection**  
   Laravel Sanctum guards routes requiring authentication.

---

## API Routes

| Method | Endpoint                          | Auth | Description                                   |
|--------|------------------------------------|------|-----------------------------------------------|
| POST   | `/auth/register`                   | No   | Register a new user                           |
| POST   | `/auth/login`                      | No   | Login and receive token                       |
| POST   | `/auth/logout`                     | Yes  | Logout and revoke token                       |
| GET    | `/auth/me`                         | Yes  | Get current user                              |
| GET    | `/feedback`                        | No   | List feedback (supports `?category=bug`)      |
| GET    | `/feedback/{id}`                   | No   | Get a single feedback                         |
| GET    | `/feedback/{id}/comments`          | No   | List comments for feedback                    |
| POST   | `/feedback/{id}/comments`          | Yes  | Add a comment to feedback                     |
| DELETE | `/comments/{id}`                   | Yes  | Delete own comment                            |
| GET    | `/users`                           | Yes  | Search users (for mentions)                   |
| GET    | `/notifications`                   | Yes  | List unread notifications                     |

---

## Seeder Details

Running:

```bash
php artisan migrate:fresh --seed
```

Creates:

- **16 Users** with random names and emails.
- **20 Feedback items** in random categories.
- **Comments** random per feedback from 0 to 6, so overall 0–120 total

**Note:**  
The default password for all seeded users is: `password`


---

## Mention System

- Typing `@` in a comment textarea fetches a list of users.
- Selecting a user inserts `@username` into the comment text.
- The backend parses mentions and creates notifications for mentioned users.
- Notifications appear in the navbar 🔔 with an unread count.

---

## Deleting Comments

- Only the comment author can delete their comment.
- The UI shows the **Delete** button only for the user's own comments.

---

## Development Notes

- The backend uses **Laravel API Resources** for consistent JSON responses.
- Authentication is stateless using **Laravel Sanctum tokens**.
- The **Vue 3** frontend uses the `script setup` syntax.
- **Markdown-it** renders descriptions/comments with syntax highlighting.
- Mentions are styled as:
  ```html
  <span class="mention">@username</span>
  
---

## License

**MIT** — free to use and modify.
