<?php
require "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$email = trim($data['email'] ?? '');
$password = trim($data['password'] ?? '');
$role = trim($data['role'] ?? '');

if($role === "admin"){
    if($email === "admin" && $password === "12345"){
        echo json_encode([
            "status"=>"success",
            "user"=>["id"=>0,"name"=>"Admin","email"=>"admin"]
        ]);
    } else {
        echo json_encode(["status"=>"error","message"=>"Invalid admin credentials"]);
    }
    exit;
}

if($role === "user"){
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows===1){
        $user = $result->fetch_assoc();
        if(password_verify($password,$user['password'])){
            echo json_encode(["status"=>"success","user"=>$user]);
        } else {
            echo json_encode(["status"=>"error","message"=>"Invalid password"]);
        }
    } else {
        echo json_encode(["status"=>"error","message"=>"User not found"]);
    }

    $stmt->close();
    $conn->close();
    exit;
}

echo json_encode(["status"=>"error","message"=>"Invalid role selected"]);
?>
