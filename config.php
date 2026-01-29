<?php 

$db_name = "crud";
$db_host = "localhost";
$db_user = "root";
$db_pass = "";

try{
    $conn =mysqli_connect($db_name, $db_host, $db_user, $db_pass);
} catch(\Throwable $th){
    throw $th;
}