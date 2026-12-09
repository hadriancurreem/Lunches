<?php
print_r($_POST);
include_once("connection.php");

$stmt=$conn->prepare("INSERT INTO tblfood
(FoodID, Name, Number, Category, Price)
VALUES
(NULL, :Name, :Number, :Category, :Price);
");
$stmt->bindParam(":Name",$_POST["name"]);
$stmt->bindParam(":Number",$_POST["number"]);
$stmt->bindParam(":Category",$_POST["category"]);
$stmt->bindParam(":Price",$_POST["price"]);
$stmt->execute();
?>