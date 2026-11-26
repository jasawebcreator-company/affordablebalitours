<?php
$card_link = base_url(ROUTE_PRODUCT_VIEW . $product->slug);
$card_image = !empty($product->img_thumb_url) ? $product->img_thumb_url : ($product->img_cover_url ?? '');
$card_name = abt_plain($product->title);
$card_badge = trim((string) ($product->custom_field_1 ?? '')) !== '' ? $product->custom_field_1 : abt_car_pill($product);
$card_duration = trim((string) ($product->custom_field_2 ?? '')) !== '' ? $product->custom_field_2 : abt_car_hours($product) . ' Hours';
$card_desc = trim((string) ($product->custom_field_3 ?? ''));
$card_price = abt_show_price($product, $data) ? abt_price($product, $data) : '';
$card_benefits = array_map(function ($feature) {
    return $feature->label;
}, abt_custom_fields($product, 'feature'));
$card_max = abt_car_max_guests($product);
$card_featured = isset($card_index) && $card_index === 1;
$card_wa = abt_wa_link($data, 'Hello ' . abt_brand($data) . '! I would like to check availability for the ' . $card_name . ' private charter (' . $card_duration . '). Could you share availability, inclusions and the final price for my travel date?');
?>
<article class="car-card <?= $card_featured ? 'is-featured' : '' ?>" data-hover-lift>
    <a class="car-card-photo" href="<?= $card_link ?>">
        <?php if ($card_image !== ''): ?>
            <img src="<?= $card_image ?>" alt="<?= htmlspecialchars($card_name) ?> private charter vehicle" loading="lazy">
        <?php endif; ?>
        <span class="car-card-badge"><?= htmlspecialchars($card_badge) ?></span>
    </a>
    <div class="car-card-body">
        <div class="car-card-eyebrow">Private Charter • <?= htmlspecialchars($card_duration) ?></div>
        <h3><a href="<?= $card_link ?>"><?= $product->title ?></a></h3>
        <?php if ($card_desc !== ''): ?>
            <p class="car-card-sub"><?= htmlspecialchars($card_desc) ?></p>
        <?php endif; ?>
        <div class="car-card-price">
            <div>
                <span class="car-card-prefix">Price per vehicle</span>
                <div class="car-card-amount"><?= $card_price !== '' ? $card_price : 'Ask for price' ?></div>
            </div>
            <span class="car-card-duration"><?= htmlspecialchars($card_duration) ?></span>
        </div>
        <?php if (!empty($card_benefits)): ?>
            <div class="car-card-benefits">
                <?php foreach ($card_benefits as $benefit): ?>
                    <span><i class="fa-solid fa-check"></i> <?= htmlspecialchars($benefit) ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <a class="btn-abt car-card-button <?= $card_featured ? 'btn-coral' : 'btn-line' ?>" href="<?= $card_wa ?>" target="_blank" rel="noopener">Check Availability <i class="fa-solid fa-arrow-right i-diag"></i></a>
        <?php if ($card_max > 0): ?>
            <div class="car-card-footnote">Maximum <?= $card_max ?> guests without luggage, as listed.</div>
        <?php endif; ?>
    </div>
</article>
