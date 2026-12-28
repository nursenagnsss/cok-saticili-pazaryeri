<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Session;
use App\Core\View;
use App\Exception\InsufficientStockException;
use App\Exception\ValidationException;
use App\Service\CartService;
use App\Service\CheckoutService;
use App\Service\OrderService;
use App\Service\PaymentSimulator;

final class CheckoutController extends Controller
{
    public function __construct(
        View $view,
        private readonly CartService $cart,
        private readonly CheckoutService $checkout,
        private readonly OrderService $orders,
        private readonly PaymentSimulator $payment
    ) {
        parent::__construct($view);
    }

    public function show(): string
    {
        $this->requireRole('buyer');
        $lines = $this->cart->lines(Session::cart(), Session::cartOptions());
        if ($lines === []) {
            Session::flash('danger', 'Sepetiniz boş.');
            $this->redirect('/sepet');
        }

        return $this->page('checkout/index', ['lines' => $lines, 'subtotal' => $this->cart->subtotal($lines)]);
    }

    public function store(): void
    {
        $user = $this->requireRole('buyer');
        $this->checkCsrf();
        try {
            $this->payment->validate($_POST);
            $orders = $this->checkout->checkout($user['id'], Session::cart(), $_POST['coupon'] ?? null, Session::cartOptions());
        } catch (ValidationException $e) {
            if (isset($e->errors['cart'])) {
                Session::flash('danger', $e->errors['cart']); // örn. sayfa yenilenip form tekrar gönderildi: sepet zaten boş
                $this->redirect('/sepet');
            }
            $this->backWithErrors('/odeme', $_POST, $e->errors);
        } catch (InsufficientStockException $e) {
            Session::flash('danger', 'Sepetinizdeki bir ürün tükendi: ' . $e->productName . '. Sepetinizi güncelleyin.');
            $this->redirect('/sepet');
        }
        Session::setCartOptions([]);
        Session::setCart([]);                      // PRG + boş sepet = F5 ikinci sipariş oluşturmaz
        $this->redirect('/siparis/basarili/' . $orders[0]->groupId);
    }

    public function success(string $group): string
    {
        $user = $this->requireRole('buyer');

        return $this->page('checkout/success', ['orders' => $this->orders->groupForBuyer($user['id'], $group)]);
    }
}
