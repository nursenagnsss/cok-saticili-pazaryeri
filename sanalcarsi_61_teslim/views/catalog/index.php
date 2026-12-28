<section class="hero rounded-5 p-4 p-md-5 mb-4 mb-md-5 hero-anim">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <span class="hero-kicker mb-3">✨ Yeni Nesil Çok Satıcılı Pazar Yeri</span>
            <h1 class="brand display-5 mb-3">Birçok mağaza, <span class="hero-accent">tek sepet.</span></h1>
            <p class="lead hero-sub mb-4">Farklı satıcılardan seçtiğin ürünleri tek ödemede, anlık atomik stok güvencesiyle satın al.</p>
            <form class="hero-search rounded-4 p-2 p-md-3" method="get" action="/">
                <div class="row g-2 align-items-center">
                    <div class="col-md-6">
                        <input class="form-control form-control-lg rounded-pill border-0 bg-light" name="q" value="<?= $this->e($q) ?>" placeholder="Ürün veya marka ara…">
                    </div>
                    <div class="col-md-4">
                        <select class="form-select form-select-lg rounded-pill border-0 bg-light" name="kategori" aria-label="Kategori">
                            <option value="">Tüm kategoriler</option>
                            <?php foreach ($categories as $c): ?><option <?= $c === $cat ? 'selected' : '' ?>><?= $this->e($c) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2 d-grid">
                        <button class="btn btn-sage btn-lg rounded-pill">Ara</button>
                    </div>
                </div>
            </form>
            <div class="d-flex flex-wrap align-items-center gap-2 mt-3 pt-1">
                <a href="<?= $q !== '' ? '/?q=' . urlencode($q) : '/' ?>" class="cat-pill <?= $cat === '' ? 'active' : '' ?>">Tümü</a>
                <?php foreach ($categories as $c): ?>
                    <?php $catHref = '/?kategori=' . urlencode($c) . ($q !== '' ? '&q=' . urlencode($q) : ''); ?>
                    <a href="<?= $catHref ?>" class="cat-pill <?= $c === $cat ? 'active' : '' ?>"><?= $this->e($c) ?></a>
                <?php endforeach; ?>
                <?php if ($q !== '' || $cat !== ''): ?>
                    <a href="/" class="small text-white-50 text-decoration-none ms-1">✕ Filtreyi temizle</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-lg-4 d-none d-lg-block">
            <div class="d-flex flex-column gap-3">
                <div class="hero-feature rounded-4 p-3">
                    <div class="small fw-bold text-white mb-1">🔒 Atomik Stok Kilidi</div>
                    <div class="small hero-sub mb-0">Ödeme anında eşzamanlı stok çakışmalarına karşı tam koruma.</div>
                </div>
                <div class="hero-feature rounded-4 p-3">
                    <div class="small fw-bold text-white mb-1">📦 Satıcıya Göre Alt Sipariş</div>
                    <div class="small hero-sub mb-0">Sepetindeki her mağaza için bağımsız sipariş ve kargo takibi.</div>
                </div>
                <div class="hero-feature rounded-4 p-3">
                    <div class="small fw-bold text-white mb-1">🏷️ Anında Kupon İndirimi</div>
                    <div class="small hero-sub mb-0"><code>HOSGELDIN10</code> veya <code>INDIRIM50</code> ile avantajlı alışveriş.</div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="brand h4 mb-0"><?= $cat !== '' ? $this->e($cat) : 'Öne Çıkan Ürünler' ?></h2>
    <span class="badge chip rounded-pill px-3 py-2"><?= count($products) ?> ürün listeleniyor</span>
</div>

<?php if ($products === []): ?>
    <div class="surface-card rounded-4 text-center text-muted py-5 px-3">
        <div class="fs-2 mb-2">🔍</div>
        <p class="mb-3">Aramanıza uygun ürün bulunamadı.</p>
        <a href="/" class="btn btn-sage btn-sm rounded-pill px-4">Tüm ürünleri göster</a>
    </div>
<?php endif; ?>

