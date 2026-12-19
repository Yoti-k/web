<?php
declare(strict_types=1);

namespace Lab2\Factory\Models;

/** Фабрика создаёт объекты пользователей, скрывая детали создания. */
final class UserFactory
{
    public function create(string $name, string $email, string $role = 'Пользователь'): User
    {
        return new User($name, $email, $role);
    }
}
