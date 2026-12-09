#!/bin/bash
# Azure runs this every time the app starts.

# Use our nginx settings so the site starts in the public folder
cp /home/site/wwwroot/azure/nginx.conf /etc/nginx/sites-available/default
service nginx reload

cd /home/site/wwwroot

# Clear the saved settings so new Azure settings are used below
php artisan config:clear

# Make or update the database tables
php artisan migrate --force

# Add the rooms, activities, prices and FAQ the first time only.
# The file in /home remembers that this already happened.
if [ ! -f /home/collins-seeded ]; then
    php artisan db:seed --class=RoomSeeder --force
    php artisan db:seed --class=ActivitySeeder --force
    php artisan db:seed --class=InnSetupSeeder --force
    touch /home/collins-seeded
fi

# Make the manager and front desk logins if they don't exist yet
php artisan db:seed --class=StaffSeeder --force

# Add the sample guests and bookings once (it skips itself if they're already there)
php artisan db:seed --class=DemoSeeder --force

# Save config, routes and views so pages load faster
php artisan config:cache
php artisan route:cache
php artisan view:cache
