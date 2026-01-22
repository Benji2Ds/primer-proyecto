<?php
session_start();
$host = "127.0.0.1";
$port = "3306";
$dbname = "test";
$username = "root";
$password = "";

$objPDO = new PDO("mysql:host=$host;port=$port;dbname=$dbname", $username, $password);
$objPDO->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


?>
