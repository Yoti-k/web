<?php
declare(strict_types=1);

/** Базовый контроллер приложения. */
abstract class Controller
{
    protected View $view;

    public function __construct()
    {
        $this->view = new View();
    }

    protected function render(string $template, array $data = []): void
    {
        $this->view->render($template, $data);
    }
}
