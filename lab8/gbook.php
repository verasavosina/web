<?php
declare(strict_types=1);

/*
ЗАДАНИЕ 1
- Создайте файл config.php и определите в нём константы DB_NAME, DB_USER, DB_PASSWORD, DB_HOST, DB_CHARSET
- С помощью require_once подключите config.php 
*/
require_once __DIR__ . '/config.php';

/*
- Подключитесь к серверу MySQL, выберите базу данных
*/
$link = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

if (!$link) {
	die('Ошибка подключения: ' . mysqli_connect_error());
}

/*
- Установите кодировку по умолчанию для текущего соединения
*/
mysqli_set_charset($link, DB_CHARSET);

/*
- Проверьте, была ли корректным образом отправлена форма
- Если она была отправлена: отфильтруйте полученные данные 
  с помощью функций trim(), htmlspecialchars() и mysqli_real_escape_string(),
  сформируйте SQL-оператор на вставку данных в таблицу msgs и выполните его с помощью функции mysqli_query(). 
  После этого с помощью функции header() выполните перезапрос страницы, 
  чтобы избавиться от информации, переданной через форму
*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$name = trim(htmlspecialchars($_POST['name'] ?? ''));
	$email = trim(htmlspecialchars($_POST['email'] ?? ''));
	$msg = trim(htmlspecialchars($_POST['msg'] ?? ''));

	if (!empty($name) && !empty($msg)) {
		$name = mysqli_real_escape_string($link, $name);
		$email = mysqli_real_escape_string($link, $email);
		$msg = mysqli_real_escape_string($link, $msg);

		$sql = "INSERT INTO msgs (name, email, msg) VALUES ('$name', '$email', '$msg')";
		mysqli_query($link, $sql);

		header('Location: ' . $_SERVER['PHP_SELF']);
		exit;
	}
}

/*
ЗАДАНИЕ 3
- Проверьте, был ли запрос методом GET на удаление записи
- Если он был: отфильтруйте полученные данные,
  сформируйте SQL-оператор на удаление записи и выполните его.
  После этого выполните перезапрос страницы, чтобы избавиться от информации, переданной методом GET
*/
if (isset($_GET['del'])) {
	$id = abs((int)$_GET['del']);
	if ($id > 0) {
		$sql = "DELETE FROM msgs WHERE id = $id";
		mysqli_query($link, $sql);
		header('Location: ' . $_SERVER['PHP_SELF']);
		exit;
	}
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Гостевая книга</title>
</head>
<body>

<h1>Гостевая книга</h1>

<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
Ваше имя:<br>
<input type="text" name="name" required><br>
Ваш E-mail:<br>
<input type="email" name="email"><br>
Сообщение:<br>
<textarea name="msg" cols="50" rows="5" required></textarea><br>
<br>
<input type="submit" value="Добавить!">
</form>

<?php
/*
ЗАДАНИЕ 2
- Сформируйте SQL-оператор на выборку всех данных из таблицы
  msgs в обратном порядке и выполните его. Результат выборки
  сохраните в переменной.
*/
$sql = "SELECT * FROM msgs ORDER BY id DESC";
$result = mysqli_query($link, $sql);

/*
-	С помощью функции mysqli_num_rows() получите количество рядов результата выборки и выведите его на экран
*/
$count = mysqli_num_rows($result);
echo "Записей в гостевой книге: " . $count . "<hr>";

/*
- В цикле функцией mysqli_fetch_assoc() получите очередной ряд результата выборки в виде ассоциативного массива.
  Таким образом, используя этот цикл, выведите на экран все сообщения, а также информацию
  об авторе каждого сообщения. После каждого сообщения сформируйте ссылку для удаления этой
  записи. Информацию об идентификаторе удаляемого сообщения передавайте методом GET. 
  Для каждой ссылки добавьте в обработчик onclick запрос на подверждение удаления записи.
*/
while ($row = mysqli_fetch_assoc($result)) {
	echo "<div style='border: 1px solid #ccc; margin-bottom: 10px; padding: 10px;'>";
	echo "<strong>" . htmlspecialchars($row['name']) . "</strong> ";
	if (!empty($row['email'])) {
		echo "(" . htmlspecialchars($row['email']) . ")";
	}
	echo "<br>";
	echo "<p>" . nl2br(htmlspecialchars($row['msg'])) . "</p>";
	echo "<a href='?del=" . $row['id'] . "' onclick=\"return confirm('Удалить это сообщение?');\">Удалить</a>";
	echo "</div>";
}

mysqli_close($link);
?>

</body>
</html>