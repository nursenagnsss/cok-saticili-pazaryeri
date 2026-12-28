<?php /** @var \App\Core\View $this */ ?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sanal Çarşı · Çok Satıcılı Alışveriş</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/app.css?v=<?= @filemtime(__DIR__ . '/../public/assets/app.css') ?: 1 ?>" rel="stylesheet">
</head>
<body data-csrf="<?= $this->e($csrf) ?>" class="d-flex flex-column min-vh-100">

<!-- Üst Duyuru Şeridi -->
<div class="promo-strip py-2 px-3 text-center">
    <div class="container d-flex flex-wrap justify-content-center align-items-center gap-3">
        <span>⚡ Anlık Stok Güvencesi</span>
        <span class="opacity-50 d-none d-sm-inline">•</span>
        <span>🎟️ Kuponlar: <code>HOSGELDIN10</code> (%10) &amp; <code>INDIRIM50</code> (50 ₺)</span>
        <span class="opacity-50 d-none d-md-inline">•</span>
        <span class="d-none d-md-inline">🛍️ Çoklu Mağaza, Tek Sepet</span>
    </div>
</div>

<!-- Üst Gezinme Çubuğu (Navbar) -->
<nav class="navbar sticky-top glass py-3" id="main-nav">
    <div class="container d-flex align-items-center justify-content-between">
        <!-- Sol: Üç Çizgi Menü Butonu & Marka -->
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-soft rounded-pill px-3 py-2 d-flex align-items-center gap-2 shadow-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuDrawer" aria-controls="menuDrawer" aria-label="Menü">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
                <span class="small fw-semibold d-none d-sm-inline">Menü</span>
            </button>
            <a class="navbar-brand brand fs-4 mb-0 d-inline-flex align-items-center gap-2" href="/">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path>
                        <path d="M3 6h18"></path>
                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                    </svg>
                </span>
                <span>sanal<span class="brand-accent">çarşı</span></span>
            </a>
        </div>

        <!-- Sağ: Hızlı Hesap + Sepet -->
        <div class="d-flex align-items-center gap-2">
            <?php if ($authUser): ?>
                <span class="badge chip rounded-pill px-3 py-2 d-none d-md-inline-flex align-items-center gap-1">
                    <span class="status-dot"></span><?= $this->e($authUser['name']) ?>
                </span>
            <?php else: ?>
                <a href="/giris" class="btn btn-soft rounded-pill px-3 py-2 small fw-semibold d-none d-sm-inline-flex">Giriş Yap</a>
            <?php endif; ?>
            <a class="btn btn-soft rounded-pill position-relative px-3 py-2 d-flex align-items-center gap-2 shadow-sm" href="/sepet" id="nav-cart-btn">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>
                <span class="fw-semibold">Sepetim</span>
                <span id="cart-count" class="badge rounded-pill text-bg-peach <?= (int) $cartCount > 0 ? 'has-items' : '' ?>"><?= (int) $cartCount ?></span>
            </a>
        </div>
    </div>
</nav>

