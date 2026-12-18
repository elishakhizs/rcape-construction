# RCape Construction

Laravel 12 website for RCape Construction, with home, services and contact pages. The contact form saves enquiries to the `contact_messages` table and emails the configured enquiries inbox.

## Requirements

- PHP 8.2 or newer with Laravel's required extensions
- Composer 2
- Node.js and npm for building Vite assets
- MySQL in production (SQLite can be used for local development and tests)

## Local setup

```sh
composer install
cp .env.example .env
php artisan key:generate
npm ci
npm run build
php artisan migrate
php artisan serve
```

Set the database values in `.env` before running migrations if you are not using the local SQLite setup.

## Contact email setup

The contact form stores every valid enquiry before attempting to send an email. Configure these values in the server's private `.env` file; do not commit real credentials:

```dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_HOST=your-provider-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-authorized-mailbox
MAIL_PASSWORD=your-mailbox-password
MAIL_FROM_ADDRESS=your-authorized-mailbox
MAIL_FROM_NAME="RCape Construction"
CONTACT_FORM_TO=the-inbox-that-receives-enquiries
```

Use the SMTP host, port and security mode supplied by the mailbox provider. The From address must be a mailbox that provider authorizes. `CONTACT_FORM_TO` is the destination inbox; replies to enquiry emails go to the customer's submitted email address. After changing `.env`, run `php artisan config:clear` and then `php artisan config:cache`.

The contact POST endpoint is rate-limited. If delivery is not configured or SMTP rejects a message, the enquiry remains saved and the site reports that email notification failed; the cause is written to `storage/logs/laravel.log` without recording the enquiry body.

## HostAfrica deployment

Keep the Laravel project outside the public web root. After pulling `main`, from the project directory:

```sh
composer install --no-dev --optimize-autoloader --no-interaction
npm ci
npm run build
php artisan config:clear
php artisan migrate --force
php artisan config:cache
```

The domain document root should expose only the files in Laravel's `public` directory. Keep `.env`, `vendor`, `app`, `bootstrap` and the rest of the project private. `.env`, `vendor`, `node_modules` and `public/build` are excluded from Git so server credentials and generated files do not create pull conflicts.
