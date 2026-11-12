<?php
declare(strict_types=1);

session_start();

// URL'de ?page parametresi yoksa ilk açılışta ?page=1 olarak göster
if ($_SERVER['REQUEST_METHOD'] === 'GET' && !isset($_GET['page'])) {
    $params = array_merge(['page' => 1], $_GET);
    header('Location: index.php?' . http_build_query($params));
    exit;
}

require_once __DIR__ . '/../vendor/autoload.php';

use App\Repository\Json\JsonProductRepository;
use App\Service\CheckoutService;
use App\Service\Discount\PercentageDiscount;
use App\Service\Discount\FixedDiscount;

$storagePath = __DIR__ . '/../storage/products.json';
$productRepo = new JsonProductRepository($storagePath);

if (method_exists($productRepo, 'findAll')) {
    $allProducts = $productRepo->findAll();
} elseif (method_exists($productRepo, 'getAll')) {
    $allProducts = $productRepo->getAll();
} elseif (method_exists($productRepo, 'all')) {
    $allProducts = $productRepo->all();
} else {
    $rawJson = file_exists($storagePath) ? file_get_contents($storagePath) : '[]';
    $allProducts = json_decode((string)$rawJson, true) ?: [];
}

// Mevcut Satıcıları Dinamik Topla (Filtre Dropdown İçin)
$sellers = [];
foreach ($allProducts as $p) {
    $sid = (int)($p['seller_id'] ?? 1);
    $sellers[$sid] = 'Mağaza #' . $sid;
}
ksort($sellers);

// Filtreleme & Sıralama Parametrelerini Al (GET)
$searchQuery  = trim((string)($_GET['q'] ?? ''));
$sellerFilter = (string)($_GET['seller'] ?? '');
$minPrice     = ($_GET['min_price'] ?? '') !== '' ? (float)$_GET['min_price'] : null;
$maxPrice     = ($_GET['max_price'] ?? '') !== '' ? (float)$_GET['max_price'] : null;
$inStockOnly  = isset($_GET['in_stock']) && $_GET['in_stock'] === '1';
$sortBy       = (string)($_GET['sort'] ?? 'default');

// Ürünleri Filtrele
$filteredProducts = array_filter($allProducts, static function (array $product) use (
    $searchQuery,
    $sellerFilter,
    $minPrice,
    $maxPrice,
    $inStockOnly
): bool {
    $name  = (string)($product['name'] ?? '');
    $price = (float)($product['price'] ?? 0);
    $stock = (int)($product['stock'] ?? 0);
    $sid   = (string)($product['seller_id'] ?? '');

    if ($searchQuery !== '' && mb_stripos($name, $searchQuery, 0, 'UTF-8') === false) {
        return false;
    }
    if ($sellerFilter !== '' && $sid !== $sellerFilter) {
        return false;
    }
    if ($minPrice !== null && $price < $minPrice) {
        return false;
    }
    if ($maxPrice !== null && $price > $maxPrice) {
        return false;
    }
    if ($inStockOnly && $stock <= 0) {
        return false;
    }
    return true;
});

// Ürünleri Sırala
$filteredProducts = array_values($filteredProducts);
usort($filteredProducts, static function (array $a, array $b) use ($sortBy): int {
    return match ($sortBy) {
        'price_asc'  => ((float)$a['price']) <=> ((float)$b['price']),
        'price_desc' => ((float)$b['price']) <=> ((float)$a['price']),
        'stock_desc' => ((int)$b['stock']) <=> ((int)$a['stock']),
        'name_asc'   => strcmp((string)$a['name'], (string)$b['name']),
        default      => ((int)$a['id']) <=> ((int)$b['id']),
    };
});

