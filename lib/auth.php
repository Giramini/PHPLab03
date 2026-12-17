<?php
// Đọc user từ DB mỗi request: đổi role có hiệu lực ngay
function current_user(PDO $pdo): ?array {
    if (empty($_SESSION['user_id'])) return null;
    $s = $pdo->prepare('SELECT * FROM users WHERE id = ?');
    $s->execute([$_SESSION['user_id']]);
    return $s->fetch() ?: null;
}
function is_admin(?array $u): bool { return ($u['role'] ?? '') === 'admin'; }
function require_login(PDO $pdo): array { return current_user($pdo) ?? redirect_to('login.php'); }
function require_admin(PDO $pdo): array { $u = require_login($pdo); if (!is_admin($u)) abort(403, 'Chỉ dành cho admin.'); return $u; }
function can_manage_item(?array $u, array $item): bool { return $u && (is_admin($u) || (int)$u['id'] === (int)$item['user_id']); }
function find_item(PDO $pdo, mixed $id): array {
    $id = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if (!$id) abort(404, 'Không tìm thấy tin.');
    $s = $pdo->prepare('SELECT i.*, u.full_name, u.email FROM items i JOIN users u ON u.id = i.user_id WHERE i.id = ?');
    $s->execute([$id]);
    return $s->fetch() ?: abort(404, 'Không tìm thấy tin.');
}
// Hàm gác cửa: login -> 404 -> 403
function guard_item(PDO $pdo, mixed $id): array {
    $u = require_login($pdo);
    $item = find_item($pdo, $id);
    if (!can_manage_item($u, $item)) abort(403, 'Bạn không có quyền với tin này.');
    return [$u, $item];
}
