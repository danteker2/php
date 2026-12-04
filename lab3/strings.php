<?php
declare(strict_types=1);

/**
 * Проверяет пароль на сложность.
 *
 * @param string $password Проверяемый пароль
 * @return bool true - пароль сложный, false - не удовлетворяет требованиям
 */
function isStrongPassword(string $password): bool
{
	return strlen($password) >= 8
		&& preg_match('/[A-Z]/', $password) === 1
		&& preg_match('/[a-z]/', $password) === 1
		&& preg_match('/[0-9]/', $password) === 1;
}

// Логика
$login = ' User ';
$password = 'megaP@ssw0rd';
$name = 'иван';
$email = 'ivan@petrov.ru';
$code = '<?=$login?>';

$login = mb_strtolower(trim($login));
$passwordMessage = isStrongPassword($password)
	? "Пароль '$password' является сложным"
	: "Пароль '$password' не является сложным";
$name = mb_strtoupper(mb_substr($name, 0, 1)) . mb_substr($name, 1);
$emailMessage = filter_var($email, FILTER_VALIDATE_EMAIL)
	? "E-mail '$email' корректен"
	: "E-mail '$email' некорректен";
$codeView = htmlspecialchars($code);
?>
<!doctype html>
<html lang="ru">
<head>
	<meta charset="utf-8">
	<title>Использование функций обработки строк</title>
</head>
<body>
	<h1>Использование функций обработки строк</h1>
	<p>Логин: '<?= $login ?>'</p>
	<p><?= $passwordMessage ?></p>
	<p>Имя: <?= $name ?></p>
	<p><?= $emailMessage ?></p>
	<p>Код: <?= $codeView ?></p>
</body>
</html>