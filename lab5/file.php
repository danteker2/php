<?php
declare(strict_types=1);

const FILE_NAME = 'db/users.txt';

/**
 * Фильтрует значение, полученное из формы.
 *
 * @param string $value Исходное значение
 * @return string Отфильтрованное значение
 */
function clean(string $value): string
{
	return htmlspecialchars(strip_tags(trim($value)));
}

// Логика: обработка формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$fname = clean($_POST['fname'] ?? '');
	$lname = clean($_POST['lname'] ?? '');

	if ($fname !== '' && $lname !== '') {
		$line = $fname . '|' . $lname . PHP_EOL;
		$fp = fopen(FILE_NAME, 'a');
		if ($fp !== false) {
			fwrite($fp, $line);
			fclose($fp);
		}
		header('Location: ' . $_SERVER['PHP_SELF']);
		exit;
	}
}

// Логика: чтение файла
$recordsHtml = '';
if (file_exists(FILE_NAME)) {
	$lines = file(FILE_NAME, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
	$recordsHtml = '<h2>Записи гостевой книги</h2>' . PHP_EOL . '<ol>' . PHP_EOL;
	foreach ($lines as $line) {
		$recordsHtml .= '<li>' . str_replace('|', ' ', $line) . '</li>' . PHP_EOL;
	}
	$recordsHtml .= '</ol>' . PHP_EOL;
	$recordsHtml .= '<p>Размер файла: ' . filesize(FILE_NAME) . ' байт</p>' . PHP_EOL;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Работа с файлами</title>
</head>
<body>
	<h1>Заполните форму</h1>
	<form method="post" action="<?= $_SERVER['PHP_SELF'] ?>">
		Имя: <input type="text" name="fname" pattern="[A-Za-zА-Яа-яЁё\s\-]+"
			title="Только буквы (русские или латинские), пробелы и дефис"
			maxlength="50" autocomplete="given-name" required><br>
		Фамилия: <input type="text" name="lname" pattern="[A-Za-zА-Яа-яЁё\s\-]+"
			title="Только буквы (русские или латинские), пробелы и дефис"
			maxlength="50" autocomplete="family-name" required><br><br>
		<input type="submit" value="Отправить!">
	</form>
	<?= $recordsHtml ?>
</body>
</html>
