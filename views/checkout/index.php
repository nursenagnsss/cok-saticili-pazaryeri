<?php $f = fn (string $k) => isset($errors[$k]) ? '<div class="invalid-feedback d-block">' . $this->e($errors[$k]) . '</div>' : ''; $in = fn (string $k) => isset($errors[$k]) ? 'is-invalid' : ''; ?>
<h2 class="brand mb-3">Güvenli ödeme <small class="fs-6 text-muted">(simülasyon — gerçek ödeme alınmaz)</small></h2>
<form method="post" action="/siparis-ver" class="row g-4" novalidate>
    <input type="hidden" name="_csrf" value="<?= $this->e($csrf) ?>">
    <div class="col-lg-7"><div class="card border-0 shadow-sm rounded-4 p-4">
        <h5>1. Teslimat adresi</h5>
        <textarea name="address" rows="2" class="form-control rounded-4 mb-1 <?= $in('address') ?>"><?= $this->e($old['address'] ?? '') ?></textarea><?= $f('address') ?>
        <h5 class="mt-4">2. Ödeme bilgileri</h5>
        <div class="mb-2"><input name="card_name" class="form-control rounded-pill <?= $in('card_name') ?>" placeholder="Kart üzerindeki isim" value="<?= $this->e($old['card_name'] ?? '') ?>"><?= $f('card_name') ?></div>
        <div class="mb-2"><input name="card_number" inputmode="numeric" autocomplete="off" class="form-control rounded-pill <?= $in('card_number') ?>" placeholder="Kart numarası (16 hane)"><?= $f('card_number') ?></div>
        <div class="row g-2"><div class="col"><input name="card_exp" class="form-control rounded-pill <?= $in('card_exp') ?>" placeholder="AA/YY" value="<?= $this->e($old['card_exp'] ?? '') ?>"><?= $f('card_exp') ?></div>
        <div class="col"><input name="card_cvv" autocomplete="off" class="form-control rounded-pill <?= $in('card_cvv') ?>" placeholder="CVV"><?= $f('card_cvv') ?></div></div>
    </div></div>
    <div class="col-lg-5"><div class="card border-0 shadow rounded-4 p-4">
        <h5>Özet</h5>
        <?php foreach ($lines as $l): ?><div class="d-flex justify-content-between small"><span><?= $this->e($l['product']->name) ?><?= $l['option'] !== null ? ' (' . $this->e($l['option']) . ')' : '' ?> × <?= $l['qty'] ?></span><span><?= $this->money($l['total']) ?></span></div><?php endforeach; ?>
        <hr><div class="d-flex justify-content-between mb-3"><span>Ara toplam</span><strong><?= $this->money($subtotal) ?></strong></div>
        <label class="form-label small">İndirim kodu</label>
        <input name="coupon" class="form-control rounded-pill mb-1 <?= $in('coupon') ?>" value="<?= $this->e($old['coupon'] ?? '') ?>" placeholder="örn. HOSGELDIN10"><?= $f('coupon') ?>
        <button class="btn btn-sage rounded-pill w-100 mt-3">Ödemeyi yap ve bitir</button>
    </div></div>
</form>
