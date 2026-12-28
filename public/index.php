<?php

declare(strict_types=1);

// PHP yerleÅŸik sunucusu (cli-server) iÃ§in statik dosyalarÄ± (CSS, JS, resimler vb.) doÄŸrudan sun
if (php_sapi_name() === 'cli-server') {
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    if ($path !== '/' && file_exists(__DIR__ . $path) && is_file(__DIR__ . $path)) {
        return false;
    }
}

use App\Controller\{AdminController, AuthController, BuyerController, CartController, CatalogController, CheckoutController, SellerController};
use App\Core\{Container, Router, Session, View};
use App\Exception\{ForbiddenException, NotFoundException};
use App\Service\ImageUploader;

require __DIR__ . '/../bootstrap.php';

$root = dirname(__DIR__);
ini_set('display_errors', '0'); // kullanÄ±cÄ±ya teknik ayrÄ±ntÄ± gÃ¶sterilmez
Session::start();

$view = new View($root . '/views');
$c = new Container($root);

$auth = new AuthController($view, $c->auth);
$catalog = new CatalogController($view, $c->products, $c->categories, $c->users);
$cart = new CartController($view, $c->cart);
$checkout = new CheckoutController($view, $c->cart, $c->checkout, $c->orderService, $c->payment);
$buyer = new BuyerController($view, $c->orderService);
$seller = new SellerController($view, $c->productService, $c->products, $c->categories, $c->orderService, new ImageUploader(__DIR__ . '/uploads/products'));
$admin = new AdminController($view, $c->users, $c->products, $c->coupons, $c->categories, $c->couponService, $c->orders);

$r = new Router();
$r->get('/', [$catalog, 'index']);
$r->get('/urun/{id}', [$catalog, 'show']);
$r->get('/kayit', [$auth, 'registerForm']);
$r->post('/kayit', [$auth, 'register']);
$r->get('/giris', [$auth, 'loginForm']);
$r->post('/giris', [$auth, 'login']);
$r->post('/cikis', [$auth, 'logout']);
$r->get('/sepet', [$cart, 'show']);
$r->post('/sepet/ekle', [$cart, 'add']);
$r->post('/sepet/sil', [$cart, 'remove']);
$r->post('/api/sepet/guncelle', [$cart, 'updateJson']);
$r->get('/odeme', [$checkout, 'show']);
$r->post('/siparis-ver', [$checkout, 'store']);
$r->get('/siparis/basarili/{group}', [$checkout, 'success']);
$r->get('/siparislerim', [$buyer, 'orders']);
$r->post('/siparislerim/{id}/iptal', [$buyer, 'cancel']);
$r->get('/satici/urunler', [$seller, 'products']);
$r->post('/satici/urunler', [$seller, 'storeProduct']);
$r->post('/satici/urunler/{id}/guncelle', [$seller, 'updateProduct']);
$r->post('/satici/urunler/{id}/sil', [$seller, 'deleteProduct']);
$r->get('/satici/siparisler', [$seller, 'orders']);
$r->post('/satici/siparisler/{id}/kargola', [$seller, 'ship']);
$r->post('/satici/siparisler/{id}/iptal', [$seller, 'cancel']);
$r->get('/yonetici', [$admin, 'dashboard']);
$r->post('/yonetici/kupon', [$admin, 'createCoupon']);
$r->post('/yonetici/kategori', [$admin, 'createCategory']);

$isApi = str_starts_with((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/api/');
$fail = function (int $status, string $message) use ($view, $isApi): void {
    http_response_code($status);
    if ($isApi) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'error' => $message], JSON_UNESCAPED_UNICODE);

        return;
    }
    echo $view->render('error', ['status' => $status, 'message' => $message, 'authUser' => Session::user(), 'flashes' => [], 'cartCount' => array_sum(Session::cart()), 'csrf' => Session::csrf()]);
};

try {
    echo $r->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
} catch (ForbiddenException $e) {
    if ($e->getCode() === 401 && !$isApi) {
        Session::flash('danger', $e->getMessage());
        header('Location: /giris');
    } else {
        $fail($e->getCode() === 401 ? 401 : 403, $e->getMessage());
    }
} catch (NotFoundException $e) {
    $fail(404, $e->getMessage());
} catch (Throwable $e) {
    // AyrÄ±ntÄ± yalnÄ±zca sunucu gÃ¼nlÃ¼ÄŸÃ¼ne yazÄ±lÄ±r
    @file_put_contents($root . '/storage/logs/app.log', sprintf("[%s] %s: %s in %s:%d\n", date('c'), $e::class, $e->getMessage(), $e->getFile(), $e->getLine()), FILE_APPEND | LOCK_EX);
    $fail(500, 'Beklenmeyen bir hata oluÅŸtu. LÃ¼tfen daha sonra tekrar deneyin.');
}

