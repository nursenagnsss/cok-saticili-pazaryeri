<div class="text-center py-4"><div class="display-4">🎉</div><h2 class="brand">Siparişin alındı!</h2>
<p class="text-muted">Siparişiniz başarıyla oluşturuldu ve satıcı(lar)a iletildi.</p></div>
<div class="row g-3 justify-content-center">
<?php foreach ($orders as $o): ?>
    <div class="col-md-5"><div class="card border-0 shadow-sm rounded-4 p-3">
        <div class="d-flex justify-content-between"><strong>Sipariş #<?= $o->id ?></strong><span class="badge chip rounded-pill"><?= $this->e($o->status) ?></span></div>
        <?php foreach ($o->items as $i): ?><div class="small"><?= $this->e($i['name']) ?><?= !empty($i['option']) ? ' (' . $this->e($i['option']) . ')' : '' ?> × <?= (int) $i['qty'] ?></div><?php endforeach; ?>
        <?php if ($o->discount > 0): ?><div class="small text-success">İndirim: −<?= $this->money($o->discount) ?></div><?php endif; ?>
        <div class="text-end"><strong><?= $this->money($o->total) ?></strong></div>
    </div></div>
<?php endforeach; ?></div>
<div class="text-center mt-4"><a href="/siparislerim" class="btn btn-outline-dark rounded-pill">Siparişlerim</a></div>
