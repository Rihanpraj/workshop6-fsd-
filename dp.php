<?php 
  
  $server ="10.80.0.250";
  $database="np03cs4a240234";
  $username ="np03cs4a240234";
  $password = "UfTswwGDXv";

try{
  $pdo = new PDO("mysql:host=$server;dbname=$database;",$username,$password);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  echo "Database connected successfully";
}catch(PDOException $e){
    die("Unable to connect to database".$e->getMessage());
}
?>