<h2 class="brand mb-3">Sepetin</h2>
<div id="cart-alert" class="alert alert-danger rounded-4 d-none" role="alert"></div>
<?php if ($lines === []): ?>
    <div class="text-center text-muted py-5">Sepetin boş. <a href="/">Alışverişe başla</a></div>
<?php else: ?>
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4"><ul class="list-group list-group-flush rounded-4" id="cart-lines">
        <?php foreach ($lines as $l): $p = $l['product']; ?>
            <li class="list-group-item d-flex align-items-center gap-3 py-3" data-line="<?= $p->id ?>">
                <div class="thumb sm rounded-3">
                    <?php if ($p->image !== ''): ?><img src="<?= $this->e($p->image) ?>" alt="<?= $this->e($p->name) ?>">
                    <?php else: ?><span><?= $this->e(mb_substr($p->name, 0, 1)) ?></span><?php endif; ?>
                </div>
                <div class="flex-grow-1"><strong><?= $this->e($p->name) ?></strong><?php if ($l['option'] !== null): ?> <span class="badge chip rounded-pill"><?= $this->e($p->optionLabel() === 'Numara' ? 'Numara' : $p->optionLabel()) ?>: <?= $this->e($l['option']) ?></span><?php endif; ?><div class="small text-muted"><?= $this->money($p->price) ?> · stok <?= $p->stock ?></div></div>
                <input type="number" min="0" max="<?= $p->stock ?>" value="<?= $l['qty'] ?>" class="form-control form-control-sm qty rounded-pill" style="width:80px" data-product="<?= $p->id ?>" aria-label="Adet">
                <strong class="line-total" style="min-width:110px;text-align:right"><?= $this->money($l['total']) ?></strong>
                <form method="post" action="/sepet/sil" class="m-0"><input type="hidden" name="_csrf" value="<?= $this->e($csrf) ?>"><input type="hidden" name="product_id" value="<?= $p->id ?>"><button class="btn btn-sm btn-outline-danger rounded-pill">Sil</button></form>
            </li>
        <?php endforeach; ?></ul></div>
    </div>
    <div class="col-lg-4"><div class="card border-0 shadow rounded-4 p-4">
        <div class="d-flex justify-content-between mb-3"><span class="fs-5">Ara toplam</span><strong id="subtotal" class="fs-5 text-dark"><?= $this->money($subtotal) ?></strong></div>
        <a href="/odeme" class="btn btn-sage rounded-pill w-100 py-2 fw-semibold">Siparişi tamamla</a>
    </div></div>
</div>
<?php endif; ?>
