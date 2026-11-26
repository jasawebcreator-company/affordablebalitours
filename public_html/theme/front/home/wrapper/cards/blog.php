<?php
$card_link = base_url(ROUTE_BLOG_VIEW . $blog->slug);
$card_image = !empty($blog->img_thumb_url) ? $blog->img_thumb_url : ($blog->img_cover_url ?? '');
$card_date = abt_date(!empty($blog->publish_date) && strpos((string) $blog->publish_date, '0000') !== 0 ? $blog->publish_date : ($blog->created_at ?? ''));
$card_label = 'Travel Story';
foreach ($data->blog_category ?? [] as $blog_category) {
    if ((string) ($blog_category->id ?? '') === (string) ($blog->category_id ?? '') && !empty($blog_category->name)) {
        $card_label = $blog_category->name;
    }
}
?>
<article class="blog-card" data-hover-lift>
    <a class="blog-card-photo" href="<?= $card_link ?>">
        <?php if ($card_image !== ''): ?>
            <img src="<?= $card_image ?>" alt="<?= htmlspecialchars(abt_plain($blog->title)) ?>" loading="lazy">
        <?php endif; ?>
    </a>
    <div class="blog-card-body">
        <span class="blog-card-meta"><?= htmlspecialchars($card_label) ?><?php if ($card_date !== ''): ?> <i class="fa-solid fa-circle"></i> <?= $card_date ?><?php endif; ?></span>
        <h3><a href="<?= $card_link ?>"><?= $blog->title ?></a></h3>
        <a class="read-more" href="<?= $card_link ?>">Read story <i class="fa-solid fa-arrow-right i-diag"></i></a>
    </div>
</article>
