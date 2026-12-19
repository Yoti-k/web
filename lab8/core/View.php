<?php
declare(strict_types=1);

/** Отвечает за подключение шаблонов и общего макета страниц. */
final class View
{
    public function render(string $template, array $data = []): void
    {
        $file = __DIR__ . '/../project/views/' . $template . '.php';
        if (!is_file($file)) {
            http_response_code(404);
            $file = __DIR__ . '/../project/views/error/notFound.php';
            $data = ['title' => 'Страница не найдена', 'message' => 'Запрошенное представление отсутствует.'];
        }
        extract($data, EXTR_SKIP);
        ob_start();
        require $file;
        $content = (string)ob_get_clean();
        require __DIR__ . '/../project/layouts/default.php';
    }
}
