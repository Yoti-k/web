<?php
declare(strict_types=1);

namespace MyProject\Classes;

/**
 * Базовый абстрактный класс для всех типов пользователей.
 */
abstract class AbstractUser
{
    /**
     * Возвращает HTML-представление информации о пользователе.
     */
    abstract public function showInfo(): string;
}
