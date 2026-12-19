<?php
declare(strict_types=1);

/** Контроллер главной страницы. */
final class HomeController extends Controller
{
    public function index(): void
    {
        $pages = (new Page())->all();
        $this->render('home/index', ['title' => 'Главная', 'pages' => $pages]);
    }
}
