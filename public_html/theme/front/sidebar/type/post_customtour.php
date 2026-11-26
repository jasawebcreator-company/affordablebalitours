<?php
$customtour_widget = $data;
$customtour_products = isset($customtour_widget->data) && is_array($customtour_widget->data) ? $customtour_widget->data : [];
$data = $GLOBALS['API_RESULT'];
$customtour_id = 'customtour-' . substr(md5((string) ($customtour_widget->title ?? '') . count($customtour_products)), 0, 8);
$customtour = json_decode(json_encode([
    'eyebrow' => 'Add to your route',
    'title' => abt_heading($customtour_widget->title ?? '', 'Popular Bali|activities.'),
    'desc' => 'Add these experiences to your custom route, or ask us to combine them into one private day around your pace.',
    'link' => ['label' => 'View all activities', 'url' => abt_collection_link($data, $customtour_products)],
]));
?>

<?php if (!empty($customtour_products)): ?>
<style>
    .customtour-widget {
        background: var(--cream);

        & .grid-row {
            margin-bottom: -24px;
        }
    }
</style>

<section class="section-space customtour-widget" id="<?= $customtour_id ?>" data-reveal-section>
    <div class="container-global">
        <div class="section-heading">
            <div>
                <span class="eyebrow" data-reveal><span class="dot"></span> <?= $customtour->eyebrow ?></span>
                <h2 class="section-title" data-reveal><?= $customtour->title ?></h2>
                <p data-reveal><?= $customtour->desc ?></p>
            </div>
            <a class="text-link" href="<?= $customtour->link->url ?>" data-reveal><?= $customtour->link->label ?> <i class="fa-solid fa-arrow-right i-diag"></i></a>
        </div>
        <div class="grid-row">
            <?php foreach ($customtour_products as $card_index => $product): ?>
                <div class="col-md-6 col-lg-4" data-reveal-card>
                    <?php include __DIR__ . '/../../home/wrapper/cards/tour.php'; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php $data = $customtour_widget; ?>
