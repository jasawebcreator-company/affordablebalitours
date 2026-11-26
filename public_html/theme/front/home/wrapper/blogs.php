<?php
$blog_section = json_decode(json_encode([
    'eyebrow' => trim((string) $subtitle) !== '' ? $subtitle : 'Travel Blog',
    'title' => abt_heading($title, 'Ideas for your|next escape.'),
    'desc' => trim((string) $subtitle_2) !== '' ? $subtitle_2 : 'Practical tips, beautiful places and travel inspiration to help shape your next Bali adventure.',
    'link' => ['label' => 'Explore the blog', 'url' => base_url(ROUTE_BLOG . 'all')],
]));
?>

<style>
    .blog-section {
        background: var(--paper);
    }
</style>

<section class="section-space blog-section" id="blog" data-reveal-section>
    <div class="container-global">
        <div class="section-heading">
            <div>
                <span class="eyebrow" data-reveal><span class="dot"></span> <?= $blog_section->eyebrow ?></span>
                <h2 class="section-title" data-reveal><?= $blog_section->title ?></h2>
                <p data-reveal><?= $blog_section->desc ?></p>
            </div>
            <a class="text-link" href="<?= $blog_section->link->url ?>" data-reveal><?= $blog_section->link->label ?> <i class="fa-solid fa-arrow-right i-diag"></i></a>
        </div>
        <?php if (!empty($blogs)): ?>
            <div class="grid-row">
                <?php foreach ($blogs as $card_index => $blog): ?>
                    <div class="col-md-6 col-lg-4" data-reveal-card>
                        <?php include __DIR__ . '/cards/blog.php'; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="list-empty" data-reveal><i class="fa-regular fa-newspaper"></i>New travel stories are coming soon.</div>
        <?php endif; ?>
    </div>
</section>
