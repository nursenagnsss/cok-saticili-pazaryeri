<?php $f = fn (string $k) => isset($errors[$k]) ? '<div class="invalid-feedback d-block">' . $this->e($errors[$k]) . '</div>' : ''; ?>
<h2 class="brand mb-3">Yönetici paneli</h2>
<div class="row g-3 mb-4">
    <?php foreach ([['Toplam satıcı', count($sellers)], ['Toplam alıcı', $buyerCount], ['Ürün', $productCount]] as [$l, $v]): ?>
        <div class="col-md-4"><div class="card border-0 shadow-sm rounded-4 p-3 stat"><div class="small text-muted"><?= $l ?></div><div class="display-6 brand"><?= $v ?></div></div></div>
    <?php endforeach; ?>
</div>
<div class="row g-4">
<div class="col-lg-6"><div class="card border-0 shadow-sm rounded-4 p-4"><h5>Kupon yönetimi</h5>
<form method="post" action="/yonetici/kupon" class="row g-2 mb-3" novalidate><input type="hidden" name="_csrf" value="<?= $this->e($csrf) ?>">
    <div class="col-5"><input name="code" class="form-control rounded-pill" placeholder="KOD" value="<?= $this->e($old['code'] ?? '') ?>"><?= $f('code') ?></div>
    <div class="col-4"><select name="type" class="form-select rounded-pill"><option value="percent">% Yüzde</option><option value="fixed">₺ Sabit</option></select><?= $f('type') ?></div>
    <div class="col-3"><input name="value" class="form-control rounded-pill" placeholder="Değer" value="<?= $this->e($old['value'] ?? '') ?>"><?= $f('value') ?></div>
    <div class="col-12 d-grid"><button class="btn btn-sage rounded-pill">Kupon oluştur</button></div></form>
<?php foreach ($coupons as $c): ?><span class="badge chip rounded-pill me-1"><?= $this->e($c->code) ?> · <?= $c->type === 'percent' ? '%' . $c->value : $this->money($c->value) ?></span><?php endforeach; ?></div></div>
<div class="col-lg-6"><div class="card border-0 shadow-sm rounded-4 p-4"><h5>Kategoriler</h5>
<form method="post" action="/yonetici/kategori" class="d-flex gap-2 mb-1" novalidate><input type="hidden" name="_csrf" value="<?= $this->e($csrf) ?>"><input name="name" class="form-control rounded-pill" placeholder="Yeni kategori"><button class="btn btn-sage rounded-pill">Ekle</button></form><?= $f('category') ?>
<div class="mt-3"><?php foreach ($categories as $c): ?><span class="badge chip rounded-pill me-1"><?= $this->e($c) ?></span><?php endforeach; ?></div></div></div>
<div class="col-12"><div class="card border-0 shadow-sm rounded-4 p-4"><h5>Kayıtlı satıcılar</h5>
<table class="table mb-0"><thead><tr><th>Mağaza</th><th>E-posta</th><th>Durum</th></tr></thead><tbody>
<?php foreach ($sellers as $s): ?><tr><td><?= $this->e($s->name) ?></td><td><?= $this->e($s->email) ?></td><td><span class="badge text-bg-success rounded-pill">Aktif</span></td></tr><?php endforeach; ?></tbody></table></div></div>
</div>
