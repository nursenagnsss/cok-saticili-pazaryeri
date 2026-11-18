<?php

declare(strict_types=1);

namespace App\Core;

use App\Repository\CategoryRepositoryInterface;
use App\Repository\CouponRepositoryInterface;
use App\Repository\Json\JsonCategoryRepository;
use App\Repository\Json\JsonCouponRepository;
use App\Repository\Json\JsonOrderRepository;
use App\Repository\Json\JsonProductRepository;
use App\Repository\Json\JsonStore;
use App\Repository\Json\JsonUserRepository;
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

/**
 * Bağımlılıkların tek bağlandığı yer. Aşama 3'te yalnızca buradaki Json* sınıfları Mysql* ile değişir.
 */
final class Container
{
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

    public function __construct(public readonly string $storageDir)
    {
        $s = fn (string $f) => new JsonStore("{$storageDir}/{$f}.json");
        $this->users = new JsonUserRepository($s('users'));
        $this->products = new JsonProductRepository($s('products'));
        $this->coupons = new JsonCouponRepository($s('coupons'));
        $this->categories = new JsonCategoryRepository($s('categories'));
        $this->orders = new JsonOrderRepository($s('orders'));
        $this->auth = new AuthService($this->users);
        $this->cart = new CartService($this->products);
        $this->couponService = new CouponService($this->coupons);
        $this->checkout = new CheckoutService($this->products, $this->orders, $this->cart, $this->couponService);
        $this->productService = new ProductService($this->products, $this->categories);
        $this->orderService = new OrderService($this->orders, $this->products);
        $this->payment = new PaymentSimulator();
    }
}
