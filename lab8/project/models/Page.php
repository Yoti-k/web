<?php
declare(strict_types=1);

/** Модель статических страниц сайта. */
final class Page
{
    public function all(): array
    {
        return [
            ['title' => 'Главная страница', 'description' => 'Демонстрация собственного MVC-приложения.'],
            ['title' => 'Архитектура MVC', 'description' => 'Разделение приложения на модель, представление и контроллер.'],
            ['title' => 'Маршрутизация', 'description' => 'Передача запроса нужному обработчику.'],
        ];
    }
}
