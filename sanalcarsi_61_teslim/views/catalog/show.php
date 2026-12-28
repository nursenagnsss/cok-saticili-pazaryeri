<?php
/** @var \App\Model\Product $product */
$p = $product;
$role = $authUser['role'] ?? null;
$optTitle = $p->optionLabel() === 'Numara' ? 'Ayakkabı Numarası' : $p->optionLabel();
$soldList = $p->getSoldOutOptions();
$isColor = $p->optionLabel() === 'Renk';
$canPickOption = $role === 'buyer' && $p->stock > 0;
$activePreviewOpt = $p->options[0] ?? null;
$initialImage = $p->imageForOption($activePreviewOpt);
?>
<nav class="breadcrumb-bar small d-flex flex-wrap align-items-center gap-2 mb-4">
    <a href="/" class="btn btn-soft btn-sm rounded-pill px-3">← Ürünlere dön</a>
    <span class="text-muted">/</span>
    <a href="/?kategori=<?= urlencode($p->category) ?>"><?= $this->e($p->category) ?></a>
    <span class="text-muted">/</span>
    <span class="text-muted text-truncate" style="max-width:260px"><?= $this->e($p->name) ?></span>
</nav>

<div class="row g-4 g-lg-5 align-items-start">
    <div class="col-md-6 reveal-left">
        <div class="thumb detail rounded-5 position-relative" <?= $initialImage !== '' ? 'data-lightbox title="Görseli büyüt"' : '' ?>>
            <?php if ($initialImage !== ''): ?>
                <img id="detail-main-img" src="<?= $this->e($initialImage) ?>" alt="<?= $this->e($p->name) ?>">
                <?php if ($p->stock > 0): ?>
                    <span class="zoom-badge">🔍 Büyüt</span>
                <?php endif; ?>
            <?php else: ?>
                <span><?= $this->e(mb_substr($p->name, 0, 1)) ?></span>
            <?php endif; ?>
            <?php if ($p->stock <= 0): ?>
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background:rgba(15,23,42,0.5);backdrop-filter:blur(3px);border-radius:inherit">
                    <span class="badge text-bg-danger rounded-pill px-4 py-3 fs-5 shadow">TÜKENDİ</span>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($isColor && $p->optionImages !== []): ?>
            <div class="d-flex flex-wrap justify-content-center gap-2 mt-3" id="detail-color-thumbs">
                <?php foreach ($p->options as $opt): ?>
                    <?php
                    $optImg = $p->imageForOption($opt);
                    if ($optImg === '') {
                        continue;
                    }
                    $hex = \App\Model\Product::colorHex($opt);
                    $isSold = in_array($opt, $soldList, true);
                    ?>
                    <button type="button"
                        class="detail-color-thumb <?= $opt === $activePreviewOpt ? 'is-active' : '' ?> <?= $isSold ? 'is-sold' : '' ?>"
                        data-preview-option="<?= $this->e($opt) ?>"
                        data-preview-img="<?= $this->e($optImg) ?>"
                        data-preview-sold="<?= $isSold ? '1' : '0' ?>"
                        title="<?= $this->e($opt) ?>">
                        <img src="<?= $this->e($optImg) ?>" alt="<?= $this->e($p->name . ' - ' . $opt) ?>">
                        <span class="detail-color-thumb-label">
                            <?php if ($hex !== null): ?><span class="color-dot" style="background:<?= $this->e($hex) ?>"></span><?php endif; ?>
                            <span><?= $this->e($opt) ?></span>
                        </span>
                    </button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="col-md-6 reveal-right">
        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
            <a href="/?kategori=<?= urlencode($p->category) ?>" class="badge rounded-pill chip text-decoration-none px-3 py-2"><?= $this->e($p->category) ?></a>
            <span class="badge rounded-pill bg-white text-muted border px-3 py-2">🏬 <?= $this->e($store) ?></span>
        </div>

        <h1 class="brand h2 mb-2"><?= $this->e($p->name) ?></h1>
        <div class="display-6 price mb-3"><?= $this->money($p->price) ?></div>

        <?php if ($p->description !== ''): ?>
            <p class="text-muted lh-base mb-4"><?= nl2br($this->e($p->description)) ?></p>
        <?php endif; ?>

        <?php if ($p->options !== []): ?>
            <div class="mb-4">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <strong class="small text-uppercase text-muted" style="letter-spacing:.05em"><?= $this->e($optTitle) ?> Seçenekleri</strong>
                    <?php if ($isColor && $activePreviewOpt !== null): ?>
                        <span class="small text-muted">Önizlenen: <strong id="preview-option-label" class="text-dark"><?= $this->e($activePreviewOpt) ?></strong></span>
                    <?php endif; ?>
                </div>
                <div class="d-flex flex-wrap gap-2" id="detail-option-pills">
                    <?php foreach ($p->options as $opt): ?>
                        <?php
                        $isSold = in_array($opt, $soldList, true);
                        $swatch = $isColor ? \App\Model\Product::colorHex($opt) : null;
                        $optImg = $isColor ? $p->imageForOption($opt) : '';
                        $isInteractive = $isColor || ($canPickOption && !$isSold);
                        ?>
                        <?php if ($isInteractive): ?>
                            <button type="button"
                                class="option-pill <?= $isSold ? 'is-sold' : '' ?> <?= $isColor && $opt === $activePreviewOpt ? 'is-previewing' : '' ?>"
                                <?= ($canPickOption && !$isSold) ? 'data-option-pick="' . $this->e($opt) . '"' : '' ?>
                                <?= $isColor ? 'data-preview-option="' . $this->e($opt) . '"' : '' ?>
                                <?= $optImg !== '' ? 'data-preview-img="' . $this->e($optImg) . '"' : '' ?>
                                data-preview-sold="<?= $isSold ? '1' : '0' ?>"
                                title="<?= $this->e($opt) ?><?= $isSold ? ' (Tükendi)' : '' ?>">
                                <?php if ($swatch !== null): ?><span class="color-dot" style="background:<?= $this->e($swatch) ?>"></span><?php endif; ?>
                                <span><?= $this->e($opt) ?><?= $isSold ? ' (Tükendi)' : '' ?></span>
                            </button>
                        <?php else: ?>
                            <span class="option-pill <?= $isSold ? 'is-sold' : '' ?>" title="<?= $isSold ? 'Tükendi' : '' ?>">
                                <?php if ($swatch !== null): ?><span class="color-dot" style="background:<?= $this->e($swatch) ?>"></span><?php endif; ?>
                                <span><?= $this->e($opt) ?><?= $isSold ? ' (Tükendi)' : '' ?></span>
                            </span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($soldList !== []): ?>
            <div class="alert alert-danger py-2 px-3 rounded-4 small mb-3 border-0 d-flex align-items-center gap-2">
                <span class="fs-5">⚠️</span>
                <div>
                    <strong>Tükenen <?= $this->e($optTitle) ?>:</strong>
                    Bu ürünün <strong><?= $this->e(implode(', ', $soldList)) ?></strong> seçeneği tükenmiştir.
                </div>
            </div>
        <?php endif; ?>

        <div class="surface-card rounded-4 p-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="small text-muted fw-semibold">Stok Durumu</span>
                <?php if ($p->stock <= 0): ?>
                    <span class="badge text-bg-secondary rounded-pill px-3 py-2">Tükendi</span>
                <?php elseif ($p->stock <= 3): ?>
                    <span class="badge text-bg-warning rounded-pill px-3 py-2">Son <?= $p->stock ?> adet</span>
                <?php else: ?>
                    <span class="badge rounded-pill chip px-3 py-2">✓ Stokta var (<?= $p->stock ?> adet)</span>
                <?php endif; ?>
            </div>

            <?php if ($role === 'buyer' && $p->stock > 0): ?>
                <form method="post" action="/sepet/ekle" id="detail-add-form">
                    <input type="hidden" name="_csrf" value="<?= $this->e($csrf) ?>">
                    <input type="hidden" name="product_id" value="<?= $p->id ?>">
                    <input type="hidden" name="from" value="urun">
                    <?php if ($p->options !== []): ?>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-muted mb-1" for="detail-option-select"><?= $this->e($optTitle) ?> Seçimi</label>
                            <select name="option" id="detail-option-select" class="form-select rounded-pill" required>
                                <option value="">— <?= $this->e($optTitle) ?> seç —</option>
                                <?php foreach ($p->options as $opt): ?>
                                    <?php $isSold = in_array($opt, $soldList, true); ?>
                                    <option value="<?= $this->e($opt) ?>" <?= $isSold ? 'disabled class="text-muted"' : '' ?>>
                                        <?= $this->e($opt) ?><?= $isSold ? ' — TÜKENDİ (Stokta Yok)' : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endif; ?>
                    <div class="d-flex gap-2">
                        <input type="number" name="qty" value="1" min="1" max="<?= $p->stock ?>" class="form-control rounded-pill text-center" style="width:92px" aria-label="Adet">
                        <button class="btn btn-sage rounded-pill flex-grow-1 py-2">Sepete ekle</button>
                    </div>
                </form>
            <?php elseif ($role === null && $p->stock > 0): ?>
                <a href="/giris" class="btn btn-sage rounded-pill w-100 py-2">Satın almak için giriş yap</a>
            <?php elseif ($p->stock <= 0): ?>
                <button class="btn btn-secondary rounded-pill w-100 py-2" disabled>Ürün Tükendi</button>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php if ($p->options !== []): ?>
