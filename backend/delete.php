<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include "db.php";

$data = json_decode(file_get_contents("php://input"));
$sql = "DELETE FROM users WHERE id = $data->id";

if($conn->query($sql) === TRUE){
    echo json_encode(["success" => "User deleted successfully"]);
}else{
    echo json_encode(["error" => "Error deleting user"]);
}

// $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
// $stmt->bind_param("s", $data->id);
// if($stmt->execute()){
//     echo json_encode(["success" => "User deleted successfully"]);
// }else{    
//     echo json_encode(["error" => "Error deleting user"]);
// }        




?>