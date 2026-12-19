<?php
declare(strict_types=1);

namespace Lab2\Mvc\Controllers;

use Lab2\Mvc\Models\Users;
use Lab2\Mvc\Views\MarkdownView;

/** Контроллер связывает модель пользователей с Markdown-представлением. */
final class UsersController
{
    public function __construct(
        private Users $model,
        private MarkdownView $view
    ) {}

    public function index(): string
    {
        $users = $this->model->all();
        return $this->view->render($users);
    }
}
