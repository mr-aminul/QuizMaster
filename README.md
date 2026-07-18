# QuizMaster

Interactive quiz website for a university project.

**Stack:** HTML, CSS, JavaScript · PHP · MySQL (local) · SQLite (Vercel demo)

- **Live demo:** [https://quizmaster-liard-six.vercel.app](https://quizmaster-liard-six.vercel.app)
- **GitHub:** [https://github.com/mr-aminul/QuizMaster](https://github.com/mr-aminul/QuizMaster)

---

## How to share this project (Google Drive)

1. Zip the entire `QuizMaster` folder (or upload the folder as-is).
2. Share the Drive link with your friend.
3. Your friend downloads it, unzips it, then follows **How to run on localhost** below.

They do **not** need your computer. They only need PHP + MySQL installed on theirs (XAMPP is the easiest option).

---

## How to run on localhost

### Option A — XAMPP (recommended for Windows / beginners)

Most university students use this.

#### 1. Install XAMPP

Download and install: [https://www.apachefriends.org/](https://www.apachefriends.org/)

#### 2. Copy the project

1. Unzip / download the `QuizMaster` folder from Google Drive.
2. Copy the whole `QuizMaster` folder into:

```text
C:\xampp\htdocs\QuizMaster
```

(On Mac: `/Applications/XAMPP/htdocs/QuizMaster`)

#### 3. Start Apache and MySQL

Open the **XAMPP Control Panel** and click **Start** for:

- Apache
- MySQL

#### 4. Import the database

1. Open a browser and go to: [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
2. Click **Import** (top menu).
3. Click **Choose File** and select:

```text
QuizMaster/database/schema.sql
```

4. Click **Go** / **Import**.
5. Import again with the second file:

```text
QuizMaster/database/seed.sql
```

(This creates the `quizmaster` database and fills it with sample quizzes.)

#### 5. Check database password (only if needed)

Open `config/database.php`.

Default XAMPP settings usually work as-is:

```php
DB_HOST = 127.0.0.1
DB_USER = root
DB_PASS = ''          // empty password
```

If you set a MySQL password in XAMPP, put it in `DB_PASS` (or set env `DB_PASS`).

#### 6. Open the website

In Chrome / Edge / Firefox go to:

```text
http://localhost/QuizMaster/
```

You should see the QuizMaster home page.

---

### Option B — PHP built-in server (Mac / Linux / advanced)

If PHP and MySQL are already installed:

```bash
# 1. Import database (from inside the QuizMaster folder)
mysql -u root < database/schema.sql
mysql -u root < database/seed.sql

# Or run:
./setup.sh

# 2. Start the site
php -S localhost:8080 router.php
```

Then open: [http://localhost:8080](http://localhost:8080)

---

## Demo accounts (for marking / viva)

| Role    | Email                    | Password   |
|---------|--------------------------|------------|
| Admin   | admin@quizmaster.com     | admin123   |
| Student | student@quizmaster.com   | student123 |

**What to show the examiner**

1. Log in as **student** → take a quiz → see instant score.
2. Log in as **admin** → Admin → create/edit quizzes and questions.
3. Open **Leaderboard** to show rankings.

---

## Features covered (for the report)

- User accounts (register / login)
- Multiple-choice quizzes with timer
- Instant scoring and results
- Score history + leaderboard
- Admin panel to create, edit, publish, and delete quizzes
- Responsive design (desktop + mobile)
- Categories: Education, General Knowledge, Technology, Entertainment

---

## Common problems

| Problem | Fix |
|---------|-----|
| Page not found | Make sure the folder is named `QuizMaster` inside `htdocs`, and use `http://localhost/QuizMaster/` |
| Database connection failed | Start **MySQL** in XAMPP, then import both `.sql` files in phpMyAdmin |
| Blank / broken CSS | Confirm you opened `http://localhost/QuizMaster/` (not a wrong path) |
| Import error on seed.sql | Import `schema.sql` **first**, then `seed.sql` |
| Port 80 busy | Stop Skype/other apps using port 80, or change Apache port in XAMPP |

---

## Project structure

```text
QuizMaster/
├── admin/              Admin panel
├── api/                Vercel PHP entrypoint
├── assets/css|js       Styles and scripts
├── config/             Database settings
├── database/           schema.sql + seed.sql (+ sqlite for Vercel)
├── includes/           Shared PHP helpers
├── index.php           Home page
├── quizzes.php         Browse quizzes
├── quiz.php            Take a quiz
├── result.php          Instant results
├── leaderboard.php     Rankings
├── profile.php         My scores
├── login.php / register.php / logout.php
├── vercel.json         Vercel deploy config
├── setup.sh            Optional Mac/Linux DB import
└── README.md           This guide
```

---

## Notes for submission

- Zip the **entire** `QuizMaster` folder before uploading to Drive or submitting.
- Tell the evaluator to import **both** SQL files before running.
- Do not delete `database/schema.sql` or `database/seed.sql`.
- The public Vercel demo uses SQLite for hosting convenience; the university submission still uses **MySQL** via XAMPP as required.
