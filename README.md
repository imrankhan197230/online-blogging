# Online Blogging Application

A multi-user blogging platform written in plain PHP and MySQL. Admins approve new
members, manage users and categories, and moderate comments. Members create blog
pages, publish posts with images, follow blogs and comment on posts.

## Features

- **Public site:** latest posts, posts by category, single post view.
- **Accounts:** registration, login and logout. New registrations wait for admin approval.
- **Password reset:** the user gets an e-mailed link with a single-use token that expires after one hour.
- **Two roles:**
  - **Admin:** dashboard; user management (all users, admins, pending, approved and rejected requests, online and offline users); editing user profiles.
  - **User:** member area with posts, categories, comments and profile editing.
- **Blogs and posts:**
  - create and manage blog pages, with per-page settings and themes;
  - create and edit posts with a featured image and categories;
  - enable or disable comments per post.
- **Comments:** held for moderation until an admin approves them.
- **Social:** following blogs, user feedback.

## Tech stack

| Layer | Technology |
|---|---|
| Backend | PHP (procedural, `mysqli` with prepared statements) |
| Database | MySQL |
| Frontend | HTML, CSS, Bootstrap, vanilla JavaScript (AJAX via `XMLHttpRequest`), jQuery (slim) |
| E-mail | PHPMailer over SMTP (e.g. Gmail with an App Password) |

## Requirements

- PHP 8.x (tested with PHP 8.3), with the `mysqli`, `fileinfo` and `openssl` extensions enabled.
- MySQL 8.x (tested with MySQL 8.4).
- A web server such as Apache. Any local stack works: XAMPP, Laragon, WAMP, MAMP.
- Developed and tested on Windows. For Linux, see the table-name note under *Known limitations*.

## Installation

1. **Get the code.** Put the project folder in your web root, for example `htdocs/online-blogging` (XAMPP) or `www/online-blogging` (Laragon).

2. **Create the database** and import the schema:

   ```sql
   CREATE DATABASE `online_blogging` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
   ```

   ```bash
   mysql -u root online_blogging < database/schema.sql
   ```

3. **(Optional) Load the demo data:**

   ```bash
   mysql -u root online_blogging < database/seed_demo.sql
   ```

4. **Configure the app.** Copy the sample configuration and edit it:

   ```bash
   cp require/config.local.sample.php require/config.local.php
   ```

   Set your database name and password, the public `base_url` of the app (no trailing slash), and the SMTP account. Keep `require/config.local.php` private: it is excluded by `.gitignore`.

5. **Open the app** in your browser, for example `http://localhost/online-blogging/`.

### Configuration reference

The defaults live in [`require/config.php`](require/config.php). Each value can be overridden in two ways:

- Environment variables: `BLOG_DB_HOST`, `BLOG_DB_USER`, `BLOG_DB_PASS`, `BLOG_DB_NAME`, `BLOG_BASE_URL`, `BLOG_SMTP_USER`, `BLOG_SMTP_PASS`.
- `require/config.local.php`. Its values win over the environment variables.

| Setting | Default |
|---|---|
| Database | `online_blogging` on `localhost`, user `root`, empty password |
| `base_url` | `http://localhost/online-blogging`. It is used to build password-reset links. |
| SMTP | `smtp.gmail.com:587` with STARTTLS. Username and password are empty, so e-mail stays disabled until you set them. |

### E-mail (Gmail)

E-mail is used for password resets and account notifications. To use Gmail:

1. Turn on **2-Step Verification** for the Google account.
2. Create an **App Password** under *Google Account → Security → 2-Step Verification → App passwords*.
3. Put the address and the App Password in `require/config.local.php`, under `smtp`.

Never commit real credentials.

To run without e-mail, remove the `smtp` block from `config.local.php`, or leave both of its values empty. The app keeps working and only reports that mail is not configured. If you leave the sample's placeholder values in place, every send attempt fails with "Mail could not be sent".

## Demo accounts

[`database/seed_demo.sql`](database/seed_demo.sql) creates three fictional accounts. All of them use the password `Demo@1234`.

