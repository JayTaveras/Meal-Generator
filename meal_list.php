<?php

require("db_connect.php");
$query = "SELECT meal.meal_Name, ingredient.primary_Ingredient 
FROM meals meal JOIN ingredients ingredient ON meal.ingredient_ID = ingredient.ingredient_ID
ORDER BY meal.meal_ID";

$statement = $db->prepare($query);
$statement->execute();
$meals = $statement->fetchAll();
$statement->closeCursor();
?>

<html>
    <head>  
        <title>Meals List</title>
    </head>

    <body>
        <table>
            <tr>
                <th>Meal Name </th>
                <th>Primary Ingredient</th>
            </tr>

            <?php foreach ($meals as $meal) : ?>
            <tr>
                <td> <?php echo $meal["meal_Name"]; ?> </td>
                <td> <?php echo $meal["primary_Ingredient"]; ?> </td>
            </tr>



            <?php endforeach ?>
        </table>

        <div>
            <a href="index.php">Meal Generator </a> <br>
            <a href="add_meal_form.php">Add Meals To The Generator </a>
        </div>
    </body>
</html>