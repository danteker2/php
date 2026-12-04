<?php
declare(strict_types=1);

/**
 * Проверяет, является ли файл изображением (по расширению).
 *
 * @param string $path Путь к файлу
 * @return bool true - файл является изображением
 */
function isImage(string $path): bool
{
	$ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
	return is_file($path) && in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'], true);
}

// Логика: список изображений и HTML галереи
$files = scandir(__DIR__) ?: [];
$images = [];
foreach ($files as $file) {
	if (isImage(__DIR__ . '/' . $file)) {
		$images[] = $file;
	}
}

$galleryHtml = '';
if ($images) {
	$galleryHtml = '<ul class="gallery">' . PHP_EOL;
	foreach ($images as $image) {
		$safe = htmlspecialchars($image);
		$galleryHtml .= '<li><figure>'
			. '<a href="' . $safe . '" target="_blank">'
			. '<img src="' . $safe . '" alt="' . $safe . '" loading="lazy">'
			. '</a>'
			. '<figcaption>' . $safe . '</figcaption>'
			. '</figure></li>' . PHP_EOL;
	}
	$galleryHtml .= '</ul>';
} else {
	$galleryHtml = '<p class="empty">В каталоге пока нет изображений. Загрузите JPEG через <a href="../upload.php">форму загрузки</a>.</p>';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Галерея изображений</title>
	<style>
		body { font-family: Arial, sans-serif; background: #f5f5f5; margin: 0; padding: 20px; }
		h1 { text-align: center; }
		.gallery { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 16px; max-width: 1100px; margin: 0 auto; padding: 0; list-style: none; }
		.gallery figure { margin: 0; background: #fff; border: 1px solid #ddd; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,.1); transition: transform .2s; }
		.gallery figure:hover { transform: scale(1.03); }
		.gallery img { display: block; width: 100%; height: 180px; object-fit: cover; }
		.gallery figcaption { padding: 8px; font-size: 12px; text-align: center; color: #555; word-break: break-all; }
		.empty { text-align: center; color: #777; }
	</style>
</head>
<body>
	<header>
		<h1>Галерея изображений</h1>
	</header>
	<main>
		<?= $galleryHtml ?>
	</main>
</body>
</html>
