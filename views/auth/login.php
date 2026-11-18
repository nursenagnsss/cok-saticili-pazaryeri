<div class="row justify-content-center"><div class="col-md-5">
<div class="card border-0 shadow rounded-5 p-4"><h2 class="brand mb-3">Giriş yap</h2>
<?php if (isset($errors['login'])): ?><div class="alert alert-danger rounded-4"><?= $this->e($errors['login']) ?></div><?php endif; ?>
<form method="post" action="/giris" novalidate>
    <input type="hidden" name="_csrf" value="<?= $this->e($csrf) ?>">
    <div class="mb-3"><label class="form-label">E-posta</label><input type="email" name="email" class="form-control rounded-pill" value="<?= $this->e($old['email'] ?? '') ?>" required></div>
    <div class="mb-3"><label class="form-label">Parola</label><input type="password" name="password" class="form-control rounded-pill" required></div>
    <button class="btn btn-sage w-100 rounded-pill">Giriş yap</button>
</form>
<p class="small text-muted mt-3 mb-0">Demo: alici@demo.com / satici1@demo.com / admin@demo.com — parola: <code>demo12345</code></p></div>
</div></div>
