CREATE DATABASE IF NOT EXISTS `cat_food`
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

CREATE USER IF NOT EXISTS 'cat_food_user'@'localhost' IDENTIFIED BY 'catfood123';
GRANT ALL PRIVILEGES ON `cat_food`.* TO 'cat_food_user'@'localhost';
FLUSH PRIVILEGES;
