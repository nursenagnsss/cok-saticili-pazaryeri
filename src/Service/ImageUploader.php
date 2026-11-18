<?php

declare(strict_types=1);

namespace App\Service;

use App\Exception\ValidationException;

/**
 * Ürün fotoğrafı yükleme. Yalnızca gerçek JPEG/PNG/WEBP kabul edilir (uzantıya değil içeriğe bakılır),
 * dosya adı sunucuda rastgele üretilir (kullanıcının verdiği ad asla kullanılmaz).
 */
final class ImageUploader
{
    private const MAX_BYTES = 2 * 1024 * 1024;
    private const TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    public function __construct(private readonly string $dir, private readonly string $urlPrefix = '/uploads/products')
    {
    }

    /** @return string|null Yüklenen dosyanın site içi yolu; dosya seçilmediyse null. */
    public function store(?array $file): ?string
    {
        if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
            throw new ValidationException(['image' => 'Fotoğraf en fazla 2 MB olabilir.']);
        }
        if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            throw new ValidationException(['image' => 'Fotoğraf yüklenemedi, lütfen tekrar deneyin.']);
        }
        if ($file['size'] > self::MAX_BYTES) {
            throw new ValidationException(['image' => 'Fotoğraf en fazla 2 MB olabilir.']);
        }
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset(self::TYPES[$mime]) || @getimagesize($file['tmp_name']) === false) {
            throw new ValidationException(['image' => 'Yalnızca JPG, PNG veya WEBP fotoğraf yükleyebilirsiniz.']);
        }
        if (!is_dir($this->dir) && !mkdir($this->dir, 0775, true) && !is_dir($this->dir)) {
            throw new ValidationException(['image' => 'Fotoğraf klasörü oluşturulamadı.']);
        }
        $name = bin2hex(random_bytes(12)) . '.' . self::TYPES[$mime];
        if (!move_uploaded_file($file['tmp_name'], $this->dir . '/' . $name)) {
            throw new ValidationException(['image' => 'Fotoğraf kaydedilemedi.']);
        }

        return $this->urlPrefix . '/' . $name;
    }

    /** Kayıt edilebilir görsel yolu mu? Boş, https URL, yüklenmiş dosya veya site içi /assets yolu. */
    public static function isAllowedPath(string $path): bool
    {
        if ($path === '') {
            return true;
        }
        if (preg_match('#^https?://[^\s<>"\']+$#i', $path) === 1) {
            return true;
        }

        return preg_match('#^/(uploads/products|assets/img)/[A-Za-z0-9._-]+$#', $path) === 1;
    }
}
