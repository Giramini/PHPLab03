<?php
date_default_timezone_set('Asia/Ho_Chi_Minh');
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
const CATEGORIES = ['electronics' => 'Đồ điện tử', 'documents' => 'Giấy tờ / thẻ', 'wallet' => 'Ví / tiền', 'clothing' => 'Quần áo / balo', 'other' => 'Khác'];
const STATUSES = ['open' => 'Đang tìm chủ', 'returned' => 'Đã trả lại'];
const MAX_BYTES = 2 * 1024 * 1024;
require __DIR__ . '/db.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/auth.php';
require __DIR__ . '/upload.php';
