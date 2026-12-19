<?php
declare(strict_types=1);

namespace Lab2\Factory\Models;

/** Конкретная фабрика, создающая пользователей приложения. */
final class StandardUserFactory extends UserFactory
{
    protected function createUser(string $name, string $email, string $role): User
    {
        return new User($name, $email, $role);
    }
}
