<?php
// Uploaded photos are saved locally as JPEGs. Existing catalogue photos remain unchanged.
function save_package_image($file, $folder = 'packages') {
    if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('The image upload failed. Please try again.');
    }
    if ($file['size'] > 5 * 1024 * 1024) {
        throw new RuntimeException('Choose an image smaller than 5 MB.');
    }
    if (!function_exists('imagecreatefromstring') || !function_exists('imagejpeg')) {
        throw new RuntimeException('Image uploads require the PHP GD extension.');
    }
    $info = @getimagesize($file['tmp_name']);
    if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true) ||
        $info[0] * $info[1] > 16000000) {
        throw new RuntimeException('Choose a JPG, PNG or WebP image up to 16 megapixels.');
    }
    $bytes = file_get_contents($file['tmp_name']);
    $image = $bytes === false ? false : @imagecreatefromstring($bytes);
    if (!$image) {
        throw new RuntimeException('The image could not be read.');
    }
    $filename = bin2hex(random_bytes(16)) . '.jpg';
    $directory = __DIR__ . '/../assets/images/' . $folder . '/';
    $target = $directory . $filename;
    if (!is_dir($directory) || !is_writable($directory) || !imagejpeg($image, $target, 85)) {
        if (is_file($target)) unlink($target);
        throw new RuntimeException('The image could not be saved. Check the image folder permissions.');
    }
    return $filename;
}

function remove_package_image($filename, $folder = 'packages') {
    if (is_string($filename) && preg_match('/^[a-f0-9]{32}\\.jpg$/D', $filename)) {
        $path = __DIR__ . '/../assets/images/' . $folder . '/' . $filename;
        if (is_file($path)) unlink($path);
    }
}
