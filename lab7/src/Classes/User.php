<?php
declare(strict_types=1);

namespace App\Classes;

/**
 * Класс пользователя.
 *
 * Хранит имя, логин и пароль и выводит информацию о пользователе.
 */
class User
{
    /**
     * Конструктор с продвижением параметров до свойств.
     *
     * @param string $name Имя пользователя
     * @param string $login Логин пользователя
     * @param string $password Пароль пользователя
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
        echo '<p>Имя: ', htmlspecialchars($this->name), '<br>';
        echo 'Логин: ', htmlspecialchars($this->login), '<br>';
        echo 'Пароль: ', str_repeat('*', mb_strlen($this->password)), '</p>';
    }

    /**
     * Деструктор: сообщает об удалении пользователя.
     */
    public function __destruct()
    {
        echo '<p>Пользователь ', htmlspecialchars($this->login), ' удален</p>';
    }
}