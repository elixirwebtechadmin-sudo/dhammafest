# Dhamma Foundation website

Public site, admin panel and drag-and-drop page builder for Dhamma Foundation Educational and Social Welfare Trust, Siwan. Built on CodeIgniter 4.7.7, which is included in `system/`, so Composer and Node are not needed.

## Put it on web hosting (cPanel)

1. Choose PHP 8.2 or newer with the `intl`, `mbstring`, `dom`, `gd`, `fileinfo` and `mysqli` extensions.
2. Create an empty MySQL database and a user with all privileges on it.
3. Upload every file, including the hidden `.htaccess` files. If you can, point the domain at the `public` folder. If you cannot, upload to `public_html`; the root `.htaccess` sends visitors to `public` and keeps the rest private.
4. Open the site. The setup screen appears once: enter your name, email, password, website address and database details. **Do this straight after uploading**, because whoever opens it first creates the admin account.
5. Sign in at `/admin`. The overview lists what is still to be filled in.

On Nginx, set the document root to `public` and use `try_files $uri $uri/ /index.php?$query_string;`.

## Try it on your own computer

    php spark serve

Open http://localhost:8080 and choose SQLite in the setup screen.

## Where things are

| To change | Look in |
|---|---|
| Sections offered by the page builder | `app/Libraries/Blocks.php`, with one view each in `app/Views/site/blocks/` |
| Fields of programmes, reports, trustees, news and albums | `app/Config/ContentTypes.php` |
| Wall drawings | `app/Libraries/Motifs.php` |
| Look of the site, including the four wall colours | `public/assets/site.css` |
| First content | `app/Database/Seeds/TrustSeeder.php` |

To add a section, describe it in `Blocks.php` and create a view with the same name. The builder form, saving and preview need no other code.

## Looking after it

- **Back up** the database, `public/uploads/` and `writable/site-config.php`.
- **Moved to a new address or added SSL?** Change `baseURL` in `writable/site-config.php`.
- **Locked out?** Run `php spark admin:password name@example.org`.
- **Start again?** Delete `writable/site-config.php` and use an empty database.
- **Email alerts** use the server's mail function. For SMTP, set `email.protocol`, `email.SMTPHost`, `email.SMTPUser` and `email.SMTPPass` in a `.env` file.

The scanned trust deed contains Aadhaar numbers, a PAN, phone numbers and fingerprints. Do not upload it to the site or add it to this repository.

Fonts: Yatra One and Mukta, under the SIL Open Font License (`public/assets/fonts/`).
