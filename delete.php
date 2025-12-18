<?php
require 'connectiondb.php';
$id = $_POST['id'];
$stmt = $pdo->prepare("DELETE FROM students WHERE id = :id");
$stmt->execute([':id' => $id]);
header("Location: index.php");
