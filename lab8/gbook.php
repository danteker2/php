<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

// Классический процедурный режим mysqli (как в шаблоне).
// Важно для PHP 8.6: начиная с 8.1 mysqli по умолчанию бросает исключения,
// поэтому выключаем их, чтобы функции возвращали false при ошибке.
mysqli_report(MYSQLI_REPORT_OFF);

$count = 0;
$messagesHtml = '';
$dbError = '';

// Подключение к серверу MySQL и выбор базы
$link = @mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
if ($link === false) {
	$dbError = 'Не удалось подключиться к базе данных. Проверьте настройки в config.php.';
} else {
	mysqli_set_charset($link, DB_CHARSET);

	// ЗАДАНИЕ 1: приём данных и вставка новой записи
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$name = mysqli_real_escape_string($link, htmlspecialchars(trim($_POST['name'] ?? '')));
		$email = mysqli_real_escape_string($link, htmlspecialchars(trim($_POST['email'] ?? '')));
		$msg = mysqli_real_escape_string($link, htmlspecialchars(trim($_POST['msg'] ?? '')));

		if ($name !== '' && $email !== '' && $msg !== '') {
			$sql = "INSERT INTO msgs (name, email, msg) VALUES ('$name', '$email', '$msg')";
			mysqli_query($link, $sql);
			header('Location: ' . $_SERVER['PHP_SELF']);
			exit;
		}
	}

	// ЗАДАНИЕ 3: удаление записи по запросу GET
	if (isset($_GET['del'])) {
		$id = (int) $_GET['del'];
		mysqli_query($link, "DELETE FROM msgs WHERE id = $id");
		header('Location: ' . $_SERVER['PHP_SELF']);
		exit;
	}

	// ЗАДАНИЕ 2: выборка всех сообщений в обратном порядке
	$result = mysqli_query($link, "SELECT * FROM msgs ORDER BY id DESC");
	if ($result !== false) {
		$count = mysqli_num_rows($result);
		while ($row = mysqli_fetch_assoc($result)) {
			$messagesHtml .= '<div class="msg">';
			$messagesHtml .= '<p><strong>' . $row['name'] . '</strong> (' . $row['email'] . ')</p>';
			$messagesHtml .= '<p>' . nl2br($row['msg']) . '</p>';
			$messagesHtml .= '<p><a href="?del=' . $row['id'] . '" onclick="return confirm(\'Удалить запись?\')">Удалить</a></p>';
			$messagesHtml .= '</div><hr>' . PHP_EOL;
		}
		mysqli_free_result($result);
	}
	mysqli_close($link);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Гостевая книга</title>
	<style>
		.msg { margin-bottom: 10px; }
	</style>
</head>
<body>
	<h1>Гостевая книга</h1>
	<p><?= $dbError ?></p>

	<form action="<?= $_SERVER['PHP_SELF'] ?>" method="post">
		Ваше имя:<br>
		<input type="text" name="name" pattern="[A-Za-zА-Яа-яЁё\s\-]+"
			title="Только буквы (русские или латинские), пробелы и дефис"
			maxlength="100" required><br>
		Ваш E-mail:<br>
		<input type="email" name="email" maxlength="100" required><br>
		Сообщение:<br>
		<textarea name="msg" cols="50" rows="5" maxlength="2000" required></textarea><br><br>
		<input type="submit" value="Добавить!">
	</form>

	<p>Всего сообщений: <?= $count ?></p>
	<?= $messagesHtml ?>
</body>
</html>