# LiveLink

**A real-time social feed built with Laravel 11 — posts, likes, comments, and notifications stream live to followers.**

[![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=flat-square&logo=laravel)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat-square&logo=php)](https://php.net)
[![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)](LICENSE)

---

## Features

- **Authentication** — Email/password and Google OAuth (Laravel Socialite)
- **Profiles** — Avatar upload, bio, username, follow/unfollow
- **Posts** — Create posts with text and optional images; feed sorted by latest
- **Real-time feed** — New posts appear for followers without refresh (Laravel Reverb + Echo)
- **Likes** — Like/unlike with live counter; duplicate likes prevented
- **Comments** — Add comments with real-time updates and live count
- **Notifications** — Real-time dropdown for likes, comments, and new followers (queue + broadcast)
- **Trending** — Trending posts by like count
- **Infinite scroll** — Load more timeline with loading states
- **Dark mode** — Toggle with persisted preference

---

## Tech Stack

| Layer | Technology |
|-------|------------|
| **Backend** | Laravel 11, PHP 8.2+ |
| **Frontend** | Blade, Alpine.js, TailwindCSS, Vite |
| **Database** | MySQL 8+ / SQLite |
| **Real-time** | Laravel Reverb (WebSockets), Laravel Echo, Pusher JS |
| **Queue** | Database driver (optional Redis in production) |
| **Integrations** | Laravel Socialite (Google OAuth), Intervention Image (avatars/post images) |

---

## Screenshots

<!-- Add screenshots here. Example: -->
<!-- ![Feed](docs/screenshots/feed.png) -->
<!-- ![Profile](docs/screenshots/profile.png) -->
<!-- ![Notifications](docs/screenshots/notifications.png) -->

*Screenshots welcome — consider submitting a PR with a `docs/screenshots` folder.*

---

## Installation Guide (Local Setup)

### 1. Clone the repository

```bash
git clone https://github.com/your-username/livelink.git
cd livelink
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Environment setup

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env`: set `APP_URL`, database credentials, and (optionally) `REVERB_*` and `GOOGLE_*` as in [Environment Configuration](#-environment-configuration).

### 4. Database setup

**Option A — SQLite (quick start):**

```bash
touch database/database.sqlite
```

**Option B — MySQL:**

Create a database, then in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=livelink
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Migrations and seeders

```bash
php artisan migrate
php artisan storage:link
php artisan db:seed
```

Seeded users use password: `password`.

### 6. Queue worker (separate terminal)

Required for notifications and queued jobs.

```bash
php artisan queue:work
```

### 7. WebSocket server (separate terminal)

Required for real-time posts, likes, and comments.

```bash
php artisan reverb:start
```

### 8. Frontend build

```bash
npm install
npm run build
```

For development with hot reload:

```bash
npm run dev
```

### 9. Scheduler (optional)

If you add scheduled tasks later, run the scheduler once per minute (e.g. via cron):

```bash
* * * * * cd /path-to-livelink && php artisan schedule:run >> /dev/null 2>&1
```

### 10. Run the application

Start your web server (e.g. Laravel Herd, XAMPP, or `php artisan serve`). Open `APP_URL` in the browser.

Keep **queue worker** and **reverb** running in their own terminals for full functionality.

---

## Environment Configuration

| Variable | Required | Description |
|----------|----------|-------------|
| `APP_NAME` | Yes | Application name (e.g. `LiveLink`) |
| `APP_KEY` | Yes | Run `php artisan key:generate` |
| `APP_URL` | Yes | Base URL (e.g. `http://localhost`) |
| `DB_*` | Yes | Database connection and credentials |
| `BROADCAST_CONNECTION` | For real-time | Set to `reverb` for WebSockets |
| `REVERB_APP_ID` | For real-time | Reverb application ID |
| `REVERB_APP_KEY` | For real-time | Reverb key (Echo uses this) |
| `REVERB_APP_SECRET` | For real-time | Reverb secret |
| `REVERB_HOST` | For real-time | Host (e.g. `127.0.0.1` or your domain) |
| `REVERB_PORT` | For real-time | Port (default `8080`) |
| `REVERB_SCHEME` | For real-time | `http` or `https` |
| `QUEUE_CONNECTION` | For jobs | `database` or `redis` |
| `GOOGLE_CLIENT_ID` | Optional | Google OAuth client ID |
| `GOOGLE_CLIENT_SECRET` | Optional | Google OAuth client secret |
| `GOOGLE_REDIRECT_URI` | Optional | Usually `"${APP_URL}/auth/google/callback"` |

**WebSocket:** The frontend connects to Reverb using the same key/host/port. For production behind HTTPS, set `REVERB_SCHEME=https` and ensure your reverse proxy forwards WebSocket traffic to the Reverb port.

**Queue:** Notifications and broadcast payloads are queued. Use `database` for local development; Redis is recommended for production.

---

## Real-Time / Background Processing Flow

### Events and broadcasting

1. **Post created** — `PostCreated` is dispatched. It broadcasts to private channels `user.{id}` for the author and all followers so their feed updates in real time.
2. **Comment created** — `CommentCreated` broadcasts on `post.{postId}` so all viewers see the new comment and updated count.
3. **Like toggled** — `LikeUpdated` broadcasts on `post.{postId}` so the like count updates everywhere.

### Queue jobs

- Notifications (`PostLikedNotification`, `CommentCreatedNotification`, `UserFollowedNotification`) implement `ShouldQueue` and `ShouldBroadcast`. They are queued, then sent to the database and broadcast to the user’s private channel.
- The queue worker (`php artisan queue:work`) processes these jobs and pushes to Reverb.

### High-level flow

```
User action → Controller → Service → Model
                    ↓
              Event dispatched
                    ↓
         Listener (e.g. send notification) → Queue
                    ↓
         Broadcast to Reverb → Echo on client
```

---

## Project Structure Overview

```
app/
├── Contracts/          # Interfaces (e.g. Likeable)
├── Events/             # PostCreated, CommentCreated, LikeUpdated
├── Http/
│   ├── Controllers/   # Auth, Dashboard, Post, Comment, Like, Follow, Profile, Notification
│   ├── Requests/      # StorePostRequest, StoreCommentRequest, UpdateProfileRequest
│   └── Resources/     # PostResource (API-style output)
├── Listeners/         # SendCommentCreatedNotification
├── Models/            # User, Profile, Post, PostImage, Comment, Like, ActivityLog
├── Notifications/     # PostLiked, CommentCreated, UserFollowed (queue + broadcast)
├── Policies/          # PostPolicy, CommentPolicy
├── Repositories/      # PostRepository (timeline, trending, create)
└── Services/          # PostService, LikeService, CommentService, FollowService, ProfileService
```

- **Services** — Business logic (create post, toggle like, add comment, follow, profile/avatar). Controllers call services, not Eloquent directly for core flows.
- **Repository** — `PostRepository` encapsulates timeline and trending queries and post creation so the app can swap or test implementations.
- **Events & Listeners** — Domain events (e.g. `CommentCreated`) trigger listeners (e.g. notify post author). Events also implement `ShouldBroadcast` for real-time updates.

---

## Testing Instructions

Run the test suite:

```bash
composer test
```

Or with PHPUnit directly:

```bash
./vendor/bin/phpunit
```

Example for a single test file:

```bash
./vendor/bin/phpunit tests/Feature/ExampleTest.php
```

---

## Contributing Guide

Contributions are welcome. Please follow this process.

### 1. Fork the repository

Click **Fork** on GitHub and clone your fork:

```bash
git clone https://github.com/YOUR_USERNAME/livelink.git
cd livelink
```

### 2. Create a branch

Use a short, descriptive branch name:

```bash
git checkout -b feature/your-feature-name
# or: fix/bug-description
```

### 3. Commit messages

Use clear, present-tense messages:

- `Add infinite scroll to timeline`
- `Fix notification dropdown on mobile`
- `Update README installation steps`

### 4. Pull request process

1. Ensure tests pass and code follows the project style (e.g. Laravel Pint).
2. Push your branch and open a Pull Request against `main`.
3. Describe the change and reference any related issues.
4. Address review feedback if requested.

### Good first issues

Look for issues labeled `good first issue` or `help wanted`. Fixing docs, adding tests, or small UI/UX improvements are great ways to start.

---

## Roadmap

- [ ] Email verification for new accounts
- [ ] Password reset flow
- [ ] Post edit/delete with policy checks
- [ ] Comment edit/delete
- [ ] Search (users, posts)
- [ ] Optional Redis for queue and cache in production
- [ ] API versioning for mobile clients
- [ ] Optional two-factor authentication

---

## License

This project is open-sourced under the [MIT License](LICENSE).

---

## Author

**Your Name**  
[![GitHub](https://img.shields.io/badge/GitHub-Profile-181717?style=flat-square&logo=github)](https://github.com/your-username)

If this project helps you, consider giving it a **star** on GitHub.