<!-- Üç Çizgi Menüsü (Offcanvas Panel: Sadece Girişler ve Filtreleme) -->
<div class="offcanvas offcanvas-start rounded-end-4 border-0 shadow" tabindex="-1" id="menuDrawer" aria-labelledby="menuDrawerLabel">
    <div class="offcanvas-header border-bottom py-3 px-4">
        <h5 class="offcanvas-title brand h4 mb-0" id="menuDrawerLabel">sanal<span>çarşı</span></h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Kapat"></button>
    </div>
    <div class="offcanvas-body p-4 d-flex flex-column gap-4">

        <!-- 1. BÖLÜM: GİRİŞLER -->
        <section class="menu-section">
            <div class="d-flex align-items-center gap-2 mb-3">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-muted">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
                <h6 class="text-uppercase fw-bold small text-muted mb-0" style="letter-spacing:.05em">Girişler</h6>
            </div>

            <?php if ($authUser): ?>
                <div class="p-3 bg-white rounded-4 border shadow-sm mb-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <strong class="text-dark"><?= $this->e($authUser['name']) ?></strong>
                        <span class="badge chip rounded-pill">
                            <?= match($authUser['role'] ?? '') { 'buyer' => 'Alıcı', 'seller' => 'Satıcı', 'admin' => 'Yönetici', default => 'Kullanıcı' } ?>
                        </span>
                    </div>
                    <div class="small text-muted mb-3"><?= $this->e($authUser['email'] ?? '') ?></div>

                    <div class="list-group list-group-flush small mb-3">
                        <a href="/" class="list-group-item list-group-item-action px-0 border-0 py-1">🛍️ Tüm Ürünler</a>
                        <?php if (($authUser['role'] ?? null) === 'buyer'): ?>
                            <a href="/siparislerim" class="list-group-item list-group-item-action px-0 border-0 py-1">📦 Siparişlerim</a>
                        <?php elseif (($authUser['role'] ?? null) === 'seller'): ?>
                            <a href="/satici/urunler" class="list-group-item list-group-item-action px-0 border-0 py-1">🏷️ Ürünlerim</a>
                            <a href="/satici/siparisler" class="list-group-item list-group-item-action px-0 border-0 py-1">📋 Gelen Siparişler</a>
                        <?php elseif (($authUser['role'] ?? null) === 'admin'): ?>
                            <a href="/yonetici" class="list-group-item list-group-item-action px-0 border-0 py-1">⚙️ Yönetim Paneli</a>
                        <?php endif; ?>
                    </div>

                    <form method="post" action="/cikis" class="m-0">
                        <input type="hidden" name="_csrf" value="<?= $this->e($csrf) ?>">
                        <button class="btn btn-outline-danger btn-sm rounded-pill w-100">Çıkış Yap</button>
                    </form>
                </div>
            <?php else: ?>
                <div class="p-3 bg-white rounded-4 border shadow-sm">
                    <p class="small text-muted mb-3">Sipariş vermek veya mağazanızı yönetmek için giriş yapın.</p>
                    <div class="d-grid gap-2">
                        <a href="/giris" class="btn btn-outline-dark rounded-pill">Giriş Yap</a>
                        <a href="/kayit" class="btn btn-sage rounded-pill">Kayıt Ol</a>
                    </div>
                </div>
            <?php endif; ?>
        </section>

        <hr class="my-0 text-muted opacity-25">

        <!-- 2. BÖLÜM: FİLTRELEME -->
        <section class="menu-section">
            <div class="d-flex align-items-center gap-2 mb-3">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-muted">
                    <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                </svg>
                <h6 class="text-uppercase fw-bold small text-muted mb-0" style="letter-spacing:.05em">Filtreleme</h6>
            </div>

            <form method="get" action="/" class="p-3 bg-white rounded-4 border shadow-sm">
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted mb-1">Arama</label>
                    <input class="form-control form-control-sm rounded-pill" name="q" value="<?= $this->e($_GET['q'] ?? ($q ?? '')) ?>" placeholder="Ürün adı ara…">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted mb-1">Kategori</label>
                    <select class="form-select form-select-sm rounded-pill" name="kategori">
                        <option value="">Tüm Kategoriler</option>
                        <?php
                        $filterCategories = ['Elektronik', 'Giyim', 'Kozmetik', 'Spor'];
                        $selectedCat = $_GET['kategori'] ?? ($cat ?? '');
                        foreach ($filterCategories as $fc):
                        ?>
                            <option value="<?= $this->e($fc) ?>" <?= $fc === $selectedCat ? 'selected' : '' ?>>
                                <?= $this->e($fc) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button class="btn btn-sage btn-sm rounded-pill w-100 mb-2">Filtrele</button>
                <?php if (!empty($_GET['q']) || !empty($_GET['kategori']) || !empty($q) || !empty($cat)): ?>
                    <a href="/" class="btn btn-outline-secondary btn-sm rounded-pill w-100">Filtreleri Temizle</a>
                <?php endif; ?>
            </form>

            <div class="mt-3">
                <div class="small fw-semibold text-muted mb-2">Hızlı Kategori Seçimi:</div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="/" class="badge chip text-decoration-none rounded-pill py-2 px-3 <?= empty($selectedCat) ? 'border border-dark text-dark' : '' ?>">Tümü</a>
                    <?php foreach ($filterCategories as $fc): ?>
                        <a href="/?kategori=<?= urlencode($fc) ?>" class="badge chip text-decoration-none rounded-pill py-2 px-3 <?= $fc === $selectedCat ? 'border border-dark text-dark' : '' ?>">
                            <?= $this->e($fc) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

    </div>
</div>

<main class="container py-4 py-md-5 flex-grow-1">
    <?php foreach ($flashes as [$type, $msg]): ?>
        <div class="alert alert-<?= $this->e($type) ?> alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert"><?= $this->e($msg) ?><button class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endforeach; ?>
    <?= $content ?>
</main>
<footer class="site-footer text-center text-muted small py-4 mt-5">
    <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
        <div><span class="brand">sanal<span class="brand-accent">çarşı</span></span> · Çok Satıcılı Pazar Yeri</div>
        <div class="text-muted">Aşama 2 Prototipi · Atomik Stok Kilidi &amp; JSON Depolama</div>
    </div>
</footer>
<div id="img-lightbox" class="sc-lightbox" aria-hidden="true" role="dialog" aria-label="Ürün görseli önizleme">
    <button type="button" class="sc-lightbox-close" aria-label="Kapat">✕</button>
    <img src="" alt="">
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/assets/app.js?v=<?= @filemtime(__DIR__ . '/../public/assets/app.js') ?: 1 ?>"></script>
</body>
</html>
