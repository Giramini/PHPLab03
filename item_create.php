<?php require 'lib/bootstrap.php';
$user = require_login($pdo);
$d = []; $err = [];
if (is_post()) {
    verify_csrf();
    [$d, $err] = validate_item($_POST);
    if (!$err) {
        [$photo, $uerr] = save_uploaded_image($_FILES['photo'] ?? null, 'items', MAX_BYTES);
        if ($uerr) $err['photo'] = $uerr;
        else {
            try {
                $pdo->prepare('INSERT INTO items (title, description, category, location, found_date, photo, user_id) VALUES (?,?,?,?,?,?,?)')
                    ->execute([...array_values($d), $photo, $user['id']]);
            } catch (PDOException $ex) { delete_upload('items', $photo); throw $ex; }
            flash('Đăng tin thành công.');
            redirect_to('item.php?id=' . $pdo->lastInsertId());
        }
    }
}
page_header('Đăng tin', $user);
item_form($d, $err);
