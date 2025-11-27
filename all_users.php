<?php
require "db.php";

$sql = "SELECT id, name, email, number, birthday, address FROM users ORDER BY id DESC";
$result = $conn->query($sql);

$users = [];
while($row = $result->fetch_assoc()){
    $users[] = $row;
}

echo json_encode($users);

$conn->close();
?>
