<?php require 'lib/bootstrap.php';
$admin = require_admin($pdo);
if (is_post()) {
    verify_csrf();
    $id = (int)str($_POST, 'id'); $role = str($_POST, 'role');
    if ($id === (int)$admin['id']) abort(403, 'Không thể tự đổi vai trò.');
    if (in_array($role, ['admin', 'user'], true)) $pdo->prepare('UPDATE users SET role=? WHERE id=?')->execute([$role, $id]);
    redirect_to('admin_users.php');
}
$rows = $pdo->query('SELECT u.id,u.username,u.role,COUNT(i.id) AS total FROM users u LEFT JOIN items i ON i.user_id=u.id GROUP BY u.id,u.username,u.role ORDER BY u.id')->fetchAll();
page_header('Quản lý người dùng', $admin);
echo '<table><tr><th>Username<th>Vai trò<th>Số tin<th>Thao tác';
foreach ($rows as $r) {
    echo '<tr><td>' . e($r['username']) . '<td>' . e($r['role']) . '<td>' . (int)$r['total'] . '<td>';
    if ((int)$r['id'] !== (int)$admin['id']) {
        $to = $r['role'] === 'admin' ? 'user' : 'admin';
        echo '<form method="post">' . csrf_field() . '<input type="hidden" name="id" value="' . (int)$r['id'] . '"><button name="role" value="' . $to . '">Đổi thành ' . $to . '</button></form>';
    }
}
echo '</table>';
