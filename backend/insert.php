<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include "db.php";

$data = json_decode(file_get_contents("php://input"));

if(
    empty($data->firstname) ||
    empty($data->lastname) ||
    empty($data->gender) ||
    empty($data->country) 
){
    echo json_encode(["error" => "Please fill all fields"]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO users (firstname, lastname, gender, country) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $data->firstname, $data->lastname, $data->gender, $data->country);
if($stmt->execute()){
    echo json_encode(["message" => "User added successfully"]);
}else{
    echo json_encode(["error" => "Error adding user"]);
}

    $stmt->close();
    $conn->close();

// $sql = "INSERT INTO users (firstname, lastname, gender, country) VALUES ('{$data->firstname}', '{$data->lastname}', '{$data->gender}', '{$data->country}')";

// if($conn->query($sql) === TRUE){
//     echo json_encode(["success" => "User added successfully"]);
// }else{
//     echo json_encode(["error" => "Error adding user"]);
// }









?>