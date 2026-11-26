<?php
$card_link = base_url(ROUTE_PRODUCT_VIEW . $product->slug);
$card_image = !empty($product->img_thumb_url) ? $product->img_thumb_url : ($product->img_cover_url ?? '');
$card_badge = abt_category_name($data, $product);
$card_location = trim((string) ($product->custom_field_2 ?? '')) !== '' ? $product->custom_field_2 : 'Bali, Indonesia';
$card_price = abt_show_price($product, $data) ? abt_price($product, $data) : '';
$card_excerpt = trim((string) ($product->custom_field_1 ?? '')) !== '' ? abt_excerpt($product->custom_field_1, 130) : abt_excerpt($product->content ?? '', 130);
?>
<article class="tour-card" data-hover-lift>
    <a class="tour-card-photo" href="<?= $card_link ?>">
        <?php if ($card_image !== ''): ?>
            <img src="<?= $card_image ?>" alt="<?= htmlspecialchars(abt_plain($product->title)) ?>" loading="lazy">
        <?php endif; ?>
        <span class="tour-card-badge"><?= htmlspecialchars($card_badge) ?></span>
        <span class="tour-card-price">
            <?php if ($card_price !== ''): ?>
                <small>From</small> <strong><?= $card_price ?></strong>
            <?php else: ?>
                <strong>Ask for price</strong>
            <?php endif; ?>
        </span>
    </a>
    <div class="tour-card-body">
        <div class="tour-card-meta">
            <span><i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($card_location) ?></span>
            <span><i class="fa-solid fa-user-group"></i> Private</span>
        </div>
        <h3><a href="<?= $card_link ?>"><?= $product->title ?></a></h3>
        <?php if ($card_excerpt !== ''): ?>
            <p class="tour-card-excerpt"><?= htmlspecialchars($card_excerpt) ?></p>
        <?php endif; ?>
        <div class="tour-card-bottom">
            <a class="tour-card-link" href="<?= $card_link ?>">View details <i class="fa-solid fa-arrow-right"></i></a>
            <a class="tour-card-arrow" href="<?= $card_link ?>" aria-label="View <?= htmlspecialchars(abt_plain($product->title)) ?>"><i class="fa-solid fa-arrow-right i-diag"></i></a>
        </div>
    </div>
</article>
