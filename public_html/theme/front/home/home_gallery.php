<?php
$gallery_items = [];
foreach ((isset($item->data) && is_array($item->data) ? $item->data : []) as $gallery_row) {
    $gallery_full = $gallery_row->url_img ?? '';
    if ($gallery_full === '') {
        continue;
    }
    $gallery_items[] = [
        'full' => $gallery_full,
        'thumb' => !empty($gallery_row->url_img_thumb) ? $gallery_row->url_img_thumb : $gallery_full,
        'title' => trim((string) ($gallery_row->title ?? '')) ?: abt_brand($data) . ' gallery photo',
    ];
}
$gallery = json_decode(json_encode([
    'eyebrow' => trim((string) ($item->setting->subtitle ?? '')) !== '' ? $item->setting->subtitle : 'Gallery',
    'title' => abt_heading($item->setting->title ?? '', 'Moments from|the island.'),
    'desc' => trim((string) ($item->setting->subtitle2 ?? '')) !== '' ? $item->setting->subtitle2 : 'Temples, rice terraces, waterfalls and happy travelers. A glimpse of the Bali journeys we plan every day.',
    'more' => ['label' => 'View gallery', 'link' => base_url(ROUTE_GALLERY . 'all')],
    'items' => $gallery_items,
]));
?>

<?php if (!empty($gallery->items)): ?>
<style>
    .gallery-section {
        background: var(--cream);

        & .gallery-tools {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        & .gallery-arrows {
            display: flex;
            gap: 8px;

            & button {
                display: grid;
                place-items: center;
                width: 44px;
                height: 44px;
                border: 1px solid #e3ddd7;
                border-radius: 50%;
                background: var(--white);
                color: var(--ink);
                transition: background .2s ease, border-color .2s ease, color .2s ease;

                &:hover {
                    background: var(--coral);
                    border-color: var(--coral);
                    color: var(--white);
                }
            }
        }

        & .gallery-slider {
            margin: 0 -10px;

            & .slick-slide {
                padding: 0 10px;
            }
        }

        & .gallery-photo {
            position: relative;
            display: block;
            height: 340px;
            overflow: hidden;
            border-radius: 16px;
            background: #c8d2d0;

            & img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform .5s ease;
            }

            &:hover img {
                transform: scale(1.07);
            }

            &:hover .gallery-zoom {
                opacity: 1;
                transform: translate(-50%, -50%) scale(1);
            }

            @media (max-width: 575.98px) {
                height: 280px;
            }
        }

        & .gallery-zoom {
            position: absolute;
            top: 50%;
            left: 50%;
            display: grid;
            place-items: center;
            width: 54px;
            height: 54px;
            border-radius: 50%;
            background: var(--coral);
            color: var(--white);
            opacity: 0;
            transform: translate(-50%, -50%) scale(.7);
            transition: opacity .3s ease, transform .3s ease;
        }
    }
</style>

<section class="section-space gallery-section" id="gallery" aria-label="Bali photo gallery" data-reveal-section>
    <div class="container-global">
        <div class="section-heading">
            <div>
                <span class="eyebrow" data-reveal><span class="dot"></span> <?= $gallery->eyebrow ?></span>
                <h2 class="section-title" data-reveal><?= $gallery->title ?></h2>
                <p data-reveal><?= $gallery->desc ?></p>
            </div>
            <div class="gallery-tools" data-reveal>
                <a class="text-link" href="<?= $gallery->more->link ?>"><?= $gallery->more->label ?> <i class="fa-solid fa-arrow-right i-diag"></i></a>
                <div class="gallery-arrows">
                    <button type="button" class="gallery-prev" aria-label="Previous photos"><i class="fa-solid fa-arrow-left"></i></button>
                    <button type="button" class="gallery-next" aria-label="Next photos"><i class="fa-solid fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
        <div class="gallery-slider" data-reveal-card>
            <?php foreach ($gallery->items as $gallery_item): ?>
                <div>
                    <a href="<?= $gallery_item->full ?>" class="gallery-photo" data-lightbox="home-gallery" data-title="<?= htmlspecialchars($gallery_item->title) ?>">
                        <img src="<?= $gallery_item->thumb ?>" alt="<?= htmlspecialchars($gallery_item->title) ?>" loading="lazy">
                        <span class="gallery-zoom"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../partials/lightbox.php'; ?>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const section = document.getElementById('gallery');
        $(section).find('.gallery-slider').slick({
            slidesToShow: 4,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 4000,
            speed: 600,
            rows: 0,
            prevArrow: $(section).find('.gallery-prev'),
            nextArrow: $(section).find('.gallery-next'),
            responsive: [
                { breakpoint: 1200, settings: { slidesToShow: 3 } },
                { breakpoint: 768, settings: { slidesToShow: 2 } },
                { breakpoint: 576, settings: { slidesToShow: 1 } }
            ]
        });
    });
</script>
<?php endif; ?>
