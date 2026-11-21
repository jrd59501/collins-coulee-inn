# Collins Coulee Inn

A booking site and staff system for a small (made-up) inn on a wheat farm outside Collins, Montana.
Guests search open rooms, book, and pay a deposit with Stripe. Staff run the front desk, and the manager handles activities, prices, staff and reports.

Built with Laravel 13, MySQL and Stripe Checkout in test mode.

Live site: https://collins-coulee-inn.azurewebsites.net

## What you need

- PHP 8.3 or newer (a patched version: 8.3.36+, 8.4.27+ or 8.5.12+)
- Composer
- Node.js and npm
- MySQL 8
- A free Stripe account (test mode)

## Setup

1. Get the code and install everything

   ```bash
   git clone https://github.com/jrd59501/collins-coulee-inn.git
   cd collins-coulee-inn
   composer install
   npm install
   ```

2. Make your settings file

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. Make an empty MySQL database called `collins_coulee`, then put your MySQL username and password in `.env` (`DB_USERNAME` and `DB_PASSWORD`).

4. Add your Stripe test key

   In the Stripe dashboard, go to Developers > API keys and copy the **secret** key that starts with `sk_test_`. Paste it into `.env`:

   ```
   STRIPE_SECRET=sk_test_...
   ```

   Never put this key in the code or on GitHub.

5. Build the database with sample data

   ```bash
   php artisan migrate --seed
   ```

   Or load the ready-made SQL file instead: `mysql -u root -p collins_coulee < database/collins-coulee.sql`

6. Start the site

   ```bash
   composer run dev
   ```

   Then open http://127.0.0.1:8000

## Test logins (your computer only)

The sample data makes three accounts. Every password is `password`.

- Guest: test@example.com
- Front desk: desk@example.com
- Manager: manager@example.com

These are not on the live site. The live site has its own staff logins with real passwords.

## Paying in test mode

Use Stripe's test card `4242 4242 4242 4242` with any future date and any 3-digit code. No real money moves.
To see a declined card, use `4000 0000 0000 0002`.

## Emails

Password reset emails are written to `storage/logs/laravel.log` instead of being sent. Failed logins and Stripe problems are logged there too.

## Tests

```bash
php artisan test
```

The tests use their own empty database in memory, so they never touch your real data. GitHub runs them on every push.

## Deploying

Pushing to `main` builds the site and sends it to Azure (App Service on Linux, PHP 8.4, Free F1 plan, with Azure Database for MySQL).
`azure/startup.sh` runs each time the app starts: it points nginx at the `public` folder, updates the database, and fills in the rooms and activities the first time.
The real passwords and keys live in the App Service settings, not in the code.

## Photo credits

The farm photos are mine. Room photos are from Unsplash, listed in `PHOTO-CREDITS.md`.
