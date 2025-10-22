# OWL
## Installation Guide
### Docker
1) Clone the repository:<br>
   `git clone https://github.com/psp-express-it/oms-wms.git .`


2) Set up environment variables for docker:  <br>
   Rename .env.example to .env using the command:  <br>
   `mv .env.example .env`


3) Build Docker containers:  <br>
   `sudo docker-compose up -d`


4) Create a terminal in the PHP container, use the command:  <br>
   `sudo docker exec -it owl-php bash`  <br>
   or use IDE tools, you should be in PHP container in /var/www/laravel folder


5) Install dependencies and build the project:  <br>
   `composer install`


6) Set up environment variables. Rename .env.example to .env using the command:  <br>
   `mv .env.example .env`


7) Migrations  <br>
      `php artisan migrate --path=database/migrations/landlord`


8) Seeders   <br>
   `php artisan db:seed --class=PermissionsTableSeeder`


9) Create user and set ROOT permissions  <br>
    `php artisan make:filament-user`  <br>
        ...  <br>
    `php artisan user:assign-root-permissions`  <br>


10) Generate app key:  <br>
    `php artisan key:generate`


Ready: localhost:180000
Admin panel: localhost:180000/admin

After adding or changing tenant migrations, you can perform the migration using the command:

    php artisan tenants:artisan "migrate --path=database/migrations/tenant --database=tenant"