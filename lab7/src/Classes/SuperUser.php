<?php
declare(strict_types=1);

namespace App\Classes;

/**
 * Класс привилегированного пользователя.
 *
 * Наследует User и добавляет свойство role.
 */
class SuperUser extends User
{
    /**
     * Конструктор: имя, логин, пароль и роль.
     *
     * @param string $name Имя пользователя
     * @param string $login Логин пользователя
     * @param string $password Пароль пользователя
     * @param string $role Роль пользователя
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
     * Выводит информацию о пользователе вместе с ролью.
     *
     * @return void
     */
    public function showInfo(): void
    {
        parent::showInfo();
        echo '<p>Роль: ', htmlspecialchars($this->role), '</p>';
    }
}