| E-mail | Role | State |
|---|---|---|
| `admin@example.com` | Admin | approved |
| `user@example.com` | User | approved |
| `pending@example.com` | User | waiting for approval |

Change or delete these accounts before using the application for anything real.

## Upgrading an older database

Fresh installs from `database/schema.sql` need neither of these steps. They are only for a database created by an earlier version of this project:

```bash
# adds the password_reset table (safe to run more than once)
mysql -u root online_blogging < Online_Blogging_Application/migration_password_reset.sql

# hashes any passwords still stored in plain text (command line only, safe to re-run)
php Online_Blogging_Application/hash_existing_passwords.php
```

Plain-text passwords are also upgraded automatically the next time each user logs in.

## Project structure

```
├── Admin/                        Admin area (users, requests, themes)
│   └── Posts/                    Blog pages, posts, categories, comment moderation
├── Users/                        Member area
├── require/                      Config, database connection, auth guard, helpers, mailer
├── bootstrap/                    CSS, JavaScript, fonts and third-party libraries (incl. PHPMailer)
├── database/                     schema.sql (structure) and seed_demo.sql (fictional data)
├── Images/                       Uploaded images (git-ignored; script execution blocked)
├── Online_Blogging_Application/  ERD, schema diagram, upgrade scripts
└── *.php                         Public pages: home, login, registration, password reset, posts
```

## Security notes

- Passwords are stored with `password_hash()` (bcrypt).
- All database access goes through prepared statements.
- Output is HTML-escaped.
- Uploads are checked by their actual content type.
- `Images/.htaccess` stops uploaded files from running as scripts.
- Pages check the user's role before they load.
- Password-reset tokens are random, stored only as hashes, single-use, and expire after one hour.
- Secrets live only in `require/config.local.php` or in environment variables.

Known limitations:

- Forms do not use CSRF tokens.
- Login attempts are not rate-limited.

Add both before running this on the public internet.

- **Linux:** some queries write the `user` table name in upper case (`FROM USER`). That works on Windows and macOS. On Linux, MySQL table names are case-sensitive by default, so those queries fail until they use `user`.

## Third-party components

These components keep their own licences. The project licence below covers only the original code of this application.

| Component | Version | License | Location |
|---|---|---|---|
| [Bootstrap](https://getbootstrap.com/) | 5.3.0-alpha3 (CSS, bundle JS); 4.5.3 (`bootstrap.min.js`) | MIT | `bootstrap/css`, `bootstrap/js` |
| [Popper](https://popper.js.org/) | 1.x | MIT | `bootstrap/js/popper*.js` |
| [jQuery](https://jquery.com/) | 3.7.1 (slim) | MIT | `bootstrap/js/jquery.min.js` |
| [PHPMailer](https://github.com/PHPMailer/PHPMailer) | 7.2.0 | LGPL-2.1 | `bootstrap/PHPMailer` (see its `LICENSE`) |
| [Owl Carousel](https://github.com/OwlCarousel2/OwlCarousel2) | 2.3.4 | MIT | `bootstrap/js/owl.carousel.min.js` (bundled, not currently used by any page) |
| Icon font generated with [IcoMoon](https://icomoon.io/) | — | Glyphs from [Font Awesome 4.7](https://fontawesome.com/v4/license/) (SIL OFL 1.1) and [Material Icons](https://github.com/google/material-design-icons) (Apache 2.0) | `bootstrap/fonts/icomoon` |
| [Font Awesome](https://fontawesome.com/v4/license/) | 4.7.0 (loaded from a CDN) | Font SIL OFL 1.1, CSS MIT | external |
| [Font Awesome Free](https://fontawesome.com/license/free) | 6.2.1 (loaded from a CDN) | Icons CC BY 4.0, fonts SIL OFL 1.1, code MIT | external |
| [Bootstrap Icons](https://icons.getbootstrap.com/) | 1.7.2 (loaded from a CDN) | MIT | external |

The sidebar script (`bootstrap/js/main.js`) and parts of `bootstrap/css/style.css` appear to come from a free Bootstrap sidebar template. Its original source has not been confirmed. If you recognise it, please open an issue so it can be credited properly.

## License

The original code of this project is released under the [MIT License](LICENSE).
