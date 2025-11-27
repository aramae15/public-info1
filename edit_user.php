<?php
require "db.php";
$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'];
$name = $data['name'];
$email = $data['email'];
$number = $data['number'];
$birthday = $data['birthday'];
$address = $data['address'];

$stmt = $conn->prepare("UPDATE users SET name=?, email=?, number=?, birthday=?, address=? WHERE id=?");
$stmt->bind_param("sssssi",$name,$email,$number,$birthday,$address,$id);

if($stmt->execute()){
  echo json_encode(["status"=>"success","message"=>"User updated successfully"]);
}else{
  echo json_encode(["status"=>"error","message"=>"Error updating user"]);
}
$stmt->close();
$conn->close();
?>
