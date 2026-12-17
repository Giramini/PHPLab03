<?php require 'lib/bootstrap.php';
$err = ''; $u = str($_POST, 'username'); $m = str($_POST, 'email'); $n = str($_POST, 'full_name');
if (is_post()) {
    verify_csrf();
    $pw = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    if (!preg_match('/^[a-zA-Z0-9_]{3,30}\z/', $u)) $err = 'Username 3-30 ký tự a-z, 0-9, _.';
    elseif (!filter_var($m, FILTER_VALIDATE_EMAIL) || strlen($m) > 150) $err = 'Email không hợp lệ.';
    elseif (mb_strlen($n) < 2 || mb_strlen($n) > 100) $err = 'Họ tên 2-100 ký tự.';
    elseif (strlen($pw) < 8 || $pw !== ($_POST['confirm'] ?? '')) $err = 'Mật khẩu từ 8 ký tự và phải khớp.';
    else try {
        $pdo->prepare('INSERT INTO users (username,email,full_name,password_hash) VALUES (?,?,?,?)')->execute([$u, $m, $n, password_hash($pw, PASSWORD_DEFAULT)]);
        flash('Đăng ký thành công, mời đăng nhập.'); redirect_to('login.php');
    } catch (PDOException $ex) {
        if ($ex->getCode() !== '23000') throw $ex;
        $err = 'Username hoặc email đã tồn tại.';
    }
}
page_header('Đăng ký', current_user($pdo)); ?>
<p class="err"><?= e($err) ?></p><form method="post"><?= csrf_field() ?>
<input name="username" placeholder="Username" value="<?= e($u) ?>"><br><input name="email" placeholder="Email" value="<?= e($m) ?>"><br><input name="full_name" placeholder="Họ tên" value="<?= e($n) ?>"><br>
<input type="password" name="password" placeholder="Mật khẩu"><br><input type="password" name="confirm" placeholder="Nhập lại"><br><button>Đăng ký</button></form>
