<?php
declare(strict_types=1);

spl_autoload_register(function (string $className): void {
	$className = str_replace('App\\', '', $className);
	$filePath = __DIR__ . '/src/' . str_replace('\\', '/', $className) . '.php';
	
	if (file_exists($filePath)) {
		require_once $filePath;
	}
});

use App\Classes\User;
use App\Classes\SuperUser;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<title>Пользователи</title>
</head>
<body>
	<h1>Информация о пользователях</h1>

	<?php
	$user1 = new User('Иван', 'ivan123', 'pass123');
	$user2 = new User('Мария', 'masha', 'pass456');
	$user3 = new User('Петр', 'petr', 'pass789');

	$superUser = new SuperUser('Вера', 'admin', 'superpass', 'Администратор');

	echo "<h2>Обычные пользователи:</h2>";
	$user1->showInfo();
	$user2->showInfo();
	$user3->showInfo();

	echo "<h2>Супер-пользователь:</h2>";
	$superUser->showInfo();

	echo "<hr>";
	echo "<h2>Удаление пользователей (деструкторы):</h2>";

	unset($user1);
	unset($user2);
	unset($user3);
	unset($superUser);
	?>
</body>
</html>