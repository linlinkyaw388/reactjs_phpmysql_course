<?php

$host = "localhost";
$user = "root";
$passwrod = "";
$database = "reactjs_phpmysql";

$conn = new mysqli($host, $user, $passwrod, $database);

if($conn->connect_error){
    die("connection failed:" .$conn->error);
}

?>