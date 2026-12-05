<?php
declare(strict_types=1);

// Логика: счётчик посещений и дата последнего визита из cookie
$isFirstVisit = !isset($_COOKIE['visits']);
$visits = (int) ($_COOKIE['visits'] ?? 0) + 1;
$lastVisit = isset($_COOKIE['lastVisit']) ? htmlspecialchars(trim($_COOKIE['lastVisit'])) : '';

// Устанавливаем cookie сроком на 1 сутки
setcookie('visits', (string) $visits, time() + 86400);
setcookie('lastVisit', date('d-m-Y H:i:s'), time() + 86400);

$message = $isFirstVisit
	? 'Добро пожаловать!'
	: "Вы зашли на страницу $visits раз<br>Последнее посещение: $lastVisit";
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Последний визит</title>
</head>
<body>
	<h1>Последний визит</h1>
	<p><?= $message ?></p>
</body>
</html>