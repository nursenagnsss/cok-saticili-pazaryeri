<?php

declare(strict_types=1);

namespace App\Core;

use App\Repository\CategoryRepositoryInterface;
use App\Repository\CouponRepositoryInterface;
use App\Repository\Mysql\MysqlCategoryRepository;
use App\Repository\Mysql\MysqlCouponRepository;
use App\Repository\Mysql\MysqlOrderRepository;
use App\Repository\Mysql\MysqlProductRepository;
use App\Repository\Mysql\MysqlUserRepository;
use App\Repository\OrderRepositoryInterface;
use App\Repository\ProductRepositoryInterface;
use App\Repository\UserRepositoryInterface;
use App\Service\AuthService;
use App\Service\CartService;
use App\Service\CheckoutService;
use App\Service\CouponService;
use App\Service\OrderService;
use App\Service\PaymentSimulator;
use App\Service\ProductService;
use PDO;

/**
 * Bağımlılıkların tek bağlandığı yer (Aşama 3: MySQL / PDO).
 */
final class Container
{
    public readonly PDO $pdo;
    public readonly UserRepositoryInterface $users;
    public readonly ProductRepositoryInterface $products;
    public readonly CouponRepositoryInterface $coupons;
    public readonly CategoryRepositoryInterface $categories;
    public readonly OrderRepositoryInterface $orders;
    public readonly AuthService $auth;
    public readonly CartService $cart;
    public readonly CouponService $couponService;
    public readonly CheckoutService $checkout;
    public readonly ProductService $productService;
    public readonly OrderService $orderService;
    public readonly PaymentSimulator $payment;

    public function __construct(public readonly string $rootDir)
    {
        $this->pdo = Database::connect($rootDir);
        $this->users = new MysqlUserRepository($this->pdo);
        $this->products = new MysqlProductRepository($this->pdo);
        $this->coupons = new MysqlCouponRepository($this->pdo);
        $this->categories = new MysqlCategoryRepository($this->pdo);
        $this->orders = new MysqlOrderRepository($this->pdo);
        $this->auth = new AuthService($this->users);
        $this->cart = new CartService($this->products);
        $this->couponService = new CouponService($this->coupons);
        $this->checkout = new CheckoutService($this->products, $this->orders, $this->cart, $this->couponService);
        $this->productService = new ProductService($this->products, $this->categories);
        $this->orderService = new OrderService($this->orders, $this->products);
        $this->payment = new PaymentSimulator();
    }
}
