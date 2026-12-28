<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\View;
use App\Exception\NotFoundException;
use App\Repository\CategoryRepositoryInterface;
use App\Repository\ProductRepositoryInterface;
use App\Repository\UserRepositoryInterface;

final class CatalogController extends Controller
{
    public function __construct(
        View $view,
        private readonly ProductRepositoryInterface $products,
        private readonly CategoryRepositoryInterface $categories,
        private readonly UserRepositoryInterface $users
    ) {
        parent::__construct($view);
    }

    /** FR03: ziyaretçiler girişsiz görüntüleyebilir. */
    public function index(): string
    {
        $q = trim((string) ($_GET['q'] ?? ''));
        $cat = (string) ($_GET['kategori'] ?? '');
        $stores = [];
        foreach ($this->users->byRole('seller') as $s) {
            $stores[$s->id] = $s->name;
        }

        return $this->page('catalog/index', [
            'products' => $this->products->search($q !== '' ? $q : null, $cat !== '' ? $cat : null),
            'categories' => $this->categories->all(),
            'stores' => $stores,
            'q' => $q,
            'cat' => $cat,
        ]);
    }

    /** Ürün detay sayfası: herkes görüntüleyebilir, sepete ekleme yalnızca alıcıya görünür. */
    public function show(int $id): string
    {
        $product = $this->products->find($id) ?? throw new NotFoundException('Ürün bulunamadı.');
        $store = 'Mağaza';
        foreach ($this->users->byRole('seller') as $s) {
            if ($s->id === $product->sellerId) {
                $store = $s->name;
            }
        }

        return $this->page('catalog/show', ['product' => $product, 'store' => $store]);
    }
}
