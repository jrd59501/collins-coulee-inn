# Collins Coulee Inn

Justin Denny

Professor Evan Enke

CISY 8403 Capstone

PHP Web Lab 1: A hotel booking content management system that lets guests book and pay for rooms, lets logged-in users add, edit, and delete their own reviews of activities, lets anyone read reviews without logging in, and stores everything in a database.

## What I Built

I built a booking site for Collins Coulee Inn, a made-up inn on a farm in Collins, Montana. Guests can search for open rooms by date, book one or more rooms, and pay a 20% deposit or the full amount with Stripe in test mode. Guests who stayed can review the activities they did, and anyone can read the reviews.

The inn also has its own staff side. The front desk can book rooms for walk-ins and callers, check guests in, take the balance, and log room repairs. The manager can do all of that plus add activities, manage staff accounts, edit the FAQ, change settings, and see reports.

It's built with Laravel, MySQL, and Stripe, and it's live on Azure.

Live site: https://collins-coulee-inn.azurewebsites.net/

**Demo logins (live site)**

- Guest: make your own account with Register
- Front desk: desk@collinscoulee.test / FrontDesk2026
- Manager: manager@collinscoulee.test / Manager2026

## Build Steps

1. Installed PHP 8.5.12 (patched for PHP2Shell), Composer, Laravel, Node, and MySQL on Linux Mint. Made a separate database user just for the site so it doesn't use the admin account.
2. Created the Laravel project with the Livewire starter kit and trimmed login down to registration and password confirmation. Set up GitHub with tests running on every push.
3. Built the database with migrations: users, rooms, activities, reservations, bookings, payments, reviews, activity bookings, room blocks, FAQs, settings, and seasons. Seeded 14 rooms, 9 activities, settings, and test accounts.
4. Built the public activities pages with star ratings, and the review form so logged-in guests can add, edit, and delete their own review.

   ![Pheasant Hunt activity page showing a guest review, viewed while logged out](docs/screenshots/activity-review.png)

5. Built the price calculator for weekend and hunting season prices, the 8% lodging tax, and the 20% deposit. Then built the rooms page, which only shows rooms open for the dates picked, with the room price for the whole stay. In the screenshot, a Friday to Sunday stay shows $320 for a queen room: $140 a night plus $20 for each weekend night.

   ![Rooms page search for Jan 15 to 17, 2027, showing open rooms with weekend prices](docs/screenshots/rooms-search.jpg)

6. Built booking for one or more rooms with a warning when the dates are different, a 30-minute hold, and a database transaction so two people can't book the same room.

   ![Cart with two rooms on different dates, showing the different-dates warning, tax, total, and 20% deposit](docs/screenshots/cart.jpg)

