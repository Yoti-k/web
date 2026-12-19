<?php
declare(strict_types=1);
namespace Lab2\Mvc\Views;

use Lab2\Mvc\Models\User;

/** Формирует список пользователей в формате Markdown. */
final class MarkdownView
{
    /** @param list<User> $users */
    public function render(array $users): string
    {
        $output = "# Список пользователей\n\n";
        $output .= "| Имя | Электронная почта |\n|---|---|\n";
        foreach ($users as $user) {
            $name = str_replace('|', '\\|', $user->name);
            $email = str_replace('|', '\\|', $user->email);
            $output .= "| {$name} | {$email} |\n";
        }
        return $output;
    }
}
