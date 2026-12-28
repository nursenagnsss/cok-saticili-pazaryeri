<div class="row justify-content-center"><div class="col-md-5 col-lg-4 hero-anim">
<div class="surface-card rounded-5 p-4 p-md-5">
    <h2 class="brand mb-1">Giriş yap</h2>
    <p class="small text-muted mb-4">Hesabınla devam et ve siparişlerini yönet.</p>
    <?php if (isset($errors['login'])): ?><div class="alert alert-danger rounded-4"><?= $this->e($errors['login']) ?></div><?php endif; ?>
    <form method="post" action="/giris" novalidate>
        <input type="hidden" name="_csrf" value="<?= $this->e($csrf) ?>">
        <div class="mb-3">
            <label class="form-label small fw-semibold text-muted mb-1">E-posta</label>
            <input type="email" name="email" class="form-control rounded-pill" value="<?= $this->e($old['email'] ?? '') ?>" required>
        </div>
        <div class="mb-4">
            <label class="form-label small fw-semibold text-muted mb-1">Parola</label>
            <input type="password" name="password" class="form-control rounded-pill" required>
        </div>
        <button class="btn btn-sage w-100 rounded-pill py-2 fw-semibold">Giriş yap</button>
    </form>
    <div class="mt-4 pt-3 border-top">
        <div class="small text-muted mb-2">Demo hesaplar — tıklayarak doldur <span class="text-muted">(parola: <code>demo12345</code>)</span></div>
        <div class="d-flex flex-wrap gap-1">
            <button type="button" class="badge chip demo-chip rounded-pill" data-demo-email="alici@demo.com">alici@demo.com</button>
            <button type="button" class="badge chip demo-chip rounded-pill" data-demo-email="satici1@demo.com">satici1@demo.com</button>
            <button type="button" class="badge chip demo-chip rounded-pill" data-demo-email="admin@demo.com">admin@demo.com</button>
        </div>
    </div>
</div>
</div></div>