// Sayfalama (Pagination) Ayarları
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 4;
$totalProducts = count($filteredProducts);
$totalPages = max(1, (int)ceil($totalProducts / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;
$paginatedProducts = array_slice($filteredProducts, $offset, $perPage);

// Sayfalama linklerinde mevcut filtreleri korumak için yardımcı fonksiyon
$buildPageUrl = static function (int $targetPage) use (
    $searchQuery,
    $sellerFilter,
    $minPrice,
    $maxPrice,
    $inStockOnly,
    $sortBy
): string {
    $params = ['page' => $targetPage];
    if ($searchQuery !== '') {
        $params['q'] = $searchQuery;
    }
    if ($sellerFilter !== '') {
        $params['seller'] = $sellerFilter;
    }
    if ($minPrice !== null) {
        $params['min_price'] = $minPrice;
    }
    if ($maxPrice !== null) {
        $params['max_price'] = $maxPrice;
    }
    if ($inStockOnly) {
        $params['in_stock'] = '1';
    }
    if ($sortBy !== 'default') {
        $params['sort'] = $sortBy;
    }
    return 'index.php?' . http_build_query($params);
};

// Form Gönderimi (PRG: Post-Redirect-Get Akışı)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $quantities = $_POST['qty'] ?? [];
    $couponCode = trim((string)($_POST['coupon'] ?? ''));

    $cartItems = [];
    foreach ($quantities as $productId => $qty) {
        $qty = (int)$qty;
        if ($qty > 0) {
            $cartItems[] = [
                'product_id' => (int)$productId,
                'quantity'   => $qty,
            ];
        }
    }

    if (empty($cartItems)) {
        $_SESSION['flash_error'] = 'Sepetiniz boş görünüyor. Sipariş vermek için en az bir üründen adet seçin.';
    } else {
        $strategy = match (strtoupper($couponCode)) {
            'INDIRIM10' => new PercentageDiscount(10),
            'SABIT50'   => new FixedDiscount(50),
            default     => null,
        };

        $checkoutService = new CheckoutService($productRepo, $strategy);

        if (method_exists($checkoutService, 'processCheckout')) {
            $result = $checkoutService->processCheckout($cartItems);
        } elseif (method_exists($checkoutService, 'checkout')) {
            $result = $checkoutService->checkout($cartItems);
        } else {
            $result = $checkoutService->process($cartItems);
        }

        if (($result['status'] ?? '') === 'success') {
            $_SESSION['flash_success'] = 'Siparişiniz onaylandı! Sepet tutarı hesaplandı ve ürünler satıcılara göre ayrı paketlere bölündü.';
            $_SESSION['last_order'] = $result;
        } else {
            $_SESSION['flash_error'] = $result['message'] ?? 'Sipariş işlemi sırasında bir hata oluştu.';
        }
    }

    header('Location: ' . $buildPageUrl($page));
    exit;
}

$flashSuccess = $_SESSION['flash_success'] ?? null;
$flashError   = $_SESSION['flash_error'] ?? null;
$lastOrder    = $_SESSION['last_order'] ?? null;
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

$icons = ['🎧', '⌨️', '🖱️', '🖥️', '🎒', '⌚', '📱', '🔌'];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BlueMarket | Çok Satıcılı E-Ticaret Platformu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bm-primary: #1d4ed8;
            --bm-primary-dark: #1e3a8a;
            --bm-accent: #0ea5e9;
            --bm-bg: #f1f5f9;
        }
        body {
            background-color: var(--bm-bg);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: #1e293b;
        }
        .bm-navbar {
            background: linear-gradient(90deg, var(--bm-primary-dark) 0%, var(--bm-primary) 100%);
        }
        .bm-logo {
            color: #ffffff;
            font-weight: 800;
            font-size: 1.45rem;
            letter-spacing: -0.4px;
            text-decoration: none;
        }
        .bm-logo span {
            color: #bae6fd;
            font-weight: 500;
            font-size: 0.88rem;
        }
        .btn-bm {
            background-color: var(--bm-primary);
            border-color: var(--bm-primary);
            color: #fff;
            font-weight: 600;
        }
        .btn-bm:hover {
            background-color: var(--bm-primary-dark);
            border-color: var(--bm-primary-dark);
            color: #fff;
        }
        .product-card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
            background: #fff;
        }
        .product-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 24px rgba(30, 58, 138, 0.08);
        }
        .product-thumb {
            height: 115px;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            border-radius: 11px 11px 0 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.8rem;
        }
        .bm-price {
            color: var(--bm-primary);
            font-weight: 700;
            font-size: 1.15rem;
        }
        .seller-pill {
            background-color: #eff6ff;
            color: var(--bm-primary-dark);
            border: 1px solid #bfdbfe;
            font-size: 0.74rem;
            padding: 3px 9px;
            border-radius: 6px;
            font-weight: 600;
        }
        .filter-card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #fff;
        }
        .page-item.active .page-link {
            background-color: var(--bm-primary);
            border-color: var(--bm-primary);
        }
        .page-link {
            color: var(--bm-primary);
        }
    </style>
</head>
<body>

<!-- Üst Kurumsal Mavi Bar -->
<nav class="navbar bm-navbar sticky-top py-3 mb-4 shadow-sm">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
        <a href="index.php?page=1" class="bm-logo">BlueMarket <span>| Çok Satıcılı Pazar Yeri</span></a>

        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-white text-primary px-3 py-2 rounded-pill shadow-sm" id="live-stock-badge">
                Canlı stok yükleniyor...
            </span>
        </div>
    </div>
</nav>

