<?php
require 'connectiondb.php';
$stmt = $pdo->query("SELECT * FROM students ORDER BY id DESC");
$students = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><title>Student List</title></head>
<body>
<h1>Student List</h1>
<table border="1">
<tr><th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Actions</th></tr>
<?php foreach ($students as $s): ?>
<tr>
  <td><?= htmlspecialchars($s['id']) ?></td>
  <td><?= htmlspecialchars($s['name']) ?></td>
  <td><?= htmlspecialchars($s['email']) ?></td>
  <td><?= htmlspecialchars($s['course']) ?></td>
  <td>
    <a href="edit.php?id=<?= $s['id'] ?>">Edit</a>
    <form action="delete.php" method="post" style="display:inline">
      <input type="hidden" name="id" value="<?= $s['id'] ?>">
      <button type="submit">Delete</button>
    </form>
  </td>
</tr>
<?php endforeach; ?>
</table>

<h2>Add Student</h2>
<form action="create.php" method="post">
  <input type="text" name="name" placeholder="Name" required><br>
  <input type="email" name="email" placeholder="Email" required><br>
  <input type="text" name="course" placeholder="Course" required><br>
  <button type="submit">Add</button>
</form>
</body>
</html>
