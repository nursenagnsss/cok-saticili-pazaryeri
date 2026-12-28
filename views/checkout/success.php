<div class="surface-card rounded-5 p-4 p-md-5 text-center mb-4">
    <div class="display-4 mb-2">🎉</div>
    <h2 class="brand mb-2">Siparişin alındı!</h2>
    <p class="text-muted mb-0">Siparişiniz başarıyla oluşturuldu ve satıcı(lar)a iletildi.</p>
</div>
<div class="row g-3 justify-content-center">
<?php foreach ($orders as $o): ?>
    <div class="col-md-5"><div class="surface-card rounded-4 p-4">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <strong>Sipariş #<?= $o->id ?></strong>
            <span class="badge chip rounded-pill px-3 py-2"><?= $this->e($o->status) ?></span>
        </div>
        <div class="py-2 border-top border-bottom my-2">
            <?php foreach ($o->items as $i): ?><div class="small py-1"><?= $this->e($i['name']) ?><?= !empty($i['option']) ? ' (' . $this->e($i['option']) . ')' : '' ?> × <?= (int) $i['qty'] ?></div><?php endforeach; ?>
        </div>
        <?php if ($o->discount > 0): ?><div class="small text-success mb-1">İndirim: −<?= $this->money($o->discount) ?></div><?php endif; ?>
        <div class="text-end"><strong class="price"><?= $this->money($o->total) ?></strong></div>
    </div></div>
<?php endforeach; ?></div>
<div class="text-center mt-4"><a href="/siparislerim" class="btn btn-sage rounded-pill px-4">Siparişlerim</a></div>