<script>
(() => {
    const mainImg = document.getElementById('detail-main-img');
    const select = document.getElementById('detail-option-select');
    const labelEl = document.getElementById('preview-option-label');
    const previewBtns = document.querySelectorAll('[data-preview-option]');
    const pickBtns = document.querySelectorAll('[data-option-pick]');

    const setPreview = (opt, imgUrl) => {
        if (mainImg && imgUrl && mainImg.getAttribute('src') !== imgUrl) {
            mainImg.classList.add('is-swapping');
            setTimeout(() => {
                mainImg.setAttribute('src', imgUrl);
                mainImg.classList.remove('is-swapping');
            }, 110);
        }
        if (labelEl && opt) labelEl.textContent = opt;
        previewBtns.forEach((el) => {
            const active = el.dataset.previewOption === opt;
            el.classList.toggle('is-previewing', active);
            el.classList.toggle('is-active', active);
        });
    };

    const syncSelected = () => {
        if (!select) return;
        pickBtns.forEach((btn) => {
            btn.classList.toggle('is-selected', btn.dataset.optionPick === select.value);
        });
    };

    previewBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const opt = btn.dataset.previewOption || '';
            const img = btn.dataset.previewImg || '';
            setPreview(opt, img);
            if (select && btn.dataset.optionPick && btn.dataset.previewSold !== '1') {
                select.value = btn.dataset.optionPick;
                syncSelected();
            }
        });
    });

    pickBtns.forEach((btn) => {
        if (btn.hasAttribute('data-preview-option')) return;
        btn.addEventListener('click', () => {
            if (!select) return;
            select.value = btn.dataset.optionPick || '';
            syncSelected();
        });
    });

    select?.addEventListener('change', () => {
        syncSelected();
        const match = Array.from(previewBtns).find((b) => b.dataset.previewOption === select.value);
        if (match) setPreview(match.dataset.previewOption || '', match.dataset.previewImg || '');
    });
})();
</script>
<?php endif; ?>
