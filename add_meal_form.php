<?php 
require("db_connect.php");
$query = "SELECT * FROM ingredients ORDER BY ingredient_ID";
$statement = $db->prepare($query);
$statement->execute();
$ingredients = $statement->fetchAll();
$statement->closeCursor();
?>


<!DOCTYPE html>
<html>
    <head>
        <title> Add New Meals </title>
    </head>

    <body>
        <h1> Add New Meals </h1>
        <form action="add_meal.php" id="add_meal_form" method="post">
            <label>Meal Name: </label>
            <input type="text" name="mealName" value="<?php echo htmlspecialchars($mealName ?? '', ENT_QUOTES, 'UTF-8')?>">

<!-- Make The Primary Ingredient Section a List of Preset Categories -->
            <label>Primary Ingredient: </label>
            <select name="ingredient_ID">
                <?php foreach ($ingredients as $ingredient) : ?>
                <option value="<?php echo $ingredient["ingredient_ID"]; ?>">
                    <?php echo $ingredient["primary_Ingredient"]; ?>
                </option>
                <?php endforeach; ?>
            </select>

            <input type="submit" value="Add">
        </form>

<!-- Create Another "Add Primary Ingredient" Form -->
        <h1> Add A New Primary Ingredient </h1>
        <form action="add_ingredient.php" id="add_meal_form" method="post">
            <label> Primary Ingredient Name: </label>
            <input type="text" name="primaryIngredient" value=" <?php echo htmlspecialchars($primaryIngredient ?? '', ENT_QUOTES, 'UTF-8')?>">
            <input type="submit" value="Add">
        </form>

        <a href="index.php">Meal Generator </a>
    </body>
</html>