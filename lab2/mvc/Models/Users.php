<?php
declare(strict_types=1);
namespace Lab2\Mvc\Models;

/** Хранилище тестового набора пользователей для демонстрации MVC. */
final class Users
{
    /** @return list<User> */
    public function all(): array
    {
        return [
            new User('Алексей Смирнов', 'alex@example.test'),
            new User('Мария Кузнецова', 'maria@example.test'),
            new User('Иван Петров', 'ivan@example.test'),
            new User('Екатерина Волкова', 'kate@example.test'),
            new User('Дмитрий Соколов', 'dmitry@example.test'),
        ];
    }
}
