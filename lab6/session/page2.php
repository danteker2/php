<?php
declare(strict_types=1);

session_start();
include __DIR__ . '/savepage.inc.php';
?>
<!doctype html>
<html lang="ru">
<head>
	<meta charset="utf-8">
	<title>Страница 2</title>
</head>
<body>
	<h1>Страница 2</h1>
	<?php include __DIR__ . '/menu.inc.php'; ?>
	<?php include __DIR__ . '/visited.inc.php'; ?>
</body>
</html>