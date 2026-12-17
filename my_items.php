<?php require 'lib/bootstrap.php';
$user = require_login($pdo);
$s = $pdo->prepare('SELECT * FROM items WHERE user_id=? ORDER BY found_date DESC'); $s->execute([$user['id']]);
$items = $s->fetchAll();
$count = array_count_values(array_column($items, 'status'));
page_header('Tin của tôi', $user);
echo '<p>Tổng: ' . count($items) . ' · Đang tìm chủ: ' . ($count['open'] ?? 0) . ' · Đã trả: ' . ($count['returned'] ?? 0) . '</p><div class="grid">';
foreach ($items as $i) card($i);
echo '</div>';
