# Meal-Generator
Php Based Website that stores a database of meals in which the user can randomize, add, or remove. (WORK IN PROGRESS)

This website is designed to randomly generate a meal within the database. The database contains a table for meals and it holds the meal name as well as the meal's primary Ingredient. You can choose to add more meals and primary ingredients into the database for further selection. There's also a way to view all the meals in a list.

I implemented the randomizer by adding a submit input with the action related to another form called "meal_generator.php." This file uses a query to create an array out of the meals table and I used a "shuffle($meals)" to randomize the array. From there I simply print the first element in the array.
