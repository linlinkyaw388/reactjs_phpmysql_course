<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include "db.php";

$result = $conn->query("SELECT * FROM users");
$users = [];
while($row = $result->fetch_assoc()){
    $users[] = $row;
}
echo json_encode($users);
exit();

// $stmt = $conn->prepare("SELECT * FROM users");
// if($stmt->execute()){
//     $result = $stmt->get_result();
//     $data = [];
//     while($row = $result->fetch_assoc()){
//         $data[] = $row;
//     }
//     echo json_encode($data);
// }

?>