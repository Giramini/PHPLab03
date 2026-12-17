<?php
function e(mixed $v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function str(array $src, string $key): string { return is_string($src[$key] ?? null) ? trim($src[$key]) : ''; }
function is_post(): bool { return $_SERVER['REQUEST_METHOD'] === 'POST'; }
function redirect_to(string $path): never { header("Location: $path", true, 303); exit; }
function abort(int $code, string $message): never { http_response_code($code); exit("<meta charset='utf-8'><h1>$code</h1><p>" . e($message) . "</p><a href='index.php'>Về trang chủ</a>"); }
function flash(string $message): void { $_SESSION['flash'] = $message; }
function csrf_token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function verify_csrf(): void { if (!hash_equals(csrf_token(), str($_POST, 'csrf'))) abort(403, 'CSRF token không hợp lệ.'); }
function require_post(): void { if (!is_post()) { header('Allow: POST'); abort(405, 'Chỉ chấp nhận POST.'); } verify_csrf(); }

function page_header(string $title, ?array $user): void {
    echo '<!doctype html><html lang="vi"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . e($title) . '</title>';
    echo '<style>body{font-family:system-ui;max-width:900px;margin:auto;padding:16px}input,select,textarea,button{padding:6px;margin:3px 0}img{max-width:100%}.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:12px}.card{border:1px solid #ccc;padding:8px;border-radius:6px}.card img{height:140px;width:100%;object-fit:cover}.err{color:#b00}form.inline{display:inline}td,th{border:1px solid #ccc;padding:6px}</style>';
    echo '<nav><a href="index.php">FoundIt</a> | ';
    if ($user) {
        echo '<a href="item_create.php">Đăng tin</a> | <a href="my_items.php">Tin của tôi</a> | <a href="profile.php">' . e($user['username']) . '</a> | ';
        if (is_admin($user)) echo '<a href="admin_users.php">Quản lý user</a> | ';
        echo '<form class="inline" method="post" action="logout.php">' . csrf_field() . '<button>Đăng xuất</button></form>';
    } else echo '<a href="login.php">Đăng nhập</a> | <a href="register.php">Đăng ký</a>';
    echo '</nav><h1>' . e($title) . '</h1>';
    if (isset($_SESSION['flash'])) { echo '<p><b>' . e($_SESSION['flash']) . '</b></p>'; unset($_SESSION['flash']); }
}

function card(array $i): void {
    echo '<div class="card"><img src="uploads/items/' . e($i['photo']) . '" alt=""><h3><a href="item.php?id=' . (int)$i['id'] . '">' . e($i['title']) . '</a></h3>' . e($i['location']) . ' · ' . e($i['found_date']) . '<br>' . e(STATUSES[$i['status']]) . '</div>';
}

function validate_item(array $in): array {
    $d = [];
    foreach (['title', 'description', 'category', 'location', 'found_date'] as $k) $d[$k] = str($in, $k);
    $err = [];
    foreach (['title' => [3, 120], 'description' => [10, 1000], 'location' => [2, 100]] as $k => [$min, $max]) {
        $n = mb_strlen($d[$k]);
        if ($n < $min || $n > $max) $err[$k] = "Cần từ $min đến $max ký tự.";
    }
    if (!isset(CATEGORIES[$d['category']])) $err['category'] = 'Chọn danh mục hợp lệ.';
    $date = DateTime::createFromFormat('!Y-m-d', $d['found_date']);
    if (!$date || $date->format('Y-m-d') !== $d['found_date'] || $d['found_date'] > date('Y-m-d')) $err['found_date'] = 'Ngày không hợp lệ hoặc ở tương lai.';
    return [$d, $err];
}

function item_form(array $d, array $err): void {
    $msg = fn($k) => '<div class="err">' . e($err[$k] ?? '') . '</div>';
    echo '<form method="post" enctype="multipart/form-data">' . csrf_field();
    echo '<p>Tiêu đề<br><input name="title" value="' . e($d['title'] ?? '') . '">' . $msg('title');
    echo '<p>Mô tả<br><textarea name="description" rows="4" cols="50">' . e($d['description'] ?? '') . '</textarea>' . $msg('description');
    echo '<p>Danh mục<br><select name="category"><option value="">-- chọn --</option>';
    foreach (CATEGORIES as $k => $v) echo "<option value='$k'" . (($d['category'] ?? '') === $k ? ' selected' : '') . ">$v</option>";
    echo '</select>' . $msg('category');
    echo '<p>Nơi nhặt<br><input name="location" value="' . e($d['location'] ?? '') . '">' . $msg('location');
    echo '<p>Ngày nhặt<br><input type="date" name="found_date" value="' . e($d['found_date'] ?? '') . '">' . $msg('found_date');
    echo '<p>Ảnh (JPG/PNG/WEBP, tối đa 2 MB)<br><input type="file" name="photo">' . $msg('photo') . '<p><button>Lưu</button></form>';
}
