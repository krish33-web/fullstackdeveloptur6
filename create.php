<?php
require 'connectiondb.php';
$sql = "INSERT INTO students (name, email, course) VALUES (:name, :email, :course)";
$stmt = $pdo->prepare($sql);
$stmt->execute([
  ':name' => $_POST['name'],
  ':email' => $_POST['email'],
  ':course' => $_POST['course']
]);
header("Location: index.php");
