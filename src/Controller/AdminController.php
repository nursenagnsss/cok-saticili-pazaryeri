<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Session;
use App\Core\View;
use App\Exception\ValidationException;
use App\Repository\CategoryRepositoryInterface;
use App\Repository\CouponRepositoryInterface;
use App\Repository\Mysql\MysqlOrderRepository;
use App\Repository\OrderRepositoryInterface;
use App\Repository\ProductRepositoryInterface;
use App\Repository\UserRepositoryInterface;
use App\Service\CouponService;

final class AdminController extends Controller
{
    public function __construct(
        View $view,
        private readonly UserRepositoryInterface $users,
        private readonly ProductRepositoryInterface $products,
        private readonly CouponRepositoryInterface $coupons,
        private readonly CategoryRepositoryInterface $categories,
        private readonly CouponService $couponService,
        private readonly ?OrderRepositoryInterface $orders = null
    ) {
        parent::__construct($view);
    }

    public function dashboard(): string
    {
        $this->requireRole('admin');

        $sellerReport = [];
        $topProducts = [];
        if ($this->orders instanceof MysqlOrderRepository) {
            $sellerReport = $this->orders->sellerSalesReport();
            $topProducts = $this->orders->topProductsReport(5);
        }

        $totalRevenue = array_sum(array_map(static fn (array $r): float => (float) $r['total_revenue'], $sellerReport));

        return $this->page('admin/dashboard', [
            'sellers' => $this->users->byRole('seller'),
            'buyerCount' => count($this->users->byRole('buyer')),
            'productCount' => count($this->products->search()),
            'coupons' => $this->coupons->all(),
            'categories' => $this->categories->all(),
            'sellerReport' => $sellerReport,
            'topProducts' => $topProducts,
            'totalRevenue' => $totalRevenue,
        ]);
    }

    public function createCoupon(): void
    {
        $this->requireRole('admin');
        $this->checkCsrf();
        try {
            $this->couponService->create((string) ($_POST['code'] ?? ''), (string) ($_POST['type'] ?? ''), (float) ($_POST['value'] ?? 0));
            Session::flash('success', 'Kupon oluşturuldu.');
        } catch (ValidationException $e) {
            $this->backWithErrors('/yonetici', $_POST, $e->errors);
        }
        $this->redirect('/yonetici');
    }

    public function createCategory(): void
    {
        $this->requireRole('admin');
        $this->checkCsrf();
        $name = trim((string) ($_POST['name'] ?? ''));
        if (mb_strlen($name) < 2 || in_array($name, $this->categories->all(), true)) {
            $this->backWithErrors('/yonetici', $_POST, ['category' => 'Kategori adı en az 2 karakter olmalı ve benzersiz olmalıdır.']);
        }
        $this->categories->add($name);
        Session::flash('success', 'Kategori eklendi.');
        $this->redirect('/yonetici');
    }
}
