<?php $f = fn (string $k) => isset($errors[$k]) ? '<div class="invalid-feedback d-block">' . $this->e($errors[$k]) . '</div>' : ''; ?>
<h2 class="brand mb-4">Satıcı paneli · Ürünlerim</h2>
<div class="row g-4 align-items-start">
<div class="col-lg-4"><div class="surface-card rounded-4 p-4"><h5 class="brand mb-3">Yeni ürün ekle</h5>
<form method="post" action="/satici/urunler" enctype="multipart/form-data" novalidate>
    <input type="hidden" name="_csrf" value="<?= $this->e($csrf) ?>">
    <div class="mb-2"><input name="name" class="form-control rounded-pill" placeholder="Ürün adı" value="<?= $this->e($old['name'] ?? '') ?>"><?= $f('name') ?></div>
    <div class="mb-2"><select name="category" class="form-select rounded-pill"><?php foreach ($categories as $c): ?><option <?= ($old['category'] ?? '') === $c ? 'selected' : '' ?>><?= $this->e($c) ?></option><?php endforeach; ?></select><?= $f('category') ?></div>
    <div class="mb-2"><input name="price" class="form-control rounded-pill" placeholder="Fiyat (TL)" value="<?= $this->e($old['price'] ?? '') ?>"><?= $f('price') ?></div>
    <div class="mb-2"><input name="stock" class="form-control rounded-pill" placeholder="Stok (adet)" value="<?= $this->e($old['stock'] ?? '') ?>"><?= $f('stock') ?></div>
    <div class="mb-2"><select name="option_type" id="option-type" class="form-select rounded-pill">
        <?php foreach (['Beden', 'Numara', 'Renk'] as $t): ?><option <?= ($old['option_type'] ?? '') === $t ? 'selected' : '' ?>><?= $t ?></option><?php endforeach; ?>
    </select></div>
    <div class="mb-2"><input name="options" id="options-input" class="form-control rounded-pill" placeholder="Seçenekler (virgülle ayır)" value="<?= $this->e($old['options'] ?? '') ?>"><?= $f('options') ?></div>
    <div class="mb-3"><textarea name="description" rows="2" class="form-control rounded-4" placeholder="Açıklama"><?= $this->e($old['description'] ?? '') ?></textarea></div>
    <div class="mb-2"><label class="form-label small text-muted mb-1">Ürün fotoğrafı (JPG, PNG, WEBP · en fazla 2 MB)</label>
        <input type="file" name="image_file" accept="image/jpeg,image/png,image/webp" class="form-control rounded-pill"></div>
    <div class="mb-3"><input name="image" class="form-control rounded-pill" placeholder="veya fotoğraf adresi (https://...)" value="<?= $this->e($old['image'] ?? '') ?>"><?= $f('image') ?></div>
    <button class="btn btn-sage w-100 rounded-pill py-2 fw-semibold">Ürünü kaydet</button>
</form></div></div>
<div class="col-lg-8"><div class="surface-card rounded-4 overflow-hidden"><div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>Ürün</th><th>Fotoğraf</th><th>Beden / Renk</th><th>Fiyat</th><th>Stok</th><th></th></tr></thead><tbody>
    <?php foreach ($products as $p): ?>
        <tr>
            <td><div class="fw-semibold"><?= $this->e($p->name) ?></div><div class="small text-muted"><?= $this->e($p->category) ?></div></td>
            <td style="min-width:150px">
                <?php if ($p->image !== ''): ?><img src="<?= $this->e($p->image) ?>" alt="" class="rounded-3 mb-1 d-block" style="width:48px;height:48px;object-fit:cover"><?php endif; ?>
                <input type="file" name="image_file" form="u<?= $p->id ?>" accept="image/jpeg,image/png,image/webp" class="form-control form-control-sm rounded-pill">
            </td>
            <td style="min-width:150px">
                <select name="option_type" form="u<?= $p->id ?>" class="form-select form-select-sm rounded-pill mb-1">
                    <?php foreach (['Beden', 'Numara', 'Renk'] as $t): ?><option <?= $p->optionLabel() === $t ? 'selected' : '' ?>><?= $t ?></option><?php endforeach; ?>
                </select>
                <input name="options" form="u<?= $p->id ?>" value="<?= $this->e(implode(', ', $p->options)) ?>" placeholder="<?= $this->e($p->optionLabel()) ?>" class="form-control form-control-sm rounded-pill"></td>
            <td><input name="price" form="u<?= $p->id ?>" value="<?= $p->price ?>" class="form-control form-control-sm rounded-pill" style="width:100px"></td>
            <td><input name="stock" form="u<?= $p->id ?>" value="<?= $p->stock ?>" class="form-control form-control-sm rounded-pill <?= $p->stock === 0 ? 'is-invalid' : '' ?>" style="width:80px"></td>
            <td class="text-end text-nowrap">
                <form id="u<?= $p->id ?>" method="post" action="/satici/urunler/<?= $p->id ?>/guncelle" enctype="multipart/form-data" class="d-inline"><input type="hidden" name="_csrf" value="<?= $this->e($csrf) ?>"><button class="btn btn-sm btn-outline-dark rounded-pill">Güncelle</button></form>
                <form method="post" action="/satici/urunler/<?= $p->id ?>/sil" class="d-inline" onsubmit="return confirm('Ürün silinsin mi?')"><input type="hidden" name="_csrf" value="<?= $this->e($csrf) ?>"><button class="btn btn-sm btn-outline-danger rounded-pill">Sil</button></form></td></tr>
    <?php endforeach; ?>
    <?php if ($products === []): ?><tr><td colspan="6" class="text-center text-muted py-4">Henüz ürün eklemedin.</td></tr><?php endif; ?>
    </tbody></table></div></div></div>
</div>
<script>
// Kategoriye göre varsayılan seçenek türü: Giyim → Beden, diğerleri → Renk (Ayakkabı için "Numara" seçilebilir)
(() => {
    const cat = document.querySelector('select[name=category]'), type = document.getElementById('option-type'), opt = document.getElementById('options-input');
    if (!cat || !type || !opt) return;
    const hints = { Beden: 'Bedenler: S, M, L, XL', Numara: 'Numaralar: 38, 39, 40, 41', Renk: 'Renkler: Siyah, Beyaz (isteğe bağlı)' };
    const showHint = () => { opt.placeholder = hints[type.value]; };
    cat.addEventListener('change', () => { type.value = cat.value === 'Giyim' ? 'Beden' : 'Renk'; showHint(); });
    type.addEventListener('change', showHint);
    type.value = cat.value === 'Giyim' ? 'Beden' : 'Renk'; showHint();
})();
</script>
