<?php
$cars = json_decode(json_encode([
    'eyebrow' => trim((string) $subtitle) !== '' ? $subtitle : 'Car Rental With Driver',
    'title' => abt_heading($title, 'Comfort on|every road.'),
    'desc' => trim((string) $subtitle_2) !== '' && !preg_match('#^https?://#i', trim($subtitle_2)) ? $subtitle_2 : 'Enjoy a comfortable private ride with a local driver. Choose a vehicle that suits your group and the way you want to travel.',
    'link' => ['label' => 'All private driver options', 'url' => abt_collection_link($data, $products)],
]));
$cars_anchor = empty($GLOBALS['abt_cars_anchor']) ? 'drivers' : $product_section_id;
$GLOBALS['abt_cars_anchor'] = true;
?>

<style>
    .drivers-section {
        background: var(--cream);
    }
</style>

<section class="section-space drivers-section" id="<?= $cars_anchor ?>" data-reveal-section>
    <div class="container-global">
        <div class="section-heading">
            <div>
                <span class="eyebrow" data-reveal><span class="dot"></span> <?= $cars->eyebrow ?></span>
                <h2 class="section-title" data-reveal><?= $cars->title ?></h2>
                <p data-reveal><?= $cars->desc ?></p>
            </div>
            <a class="text-link" href="<?= $cars->link->url ?>" data-reveal><?= $cars->link->label ?> <i class="fa-solid fa-arrow-right i-diag"></i></a>
        </div>
        <?php if (!empty($products)): ?>
            <div class="grid-row">
                <?php foreach ($products as $card_index => $product): ?>
                    <div class="col-md-6 col-lg-4" data-reveal-card>
                        <?php include __DIR__ . '/cards/car.php'; ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <p class="price-disclaimer" data-reveal>Extra hours, service areas and availability should be reconfirmed before travel.</p>
        <?php else: ?>
            <div class="list-empty" data-reveal><i class="fa-solid fa-car-side"></i>Private driver options are coming soon. Message us on WhatsApp for availability.</div>
        <?php endif; ?>
    </div>
</section>
