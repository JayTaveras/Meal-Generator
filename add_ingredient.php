<?php

$primaryIngredient = filter_input(INPUT_POST,"primaryIngredient");

if ($primaryIngredient == NULL){
   $error = "Invalid Input. Check all fields.";
   include("error.php");
} else {
require("db_connect.php");
$query = "INSERT INTO ingredients(primary_Ingredient) VALUES (:primaryIngredient)";
$statement = $db->prepare($query);
$statement->bindParam(":primaryIngredient", $primaryIngredient);
$statement->execute();
$statement->closeCursor();
}

include("index.php");
?>