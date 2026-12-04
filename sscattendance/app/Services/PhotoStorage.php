<?php

namespace App\Services;

use CodeIgniter\HTTP\Files\UploadedFile;
use InvalidArgumentException;

class PhotoStorage
{
    public static function save(UploadedFile $file): string
    {
        if (!$file->isValid() || $file->hasMoved() || $file->getSize() > 5 * 1024 * 1024
            || !in_array($file->getMimeType(), ['image/jpeg', 'image/png', 'image/webp'], true)
            || @getimagesize($file->getTempName()) === false) {
            throw new InvalidArgumentException('Choose a JPEG, PNG, or WebP image under 5 MB.');
        }
        $extension = match ($file->getMimeType()) {
            'image/jpeg' => 'jpg', 'image/png' => 'png', default => 'webp',
        };
        $name = bin2hex(random_bytes(16)) . '.' . $extension;
        $file->move(FCPATH . 'uploads', $name);
        return $name;
    }
}
