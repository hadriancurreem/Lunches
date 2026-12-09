<?php
$servername="localhost";
$username="root";
$password="root";


$conn=new PDO("mysql:host=$servername", $username, $password);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$sql = "CREATE DATABASE IF NOT EXISTS lunches";
$conn->exec($sql);
echo("Database created successfully<br>");
$sql="USE lunches";
$conn->exec($sql);
echo("Database selected successfully<br>");

$stmt=$conn->prepare("DROP TABLE IF EXISTS Tblusers;
CREATE TABLE Tblusers
(UserID INT(4) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
Forename  VARCHAR(30) NOT NULL,
Surname  VARCHAR(30) NOT NULL,
House VARCHAR(30) NOT NULL,
Year INT(2) NOT NULL,
Balance DECIMAL (5,2) NOT NULL,
Password  VARCHAR(200) NOT NULL,
Role TINYINT(1) NOT NULL,
Username VARCHAR(30) NOT NULL);
");
$stmt->execute();
echo("Table Tblusers created successfully<br>");
#populate with default data
$stmt=$conn->prepare("INSERT INTO Tblusers
(UserID, Forename, Surname, House, Year, Balance, Password, Role, Username)
VALUES
(NULL, 'bob','Smith','StA',12,15.50,'123456789',0,'smith.b'),
(NULL, 'jane','Smith','D',9,5.50,'123456789',0,'smith.j'),
(NULL, 'bob','jones','Sc',12,15.50,'123456789',1,'jones.b')
");

$stmt->execute(); 


$stmt= $conn->prepare("DROP TABLE IF EXISTS tblfood;
CREATE TABLE tblfood
(FoodID INT(4) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
Name VARCHAR(40) NOT NULL,
Number INT(2) NOT NULL,
Category VARCHAR(20) NOT NULL,
Price DECIMAL(15,2) NOT NULL)
");
$stmt->execute();
echo("Table tblfood created successfully<br>");

$stmt=$conn->prepare("DROP TABLE IF EXISTS tblorder;
CREATE TABLE tblorder
(OrderID INT(4) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
Status  VARCHAR(20) NOT NULL,
UserID INT(4) NOT NULL,
Orderdate DATETIME);
");
$stmt->execute();
echo("Table tblorder created successfully<br>");

$stmt=$conn->prepare("DROP TABLE IF EXISTS tblbasket;
CREATE TABLE tblbasket
(OrderID INT(4) NOT NULL,
Quantity  INT(2) DEFAULT 1,
FoodID INT(4) NOT NULL,
PRIMARY KEY (OrderID, FoodID));
");
$stmt->execute();
echo("Table tblbasket created successfully<br>");
?>