<?php $f = fn (string $k) => isset($errors[$k]) ? '<div class="invalid-feedback d-block">' . $this->e($errors[$k]) . '</div>' : ''; $in = fn (string $k) => isset($errors[$k]) ? 'is-invalid' : ''; ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h2 class="brand mb-0">Güvenli ödeme</h2>
    <span class="badge chip rounded-pill px-3 py-2">🔒 Simülasyon — gerçek ödeme alınmaz</span>
</div>
<form method="post" action="/siparis-ver" class="row g-4 align-items-start" novalidate>
    <input type="hidden" name="_csrf" value="<?= $this->e($csrf) ?>">
    <div class="col-lg-7">
        <div class="surface-card rounded-4 p-4 p-md-5">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="badge chip rounded-pill px-3 py-2">1</span>
                <h5 class="brand mb-0">Teslimat adresi</h5>
            </div>
            <textarea name="address" rows="3" class="form-control rounded-4 mb-1 <?= $in('address') ?>" placeholder="Açık teslimat adresinizi yazın…"><?= $this->e($old['address'] ?? '') ?></textarea><?= $f('address') ?>

            <hr class="my-4 opacity-25">

            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="badge chip rounded-pill px-3 py-2">2</span>
                <h5 class="brand mb-0">Ödeme bilgileri</h5>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold text-muted mb-1">Kart üzerindeki isim</label>
                <input name="card_name" class="form-control rounded-pill <?= $in('card_name') ?>" placeholder="Ad Soyad" value="<?= $this->e($old['card_name'] ?? '') ?>"><?= $f('card_name') ?>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold text-muted mb-1">Kart numarası</label>
                <input name="card_number" inputmode="numeric" autocomplete="off" class="form-control rounded-pill <?= $in('card_number') ?>" placeholder="16 haneli kart numarası"><?= $f('card_number') ?>
            </div>
            <div class="row g-3">
                <div class="col-sm-6">
                    <label class="form-label small fw-semibold text-muted mb-1">Son kullanma</label>
                    <input name="card_exp" class="form-control rounded-pill <?= $in('card_exp') ?>" placeholder="AA/YY" value="<?= $this->e($old['card_exp'] ?? '') ?>"><?= $f('card_exp') ?>
                </div>
                <div class="col-sm-6">
                    <label class="form-label small fw-semibold text-muted mb-1">Güvenlik kodu</label>
                    <input name="card_cvv" autocomplete="off" class="form-control rounded-pill <?= $in('card_cvv') ?>" placeholder="CVV"><?= $f('card_cvv') ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="surface-card sticky-summary rounded-4 p-4 p-md-5">
            <h5 class="brand mb-3">Sipariş özeti</h5>
            <div class="d-flex flex-column gap-2 mb-3">
                <?php foreach ($lines as $l): ?>
                    <div class="d-flex justify-content-between small gap-3">
                        <span class="text-muted"><?= $this->e($l['product']->name) ?><?= $l['option'] !== null ? ' (' . $this->e($l['option']) . ')' : '' ?> × <?= $l['qty'] ?></span>
                        <span class="fw-medium text-nowrap"><?= $this->money($l['total']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="d-flex justify-content-between align-items-center py-3 border-top border-bottom mb-3">
                <span class="text-muted">Ara toplam</span>
                <strong class="fs-5 price"><?= $this->money($subtotal) ?></strong>
            </div>
            <label class="form-label small fw-semibold text-muted mb-1">İndirim kodu</label>
            <input name="coupon" class="form-control rounded-pill mb-1 <?= $in('coupon') ?>" value="<?= $this->e($old['coupon'] ?? '') ?>" placeholder="örn. HOSGELDIN10"><?= $f('coupon') ?>
            <button class="btn btn-sage rounded-pill w-100 mt-3 py-2 fw-semibold">Ödemeyi yap ve bitir</button>
        </div>
    </div>
</form>