<div class="container pb-5">

    <!-- PRG Bildirim Mesajları -->
    <?php if ($flashSuccess): ?>
        <div class="alert alert-success border-0 shadow-sm d-flex align-items-center justify-content-between" role="alert">
            <div>✅ <strong>Sipariş Tamamlandı:</strong> <?= htmlspecialchars($flashSuccess) ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($flashError): ?>
        <div class="alert alert-warning border-0 shadow-sm d-flex align-items-center justify-content-between" role="alert">
            <div>⚠️ <strong>Uyarı:</strong> <?= htmlspecialchars($flashError) ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Sol Kolon: Detaylı Filtreleme Paneli -->
        <div class="col-lg-3">
            <div class="filter-card p-3 shadow-sm">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                    <h6 class="fw-bold mb-0 text-primary">🔍 Filtrele &amp; Ara</h6>
                    <a href="index.php?page=1" class="small text-decoration-none text-muted">Temizle</a>
                </div>

                <form method="GET" action="index.php">
                    <input type="hidden" name="page" value="1">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Ürün Adı Ara</label>
                        <input type="text"
                               name="q"
                               class="form-control form-control-sm"
                               placeholder="Örn: Klavye, Kulaklık..."
                               value="<?= htmlspecialchars($searchQuery) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Satıcı Mağaza</label>
                        <select name="seller" class="form-select form-select-sm">
                            <option value="">Tüm Satıcılar</option>
                            <?php foreach ($sellers as $sid => $sName): ?>
                                <option value="<?= $sid ?>" <?= ($sellerFilter === (string)$sid) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($sName) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Fiyat Aralığı (TL)</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="number"
                                       name="min_price"
                                       class="form-control form-control-sm"
                                       placeholder="En az"
                                       min="0"
                                       value="<?= $minPrice !== null ? htmlspecialchars((string)$minPrice) : '' ?>">
                            </div>
                            <div class="col-6">
                                <input type="number"
                                       name="max_price"
                                       class="form-control form-control-sm"
                                       placeholder="En çok"
                                       min="0"
                                       value="<?= $maxPrice !== null ? htmlspecialchars((string)$maxPrice) : '' ?>">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Sıralama</label>
                        <select name="sort" class="form-select form-select-sm">
                            <option value="default" <?= $sortBy === 'default' ? 'selected' : '' ?>>Varsayılan Sıralama</option>
                            <option value="price_asc" <?= $sortBy === 'price_asc' ? 'selected' : '' ?>>Fiyat: Düşükten Yükseğe</option>
                            <option value="price_desc" <?= $sortBy === 'price_desc' ? 'selected' : '' ?>>Fiyat: Yüksekten Düşüğe</option>
                            <option value="stock_desc" <?= $sortBy === 'stock_desc' ? 'selected' : '' ?>>Stok: Çoktan Aza</option>
                            <option value="name_asc" <?= $sortBy === 'name_asc' ? 'selected' : '' ?>>İsim: A'dan Z'ye</option>
                        </select>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input"
                               type="checkbox"
                               name="in_stock"
                               value="1"
                               id="inStockCheck"
                               <?= $inStockOnly ? 'checked' : '' ?>>
                        <label class="form-check-label small" for="inStockCheck">
                            Sadece stoktakileri göster
                        </label>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-bm btn-sm">Filtreleri Uygula</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Orta Kolon: Ürün Kataloğu & Sayfalama -->
        <div class="col-lg-5">
            <form method="POST" action="<?= htmlspecialchars($buildPageUrl($page)) ?>" id="orderForm">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Ürün Kataloğu</h5>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                        <?= $totalProducts ?> ürün bulundu (Sayfa <?= $page ?>/<?= $totalPages ?>)
                    </span>
                </div>

                <?php if (empty($paginatedProducts)): ?>
                    <div class="card border-0 shadow-sm p-4 text-center">
                        <p class="text-muted mb-2">Seçtiğiniz filtrelere uygun ürün bulunamadı.</p>
                        <a href="index.php?page=1" class="btn btn-outline-primary btn-sm">Tüm Ürünleri Göster</a>
                    </div>
                <?php else: ?>
                    <div class="row g-3">
                        <?php foreach ($paginatedProducts as $idx => $product): ?>
                            <?php
                                $stock = (int)($product['stock'] ?? 0);
                                $icon = $icons[($product['id'] ?? $idx) % count($icons)];
                            ?>
                            <div class="col-sm-6">
                                <div class="product-card h-100 d-flex flex-column">
                                    <div class="product-thumb position-relative">
                                        <span><?= $icon ?></span>
                                        <span class="badge <?= $stock > 0 ? 'bg-primary' : 'bg-danger' ?> position-absolute top-0 end-0 m-2">
                                            Stok: <?= $stock ?>
                                        </span>
                                    </div>
                                    <div class="p-3 d-flex flex-column flex-grow-1">
                                        <div class="mb-2">
                                            <span class="seller-pill">🏪 Mağaza #<?= (int)($product['seller_id'] ?? 1) ?></span>
                                        </div>
                                        <h6 class="fw-bold mb-1"><?= htmlspecialchars((string)($product['name'] ?? 'Ürün')) ?></h6>
                                        <div class="bm-price mb-2"><?= number_format((float)($product['price'] ?? 0), 2, ',', '.') ?> TL</div>

                                        <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                                            <label class="small text-muted mb-0">Sepet Adedi:</label>
                                            <input type="number"
                                                   name="qty[<?= (int)$product['id'] ?>]"
                                                   class="form-control form-control-sm text-center fw-bold"
                                                   style="width: 68px;"
                                                   min="0"
                                                   max="<?= $stock ?>"
                                                   <?= $stock <= 0 ? 'disabled' : '' ?>
                                                   value="0">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Sayfalama -->
                    <nav class="mt-4">
                        <ul class="pagination pagination-sm justify-content-center">
                            <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                                <a class="page-link" href="<?= htmlspecialchars($buildPageUrl($page - 1)) ?>">‹ Önceki</a>
                            </li>
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <li class="page-item <?= ($i === $page) ? 'active' : '' ?>">
                                    <a class="page-link" href="<?= htmlspecialchars($buildPageUrl($i)) ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>
                            <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                                <a class="page-link" href="<?= htmlspecialchars($buildPageUrl($page + 1)) ?>">Sonraki ›</a>
                            </li>
                        </ul>
                    </nav>
                <?php endif; ?>
            </form>
        </div>

        <!-- Sağ Kolon: Sipariş Özeti & Satıcı Bazlı Bölünmüş Alt Siparişler -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3 text-primary">🛒 Sepet &amp; Ödeme Özeti</h5>

                    <div class="mb-3">
                        <label for="coupon" class="form-label small fw-semibold text-muted">🎟️ İndirim Kuponu (Strategy Pattern)</label>
                        <select name="coupon" id="coupon" form="orderForm" class="form-select">
                            <option value="">Kupon Kullanma</option>
                            <option value="INDIRIM10">INDIRIM10 — Sepette %10 İndirim</option>
                            <option value="SABIT50">SABIT50 — 50 TL Sabit İndirim</option>
                        </select>
                    </div>

                    <div class="d-grid">
                        <button type="submit" form="orderForm" class="btn btn-bm btn-lg">
                            Siparişi Tamamla (PRG)
                        </button>
                    </div>
                    <small class="text-muted d-block text-center mt-2">
                        Farklı mağazalardan seçilen ürünler otomatik olarak ayrı teslimat paketlerine bölünür.
                    </small>
                </div>
            </div>

            <!-- Satıcı Bazlı Alt Sipariş Faturası -->
            <?php if ($lastOrder && !empty($lastOrder['sub_orders'])): ?>
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h6 class="fw-bold mb-0 text-primary">📦 Satıcı Bazlı Bölünmüş Alt Siparişler</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between small text-muted mb-1">
                            <span>Ara Toplam:</span>
                            <span><?= number_format((float)$lastOrder['original_total'], 2, ',', '.') ?> TL</span>
                        </div>
                        <div class="d-flex justify-content-between small text-success mb-2">
                            <span>Kupon İndirimi:</span>
                            <span>-<?= number_format((float)$lastOrder['discount'], 2, ',', '.') ?> TL</span>
                        </div>
                        <div class="d-flex justify-content-between fw-bold border-top pt-2 mb-3">
                            <span>Genel Ödenen Tutar:</span>
                            <span class="text-primary"><?= number_format((float)$lastOrder['final_total'], 2, ',', '.') ?> TL</span>
                        </div>

                        <?php foreach ($lastOrder['sub_orders'] as $sellerId => $subOrder): ?>
                            <div class="border border-primary-subtle rounded-3 p-3 mb-2 bg-light">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-primary">
                                        Paket • Mağaza #<?= htmlspecialchars((string)$sellerId) ?>
                                    </span>
                                    <span class="fw-bold small text-dark"><?= number_format((float)$subOrder['subtotal'], 2, ',', '.') ?> TL</span>
                                </div>
                                <?php foreach ($subOrder['items'] as $item): ?>
                                    <div class="d-flex justify-content-between small text-dark py-1 border-top">
                                        <span><?= htmlspecialchars((string)$item['name']) ?> (x<?= (int)$item['quantity'] ?>)</span>
                                        <span class="fw-semibold"><?= number_format((float)$item['total'], 2, ',', '.') ?> TL</span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function refreshLiveStock() {
    fetch('api/cart-badge.php')
        .then(res => res.text())
        .then(text => {
            const badge = document.getElementById('live-stock-badge');
            if (badge && text.trim() !== '') {
                badge.textContent = text;
            }
        })
        .catch(() => {});
}
refreshLiveStock();
setInterval(refreshLiveStock, 5000);
</script>
</body>
</html>
