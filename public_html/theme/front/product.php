<?php
$product_cat_title = trim((string) ($data->cat_data->title ?? ($data->cat_data->name ?? '')));
if ($product_cat_title === 'Hire Bali Private Driver') {
    include __DIR__ . '/product/private-charter.php';
    return;
}
$product_list_cat = isset($data->cat_data) && is_object($data->cat_data) ? $data->cat_data : null;
$product_list_is_all = !empty($data->is_all) || (($data->category_name ?? '') === 'all');
$product_list_label = 'All Tours';
if (!empty($data->tag_name)) {
    $product_list_label = $data->tag_name;
} elseif (!$product_list_is_all && !empty($data->category_name)) {
    $product_list_label = $data->category_name;
}
$product_list_desc = $product_list_cat && !empty($product_list_cat->content) ? abt_plain($product_list_cat->content) : '';
$page_hero = [
    'kicker' => 'Private journeys, made personal',
    'title' => $product_list_label === 'All Tours' ? 'Every day deserves' : $product_list_label,
    'accent' => $product_list_label === 'All Tours' ? 'a story.' : '',
    'desc' => $product_list_desc !== '' ? $product_list_desc : 'Explore our private Bali tours, activities and car charters. Pick a favorite or use them as inspiration for a trip made entirely yours.',
    'image' => $product_list_cat && !empty($product_list_cat->image) ? $product_list_cat->image : 'https://jwc.gotra-resources.my.id/web-upload/1747990150-23-05-2025-1bdorR62OeYxAPvjnsEgyiCfQt5a34VT.webp',
    'breadcrumb' => array_values(array_filter([
        ['label' => 'Home', 'link' => base_url()],
        $product_list_label === 'All Tours' ? null : ['label' => 'All Tours', 'link' => base_url(ROUTE_PRODUCT . 'all')],
        ['label' => $product_list_label, 'link' => ''],
    ])),
];
$product_list = isset($data->result) && is_array($data->result) ? $data->result : [];
$product_list_tours = array_values(array_filter($product_list, function ($row) use ($data) {
    return !abt_is_car($row, $data);
}));
$product_list_cars = abt_sort_cars(array_values(array_filter($product_list, function ($row) use ($data) {
    return abt_is_car($row, $data);
})));
$product_list_total = (int) ($data->result_count ?? count($product_list));
$product_list_pages = (int) ($data->pages ?? 1);
$product_list_current = max(1, (int) ($data->page_position ?? 1));
$product_list_base = strtok($_SERVER['REQUEST_URI'] ?? '', '?');
$product_list_text = json_decode(json_encode([
    'count' => $product_list_total === 1 ? 'experience' : 'experiences',
    'tours' => 'Tours & Activities',
    'cars' => 'Private Car & Driver',
    'empty' => 'No tours available yet. Please check back soon or message our team on WhatsApp.',
    'prev' => 'Prev',
    'next' => 'Next',
]));
?>

<?php include __DIR__ . '/partials/page_hero.php'; ?>

<style>
    .product-list {
        & .product-list-group + .product-list-group {
            margin-top: 50px;
        }

        & .product-list-heading {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 26px;
            font-size: clamp(1.8rem, 3vw, 2.4rem);

            & span {
                width: 7px;
                height: 7px;
                border-radius: 50%;
                background: var(--coral);
            }
        }
    }
</style>

<section class="list-section product-list" id="product-list" data-reveal-section>
    <div class="container-global">
        <?php if (!empty($product_list)): ?>
            <div class="list-toolbar" data-reveal>
                <span><i class="fa-regular fa-compass"></i><?= $product_list_total ?> <?= $product_list_text->count ?></span>
                <span>Private trips · Bali</span>
            </div>

            <?php if (!empty($product_list_tours)): ?>
                <div class="product-list-group">
                    <?php if (!empty($product_list_cars)): ?>
                        <h2 class="product-list-heading" data-reveal><span></span><?= $product_list_text->tours ?></h2>
                    <?php endif; ?>
                    <div class="grid-row">
                        <?php foreach ($product_list_tours as $card_index => $product): ?>
                            <div class="col-md-6 col-lg-4" data-reveal-card>
                                <?php include __DIR__ . '/home/wrapper/cards/tour.php'; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($product_list_cars)): ?>
                <div class="product-list-group">
                    <?php if (!empty($product_list_tours)): ?>
                        <h2 class="product-list-heading" data-reveal><span></span><?= $product_list_text->cars ?></h2>
                    <?php endif; ?>
                    <div class="grid-row">
                        <?php foreach ($product_list_cars as $card_index => $product): ?>
                            <div class="col-md-6 col-lg-4" data-reveal-card>
                                <?php include __DIR__ . '/home/wrapper/cards/car.php'; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($product_list_pages > 1): ?>
                <nav class="list-pagination" aria-label="Tour pages">
                    <?php if ($product_list_current > 1): ?>
                        <a href="<?= htmlspecialchars($product_list_base) ?>?page=<?= $product_list_current - 1 ?>"><i class="fa-solid fa-arrow-left"></i> <?= $product_list_text->prev ?></a>
                    <?php endif; ?>
                    <?php for ($product_list_page = 1; $product_list_page <= $product_list_pages; $product_list_page++): ?>
                        <?php if ($product_list_page === $product_list_current): ?>
                            <span class="active"><?= $product_list_page ?></span>
                        <?php else: ?>
                            <a href="<?= htmlspecialchars($product_list_base) ?>?page=<?= $product_list_page ?>"><?= $product_list_page ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                    <?php if ($product_list_current < $product_list_pages): ?>
                        <a href="<?= htmlspecialchars($product_list_base) ?>?page=<?= $product_list_current + 1 ?>"><?= $product_list_text->next ?> <i class="fa-solid fa-arrow-right"></i></a>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
        <?php else: ?>
            <div class="list-empty">
                <i class="fa-regular fa-compass"></i>
                <?= $product_list_text->empty ?>
            </div>
        <?php endif; ?>
    </div>
</section>
