<?php
$singleproduct_widget = $data;
$data = $GLOBALS['API_RESULT'];
$singleproduct_current = isset($data->result->id) ? (string) $data->result->id : '';
$singleproduct_items = array_values(array_filter(isset($singleproduct_widget->data) && is_array($singleproduct_widget->data) ? $singleproduct_widget->data : [], function ($row) use ($singleproduct_current) {
    return (string) ($row->id ?? '') !== $singleproduct_current;
}));
$singleproduct_items = array_slice($singleproduct_items, 0, 3);
$singleproduct_id = 'singleproduct-' . substr(md5((string) ($singleproduct_widget->title ?? '') . count($singleproduct_items)), 0, 8);
$singleproduct = json_decode(json_encode([
    'eyebrow' => 'Keep exploring',
    'title' => abt_heading($singleproduct_widget->title ?? '', 'You may also|like these trips.'),
    'desc' => 'More private experiences around Bali. Book them on their own or combine them into one custom route.',
    'link' => ['label' => 'View all tours', 'url' => abt_collection_link($data, $singleproduct_items)],
]));
?>

<?php if (!empty($singleproduct_items)): ?>
<style>
    .singleproduct-widget {
        background: var(--cream);
        border-top: 1px solid #efe9e2;

        & .grid-row {
            margin-bottom: -24px;
        }
    }
</style>

<section class="section-space singleproduct-widget" id="<?= $singleproduct_id ?>" data-reveal-section>
    <div class="container-global">
        <div class="section-heading">
            <div>
                <span class="eyebrow" data-reveal><span class="dot"></span> <?= $singleproduct->eyebrow ?></span>
                <h2 class="section-title" data-reveal><?= $singleproduct->title ?></h2>
                <p data-reveal><?= $singleproduct->desc ?></p>
            </div>
            <a class="text-link" href="<?= $singleproduct->link->url ?>" data-reveal><?= $singleproduct->link->label ?> <i class="fa-solid fa-arrow-right i-diag"></i></a>
        </div>
        <div class="grid-row">
            <?php foreach ($singleproduct_items as $card_index => $product): ?>
                <div class="col-md-6 col-lg-4" data-reveal-card>
                    <?php if (abt_is_car($product, $data)): ?>
                        <?php include __DIR__ . '/../../home/wrapper/cards/car.php'; ?>
                    <?php else: ?>
                        <?php include __DIR__ . '/../../home/wrapper/cards/tour.php'; ?>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php $data = $singleproduct_widget; ?>
