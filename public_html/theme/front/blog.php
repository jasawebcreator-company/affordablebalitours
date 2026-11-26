<?php
$blog_list_is_all = !empty($data->is_all) || (($data->category_name ?? '') === 'all');
$blog_list_label = 'Travel Blog';
if (!empty($data->tag_name)) {
    $blog_list_label = $data->tag_name;
} elseif (!$blog_list_is_all && !empty($data->category_name)) {
    $blog_list_label = $data->category_name;
}
$page_hero = [
    'kicker' => 'Travel Blog',
    'title' => $blog_list_label === 'Travel Blog' ? 'Ideas for your' : $blog_list_label,
    'accent' => $blog_list_label === 'Travel Blog' ? 'next escape.' : '',
    'desc' => 'Practical tips, beautiful places and travel inspiration to help shape your next Bali adventure.',
    'image' => 'https://jwc.gotra-resources.my.id/web-upload/1762760861-10-11-2025-HPZUX4VTwneIFcJQvLCA5Ri26pS1l8ku.jpg',
    'breadcrumb' => array_values(array_filter([
        ['label' => 'Home', 'link' => base_url()],
        $blog_list_label === 'Travel Blog' ? null : ['label' => 'Travel Blog', 'link' => base_url(ROUTE_BLOG . 'all')],
        ['label' => $blog_list_label, 'link' => ''],
    ])),
];
$blog_list = isset($data->result) && is_array($data->result) ? $data->result : [];
$blog_list_total = (int) ($data->result_count ?? count($blog_list));
$blog_list_pages = (int) ($data->pages ?? 1);
$blog_list_current = max(1, (int) ($data->page_position ?? 1));
$blog_list_base = strtok($_SERVER['REQUEST_URI'] ?? '', '?');
$blog_list_text = json_decode(json_encode([
    'count' => $blog_list_total === 1 ? 'story' : 'stories',
    'empty' => 'No stories yet. New articles will be published here soon.',
    'prev' => 'Prev',
    'next' => 'Next',
]));
?>

<?php include __DIR__ . '/partials/page_hero.php'; ?>

<section class="list-section blog-list" id="blog-list" data-reveal-section>
    <div class="container-global">
        <?php if (!empty($blog_list)): ?>
            <div class="list-toolbar" data-reveal>
                <span><i class="fa-regular fa-newspaper"></i><?= $blog_list_total ?> <?= $blog_list_text->count ?></span>
                <span>Page <?= $blog_list_current ?> / <?= max(1, $blog_list_pages) ?></span>
            </div>
            <div class="grid-row">
                <?php foreach ($blog_list as $card_index => $blog): ?>
                    <div class="col-md-6 col-lg-4" data-reveal-card>
                        <?php include __DIR__ . '/home/wrapper/cards/blog.php'; ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php if ($blog_list_pages > 1): ?>
                <nav class="list-pagination" aria-label="Blog pages">
                    <?php if ($blog_list_current > 1): ?>
                        <a href="<?= htmlspecialchars($blog_list_base) ?>?page=<?= $blog_list_current - 1 ?>"><i class="fa-solid fa-arrow-left"></i> <?= $blog_list_text->prev ?></a>
                    <?php endif; ?>
                    <?php for ($blog_list_page = 1; $blog_list_page <= $blog_list_pages; $blog_list_page++): ?>
                        <?php if ($blog_list_page === $blog_list_current): ?>
                            <span class="active"><?= $blog_list_page ?></span>
                        <?php else: ?>
                            <a href="<?= htmlspecialchars($blog_list_base) ?>?page=<?= $blog_list_page ?>"><?= $blog_list_page ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                    <?php if ($blog_list_current < $blog_list_pages): ?>
                        <a href="<?= htmlspecialchars($blog_list_base) ?>?page=<?= $blog_list_current + 1 ?>"><?= $blog_list_text->next ?> <i class="fa-solid fa-arrow-right"></i></a>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
        <?php else: ?>
            <div class="list-empty">
                <i class="fa-regular fa-newspaper"></i>
                <?= $blog_list_text->empty ?>
            </div>
        <?php endif; ?>
    </div>
</section>
