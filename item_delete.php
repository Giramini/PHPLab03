<?php require 'lib/bootstrap.php';
require_post();
[, $item] = guard_item($pdo, $_POST['id'] ?? null);
$pdo->prepare('DELETE FROM items WHERE id=?')->execute([$item['id']]);
delete_upload('items', $item['photo']);
flash('Đã xoá tin.');
redirect_to('index.php');
