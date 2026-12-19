<?php
declare(strict_types=1);

namespace Lab2\Factory\Models;

/** Объект пользователя, создаваемый фабрикой. */
final class User
{
    public function __construct(
        public readonly string $name,
        public readonly string $email,
        public readonly string $role
    ) {}
}
