<?php require 'lib/bootstrap.php';
require_post();
[, $item] = guard_item($pdo, $_POST['id'] ?? null);
$pdo->prepare('UPDATE items SET status=? WHERE id=?')->execute([$item['status'] === 'open' ? 'returned' : 'open', $item['id']]);
flash('Đã đổi trạng thái.');
redirect_to('item.php?id=' . $item['id']);
