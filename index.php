<?php require 'lib/bootstrap.php';
$q = str($_GET, 'q');
$cat = str($_GET, 'category'); if (!isset(CATEGORIES[$cat])) $cat = '';
$status = str($_GET, 'status'); if ($status !== 'all' && !isset(STATUSES[$status])) $status = 'open';
$where = []; $p = [];
if ($q !== '') { $where[] = '(title LIKE :q1 OR location LIKE :q2)'; $p['q1'] = $p['q2'] = '%' . addcslashes($q, '%_\\') . '%'; }
if ($cat !== '') { $where[] = 'category = :cat'; $p['cat'] = $cat; }
if ($status !== 'all') { $where[] = 'status = :st'; $p['st'] = $status; }
$sql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$s = $pdo->prepare("SELECT COUNT(*) FROM items$sql"); $s->execute($p);
$pages = max(1, (int)ceil($s->fetchColumn() / 8));
$page = min($pages, max(1, (int)str($_GET, 'page')));
$s = $pdo->prepare("SELECT * FROM items$sql ORDER BY found_date DESC, id DESC LIMIT :lim OFFSET :off");
foreach ($p as $k => $v) $s->bindValue($k, $v);
$s->bindValue('lim', 8, PDO::PARAM_INT);
$s->bindValue('off', ($page - 1) * 8, PDO::PARAM_INT);
$s->execute(); $items = $s->fetchAll();
page_header('Đồ nhặt được', current_user($pdo)); ?>
<form><input name="q" value="<?= e($q) ?>" placeholder="Tiêu đề hoặc nơi nhặt">
<select name="category"><option value="">Mọi danh mục</option><?php foreach (CATEGORIES as $k => $v) echo "<option value='$k'" . ($k === $cat ? ' selected' : '') . ">$v</option>"; ?></select>
<select name="status"><?php foreach (STATUSES + ['all' => 'Mọi trạng thái'] as $k => $v) echo "<option value='$k'" . ($k === $status ? ' selected' : '') . ">$v</option>"; ?></select>
<button>Lọc</button></form>
<div class="grid"><?php foreach ($items as $i) card($i); ?></div>
<?php if (!$items) echo '<p>Không có tin nào.</p>';
for ($n = 1; $n <= $pages; $n++) echo '<a href="?' . e(http_build_query(['q' => $q, 'category' => $cat, 'status' => $status, 'page' => $n])) . '">' . ($n === $page ? "<b>$n</b>" : $n) . '</a> ';
