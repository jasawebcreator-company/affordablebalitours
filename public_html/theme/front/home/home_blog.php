<?php
$title = $item->setting->title ?? '';
$subtitle = $item->setting->subtitle ?? '';
$subtitle_2 = $item->setting->subtitle2 ?? '';
$grid = (string) ($item->setting->grid ?? '1');
$route = ROUTE_BLOG_VIEW;
$blogs = isset($item->data) && is_array($item->data) ? $item->data : [];
?>

<?php include __DIR__ . '/wrapper/blogs.php'; ?>