<div class="row g-4">
<?php foreach ($products as $idx => $p): ?>
    <?php
        $optTitle = $p->optionLabel() === 'Numara' ? 'Ayakkabı Numarası' : $p->optionLabel();
        $soldList = $p->getSoldOutOptions();
    ?>
    <div class="col-6 col-md-4 col-lg-3 card-reveal" style="--i:<?= (int) $idx ?>">
        <div class="card product h-100 border-0 rounded-4 overflow-hidden">
            <a href="/urun/<?= $p->id ?>" class="thumb text-decoration-none position-relative">
                <?php if ($p->image !== ''): ?><img src="<?= $this->e($p->image) ?>" alt="<?= $this->e($p->name) ?>" loading="lazy" data-card-main-img data-default-src="<?= $this->e($p->image) ?>">
                <?php else: ?><span><?= $this->e(mb_substr($p->name, 0, 1)) ?></span><?php endif; ?>
                <?php if ($p->stock <= 0): ?>
                    <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background:rgba(15,23,42,0.52);backdrop-filter:blur(2px)">
                        <span class="badge text-bg-danger rounded-pill px-3 py-2 fs-6 shadow">TÜKENDİ</span>
                    </div>
                <?php else: ?>
                    <span class="thumb-cta">Ürünü İncele →</span>
                <?php endif; ?>
            </a>
            <div class="card-body d-flex flex-column p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                    <span class="badge rounded-pill chip"><?= $this->e($p->category) ?></span>
                    <?php if ($p->stock <= 0): ?>
                        <span class="badge text-bg-secondary rounded-pill">Tükendi</span>
                    <?php elseif ($p->stock <= 3): ?>
                        <span class="badge text-bg-warning rounded-pill">Son <?= $p->stock ?></span>
                    <?php endif; ?>
                </div>
                <h6 class="product-title mb-1"><a href="/urun/<?= $p->id ?>" class="text-reset text-decoration-none"><?= $this->e($p->name) ?></a></h6>
                <div class="small text-muted mb-2">🏬 <?= $this->e($stores[$p->sellerId] ?? 'Mağaza') ?></div>

                <?php if ($p->options !== []): ?>
                    <?php if ($p->optionLabel() === 'Renk'): ?>
                        <div class="d-flex flex-wrap align-items-center gap-1 mb-2" data-card-swatches>
                            <span class="small text-muted fw-semibold me-1">Renk:</span>
                            <?php foreach ($p->options as $opt): ?>
                                <?php
                                $hex = \App\Model\Product::colorHex($opt);
                                $optImg = $p->imageForOption($opt);
                                $isSold = in_array($opt, $soldList, true);
                                ?>
                                <button type="button"
                                    class="card-swatch <?= $isSold ? 'is-sold' : '' ?>"
                                    title="<?= $this->e($opt) ?><?= $isSold ? ' (Tükendi)' : '' ?>"
                                    aria-label="<?= $this->e($opt) ?>"
                                    <?= $optImg !== '' ? 'data-swatch-img="' . $this->e($optImg) . '"' : '' ?>>
                                    <?php if ($hex !== null): ?><span class="color-dot" style="background:<?= $this->e($hex) ?>"></span><?php endif; ?>
                                    <span><?= $this->e($opt) ?></span>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="small mb-2 text-muted"><strong><?= $this->e($optTitle) ?>:</strong> <?= $this->e(implode(', ', $p->options)) ?></div>
                    <?php endif; ?>
                <?php endif; ?>

                <?php if ($soldList !== []): ?>
                    <div class="mb-2 p-2 rounded-3 bg-danger-subtle text-danger border border-danger-subtle small">
                        <strong>⚠️ Tükenen <?= $this->e($optTitle) ?>:</strong> <?= $this->e(implode(', ', $soldList)) ?>
                    </div>
                <?php endif; ?>

                <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center" style="border-color:rgba(15,23,42,0.06)!important">
                    <strong class="price fs-5"><?= $this->money($p->price) ?></strong>
                    <a href="/urun/<?= $p->id ?>" class="small fw-semibold text-decoration-none" style="color:var(--sc-emerald)">Detay →</a>
                </div>

                <?php if (($authUser['role'] ?? null) === 'buyer' && $p->stock > 0): ?>
                    <form method="post" action="/sepet/ekle" class="mt-3 d-grid">
                        <input type="hidden" name="_csrf" value="<?= $this->e($csrf) ?>"><input type="hidden" name="product_id" value="<?= $p->id ?>">
                        <?php if ($p->options !== []): ?>
                            <select name="option" class="form-select form-select-sm rounded-pill mb-2" required>
                                <option value="">— <?= $this->e($optTitle) ?> seç —</option>
                                <?php foreach ($p->options as $opt): ?>
                                    <?php $isSold = in_array($opt, $soldList, true); ?>
                                    <option value="<?= $this->e($opt) ?>" <?= $isSold ? 'disabled class="text-muted"' : '' ?>>
                                        <?= $this->e($opt) ?><?= $isSold ? ' (TÜKENDİ)' : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        <?php endif; ?>
                        <button class="btn btn-sage btn-sm rounded-pill py-2">Sepete ekle</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>
