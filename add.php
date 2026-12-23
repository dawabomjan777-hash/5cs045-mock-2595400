<?php 
require 'connect.php';
$title = '';
$pages = '';
$error = '';

if ($_SERVER['REQUEST_METHOD']=='POST'){
	$title = trim($_POST['Title']?? '');
	$pages= trim($_POST['Pages']?? '');

if ($title === '' || mb_strlen($title) >100){
	$pages = "Enter a valid title";
}elseif(!is_numeric($pages) || $pages < 1){
	$error = "Enter a valid pages";
	
}else{
$stmt=$pdo->prepare("INSERT INTO Exambooks (Title, Pages) VALUES (?, ?)");
	$stmt->execute([$title, $pages]);
	header('location: index.php');
	exit;
}
}
?>
<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="style.css">
	<title>Add Books</title>
</head>
<body>

<h1>Add Books</h1>
<p style="color:red;">
<?php echo htmlspecialchars($error)?>
</p>
<form method ="post">
	<label for="Title">Book name:</label>
	<input type="text" id="name" name="title" value="<?php echo htmlspecialchars($title);?>"required>
	<label for="pages">Pages:</label>
	<input type="text" id="pages" name="pages" min="0" value="<?php echo htmlspecialchars($pages);?>"required>
	<br><br>
	<button type="submit">Books list</button>
</form>
<div class="card">
	<?php
$str = "'Title' & 'Pages'";
echo htmlspecialchars($str, ENT_COMPAT);
echo "<br>"; 
?>
</div>
<p><a href="index.php">Back </a></p>
</body>
</html>