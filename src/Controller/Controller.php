<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Session;
use App\Core\View;
use App\Exception\ForbiddenException;

abstract class Controller
{
    public function __construct(protected readonly View $view)
    {
    }

    protected function page(string $template, array $data = []): string
    {
        return $this->view->render($template, [
            ...$data,
            'authUser' => Session::user(),
            'flashes' => Session::pull('flash'),
            'old' => Session::pull('old'),
            'errors' => Session::pull('errors'),
            'csrf' => Session::csrf(),
            'cartCount' => array_sum(Session::cart()),
        ]);
    }

    /** Yetki kontrolü: giriş yoksa 401 (girişe yönlendirilir), rol uymuyorsa 403. */
    protected function requireRole(string ...$roles): array
    {
        $user = Session::user() ?? throw new ForbiddenException('Bu sayfa için giriş yapmalısınız.', 401);
        if (!in_array($user['role'], $roles, true)) {
            throw new ForbiddenException('Bu sayfaya erişim yetkiniz yok.', 403);
        }

        return $user;
    }

    protected function checkCsrf(?string $token = null): void
    {
        if (!Session::checkCsrf($token ?? ($_POST['_csrf'] ?? null))) {
            throw new ForbiddenException('Oturum doğrulaması başarısız. Sayfayı yenileyip tekrar deneyin.', 403);
        }
    }

    protected function redirect(string $to): never
    {
        header('Location: ' . $to, true, 302);
        exit;
    }

    /** PRG: hatada girilen (geçerli) değerleri koruyarak formu tekrar göster. */
    protected function backWithErrors(string $to, array $old, array $errors): never
    {
        unset($old['password'], $old['card_number'], $old['card_cvv'], $old['_csrf']); // hassas alanlar asla geri yazılmaz
        Session::remember($old, $errors);
        $this->redirect($to);
    }

    protected function json(array $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}