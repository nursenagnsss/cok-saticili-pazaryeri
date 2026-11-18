<section class="hero rounded-5 p-4 p-md-5 mb-4">
    <h1 class="brand display-5 mb-2">Birçok mağaza, tek sepet.</h1>
    <p class="lead mb-4 text-muted">Farklı satıcılardan seçtiğin ürünleri tek ödemede al.</p>
    <form class="row g-2" method="get" action="/">
        <div class="col-md-6"><input class="form-control form-control-lg rounded-pill" name="q" value="<?= $this->e($q) ?>" placeholder="Ürün ara…"></div>
        <div class="col-md-4">
            <select class="form-select form-select-lg rounded-pill" name="kategori">
                <option value="">Tüm kategoriler</option>
                <?php foreach ($categories as $c): ?><option <?= $c === $cat ? 'selected' : '' ?>><?= $this->e($c) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 d-grid"><button class="btn btn-sage btn-lg rounded-pill">Ara</button></div>
    </form>
</section>
<?php if ($products === []): ?><p class="text-center text-muted py-5">Aramanıza uygun ürün bulunamadı.</p><?php endif; ?>
<div class="row g-4">
<?php foreach ($products as $p): ?>
    <?php
        $optTitle = $p->optionLabel() === 'Numara' ? 'Ayakkabı Numarası' : $p->optionLabel();
        $soldList = $p->getSoldOutOptions();
    ?>
    <div class="col-6 col-md-4 col-lg-3">
        <div class="card product h-100 border-0 shadow-sm rounded-4">
            <a href="/urun/<?= $p->id ?>" class="thumb rounded-top-4 text-decoration-none position-relative">
                <?php if ($p->image !== ''): ?><img src="<?= $this->e($p->image) ?>" alt="<?= $this->e($p->name) ?>" loading="lazy">
                <?php else: ?><span><?= $this->e(mb_substr($p->name, 0, 1)) ?></span><?php endif; ?>
                <?php if ($p->stock <= 0): ?>
                    <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background:rgba(0,0,0,0.35);backdrop-filter:blur(2px)">
                        <span class="badge text-bg-danger rounded-pill px-3 py-2 fs-6 shadow">TÜKENDİ</span>
                    </div>
                <?php endif; ?>
            </a>
            <div class="card-body d-flex flex-column">
                <span class="badge rounded-pill chip mb-2 align-self-start"><?= $this->e($p->category) ?></span>
                <h6 class="mb-1"><a href="/urun/<?= $p->id ?>" class="text-reset text-decoration-none"><?= $this->e($p->name) ?></a></h6>
                <div class="small text-muted mb-1"><?= $this->e($stores[$p->sellerId] ?? 'Mağaza') ?></div>
                
                <?php if ($p->options !== []): ?>
                    <div class="small mb-2 text-muted"><strong><?= $this->e($optTitle) ?>:</strong> <?= $this->e(implode(', ', $p->options)) ?></div>
                <?php endif; ?>

                <?php if ($soldList !== []): ?>
                    <div class="mb-2 p-2 rounded-3 bg-danger-subtle text-danger border border-danger-subtle small">
                        <strong>⚠️ Tükenen <?= $this->e($optTitle) ?>:</strong> <?= $this->e(implode(', ', $soldList)) ?>
                    </div>
                <?php endif; ?>

                <div class="mt-auto d-flex justify-content-between align-items-center">
                    <strong class="price"><?= $this->money($p->price) ?></strong>
                    <?php if ($p->stock <= 0): ?>
                        <span class="badge text-bg-secondary rounded-pill">Tükendi</span>
                    <?php elseif ($p->stock <= 3): ?>
                        <span class="badge text-bg-warning rounded-pill">Son <?= $p->stock ?></span>
                    <?php endif; ?>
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
                        <button class="btn btn-sage rounded-pill">Sepete ekle</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>
