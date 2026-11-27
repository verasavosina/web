<?php
declare(strict_types=1);

namespace App\Classes;

/**
 * Класс обычного пользователя.
 */
class User
{
	/**
	 * @param string $name Имя пользователя
	 * @param string $login Логин
	 * @param string $password Пароль (приватное свойство)
	 */
	public function __construct(
		public string $name,
		public string $login,
		private string $password
	) {
	}

	/**
	 * Выводит информацию о пользователе.
	 * 
	 * @return void
	 */
	public function showInfo(): void
	{
		echo "Имя: {$this->name}<br>";
		echo "Логин: {$this->login}<br>";
		echo "Пароль: {$this->password}<br>";
		echo "<hr>";
	}

	/**
	 * Деструктор. Вызывается при удалении объекта.
	 */
	public function __destruct()
	{
		echo "Пользователь {$this->login} удален.<br>";
	}
}