7. Added Stripe test payments for the deposit or the full amount, and a My Bookings page.

   ![Stripe test checkout for the $100 deposit on Reservation #12](docs/screenshots/stripe-deposit.jpg)

   ![My Bookings showing Reservation #12 as confirmed](docs/screenshots/my-bookings.jpg)

   ![Reservation #12 after paying: payment received, $100 paid, $440 due at check-in](docs/screenshots/reservation-paid.jpg)

8. Added cancelling, editing, and moving dates with the 3-day rule and the fees, with real Stripe test refunds.

   ![Reservation #13 for tomorrow night, inside the 3-day window, showing the cancel fee](docs/screenshots/cancel-fee.jpg)

9. Built the front desk page with arrivals, departures, check-in, mark paid, walk-in bookings, and the maintenance log.

   ![Front desk page with today's arrivals, guests staying, and rooms open tonight](docs/screenshots/front-desk.jpg)

10. Built the manager page for activities, staff accounts, the FAQ, settings, the 30-day trash, and reports.

    ![Manager Reports page for December 2026 with money in, refunds, occupancy, and top rooms](docs/screenshots/manager-reports.jpg)

11. Deployed to Azure App Service from GitHub with an Azure MySQL database. The Stripe key and staff passwords are set in Azure's settings, not in the code.

    ![Live home page at collins-coulee-inn.azurewebsites.net](docs/screenshots/live-home.jpg)

## What Changed Along the Way

- **Too many login features.** I accidentally turned on every login feature in the starter kit. Turning them back off broke the login pages, and the tests caught it, so I fixed the pages to hide passkey options.
- **Livewire to controllers.** I started with Livewire components but switched to normal controllers and Blade pages because they were easier to follow and explain.
- **Admin area added.** My needs assessment listed an admin area as a could-have. After talking through how a real inn works, it became a must, since the front desk needs to book rooms and check people in.
- **Reservations table added.** Guests can book more than one room at once, so I added reservations to hold the rooms, the deposit, and the payments together.
- **Prices and tax.** I added weekend and hunting season pricing and Montana's 8% lodging tax, which my needs assessment had left out.
- **Verified reviews.** Only guests who actually did an activity can review it now, instead of anyone with an account.
- **Soft deletes.** Deleted reviews and activities go to a 30-day trash first, so mistakes can be undone.

## Security

- **SQL injection:** All database queries go through Laravel's query builder, which uses prepared statements, so user input never goes straight into a query.
- **XSS:** Everything users type is shown with Blade's escaped output, so a script in a review just shows up as text.
- **Validation:** Every form is checked on the server, like ratings being 1 to 5 and dates being in range.
- **CSRF:** Every form has a CSRF token, so other sites can't send fake requests.
- **Mass assignment:** Fields like status, role, user, and prices are left out of `$fillable`, so a form can't set them.
- **Access control:** Guests can only see and change their own reservations and reviews. Staff pages are locked to staff roles, and manager-only actions are locked to managers. Trying another guest's URL returns a 403.
- **Payments:** Totals are figured out on the server, and a booking only shows as paid after Stripe confirms it. Card numbers never touch the site.
- **Login:** Passwords are hashed, login attempts are rate limited, and sessions are wiped on logout.
- **Secrets:** On my laptop, keys and passwords live in the .env file, which is kept out of GitHub. On Azure they're set in the app's settings, so they're never in the code.
- **PHP2Shell:** The site runs on PHP 8.5.12 or newer, which is patched for it.

Before handing it off to a real inn, the demo guests and bookings would need to be removed, and the staff passwords changed from the demo ones. Email verification isn't turned on, which would also be worth adding.

## Testing

41 automated tests run on GitHub every time I push. They cover prices, room search, availability, booking, login, and who can open which pages. I also tested the main things by hand:

- Searching dates only shows open rooms, and a room that's booked or blocked for repairs doesn't show up
- Two bookings can't overlap on the same room
- Paid, declined, and canceled Stripe test payments all end up with the right status
- Cancelling inside 3 days charges the right fee, and outside 3 days is free
- A logged-out visitor can read reviews but can't write one
- One guest can't open or change another guest's booking or review
- A guest can't get into the front desk or manager pages
- A script typed into a review shows as plain text

![GitHub Actions test run with every step passing](docs/screenshots/github-tests.jpg)

The latest run: 41 tests passed (80 checks).

## Self-Evaluation

The site does everything the lab asked for, and more than my needs assessment planned. The biggest thing I learned was that planning the business rules first made the coding go faster. Talking through how a real inn handles deposits, cancellations, and the front desk changed what I built, especially adding the admin side.

Some of the photos on the site are my own. The room photos came from online and are just placeholders, so they would be swapped out for real photos of the inn before it went live.

If I did it again, I would plan the reservations table from the start instead of changing the database partway through. I'd also write more tests as I go instead of saving testing for the end.

The most fun part was making it personal. The inn is based on my family's farm in Montana, and I got to use some of my own pictures. Compared to my bakery lab, it was a lot more fun to build something I actually cared about.

Future work:

- Real photos of the rooms
- The follow-up email for unpaid bookings
- Email verification before going live
- More design polish

## Run it on your computer

You need PHP 8.3 or newer (a patched version: 8.3.36+, 8.4.27+ or 8.5.12+), Composer, Node.js and npm, MySQL 8, and a free Stripe account in test mode.

1. Get the code and install everything:

   ```bash
   git clone https://github.com/jrd59501/collins-coulee-inn.git
   cd collins-coulee-inn
   composer install
   npm install
   ```

2. Make your settings file:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. Make an empty MySQL database called `collins_coulee`, then put your MySQL username and password in `.env` (`DB_USERNAME` and `DB_PASSWORD`).

4. Copy your Stripe test secret key (starts with `sk_test_`) into `.env` as `STRIPE_SECRET`. Never put this key in the code or on GitHub.

5. Build the database with sample data:

   ```bash
   php artisan migrate --seed
   ```

   Or load the ready-made SQL file instead: `mysql -u root -p collins_coulee < database/collins-coulee.sql`

6. Start the site with `composer run dev`, then open http://127.0.0.1:8000

The sample data makes three local accounts, and every password is `password`: test@example.com (guest), desk@example.com (front desk), and manager@example.com (manager). Stripe's test card is `4242 4242 4242 4242` with any future date and any 3-digit code. Run the tests with `php artisan test`.

## Photo credits

The farm photos are mine. Room photos are from Unsplash, listed in `PHOTO-CREDITS.md`.
