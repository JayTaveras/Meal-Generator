<?php

require_once('db_connect.php');

$query = "SELECT * FROM meals ORDER BY meal_ID";
$statement = $db->prepare($query);
$statement->execute();
$meals = $statement->fetchAll();
$statement->closeCursor();

shuffle($meals);
echo $meals[0]["meal_Name"];

include("index.php");


?>