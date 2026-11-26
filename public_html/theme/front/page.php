<?php
$page_slug = $data->result->slug ?? '';
$page_title = trim((string) ($data->result->title ?? ''));
$page_file = __DIR__ . '/page/' . preg_replace('/[^a-z0-9\-]/i', '', $page_slug) . '.php';
$page_special = ['about-us', 'faq'];
?>

<?php if ($page_title === 'Custom Bali Tour'): ?>
    <?php include __DIR__ . '/page/custom-bali-tour.php'; ?>
<?php elseif ($page_slug !== '' && in_array($page_slug, $page_special, true) && file_exists($page_file)): ?>
    <?php include $page_file; ?>
<?php else: ?>
    <?php include __DIR__ . '/page/default.php'; ?>
<?php endif; ?>
