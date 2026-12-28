<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Session;
use App\Core\View;
use App\Exception\ForbiddenException;
use App\Exception\NotFoundException;
use App\Exception\ValidationException;
use App\Repository\CategoryRepositoryInterface;
use App\Repository\ProductRepositoryInterface;
use App\Service\ImageUploader;
use App\Service\OrderService;
use App\Service\ProductService;

final class SellerController extends Controller
{
    public function __construct(
        View $view,
        private readonly ProductService $productService,
        private readonly ProductRepositoryInterface $products,
        private readonly CategoryRepositoryInterface $categories,
        private readonly OrderService $orders,
        private readonly ImageUploader $uploader
    ) {
        parent::__construct($view);
    }

    public function products(): string
    {
        $user = $this->requireRole('seller');

        return $this->page('seller/products', ['products' => $this->products->bySeller($user['id']), 'categories' => $this->categories->all()]);
    }

    public function storeProduct(): void
    {
        $user = $this->requireRole('seller');
        $this->checkCsrf();
        try {
            $this->productService->create($user['id'], $this->withUploadedImage($_POST));
            Session::flash('success', 'Ürün eklendi.');
        } catch (ValidationException $e) {
            $this->backWithErrors('/satici/urunler', $_POST, $e->errors);
        }
        $this->redirect('/satici/urunler');
    }

    public function updateProduct(int $id): void
    {
        $user = $this->requireRole('seller');
        $this->checkCsrf();
        try {
            $this->productService->update($user['id'], $id, $this->withUploadedImage($_POST)); // sahiplik servis içinde denetlenir
            Session::flash('success', 'Ürün güncellendi.');
        } catch (ValidationException $e) {
            Session::flash('danger', implode(' ', $e->errors));
        }
        $this->redirect('/satici/urunler');
    }

    public function deleteProduct(int $id): void
    {
        $user = $this->requireRole('seller');
        $this->checkCsrf();
        $this->productService->delete($user['id'], $id);
        Session::flash('success', 'Ürün silindi.');
        $this->redirect('/satici/urunler');
    }

    /** Dosya seçildiyse yüklenir ve yolu 'image' alanına yazılır; seçilmediyse formdaki URL kullanılır. */
    private function withUploadedImage(array $in): array
    {
        $path = $this->uploader->store($_FILES['image_file'] ?? null);
        if ($path !== null) {
            $in['image'] = $path;
        }

        return $in;
    }

    public function orders(): string
    {
        $user = $this->requireRole('seller');

        return $this->page('seller/orders', ['orders' => $this->orders->forSeller($user['id'])]);
    }

    public function ship(int $id): void
    {
        $user = $this->requireRole('seller');
        $this->checkCsrf();
        try {
            $this->orders->markShipped($user['id'], $id);
            Session::flash('success', 'Sipariş "Kargolandı" olarak işaretlendi.');
        } catch (ValidationException|NotFoundException|ForbiddenException $e) {
            Session::flash('danger', $e->getMessage());
        }
        $this->redirect('/satici/siparisler');
    }

    public function cancel(int $id): void
    {
        $user = $this->requireRole('seller');
        $this->checkCsrf();
        try {
            $this->orders->cancelBySeller($user['id'], $id);
            Session::flash('success', "Sipariş #{$id} iptal edildi ve ürün stoku iade edildi.");
        } catch (ValidationException $e) {
            Session::flash('danger', implode(' ', $e->errors));
        } catch (NotFoundException|ForbiddenException $e) {
            Session::flash('danger', $e->getMessage());
        }
        $this->redirect('/satici/siparisler');
    }
}
