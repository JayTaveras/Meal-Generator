<?php

$mealName = filter_input(INPUT_POST, "mealName");
$ingredientID = filter_input(INPUT_POST,"ingredient_ID",FILTER_VALIDATE_INT);


if ($mealName == NULL || $ingredientID == NULL) {
   $error = "Invalid Input. Check all fields.";
   include("error.php");
} else {
require_once("db_connect.php");
$query = "INSERT INTO meals (meal_Name, ingredient_ID) VALUES (:mealName, :ingredientID)";
$statement = $db->prepare($query);
$statement->bindParam(":mealName", $mealName);
$statement->bindParam(":ingredientID", $ingredientID);
$statement->execute();
$statement->closeCursor();
}
include("index.php");
?>


