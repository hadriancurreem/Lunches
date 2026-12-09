<?php
print_r($_POST);
include_once("connection.php");

$username = $_POST["surname"].".".$_POST["forename"][0];
echo($username);
if($_POST["role"]=="student"){
    $role=0;
}else{
    $role=1;
}

$stmt=$conn->prepare("INSERT INTO Tblusers
(UserID, Forename, Surname, House, Year, Balance, Password, Role, Username)
VALUES
(NULL, :Forename, :Surname, :House, :Year, :Balance, :Password, :Role, :Username)");
$stmt->bindParam(':Forename', $_POST['forename']);
$stmt->bindParam(':Surname', $_POST['surname']);
$stmt->bindParam(':House', $_POST['house']);
$stmt->bindParam(':Year', $_POST['year']);
$stmt->bindParam(':Balance', $_POST['balance']);
$stmt->bindParam(':Password', $_POST['password']);
$stmt->bindParam(':Username',$username);
$stmt->bindParam(':Role',$role);
$stmt->execute(); 
?>