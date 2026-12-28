<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Session;
use App\Core\View;
use App\Exception\ForbiddenException;
use App\Exception\NotFoundException;
use App\Exception\ValidationException;
use App\Service\OrderService;

final class BuyerController extends Controller
{
    public function __construct(View $view, private readonly OrderService $orders)
    {
        parent::__construct($view);
    }

    public function orders(): string
    {
        $user = $this->requireRole('buyer');

        return $this->page('buyer/orders', ['orders' => $this->orders->forBuyer($user['id'])]);
    }

    public function cancel(int $id): void
    {
        $user = $this->requireRole('buyer');
        $this->checkCsrf();
        try {
            $this->orders->cancelByBuyer($user['id'], $id);
            Session::flash('success', "Sipariş #{$id} başarıyla iptal edildi.");
        } catch (ValidationException $e) {
            Session::flash('danger', implode(' ', $e->errors));
        } catch (NotFoundException|ForbiddenException $e) {
            Session::flash('danger', $e->getMessage());
        }
        $this->redirect('/siparislerim');
    }
}
