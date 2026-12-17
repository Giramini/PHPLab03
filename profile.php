<?php require 'lib/bootstrap.php';
$user = require_login($pdo); $err = '';
if (is_post()) {
    verify_csrf();
    $n = str($_POST, 'full_name'); $avatar = $user['avatar'];
    if (mb_strlen($n) < 2 || mb_strlen($n) > 100) $err = 'Họ tên 2-100 ký tự.';
    elseif (($_FILES['avatar']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        [$new, $err] = save_uploaded_image($_FILES['avatar'], 'avatars', MAX_BYTES);
        if (!$err) $avatar = $new;
    }
    if (!$err) {
        $pdo->prepare('UPDATE users SET full_name=?, avatar=? WHERE id=?')->execute([$n, $avatar, $user['id']]);
        if ($avatar !== $user['avatar']) delete_upload('avatars', $user['avatar']);
        flash('Đã lưu hồ sơ.'); redirect_to('profile.php');
    }
}
page_header('Hồ sơ', $user);
if ($user['avatar']) echo '<img width="120" alt="" src="uploads/avatars/' . e($user['avatar']) . '">'; ?>
<p><?= e($user['username']) ?> · <?= e($user['email']) ?> · <?= e($user['role']) ?></p><p class="err"><?= e($err) ?></p>
<form method="post" enctype="multipart/form-data"><?= csrf_field() ?><input name="full_name" value="<?= e($user['full_name']) ?>"><br><input type="file" name="avatar"><br><button>Lưu</button></form>
