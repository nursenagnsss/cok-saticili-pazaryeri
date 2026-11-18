<?php $f = fn (string $k) => isset($errors[$k]) ? '<div class="invalid-feedback d-block">' . $this->e($errors[$k]) . '</div>' : ''; ?>
<div class="row justify-content-center"><div class="col-md-6">
<div class="card border-0 shadow rounded-5 p-4"><h2 class="brand mb-3">Kayıt ol</h2>
<form method="post" action="/kayit" novalidate>
    <input type="hidden" name="_csrf" value="<?= $this->e($csrf) ?>">
    <div class="mb-3"><label class="form-label">Ad / Mağaza adı</label><input name="name" class="form-control rounded-pill <?= isset($errors['name']) ? 'is-invalid' : '' ?>" value="<?= $this->e($old['name'] ?? '') ?>"><?= $f('name') ?></div>
    <div class="mb-3"><label class="form-label">E-posta</label><input name="email" type="email" class="form-control rounded-pill <?= isset($errors['email']) ? 'is-invalid' : '' ?>" value="<?= $this->e($old['email'] ?? '') ?>"><?= $f('email') ?></div>
    <div class="mb-3"><label class="form-label">Parola (en az 8 karakter)</label><input name="password" type="password" class="form-control rounded-pill <?= isset($errors['password']) ? 'is-invalid' : '' ?>"><?= $f('password') ?></div>
    <div class="mb-3"><label class="form-label">Hesap türü</label>
        <select name="role" class="form-select rounded-pill">
            <option value="buyer" <?= ($old['role'] ?? '') === 'buyer' ? 'selected' : '' ?>>Alıcı</option>
            <option value="seller" <?= ($old['role'] ?? '') === 'seller' ? 'selected' : '' ?>>Satıcı</option>
        </select><?= $f('role') ?></div>
    <button class="btn btn-sage w-100 rounded-pill">Hesap oluştur</button>
</form></div></div></div>
