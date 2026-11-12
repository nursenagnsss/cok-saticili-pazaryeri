<?php
namespace App\Service;

use App\Repository\Contracts\ProductRepositoryInterface;
use App\Service\Discount\CouponStrategy;

class CheckoutService {
    public function __construct(private ProductRepositoryInterface $productRepo) {}

    public function processCheckout(array $cartItems, ?CouponStrategy $discountStrategy = null): array {
        if (empty($cartItems)) {
            throw new \InvalidArgumentException("Sepet boş olamaz.");
        }

        $subOrders = [];
        $totalAmount = 0.0;

        foreach ($cartItems as $item) {
            $product = $this->productRepo->findById($item['product_id']);

            if (!$product) {
                throw new \Exception("Ürün bulunamadı: ID " . $item['product_id']);
            }

            if ($product['stock'] < $item['quantity']) {
                throw new \Exception("Stok yetersiz: " . $product['name']);
            }

            $storeId = $product['store_id'];
            $itemTotal = $product['price'] * $item['quantity'];

            $subOrders[$storeId]['items'][] = [
                'product_id' => $product['id'],
                'name' => $product['name'],
                'quantity' => $item['quantity'],
                'unit_price' => $product['price'],
                'total' => $itemTotal
            ];

            $subOrders[$storeId]['subtotal'] = ($subOrders[$storeId]['subtotal'] ?? 0) + $itemTotal;
            $totalAmount += $itemTotal;
        }

        $discountAmount = $discountStrategy ? $discountStrategy->calculateDiscount($totalAmount) : 0.0;
        $finalTotal = max(0.0, $totalAmount - $discountAmount);

        return [
            'status' => 'success',
            'original_total' => $totalAmount,
            'discount' => $discountAmount,
            'final_total' => $finalTotal,
            'sub_orders' => $subOrders
        ];
    }
}