<?php
// Trả về [tên file, null] hoặc [null, lỗi]
function save_uploaded_image(?array $f, string $folder, int $max): array {
    if (!$f || !is_int($f['error']) || $f['error'] === UPLOAD_ERR_NO_FILE) return [null, 'Chưa chọn ảnh.'];
    if (in_array($f['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE]) || $f['size'] > $max) return [null, 'Ảnh vượt quá 2 MB.'];
    if ($f['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) return [null, 'Upload lỗi.'];
    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    if (!isset($types[$mime])) return [null, 'Chỉ nhận JPG, PNG, WEBP.'];
    $name = bin2hex(random_bytes(16)) . '.' . $types[$mime];
    if (!move_uploaded_file($f['tmp_name'], __DIR__ . "/../uploads/$folder/$name")) return [null, 'Không lưu được file.'];
    return [$name, null];
}
function delete_upload(string $folder, ?string $name): void {
    if ($name && is_file($path = __DIR__ . "/../uploads/$folder/" . basename($name))) unlink($path);
}
