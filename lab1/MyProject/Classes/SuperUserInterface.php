<?php
declare(strict_types=1);

namespace MyProject\Classes;

/**
 * Определяет дополнительное поведение суперпользователя.
 */
interface SuperUserInterface
{
    /**
     * Возвращает основные сведения о суперпользователе.
     *
     * @return array{name:string, login:string, role:string}
     */
    public function getInfo(): array;
}
