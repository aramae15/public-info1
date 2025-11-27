<?php
require "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$name = trim($data['name']);
$email = trim($data['email']);
$number = trim($data['number']);
$birthday = trim($data['birthday']);
$address = trim($data['address']);
$password = trim($data['password']);

if (!$name || !$email || !$password) {
    echo json_encode(["status"=>"error","message"=>"Name, email and password are required"]);
    exit;
}

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (name,email,number,birthday,address,password) VALUES (?,?,?,?,?,?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssss",$name,$email,$number,$birthday,$address,$hashed_password);

if($stmt->execute()){
    echo json_encode(["status"=>"success","message"=>"Signup successful"]);
}else{
    echo json_encode(["status"=>"error","message"=>$conn->error]);
}

$stmt->close();
$conn->close();
?>
