<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include "db.php";

$data = json_decode(file_get_contents("php://input"));
$sql = "UPDATE users SET firstname = '$data->firstname', lastname = '$data->lastname',
 gender = '$data->gender', country = '$data->country' WHERE id = $data->id";

if($conn->query($sql) === TRUE){
    echo json_encode(["success" => "User updated successfully"]);
}else{
    echo json_encode(["error" => "Error updating user"]);
}

// $stmt = $conn->prepare("UPDATE users SET firstname = ?, lastname = ?, gender = ?, country = ? WHERE id = ?");
// $stmt->bind_param("sssss", $data->firstname, $data->lastname, $data->gender, $data->country, $data->id);
// if($stmt->execute()){
//     echo json_encode(["success" => "User updated successfully"]);
// }else{
//     echo json_encode(["error" => "Error updating user"]);








?>