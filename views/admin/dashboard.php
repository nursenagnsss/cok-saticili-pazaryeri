<?php $f = fn (string $k) => isset($errors[$k]) ? '<div class="invalid-feedback d-block">' . $this->e($errors[$k]) . '</div>' : ''; ?>
<h2 class="brand mb-4">Yönetici Paneli & Satış Raporları</h2>
<div class="row g-3 mb-4">
    <?php foreach ([
        ['Toplam Satıcı', count($sellers)],
        ['Toplam Alıcı', $buyerCount],
        ['Aktif Ürün', $productCount],
        ['Toplam Platform Cirosu', $this->money($totalRevenue ?? 0.0)],
    ] as [$l, $v]): ?>
        <div class="col-md-3"><div class="surface-card rounded-4 p-4 stat"><div class="small text-muted mb-1"><?= $l ?></div><div class="h3 brand mb-0"><?= $v ?></div></div></div>
    <?php endforeach; ?>
</div>
<div class="row g-4">
<div class="col-lg-6"><div class="surface-card rounded-4 p-4 h-100"><h5 class="brand mb-3">Kupon yönetimi</h5>
<form method="post" action="/yonetici/kupon" class="row g-2 mb-3" novalidate><input type="hidden" name="_csrf" value="<?= $this->e($csrf) ?>">
    <div class="col-5"><input name="code" class="form-control rounded-pill" placeholder="KOD" value="<?= $this->e($old['code'] ?? '') ?>"><?= $f('code') ?></div>
    <div class="col-4"><select name="type" class="form-select rounded-pill"><option value="percent">% Yüzde</option><option value="fixed">₺ Sabit</option></select><?= $f('type') ?></div>
    <div class="col-3"><input name="value" class="form-control rounded-pill" placeholder="Değer" value="<?= $this->e($old['value'] ?? '') ?>"><?= $f('value') ?></div>
    <div class="col-12 d-grid"><button class="btn btn-sage rounded-pill">Kupon oluştur</button></div></form>
<div class="d-flex flex-wrap gap-1"><?php foreach ($coupons as $c): ?><span class="badge chip rounded-pill px-3 py-2"><?= $this->e($c->code) ?> · <?= $c->type === 'percent' ? '%' . $c->value : $this->money($c->value) ?></span><?php endforeach; ?></div></div></div>
<div class="col-lg-6"><div class="surface-card rounded-4 p-4 h-100"><h5 class="brand mb-3">Kategoriler</h5>
<form method="post" action="/yonetici/kategori" class="d-flex gap-2 mb-1" novalidate><input type="hidden" name="_csrf" value="<?= $this->e($csrf) ?>"><input name="name" class="form-control rounded-pill" placeholder="Yeni kategori"><button class="btn btn-sage rounded-pill px-4">Ekle</button></form><?= $f('category') ?>
<div class="d-flex flex-wrap gap-1 mt-3"><?php foreach ($categories as $c): ?><span class="badge chip rounded-pill px-3 py-2"><?= $this->e($c) ?></span><?php endforeach; ?></div></div></div>

<div class="col-12"><div class="surface-card rounded-4 overflow-hidden"><div class="p-4 pb-2"><h5 class="brand mb-0">Satıcı Bazlı Satış ve Ciro Raporu</h5></div>
<div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Mağaza</th><th>E-posta</th><th>Sipariş Adedi</th><th>İptal Edilen</th><th>Net Ciro</th><th>Durum</th></tr></thead><tbody>
<?php foreach (($sellerReport ?? []) as $sr): ?>
<tr>
    <td class="fw-medium"><?= $this->e($sr['seller_name']) ?></td>
    <td class="text-muted"><?= $this->e($sr['seller_email']) ?></td>
    <td><?= (int) $sr['order_count'] ?></td>
    <td><?= (int) $sr['cancelled_count'] ?></td>
    <td class="fw-semibold"><?= $this->money((float) $sr['total_revenue']) ?></td>
    <td><span class="badge text-bg-success rounded-pill px-3">Aktif</span></td>
</tr>
<?php endforeach; ?>
</tbody></table></div></div></div>

<div class="col-12"><div class="surface-card rounded-4 overflow-hidden"><div class="p-4 pb-2"><h5 class="brand mb-0">En Çok Satan Ürünler Raporu</h5></div>
<div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Ürün ID</th><th>Ürün Adı</th><th>Satılan Adet</th><th>Brüt Satış Tutarı</th></tr></thead><tbody>
<?php if (empty($topProducts)): ?>
<tr><td colspan="4" class="text-muted text-center py-3">Henüz tamamlanmış sipariş bulunmuyor.</td></tr>
<?php else: foreach ($topProducts as $tp): ?>
<tr>
    <td>#<?= (int) $tp['product_id'] ?></td>
    <td class="fw-medium"><?= $this->e($tp['product_name']) ?></td>
    <td><?= (int) $tp['total_qty'] ?> adet</td>
    <td class="fw-semibold"><?= $this->money((float) $tp['gross_sales']) ?></td>
</tr>
<?php endforeach; endif; ?>
</tbody></table></div></div></div>
</div>
