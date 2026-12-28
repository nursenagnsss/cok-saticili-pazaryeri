<?php

declare(strict_types=1);

namespace App\Repository\Mysql;

use App\Model\Order;
use App\Repository\OrderRepositoryInterface;
use PDO;

final class MysqlOrderRepository implements OrderRepositoryInterface
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function saveMany(array $orders): array
    {
        $this->pdo->beginTransaction();
        try {
            $insOrder = $this->pdo->prepare(
                'INSERT INTO orders (group_id, buyer_id, seller_id, subtotal, discount, total, status, coupon_code, created_at)
                 VALUES (:group_id, :buyer_id, :seller_id, :subtotal, :discount, :total, :status, :coupon_code, :created_at)'
            );
            $insItem = $this->pdo->prepare(
                'INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity, selected_option)
                 VALUES (:order_id, :product_id, :product_name, :unit_price, :quantity, :selected_option)'
            );

            $saved = [];
            foreach ($orders as $order) {
                $insOrder->execute([
                    'group_id' => $order->groupId,
                    'buyer_id' => $order->buyerId,
                    'seller_id' => $order->sellerId,
                    'subtotal' => $order->subtotal,
                    'discount' => $order->discount,
                    'total' => $order->total,
                    'status' => $order->status,
                    'coupon_code' => $order->couponCode,
                    'created_at' => $order->createdAt,
                ]);
                $orderId = (int) $this->pdo->lastInsertId();

                foreach ($order->items as $item) {
                    $insItem->execute([
                        'order_id' => $orderId,
                        'product_id' => (int) $item['productId'],
                        'product_name' => (string) $item['name'],
                        'unit_price' => (float) $item['price'],
                        'quantity' => (int) $item['qty'],
                        'selected_option' => $item['option'] ?? null,
                    ]);
                }

                $saved[] = $order->with(['id' => $orderId]);
            }

            $this->pdo->commit();

            return $saved;
        } catch (\Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function find(int $id): ?Order
    {
        $stmt = $this->pdo->prepare('SELECT * FROM orders WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ? $this->hydrate($row) : null;
    }

    public function update(Order $order): void
    {
        $stmt = $this->pdo->prepare('UPDATE orders SET status = :status WHERE id = :id');
        $stmt->execute(['status' => $order->status, 'id' => $order->id]);
    }

    public function byBuyer(int $buyerId): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM orders WHERE buyer_id = :bid ORDER BY id DESC');
        $stmt->execute(['bid' => $buyerId]);

        return array_map([$this, 'hydrate'], $stmt->fetchAll());
    }

    public function bySeller(int $sellerId): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM orders WHERE seller_id = :sid ORDER BY id DESC');
        $stmt->execute(['sid' => $sellerId]);

        return array_map([$this, 'hydrate'], $stmt->fetchAll());
    }

    public function byGroup(string $groupId): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM orders WHERE group_id = :gid ORDER BY id ASC');
        $stmt->execute(['gid' => $groupId]);

        return array_map([$this, 'hydrate'], $stmt->fetchAll());
    }

    /** Rapor Ekranı: Satıcı bazlı sipariş adedi ve net ciro (İptal edilenler hariç) */
    public function sellerSalesReport(): array
    {
        $sql = "SELECT u.id AS seller_id, u.name AS seller_name, u.email AS seller_email,
                       COUNT(o.id) AS order_count,
                       COALESCE(SUM(CASE WHEN o.status <> :cancelled THEN o.total ELSE 0 END), 0) AS total_revenue,
                       COALESCE(SUM(CASE WHEN o.status = :cancelled2 THEN 1 ELSE 0 END), 0) AS cancelled_count
                FROM users u
                LEFT JOIN orders o ON o.seller_id = u.id
                WHERE u.role = 'seller'
                GROUP BY u.id, u.name, u.email
                ORDER BY total_revenue DESC, u.id ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['cancelled' => Order::CANCELLED, 'cancelled2' => Order::CANCELLED]);

        return $stmt->fetchAll();
    }

    /** Rapor Ekranı: En çok satan ürünler */
    public function topProductsReport(int $limit = 5): array
    {
        $sql = "SELECT oi.product_id, oi.product_name,
                       SUM(oi.quantity) AS total_qty,
                       SUM(oi.quantity * oi.unit_price) AS gross_sales
                FROM order_items oi
                INNER JOIN orders o ON o.id = oi.order_id
                WHERE o.status <> :cancelled
                GROUP BY oi.product_id, oi.product_name
                ORDER BY total_qty DESC, gross_sales DESC
                LIMIT {$limit}";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['cancelled' => Order::CANCELLED]);

        return $stmt->fetchAll();
    }

    private function hydrate(array $row): Order
    {
        $itemStmt = $this->pdo->prepare(
            'SELECT product_id, product_name, unit_price, quantity, selected_option FROM order_items WHERE order_id = :oid ORDER BY id ASC'
        );
        $itemStmt->execute(['oid' => (int) $row['id']]);
        $items = array_map(static fn (array $r): array => [
            'productId' => (int) $r['product_id'],
            'name' => (string) $r['product_name'],
            'price' => (float) $r['unit_price'],
            'qty' => (int) $r['quantity'],
            'option' => $r['selected_option'],
        ], $itemStmt->fetchAll());

        return new Order(
            (int) $row['id'],
            (string) $row['group_id'],
            (int) $row['buyer_id'],
            (int) $row['seller_id'],
            $items,
            (float) $row['subtotal'],
            (float) $row['discount'],
            (float) $row['total'],
            (string) $row['status'],
            $row['coupon_code'] !== null ? (string) $row['coupon_code'] : null,
            (string) $row['created_at']
        );
    }
}
