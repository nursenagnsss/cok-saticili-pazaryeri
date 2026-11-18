<h2 class="brand mb-3">Gelen siparişler</h2>
<?php if ($orders === []): ?>
    <div class="text-center text-muted py-5 bg-white rounded-4 shadow-sm p-4">Mağazana henüz sipariş gelmedi.</div>
<?php endif; ?>
<?php foreach ($orders as $o): ?>
<div class="card border-0 shadow-sm rounded-4 p-4 mb-3">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <strong>Sipariş #<?= $o->id ?> · <span class="text-muted fw-normal"><?= $this->e($o->createdAt) ?></span></strong>
        <?php
            $badgeClass = match($o->status) {
                'Kargolandı' => 'text-bg-success',
                'İptal Edildi' => 'text-bg-danger',
                default => 'chip'
            };
        ?>
        <span class="badge rounded-pill <?= $badgeClass ?> px-3 py-2"><?= $this->e($o->status) ?></span>
    </div>
    <div class="py-2 border-top border-bottom my-2">
        <?php foreach ($o->items as $i): ?>
            <div class="small py-1">
                <strong><?= $this->e($i['name']) ?></strong>
                <?php if (!empty($i['option'])): ?>
                    <span class="badge chip rounded-pill ms-1"><?= $this->e($i['option']) ?></span>
                <?php endif; ?>
                <span class="text-muted">× <?= (int) $i['qty'] ?></span>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="d-flex justify-content-between align-items-center mt-3">
        <strong>Toplam: <?= $this->money($o->total) ?></strong>
        <div class="d-flex gap-2">
            <?php if ($o->status === 'Hazırlanıyor'): ?>
                <form method="post" action="/satici/siparisler/<?= $o->id ?>/iptal" class="m-0" onsubmit="return confirm('Siparişi iptal edip ürün stoklarını iade etmek istediğinize emin misiniz?')">
                    <input type="hidden" name="_csrf" value="<?= $this->e($csrf) ?>">
                    <button class="btn btn-sm btn-outline-danger rounded-pill">Siparişi İptal Et</button>
                </form>
                <form method="post" action="/satici/siparisler/<?= $o->id ?>/kargola" class="m-0">
                    <input type="hidden" name="_csrf" value="<?= $this->e($csrf) ?>">
                    <button class="btn btn-sm btn-sage rounded-pill">Kargolandı Olarak İşaretle</button>
                </form>
            <?php elseif ($o->status === 'İptal Edildi'): ?>
                <span class="small text-danger fw-semibold">⚠️ İptal Edildi (Stok iade edildi)</span>
            <?php elseif ($o->status === 'Kargolandı'): ?>
                <span class="small text-success fw-semibold">✓ Kargoya Verildi</span>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endforeach; ?>
