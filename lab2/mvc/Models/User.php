<?php
declare(strict_types=1);
namespace Lab2\Mvc\Models;

/** Модель одного пользователя. */
final class User
{
    public function __construct(
        public readonly string $name,
        public readonly string $email
    ) {}
}
