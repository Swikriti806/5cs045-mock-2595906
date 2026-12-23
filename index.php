<?php
require 'connect.php';

$title="";
$pages="";
$error="";
$titleErr="";
$pageErr="";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $title = trim($_POST["title"]);
  $pages = trim($_POST["pages"]);

  if (empty(trim($_POST["name"]))) {
    $titleErr = "Title is required";
  } else {
    $title = trim($_POST["title"]);
    }

    if (empty($_POST["pages"])) {
    $pageErr = "Write the page.";
  } else {
    $pages = trim($_POST["pages"]);
  }
}

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>EXAM</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<header>
		<h1 class="title">Exam Books</h1>
	</header>

	<main>
		<form>
			<div class="card">
				Book Title: <input type="text" name="title" value="<?= htmlspecialchars($title) ?>"required><br>
				Pages: <input type="number" name="pages" value="<?= htmlspecialchars($pages) ?>"required> <br>
				<button type="submit">Done</button>
			</div>

			<div class="card">
				Book Title: <input type="text" name="title" value="<?= htmlspecialchars($title) ?>" required><br>
				Pages: <input type="number" name="pages" value="<?= htmlspecialchars($pages) ?>"required> <br>
				<button type="submit">Done</button>
			</div>

			<div class="card">
				Book Title: <input type="text" name="title" value="<?= htmlspecialchars($title) ?>"required><br>
				Pages: <input type="number" name="pages" value="<?= htmlspecialchars($pages) ?>"required> <br>
				<button type="submit">Done</button>
			</div>


		</form>
	</main>
</body>
</html>
