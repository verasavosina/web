<?php
declare(strict_types=1);

namespace App\Classes;

/**
 * Класс супер-пользователя (наследник User).
 */
class SuperUser extends User
{
	/**
	 * @param string $name Имя
	 * @param string $login Логин
	 * @param string $password Пароль
	 * @param string $role Роль супер-пользователя
	 */
	public function __construct(
		string $name,
		string $login,
		string $password,
		public string $role
	) {
		parent::__construct($name, $login, $password);
	}

	/**
	 * Перегруженный метод вывода информации.
	 * 
	 * @return void
	 */
	public function showInfo(): void
	{
		parent::showInfo();
		echo "Роль: {$this->role}<br>";
		echo "<hr>";
	}
}