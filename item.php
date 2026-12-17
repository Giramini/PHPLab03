<?php require 'lib/bootstrap.php';
$item = find_item($pdo, $_GET['id'] ?? null);
$user = current_user($pdo);
page_header($item['title'], $user); ?>
<img src="uploads/items/<?= e($item['photo']) ?>" alt="" width="400">
<p><?= nl2br(e($item['description'])) ?></p>
<p><?= e(CATEGORIES[$item['category']] ?? '') ?> · <?= e($item['location']) ?> · <?= e($item['found_date']) ?> · <b><?= e(STATUSES[$item['status']]) ?></b></p>
<p>Người đăng: <?= e($item['full_name']) ?> <?= $user ? '(' . e($item['email']) . ')' : '' ?></p>
<?php if (can_manage_item($user, $item)): ?>
<a href="item_edit.php?id=<?= (int)$item['id'] ?>">Sửa</a>
<?php foreach (['item_status.php' => $item['status'] === 'open' ? 'Đánh dấu đã trả' : 'Mở lại', 'item_delete.php' => 'Xoá'] as $action => $label): ?>
<form class="inline" method="post" action="<?= $action ?>"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$item['id'] ?>"><button><?= $label ?></button></form>
<?php endforeach; endif;
