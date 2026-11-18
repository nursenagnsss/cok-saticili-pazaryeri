<?php
/** @var \App\Model\Product $product */
$p = $product;
$role = $authUser['role'] ?? null;
$optTitle = $p->optionLabel() === 'Numara' ? 'Ayakkabı Numarası' : $p->optionLabel();
$soldList = $p->getSoldOutOptions();
?>
<nav class="small mb-3"><a href="/" class="text-decoration-none">← Ürünlere dön</a></nav>
<div class="row g-4">
    <div class="col-md-6">
        <div class="thumb detail rounded-5 shadow-sm position-relative">
            <?php if ($p->image !== ''): ?><img src="<?= $this->e($p->image) ?>" alt="<?= $this->e($p->name) ?>">
            <?php else: ?><span><?= $this->e(mb_substr($p->name, 0, 1)) ?></span><?php endif; ?>
            <?php if ($p->stock <= 0): ?>
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background:rgba(0,0,0,0.35);backdrop-filter:blur(3px);border-radius:inherit">
                    <span class="badge text-bg-danger rounded-pill px-4 py-3 fs-5 shadow">TÜKENDİ</span>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-md-6">
        <span class="badge rounded-pill chip mb-2"><?= $this->e($p->category) ?></span>
        <h1 class="brand h2 mb-1"><?= $this->e($p->name) ?></h1>
        <div class="text-muted mb-3"><?= $this->e($store) ?></div>
        <div class="display-6 price mb-3"><?= $this->money($p->price) ?></div>
        <?php if ($p->description !== ''): ?><p class="text-muted mb-3"><?= nl2br($this->e($p->description)) ?></p><?php endif; ?>
        
        <?php if ($p->options !== []): ?>
            <div class="mb-3">
                <strong class="d-block mb-2"><?= $this->e($optTitle) ?> Seçenekleri:</strong>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($p->options as $opt): ?>
                        <?php $isSold = in_array($opt, $soldList, true); ?>
                        <?php if ($isSold): ?>
                            <span class="badge rounded-pill text-bg-danger p-2 px-3 shadow-sm text-decoration-line-through" title="Tükendi">
                                <?= $this->e($opt) ?> <small class="text-white-50">(Tükendi)</small>
                            </span>
                        <?php else: ?>
                            <span class="badge rounded-pill chip p-2 px-3 border border-dark-subtle">
                                <?= $this->e($opt) ?>
                            </span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($soldList !== []): ?>
            <div class="alert alert-danger py-2 px-3 rounded-4 small mb-3 border-0 d-flex align-items-center gap-2">
                <span class="fs-5">⚠️</span>
                <div>
                    <strong>Tükenen <?= $this->e($optTitle) ?>:</strong>
                    Bu ürünün <strong><?= $this->e(implode(', ', $soldList)) ?></strong> seçeneği tükenmiştir.
                </div>
            </div>
        <?php endif; ?>

        <p class="small text-muted mb-3">
            <?php if ($p->stock <= 0): ?>
                <span class="badge text-bg-secondary rounded-pill px-3 py-2">Tükendi</span>
                <?php if ($soldList !== []): ?>
                    <span class="text-danger fw-semibold ms-2">Tükenen <?= $this->e($optTitle) ?>: <?= $this->e(implode(', ', $soldList)) ?></span>
                <?php endif; ?>
            <?php elseif ($p->stock <= 3): ?>
                <span class="badge text-bg-warning rounded-pill px-3 py-2">Son <?= $p->stock ?> adet</span>
            <?php else: ?>
                <span class="text-success fw-semibold">✓ Stokta var</span>
            <?php endif; ?>
        </p>

        <?php if ($role === 'buyer' && $p->stock > 0): ?>
            <form method="post" action="/sepet/ekle" class="mt-3" style="max-width:360px">
                <input type="hidden" name="_csrf" value="<?= $this->e($csrf) ?>">
                <input type="hidden" name="product_id" value="<?= $p->id ?>">
                <input type="hidden" name="from" value="urun">
                <?php if ($p->options !== []): ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted mb-1"><?= $this->e($optTitle) ?> Seçimi</label>
                        <select name="option" class="form-select rounded-pill" required>
                            <option value="">— <?= $this->e($optTitle) ?> seç —</option>
                            <?php foreach ($p->options as $opt): ?>
                                <?php $isSold = in_array($opt, $soldList, true); ?>
                                <option value="<?= $this->e($opt) ?>" <?= $isSold ? 'disabled class="text-muted"' : '' ?>>
                                    <?= $this->e($opt) ?><?= $isSold ? ' — TÜKENDİ (Stokta Yok)' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>
                <div class="d-flex gap-2">
                    <input type="number" name="qty" value="1" min="1" max="<?= $p->stock ?>" class="form-control rounded-pill" style="width:90px" aria-label="Adet">
                    <button class="btn btn-sage rounded-pill flex-grow-1">Sepete ekle</button>
                </div>
            </form>
        <?php elseif ($role === null && $p->stock > 0): ?>
            <a href="/giris" class="btn btn-outline-dark rounded-pill mt-3">Satın almak için giriş yap</a>
        <?php elseif ($p->stock <= 0): ?>
            <button class="btn btn-secondary rounded-pill mt-3" disabled>Ürün Tükendi</button>
        <?php endif; ?>
    </div>
</div>
