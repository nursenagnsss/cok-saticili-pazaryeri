<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Session;
use App\Core\View;
use App\Exception\NotFoundException;
use App\Exception\ValidationException;
use App\Service\CartService;

final class CartController extends Controller
{
    public function __construct(View $view, private readonly CartService $cart)
    {
        parent::__construct($view);
    }

    public function show(): string
    {
        $this->requireRole('buyer');
        $lines = $this->cart->lines(Session::cart(), Session::cartOptions());

        return $this->page('cart/index', ['lines' => $lines, 'subtotal' => $this->cart->subtotal($lines)]);
    }

    public function add(): void
    {
        $this->requireRole('buyer');
        $this->checkCsrf();
        $productId = (int) ($_POST['product_id'] ?? 0);
        try {
            $option = $this->cart->resolveOption($productId, isset($_POST['option']) ? (string) $_POST['option'] : null);
            Session::setCart($this->cart->add(Session::cart(), $productId, max(1, (int) ($_POST['qty'] ?? 1))));
            $options = Session::cartOptions();
            if ($option !== null) {
                $options[$productId] = $option;
            }
            Session::setCartOptions($options);
            Session::flash('success', 'Ürün sepete eklendi.');
        } catch (ValidationException $e) {
            Session::flash('danger', implode(' ', $e->errors));
        } catch (NotFoundException $e) {
            Session::flash('danger', $e->getMessage());
        }
        $this->redirect(($_POST['from'] ?? '') === 'urun' && $productId > 0 ? '/urun/' . $productId : '/'); // PRG
    }

    public function remove(): void
    {
        $this->requireRole('buyer');
        $this->checkCsrf();
        $productId = (int) ($_POST['product_id'] ?? 0);
        Session::setCart($this->cart->remove(Session::cart(), $productId));
        $options = Session::cartOptions();
        unset($options[$productId]);
        Session::setCartOptions($options);
        $this->redirect('/sepet');
    }

    /** KISMİ YENİLEME: sepet adedi sayfa yenilenmeden güncellenir; stok kontrolü SUNUCUDA yapılır. */
    public function updateJson(): void
    {
        $this->requireRole('buyer');
        $in = json_decode((string) file_get_contents('php://input'), true);
        $this->checkCsrf($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);
        if (!is_array($in) || !isset($in['productId'], $in['qty'])) {
            $this->json(['ok' => false, 'error' => 'Geçersiz istek.'], 400);
        }
        $error = null;
        try {
            Session::setCart($this->cart->setQuantity(Session::cart(), (int) $in['productId'], (int) $in['qty']));
        } catch (ValidationException $e) {
            $error = implode(' ', $e->errors);
        } catch (NotFoundException $e) {
            $error = $e->getMessage();
        }
        $lines = $this->cart->lines(Session::cart());
        $this->json([
            'ok' => $error === null,
            'error' => $error,
            'lines' => array_map(fn ($l) => ['id' => $l['product']->id, 'qty' => $l['qty'], 'total' => $this->view->money($l['total'])], $lines),
            'subtotal' => $this->view->money($this->cart->subtotal($lines)),
            'count' => array_sum(Session::cart()),
        ], $error === null ? 200 : 422);
    }
}
