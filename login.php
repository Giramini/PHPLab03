<?php require 'lib/bootstrap.php';
$err = '';
if (is_post()) {
    verify_csrf();
    $s = $pdo->prepare('SELECT * FROM users WHERE username=?'); $s->execute([str($_POST, 'username')]);
    $user = $s->fetch();
    $pw = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    if ($user && password_verify($pw, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        redirect_to('index.php');
    }
    $err = 'Sai tên đăng nhập hoặc mật khẩu.';
}
page_header('Đăng nhập', current_user($pdo)); ?>
<p class="err"><?= e($err) ?></p><form method="post"><?= csrf_field() ?><input name="username" placeholder="Username"><br><input type="password" name="password" placeholder="Mật khẩu"><br><button>Đăng nhập</button></form>
