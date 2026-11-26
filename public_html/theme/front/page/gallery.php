<?php
$gallery_page_label = (!empty($data->category_name) && $data->category_name !== 'all' && empty($data->is_all)) ? $data->category_name : '';
$page_hero = [
    'kicker' => 'Gallery',
    'title' => $gallery_page_label !== '' ? $gallery_page_label : 'Moments from',
    'accent' => $gallery_page_label !== '' ? '' : 'the island.',
    'desc' => 'Temples, rice terraces, waterfalls and happy travelers. A glimpse of the Bali journeys we plan every day.',
    'image' => 'https://jwc.gotra-resources.my.id/web-upload/1747990272-23-05-2025-m7xN36OJWjHGUSEIbtATlPMBvyY8KkZi.webp',
    'breadcrumb' => array_values(array_filter([
        ['label' => 'Home', 'link' => base_url()],
        $gallery_page_label !== '' ? ['label' => 'Gallery', 'link' => base_url(ROUTE_GALLERY . 'all')] : null,
        ['label' => $gallery_page_label !== '' ? $gallery_page_label : 'Gallery', 'link' => ''],
    ])),
];
$gallery_page_items = [];
foreach ((isset($data->result) && is_array($data->result) ? $data->result : []) as $gallery_row) {
    $gallery_full = $gallery_row->url_img ?? '';
    if ($gallery_full === '') {
        continue;
    }
    $gallery_page_items[] = (object) [
        'full' => $gallery_full,
        'thumb' => !empty($gallery_row->url_img_thumb) ? $gallery_row->url_img_thumb : $gallery_full,
        'title' => trim((string) ($gallery_row->title ?? '')) ?: abt_brand($data) . ' gallery photo',
    ];
}
$gallery_page_pages = (int) ($data->pages ?? 1);
$gallery_page_current = max(1, (int) ($data->page_position ?? 1));
$gallery_page_base = strtok($_SERVER['REQUEST_URI'] ?? '', '?');
$gallery_page_text = json_decode(json_encode([
    'count' => count($gallery_page_items) === 1 ? 'photo' : 'photos',
    'hint' => 'Tap a photo to zoom & slide',
    'empty' => 'New photos are coming soon. Follow our journeys on Instagram for the latest moments.',
    'prev' => 'Prev',
    'next' => 'Next',
]));
?>

<?php include __DIR__ . '/../partials/page_hero.php'; ?>

<style>
    .gallery-page {
        & .gallery-page-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-auto-rows: 230px;
            gap: 14px;

            @media (max-width: 991.98px) {
                grid-template-columns: repeat(3, 1fr);
                grid-auto-rows: 200px;
            }

            @media (max-width: 575.98px) {
                grid-template-columns: repeat(2, 1fr);
                grid-auto-rows: 160px;
                gap: 10px;
            }
        }

        & .gallery-page-item {
            position: relative;
            display: block;
            overflow: hidden;
            border-radius: 14px;
            background: #c8d2d0;

            &.is-wide {
                grid-column: span 2;
                grid-row: span 2;
            }

            & img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform .5s ease;
            }

            &::after {
                content: "";
                position: absolute;
                inset: 0;
                background: linear-gradient(0deg, rgba(17, 28, 29, .45), transparent 50%);
                opacity: 0;
                transition: opacity .3s ease;
            }

            &:hover {
                & img {
                    transform: scale(1.07);
                }

                &::after {
                    opacity: 1;
                }

                & .gallery-page-zoom {
                    opacity: 1;
                    transform: translate(-50%, -50%) scale(1);
                }
            }
        }

        & .gallery-page-zoom {
            position: absolute;
            top: 50%;
            left: 50%;
            z-index: 2;
            display: grid;
            place-items: center;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--coral);
            color: var(--white);
            opacity: 0;
            transform: translate(-50%, -50%) scale(.7);
            transition: opacity .3s ease, transform .3s ease;
        }
    }
</style>

<section class="list-section gallery-page" id="gallery-page" data-reveal-section>
    <div class="container-global">
        <?php if (!empty($gallery_page_items)): ?>
            <div class="list-toolbar" data-reveal>
                <span><i class="fa-regular fa-images"></i><?= count($gallery_page_items) ?> <?= $gallery_page_text->count ?></span>
                <span><?= $gallery_page_text->hint ?></span>
            </div>
            <div class="gallery-page-grid">
                <?php foreach ($gallery_page_items as $gallery_index => $gallery_item): ?>
                    <a href="<?= $gallery_item->full ?>" class="gallery-page-item <?= $gallery_index % 7 === 0 ? 'is-wide' : '' ?>" data-lightbox="gallery-page" data-title="<?= htmlspecialchars($gallery_item->title) ?>" data-reveal-card>
                        <img src="<?= $gallery_item->thumb ?>" alt="<?= htmlspecialchars($gallery_item->title) ?>" loading="lazy">
                        <span class="gallery-page-zoom"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                    </a>
                <?php endforeach; ?>
            </div>
            <?php if ($gallery_page_pages > 1): ?>
                <nav class="list-pagination" aria-label="Gallery pages">
                    <?php if ($gallery_page_current > 1): ?>
                        <a href="<?= htmlspecialchars($gallery_page_base) ?>?page=<?= $gallery_page_current - 1 ?>"><i class="fa-solid fa-arrow-left"></i> <?= $gallery_page_text->prev ?></a>
                    <?php endif; ?>
                    <?php for ($gallery_page_number = 1; $gallery_page_number <= $gallery_page_pages; $gallery_page_number++): ?>
                        <?php if ($gallery_page_number === $gallery_page_current): ?>
                            <span class="active"><?= $gallery_page_number ?></span>
                        <?php else: ?>
                            <a href="<?= htmlspecialchars($gallery_page_base) ?>?page=<?= $gallery_page_number ?>"><?= $gallery_page_number ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                    <?php if ($gallery_page_current < $gallery_page_pages): ?>
                        <a href="<?= htmlspecialchars($gallery_page_base) ?>?page=<?= $gallery_page_current + 1 ?>"><?= $gallery_page_text->next ?> <i class="fa-solid fa-arrow-right"></i></a>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
        <?php else: ?>
            <div class="list-empty">
                <i class="fa-regular fa-images"></i>
                <?= $gallery_page_text->empty ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/../partials/lightbox.php'; ?>
