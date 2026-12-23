<?php
  require 'connect.php';
  $stmt = $pdo->query("SELECT * FROM exam_books");
  $exam_books= $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Exam Books</title>
</head>
<link rel="stylesheet" href="style.css">
<body>

<h1>Exam Books</h1>
<table border ="1">
  <tr>
    <th>BookID</th>
    <th>Title</th>
    <th>Pages</th>
  </tr>
 <?php foreach($exam_books as $row): ?>
  <tr>
    <td><?=htmlspecialchars($row['bookID'])?></td>
    <td><?=htmlspecialchars($row['title'])?></td>
    <td><?=htmlspecialchars($row['pages'])?></td>
  </tr>

  <?php endforeach; ?>

</table>

</body>
</html>