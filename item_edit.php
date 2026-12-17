<?php require 'lib/bootstrap.php';
[$user, $item] = guard_item($pdo, $_GET['id'] ?? null);
$d = $item; $err = [];
if (is_post()) {
    verify_csrf();
    [$d, $err] = validate_item($_POST);
    $photo = $item['photo'];
    if (!$err && ($_FILES['photo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        [$new, $uerr] = save_uploaded_image($_FILES['photo'], 'items', MAX_BYTES);
        if ($uerr) $err['photo'] = $uerr; else $photo = $new;
    }
    if (!$err) {
        try {
            $pdo->prepare('UPDATE items SET title=?, description=?, category=?, location=?, found_date=?, photo=? WHERE id=?')
                ->execute([...array_values($d), $photo, $item['id']]);
        } catch (PDOException $ex) { if ($photo !== $item['photo']) delete_upload('items', $photo); throw $ex; }
        if ($photo !== $item['photo']) delete_upload('items', $item['photo']);
        flash('Đã cập nhật.');
        redirect_to('item.php?id=' . $item['id']);
    }
}
page_header('Sửa tin', $user);
item_form($d, $err);
