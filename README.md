# MiniLinked (Option 2: PHP + MySQL)

A simple LinkedIn-like social web app to satisfy the **AppDost Full Stack Developer Internship Assignment**.

## Tech Stack
- **Frontend:** HTML, CSS, vanilla JS
- **Backend:** PHP 8+ (no framework)
- **Database:** MySQL 8+

## Features (meets assignment requirements)
- ✅ User Sign Up (email + password)
- ✅ User Login / Logout (session-based)
- ✅ Show logged-in user name in top bar
- ✅ Create Post (text)
- ✅ View all users' posts in a public feed (newest first)
- ✅ Each post shows author name + timestamp
- ✅ Responsive, clean UI

### Bonus (included)
- 👍 Like / Unlike a post
- 👍 Edit / Delete *your own* posts
- 👍 Simple Profile page (basic stats)

## Local Setup

1) Start MySQL and create an empty database, e.g. `minilinked`:
```sql
CREATE DATABASE minilinked CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2) Import schema:
```bash
mysql -u root -p minilinked < schema.sql
```

3) Configure DB credentials in `inc/config.php` (or set environment variables `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`).

4) Run the PHP built-in server:
```bash
cd public
php -S localhost:8000
```
Open http://localhost:8000

## File Structure
```
/public
  index.php       # redirects to login/feed
  login.php       # login form
  signup.php      # sign up
  logout.php      # destroy session
  feed.php        # create posts + view feed, like, edit/delete links
  like_post.php   # toggle like
  edit_post.php   # edit your post
  delete_post.php # delete your post
  profile.php     # profile & stats
  _header.php/_footer.php
  /assets
    style.css
    app.js
/inc
  auth.php, db.php, functions.php, config.php
schema.sql
```

## Security Notes
- Passwords are hashed using `password_hash()`
- CSRF tokens for all POST forms
- Prepared statements everywhere
