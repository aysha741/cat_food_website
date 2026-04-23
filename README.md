# Purrfect Bites

Professional Laravel + MySQL e-commerce website for cat food.

## MySQL Database

Run the SQL file below in MySQL to create the database and local user:

`database/mysql/create_cat_food.sql`

Recommended `.env` database values:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cat_food
DB_USERNAME=cat_food_user
DB_PASSWORD=catfood123
```

## Local Setup

1. Copy `.env.example` to `.env`
2. Update the MySQL credentials
3. Run `composer install`
4. Run `npm install`
5. Run `php artisan key:generate`
6. Run `php artisan migrate --seed`
7. Run `npm run dev`
8. Run `php artisan serve`

## Fixed Admin Login

- Email: `admin@purrfectbites.com`
- Password: `Admin@12345`
