<?php
declare(strict_types=1);

namespace Lab2\Factory\Models;

/** Абстрактный создатель: определяет фабричный метод и общую операцию. */
abstract class UserFactory
{
    abstract protected function createUser(string $name, string $email, string $role): User;

    public function create(string $name, string $email, string $role = 'Пользователь'): User
    {
        return $this->createUser($name, $email, $role);
    }
}
