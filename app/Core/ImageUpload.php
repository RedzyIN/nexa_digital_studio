<?php

declare(strict_types=1);

final class ImageUpload
{
    private const MAX_SIZE = 2097152;
    private const MAX_DIMENSION = 8000;
    private const TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    public static function store(array $file, string $prefix): ?string
    {
        $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;

        if ($error === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($error !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Upload gambar gagal. Coba lagi.');
        }

        $temporaryPath = (string) ($file['tmp_name'] ?? '');

        if (!is_uploaded_file($temporaryPath)) {
            throw new RuntimeException('Berkas gambar tidak valid.');
        }

        if ((int) ($file['size'] ?? 0) > self::MAX_SIZE) {
            throw new RuntimeException('Ukuran gambar maksimal 2 MB.');
        }

        $mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($temporaryPath);

        if (!is_string($mimeType) || !isset(self::TYPES[$mimeType])) {
            throw new RuntimeException('Format gambar harus JPG, PNG, atau WebP.');
        }

        $imageSize = @getimagesize($temporaryPath);

        if ($imageSize === false) {
            throw new RuntimeException('Berkas yang diunggah bukan gambar yang valid.');
        }

        if ((int) $imageSize[0] > self::MAX_DIMENSION || (int) $imageSize[1] > self::MAX_DIMENSION) {
            throw new RuntimeException('Dimensi gambar maksimal ' . self::MAX_DIMENSION . ' x ' . self::MAX_DIMENSION . ' piksel.');
        }

        $directory = BASE_PATH . '/storage/uploads';

        if (!is_dir($directory) && !mkdir($directory, 0750, true) && !is_dir($directory)) {
            throw new RuntimeException('Folder gambar tidak dapat dibuat.');
        }

        $fileName = $prefix . '_' . bin2hex(random_bytes(16)) . '.' . self::TYPES[$mimeType];
        $destination = $directory . '/' . $fileName;

        if (!move_uploaded_file($temporaryPath, $destination)) {
            throw new RuntimeException('Gambar gagal disimpan.');
        }

        chmod($destination, 0640);

        return $fileName;
    }

    public static function delete(?string $fileName): void
    {
        if ($fileName === null || $fileName === '' || str_contains($fileName, '/') || str_contains($fileName, '\\')) {
            return;
        }

        $path = BASE_PATH . '/storage/uploads/' . $fileName;

        if (is_file($path)) {
            unlink($path);
        }
    }
}
