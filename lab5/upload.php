<?php
declare(strict_types=1);

// Логика: обработка загрузки
$infoHtml = '';
if (isset($_FILES['fupload']) && $_FILES['fupload']['error'] !== UPLOAD_ERR_NO_FILE) {
	$file = $_FILES['fupload'];

	$infoHtml .= '<p>Имя файла: ' . htmlspecialchars($file['name']) . '</p>' . PHP_EOL;
	$infoHtml .= '<p>Размер: ' . $file['size'] . ' байт</p>' . PHP_EOL;
	$infoHtml .= '<p>Имя временного файла: ' . htmlspecialchars($file['tmp_name']) . '</p>' . PHP_EOL;
	$infoHtml .= '<p>Тип (сообщён браузером): ' . htmlspecialchars($file['type']) . '</p>' . PHP_EOL;
	$infoHtml .= '<p>Код ошибки: ' . $file['error'] . '</p>' . PHP_EOL;

	if ($file['error'] === UPLOAD_ERR_OK) {
		$mime = mime_content_type($file['tmp_name']);
		$infoHtml .= '<p>Реальный тип файла: ' . htmlspecialchars($mime) . '</p>' . PHP_EOL;

		if ($mime === 'image/jpeg') {
			$hash = hash_file('sha256', $file['tmp_name']);
			$destination = __DIR__ . '/upload/' . $hash . '.jpg';
			if (move_uploaded_file($file['tmp_name'], $destination)) {
				$infoHtml .= '<p>Файл сохранён: upload/' . $hash . '.jpg</p>' . PHP_EOL;
			} else {
				$infoHtml .= '<p>Не удалось переместить загруженный файл!</p>' . PHP_EOL;
			}
		} else {
			$infoHtml .= '<p>Можно загружать только файлы типа image/jpeg!</p>' . PHP_EOL;
		}
	} else {
		$infoHtml .= '<p>Ошибка загрузки файла, код: ' . $file['error'] . '</p>' . PHP_EOL;
	}
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Загрузка файла на сервер</title>
</head>
<body>
	<div>
		<?= $infoHtml ?>
	</div>
	<form enctype="multipart/form-data" action="<?= $_SERVER['PHP_SELF'] ?>" method="post">
		<p>
			<input type="hidden" name="MAX_FILE_SIZE" value="10485760">
			<input type="file" name="fupload" accept="image/jpeg" required><br>
			<button type="submit">Загрузить</button>
		</p>
	</form>
</body>
</html>
