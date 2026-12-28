<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Session;
use App\Core\View;
use App\Exception\ValidationException;
use App\Service\AuthService;

final class AuthController extends Controller
{
    public function __construct(View $view, private readonly AuthService $auth)
    {
        parent::__construct($view);
    }

    public function registerForm(): string
    {
        return $this->page('auth/register');
    }

    public function register(): void
    {
        $this->checkCsrf();
        try {
            $user = $this->auth->register((string) ($_POST['name'] ?? ''), (string) ($_POST['email'] ?? ''), (string) ($_POST['password'] ?? ''), (string) ($_POST['role'] ?? ''));
        } catch (ValidationException $e) {
            $this->backWithErrors('/kayit', $_POST, $e->errors);
        }
        Session::login($user);
        Session::flash('success', 'Hoş geldiniz, ' . $user->name . '!');
        $this->redirect($user->role === 'seller' ? '/satici/urunler' : '/');
    }

    public function loginForm(): string
    {
        return $this->page('auth/login');
    }

    public function login(): void
    {
        $this->checkCsrf();
        try {
            $user = $this->auth->login((string) ($_POST['email'] ?? ''), (string) ($_POST['password'] ?? ''));
        } catch (ValidationException $e) {
            $this->backWithErrors('/giris', $_POST, $e->errors);
        }
        Session::login($user);
        Session::flash('success', 'Giriş yapıldı.');
        $this->redirect(match ($user->role) {
            'seller' => '/satici/urunler',
            'admin' => '/yonetici',
            default => '/',
        });
    }

    public function logout(): void
    {
        $this->checkCsrf();
        Session::logout();
        Session::flash('success', 'Çıkış yapıldı.');
        $this->redirect('/');
    }
}
