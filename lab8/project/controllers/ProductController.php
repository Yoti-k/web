<?php
declare(strict_types=1);

/** Контроллер каталога и карточки товара. */
final class ProductController extends Controller
{
    public function index(): void
    {
        $products = (new Product())->all();
        $this->render('product/all', ['title' => 'Каталог', 'products' => $products]);
    }

    public function show(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
        $product = (new Product())->find($id);
        if ($product === null) {
            http_response_code(404);
            $this->render('error/notFound', ['title' => 'Товар не найден', 'message' => 'Проверьте идентификатор товара.']);
            return;
        }
        $this->render('product/show', ['title' => $product['name'], 'product' => $product]);
    }
}
