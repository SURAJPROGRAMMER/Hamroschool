# Hamro School

A study-material site for Nepali students: books, notes, solutions, question banks and syllabi, organised by board (University, CTEVT, NEB, Secondary), program and semester. Built with plain PHP and MySQL.

## Run it locally

1. Install [XAMPP](https://www.apachefriends.org/) (PHP 8.0 or newer) and start **Apache** and **MySQL**.
2. Put this folder in `htdocs` (for example `htdocs/hamroschool`).
3. Import `schema.sql` in phpMyAdmin (Import tab). It creates the databases `hamroschool`, `user_system` and `user_db`.
4. Open `http://localhost/hamroschool/`.

Database settings are in `db.php` (default XAMPP: user `root`, empty password). The login folders have their own small connection files (`profile_login/*/db_connection.php`, `login system with avatar/config.php`, `profile_login/uploading/db.php`). Change the password in all of them before deploying anywhere public.

## How the pages work

The site reads its structure from the database, so adding content is adding rows, not copying folders.

| Page | Shows |
| --- | --- |
| `index.php` | Home page. Board cards and the Service menus come from `boards`. |
| `browse.php` | Boards, programs and semesters. `?board=ID or NAME`, `?faculty=ID`, `?level=ID`. |
| `resources.php?level=ID` | One card per resource type for a level; `&type=Book` lists every item. |
| `file.php?id=ID` | Serves an uploaded resource (PDF or image inline, other types download). |

Shared code is in `includes/` (`bootstrap.php`, `header.php`, `footer.php`, `uploads.php`) and the stylesheet is `assets/css/site.css`.

### Adding content

```sql
-- a new program under Engineering (boards.id 6 in the sample data)
INSERT INTO levels (name, boards_id, parent_id) VALUES ('Mechanical Engineering', 6, 0);

-- its semesters: parent_id is the program's id
INSERT INTO levels (name, boards_id, parent_id) VALUES ('Semester 1', 0, LAST_INSERT_ID());

-- study material for a semester (use any "type" text; new types appear automatically)
INSERT INTO resources (levels_id, type, name, link)
VALUES (101, 'Book', 'Engineering Mathematics I', 'https://example.com/book.pdf');
```

For an uploaded file, put it under the site folder and set `file_path` to its path relative to the site root (for example `files/notes.pdf`). Uploads made through `fatch/upload_form.php` do this automatically.

### Old URLs

The copied per-semester and per-faculty pages (`.../Semester-1/sevice.php`, `CTEVT/faculty.php`, `Engineering.php`, ...) are now small redirects to the pages above, so old links and bookmarks keep working.

## Uploads and accounts

- All uploads go through `save_upload()` in `includes/uploads.php`: random file names, an extension allowlist, real image checks, size limits, and an `.htaccess` that stops scripts from running in upload folders.
- Passwords use `password_hash()`. Accounts created with the old md5 hashes still work and are upgraded when the user next logs in.

## Known gaps

- `fatch/upload.php`, `fatch/upload_form.php` and `profile_login/uploading/upload.php` do not check who is logged in, so anyone who finds them can upload. Add a login check before deploying.
- The 190 or so static `.html` pages in the program folders (for example `Biomedical Engineering/civilengineering.html`) are still hand-written copies.
- Credentials are hardcoded in several connection files; moving them to one config file is the next cleanup.
