<h2 class="brand mb-3">Siparişlerim</h2>
<?php if ($orders === []): ?>
    <div class="text-center text-muted py-5 bg-white rounded-4 shadow-sm p-4">Henüz siparişin yok. <a href="/" class="btn btn-sage btn-sm rounded-pill ms-2">Alışverişe Başla</a></div>
<?php endif; ?>
<?php foreach ($orders as $o): ?>
<div class="card border-0 shadow-sm rounded-4 p-4 mb-3">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <strong>#<?= $o->id ?> · <span class="text-muted fw-normal"><?= $this->e($o->createdAt) ?></span></strong>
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
            <div class="small py-1 d-flex justify-content-between">
                <span>
                    <strong><?= $this->e($i['name']) ?></strong>
                    <?php if (!empty($i['option'])): ?>
                        <span class="badge chip rounded-pill ms-1"><?= $this->e($i['option']) ?></span>
                    <?php endif; ?>
                    <span class="text-muted">× <?= (int) $i['qty'] ?></span>
                </span>
                <span><?= $this->money((float) $i['price']) ?></span>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="d-flex justify-content-between align-items-center mt-2">
        <div>
            <?php if ($o->status === 'Hazırlanıyor'): ?>
                <form method="post" action="/siparislerim/<?= $o->id ?>/iptal" class="m-0" onsubmit="return confirm('Siparişinizi iptal etmek istediğinize emin misiniz?')">
                    <input type="hidden" name="_csrf" value="<?= $this->e($csrf) ?>">
                    <button class="btn btn-sm btn-outline-danger rounded-pill">Siparişi İptal Et</button>
                </form>
            <?php elseif ($o->status === 'İptal Edildi'): ?>
                <span class="small text-danger fw-semibold">⚠️ Bu sipariş iptal edilmiştir.</span>
            <?php elseif ($o->status === 'Kargolandı'): ?>
                <span class="small text-success fw-semibold">✓ Siparişiniz kargoya verildi.</span>
            <?php endif; ?>
        </div>
        <div>
            <?php if ($o->discount > 0): ?>
                <span class="small text-success me-2">İndirim: −<?= $this->money($o->discount) ?></span>
            <?php endif; ?>
            <strong>Toplam: <?= $this->money($o->total) ?></strong>
        </div>
    </div>
</div>
<?php endforeach; ?>
