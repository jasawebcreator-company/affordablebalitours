<?php
$tours = json_decode(json_encode([
    'eyebrow' => trim((string) $subtitle) !== '' ? $subtitle : 'One Day Trip Bali',
    'title' => abt_heading($title, 'Every day deserves|a story.'),
    'desc' => trim((string) $subtitle_2) !== '' && !preg_match('#^https?://#i', trim($subtitle_2)) ? $subtitle_2 : 'Start with one of our favorite experiences, or use them as inspiration for a trip made entirely yours.',
    'link' => ['label' => 'View all tours', 'url' => abt_collection_link($data, $products)],
]));
$tours_anchor = empty($GLOBALS['abt_tours_anchor']) ? 'tours' : $product_section_id;
$GLOBALS['abt_tours_anchor'] = true;
?>

<style>
    .tours-section {
        background: var(--cream);
    }
</style>

<section class="section-space tours-section" id="<?= $tours_anchor ?>" data-reveal-section>
    <div class="container-global">
        <div class="section-heading">
            <div>
                <span class="eyebrow" data-reveal><span class="dot"></span> <?= $tours->eyebrow ?></span>
                <h2 class="section-title" data-reveal><?= $tours->title ?></h2>
                <p data-reveal><?= $tours->desc ?></p>
            </div>
            <a class="text-link" href="<?= $tours->link->url ?>" data-reveal><?= $tours->link->label ?> <i class="fa-solid fa-arrow-right i-diag"></i></a>
        </div>
        <?php if (!empty($products)): ?>
            <div class="grid-row">
                <?php foreach ($products as $card_index => $product): ?>
                    <div class="col-md-6 col-lg-4" data-reveal-card>
                        <?php include __DIR__ . '/cards/tour.php'; ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <p class="price-disclaimer" data-reveal>*Indicative starting rates. Final pricing, passenger minimums and inclusions vary by package; please confirm before booking.</p>
        <?php else: ?>
            <div class="list-empty" data-reveal><i class="fa-solid fa-compass"></i>New tours are coming soon. Message us on WhatsApp to plan your trip.</div>
        <?php endif; ?>
    </div>
</section>
