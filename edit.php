<?php
require 'connectiondb.php';
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = :id");
$stmt->execute([':id' => $id]);
$student = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $sql = "UPDATE students SET name=:name, email=:email, course=:course WHERE id=:id";
  $stmt = $pdo->prepare($sql);
  $stmt->execute([
    ':name' => $_POST['name'],
    ':email' => $_POST['email'],
    ':course' => $_POST['course'],
    ':id' => $id
  ]);
  header("Location: index.php");
}
?>
<form method="post">
  <input type="text" name="name" value="<?= $student['name'] ?>"><br>
  <input type="email" name="email" value="<?= $student['email'] ?>"><br>
  <input type="text" name="course" value="<?= $student['course'] ?>"><br>
  <button type="submit">Update</button>
</form>
