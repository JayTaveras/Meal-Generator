-- create the database
CREATE database if not exists meals_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

-- Switch to Database
USE meals_db;

-- create table

CREATE table if not exists ingredients (
    ingredient_ID INT AUTO_INCREMENT primary key,
    primary_Ingredient VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);

CREATE table if not exists meals (
    meal_ID INT AUTO_INCREMENT primary key,
    meal_Name VARCHAR(255) not null,
    ingredient_ID int not null,
    FOREIGN KEY (ingredient_ID) REFERENCES ingredients(ingredient_ID),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


