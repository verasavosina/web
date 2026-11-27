<?php
declare(strict_types=1);

/*
Добавление автозагрузки классов
*/
spl_autoload_register(function (string $className): void {

	$className = str_replace('App\\', '', $className);
	$filePath = __DIR__ . '/src/' . str_replace('\\', '/', $className) . '.php';
	
	if (file_exists($filePath)) {
		require_once $filePath;
	}
});

use App\Classes\User;
use App\Classes\SuperUser;

echo "<h2>Обычные пользователи:</h2>";

$user1 = new User('Иван', 'ivan123', 'pass123');
$user2 = new User('Мария', 'masha', 'pass456');
$user3 = new User('Петр', 'petr', 'pass789');

$user1->showInfo();
$user2->showInfo();
$user3->showInfo();

echo "<h2>Супер-пользователь:</h2>";

$superUser = new SuperUser('Вера', 'admin', 'superpass', 'Администратор');
$superUser->showInfo();

?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<title>Пользователи</title>
</head>
<body>
	<p>Конец скрипта. Сейчас сработают деструкторы:</p>
</body>
</html>