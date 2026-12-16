# Faruque

Website for the Vibration Control and Energy Harvesting Lab (Prof. Shaikh Faruque Ali, IIT Madras). PHP + MySQL on XAMPP.

The same code runs in both places with no edits; the site works out its own folder:

| Where | Folder | URL |
|---|---|---|
| Local (XAMPP) | `C:\xampp\htdocs\Faruque` | `http://localhost/Faruque/` |
| Live server | `/var/www/html` | `https://your-domain/` |

## Setup (local, XAMPP)

1. Import **`database/faruque_lab.sql`**: one file with every table and all content. It creates the `faruque_lab` database itself (phpMyAdmin → Import, or `mysql -u root < database/faruque_lab.sql`).
2. Copy `.env.example` to `.env` (the defaults suit XAMPP). `.env` is never committed.

## Going live (`/var/www/html`, Ubuntu/Debian Apache)

1. Put the project files directly in `/var/www/html` (so `index.php` is at `/var/www/html/index.php`).
2. Turn on the Apache modules the site uses, then restart:
   ```
   sudo a2enmod rewrite headers expires deflate
   ```
3. **Let Apache read `.htaccess`.** Debian/Ubuntu ignore it by default, and without it `.env` and the `.sql` file could be downloaded. In `/etc/apache2/apache2.conf` (or the site's vhost) set:
   ```
   <Directory /var/www/html>
       AllowOverride All
   </Directory>
   ```
   Optional, also hides the Apache version: add `ServerTokens Prod` to `/etc/apache2/conf-available/security.conf`.
   Then `sudo systemctl restart apache2`.
4. Create a MySQL user for the site (not root), import `database/faruque_lab.sql`, then create `.env` from `.env.example` with:
   `APP_ENV=production`, `APP_DEBUG=false`, and the new `DB_USER` / `DB_PASS`. Leave `APP_BASE_URL` empty.
5. File permissions (`storage` for logs, `assets/uploads` for images added in the admin panel):
   ```
   sudo mkdir -p /var/www/html/assets/uploads
   sudo chown -R www-data:www-data /var/www/html/storage /var/www/html/assets/uploads
   sudo chmod 640 /var/www/html/.env && sudo chown root:www-data /var/www/html/.env
   ```
   Images are resized and re-saved on upload when PHP's GD extension is installed (`sudo apt install php-gd`); without it they are checked and stored as they are.
6. Once HTTPS is set up, uncomment the "Force HTTPS" lines in `.htaccess`.
7. Check: `https://your-domain/.env` and `https://your-domain/database/faruque_lab.sql` must show "Access denied", and `https://your-domain/nope` the 404 page.

## Hosting at https://home.iitm.ac.in/sfali/

1. **Check the server first.** It needs PHP 8.1 or newer with `pdo_mysql`, a MySQL database, and Apache with `.htaccess` and rewrite rules allowed. Plain HTML hosting cannot run this site.
2. Back up what is in the `sfali` folder now (the old site), then upload the project into it, without `.git`.
3. Create the database and import `database/faruque_lab.sql`. The file creates a database called `faruque_lab`; if IITM gives you a different name, remove the `CREATE DATABASE` and `USE` lines and import into that one.
4. Create `.env` (the live address and the `/sfali/` folder are already built in):

   ```
   APP_ENV=production
   APP_DEBUG=false
   DB_HOST=localhost
   DB_NAME=...
   DB_USER=...
   DB_PASS=...
   ```
5. Let the web server write to `storage/` and `assets/uploads/`.
6. Sign in at `/sfali/admin/` and change the temporary password. Then check that `/sfali/.env` and `/sfali/database/faruque_lab.sql` do **not** open.

`robots.txt` is only read at the top of a domain, so inside `/sfali/` it has no effect: submit `https://home.iitm.ac.in/sfali/sitemap.xml` in Google Search Console yourself.

## Admin panel (`/admin/`)

- Sign in at `/admin/` (locally `http://localhost/Faruque/admin/`). The database file contains one account, `admin`, with a temporary password that must be changed at the first sign-in.
- **Forgot the password / new admin:** on the server run `php tools/admin-user.php admin` (or another username). It prints a new temporary password and unlocks sign-in. `tools/` cannot be opened from a browser.
- Every website section has its own pages: a list (view), an add/edit form and a delete action. Display order is set by **dragging rows** on the list page (mouse, touch, or arrow keys on the handle) and saves straight away; publications are ordered by year instead.
- Enquiries from the Contact page: inbox with unread/starred tabs, search, private notes, CSV export; new ones show as a badge in the menu and in the bell.
- Security: 5 wrong passwords from one IP lock sign-in for 15 minutes; sessions end after 60 idle minutes; every form has a CSRF token; deletes are POST-only with a confirmation; uploads must be real JPG/PNG/WEBP images (5 MB) and nothing in `assets/uploads` can run as code. The Activity log lists sign-ins and every change.
- **WAF:** all text typed into admin forms is sent as Base64 in 200-character pieces (`<field>_chunk_count`, `<field>_chunk_0`, …) so HTML, quotes or SQL-looking words in content never reach the firewall as raw text (`assets/js/admin.js`, decoded in `includes/admin/helpers.php`). Search terms travel as base64url.

Code: pages in `admin/`, shared code in `includes/admin/` (`modules.php` lists every editable list and its fields), styles in `assets/css/admin.css`.

## Search engines (SEO)

- `sitemap.xml` and `robots.txt` are generated (`sitemap.php`, `robots.php`) with the live address.
- Every public page has a description, a canonical address and link-preview tags; the home page also describes the lab for search engines. Descriptions follow the text edited in the admin.
- A new public page: add it to `SEO_PAGES` in `includes/seo.php`.

After going live:

1. The sitemap and page tags always use `https://home.iitm.ac.in/sfali/` (`LIVE_SITE_URL` in `config/db.php`).
2. Check `https://home.iitm.ac.in/sfali/sitemap.xml` opens.
3. In [Google Search Console](https://search.google.com/search-console) add the site, verify it, and submit `sitemap.xml`. (Bing Webmaster Tools works the same way.)
4. Link to the new site from the IIT Madras faculty page and the old lab site; this helps ranking more than any tag.

## Updating the database file

After changing data or tables locally, regenerate the file:

```
C:\xampp\mysql\bin\mysqldump.exe -uroot --databases faruque_lab --add-drop-table --default-character-set=utf8mb4 --skip-comments --skip-dump-date --complete-insert --skip-extended-insert --single-transaction > database\faruque_lab.sql
```

Note: this also exports any contact-form enquiries, admin activity and the admin account stored locally. Clear test data first, and keep the comment lines at the top of the file.
