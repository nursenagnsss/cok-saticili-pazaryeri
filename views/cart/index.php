<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="brand mb-0">Sepetin</h2>
    <a href="/" class="small text-decoration-none" style="color:var(--sc-sage)">← Alışverişe devam et</a>
</div>
<div id="cart-alert" class="alert alert-danger rounded-4 d-none" role="alert"></div>
<?php if ($lines === []): ?>
    <div class="surface-card rounded-4 text-center text-muted py-5 px-4">
        <div class="fs-2 mb-2">🛒</div>
        <p class="mb-3">Sepetin şu an boş.</p>
        <a href="/" class="btn btn-sage rounded-pill px-4">Alışverişe başla</a>
    </div>
<?php else: ?>
<div class="row g-4 align-items-start">
    <div class="col-lg-8">
        <div class="surface-card rounded-4 overflow-hidden">
            <ul class="list-group list-group-flush" id="cart-lines">
            <?php foreach ($lines as $l): $p = $l['product']; $lineImg = $p->imageForOption($l['option']); ?>
                <li class="list-group-item d-flex flex-wrap flex-sm-nowrap align-items-center gap-3 p-3 p-md-4" data-line="<?= $p->id ?>">
                    <a href="/urun/<?= $p->id ?>" class="thumb sm rounded-3 text-decoration-none">
                        <?php if ($lineImg !== ''): ?><img src="<?= $this->e($lineImg) ?>" alt="<?= $this->e($p->name) ?>">
                        <?php else: ?><span><?= $this->e(mb_substr($p->name, 0, 1)) ?></span><?php endif; ?>
                    </a>
                    <div class="flex-grow-1">
                        <a href="/urun/<?= $p->id ?>" class="fw-semibold text-reset text-decoration-none"><?= $this->e($p->name) ?></a>
                        <?php if ($l['option'] !== null): ?>
                            <span class="badge chip rounded-pill ms-1"><?= $this->e($p->optionLabel()) ?>: <?= $this->e($l['option']) ?></span>
                        <?php endif; ?>
                        <div class="small text-muted mt-1"><?= $this->money($p->price) ?> · stok <?= $p->stock ?></div>
                    </div>
                    <input type="number" min="0" max="<?= $p->stock ?>" value="<?= $l['qty'] ?>" class="form-control form-control-sm qty rounded-pill text-center" style="width:84px" data-product="<?= $p->id ?>" aria-label="Adet">
                    <strong class="line-total price" style="min-width:110px;text-align:right"><?= $this->money($l['total']) ?></strong>
                    <form method="post" action="/sepet/sil" class="m-0">
                        <input type="hidden" name="_csrf" value="<?= $this->e($csrf) ?>">
                        <input type="hidden" name="product_id" value="<?= $p->id ?>">
                        <button class="btn btn-sm btn-outline-danger rounded-pill px-3">Sil</button>
                    </form>
                </li>
            <?php endforeach; ?>
            </ul>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="surface-card sticky-summary rounded-4 p-4">
            <h5 class="brand mb-3">Sipariş özeti</h5>
            <div class="d-flex justify-content-between align-items-center py-2 border-top border-bottom mb-3">
                <span class="text-muted">Ara toplam</span>
                <strong id="subtotal" class="fs-4 price"><?= $this->money($subtotal) ?></strong>
            </div>
            <a href="/odeme" class="btn btn-sage rounded-pill w-100 py-2 fw-semibold">Siparişi tamamla</a>
        </div>
    </div>
</div>
<?php endif; ?>
