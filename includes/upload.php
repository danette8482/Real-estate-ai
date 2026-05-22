<?php
/**
 * Secure image upload helper
 */
function uploadPropertyImage(array $file): array
{
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['success' => true, 'filename' => null];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Image upload failed.'];
    }

    $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mime, $allowed, true)) {
        return ['success' => false, 'message' => 'Only JPG, PNG, WebP, and GIF images are allowed.'];
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        return ['success' => false, 'message' => 'Image must be under 5MB.'];
    }

    $ext = match ($mime) {
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
        default      => 'jpg',
    };

    $filename = uniqid('prop_', true) . '.' . $ext;
    $dest = dirname(__DIR__) . '/assets/uploads/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return ['success' => false, 'message' => 'Could not save uploaded file.'];
    }

    return ['success' => true, 'filename' => $filename];
}

function deletePropertyImage(?string $filename): void
{
    if (!$filename) {
        return;
    }
    $path = dirname(__DIR__) . '/assets/uploads/' . basename($filename);
    if (is_file($path)) {
        unlink($path);
    }
}
