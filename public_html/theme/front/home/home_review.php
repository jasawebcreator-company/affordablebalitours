<?php
$review_items = isset($item->data) && is_array($item->data) ? array_values(array_filter($item->data, function ($row) {
    return trim(strip_tags((string) ($row->message ?? ''))) !== '';
})) : [];
$review = json_decode(json_encode([
    'eyebrow' => trim((string) ($item->setting->subtitle ?? '')) !== '' ? $item->setting->subtitle : 'Customer Reviews',
    'title' => abt_heading($item->setting->title ?? '', 'Great memories,|real stories.'),
    'desc' => trim((string) ($item->setting->subtitle2 ?? '')) !== '' ? $item->setting->subtitle2 : 'A few words from travelers who explored Bali with ' . abt_brand($data) . '.',
]));
?>

<style>
    .reviews-section {
        background: var(--white);

        & .reviews-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 40px;
            margin-bottom: 44px;

            @media (max-width: 991.98px) {
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
            }
        }

        & .reviews-nav {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-top: 22px;

            & button {
                display: grid;
                place-items: center;
                width: 46px;
                height: 46px;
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

        & .reviews-slider {
            margin: 0 -12px;

            & .slick-track {
                display: flex;
            }

            & .slick-slide {
                height: auto;
                padding: 0 12px;

                & > div {
                    height: 100%;
                }
            }

            & .review-slide {
                height: 100%;
            }

            & .slick-dots {
                position: static;
                margin-top: 28px;

                & li {
                    width: auto;
                    height: auto;
                    margin: 0 4px;

                    & button {
                        width: 8px;
                        height: 8px;
                        padding: 0;
                        border-radius: 8px;
                        background: #e2d8d2;
                        transition: width .3s ease, background .3s ease;

                        &::before {
                            display: none;
                        }
                    }

                    &.slick-active button {
                        width: 26px;
                        background: var(--coral);
                    }
                }
            }
        }
    }
</style>

<section class="section-space reviews-section" id="reviews" data-reveal-section>
    <div class="container-global">
        <div class="reviews-head">
            <div>
                <span class="eyebrow" data-reveal><span class="dot"></span> <?= $review->eyebrow ?></span>
                <h2 class="section-title" data-reveal><?= $review->title ?></h2>
            </div>
            <div data-reveal>
                <p class="section-side-copy"><?= $review->desc ?></p>
                <?php if (count($review_items) > 3): ?>
                    <div class="reviews-nav">
                        <button type="button" class="reviews-prev" aria-label="Previous reviews"><i class="fa-solid fa-arrow-left"></i></button>
                        <button type="button" class="reviews-next" aria-label="Next reviews"><i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php if (!empty($review_items)): ?>
            <div class="reviews-slider" data-reveal-card>
                <?php foreach ($review_items as $review_item): ?>
                    <?php $review_image = trim((string) ($review_item->img_url ?? '')); ?>
                    <div class="review-slide">
                        <article class="review-card">
                            <div class="review-card-mark">“</div>
                            <p class="review-card-text"><?= htmlspecialchars(abt_excerpt($review_item->message, 230)) ?></p>
                            <div class="review-card-author">
                                <div class="review-card-avatar">
                                    <?php if ($review_image !== ''): ?>
                                        <img src="<?= $review_image ?>" alt="<?= htmlspecialchars($review_item->guest ?? 'Traveler') ?>" loading="lazy">
                                    <?php else: ?>
                                        <?= abt_initials($review_item->guest ?? '') ?>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <strong><?= htmlspecialchars($review_item->guest ?? 'Traveler') ?></strong>
                                    <small><?= trim((string) ($review_item->title ?? '')) !== '' ? htmlspecialchars($review_item->title) : 'Verified traveler' ?></small>
                                </div>
                                <i class="fa-solid fa-quote-right"></i>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const section = document.getElementById('reviews');
        const $slider = $(section).find('.reviews-slider');
        if (!$slider.length) {
            return;
        }
        $slider.slick({
            slidesToShow: 3,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 5500,
            speed: 600,
            arrows: true,
            dots: true,
            rows: 0,
            prevArrow: $(section).find('.reviews-prev'),
            nextArrow: $(section).find('.reviews-next'),
            responsive: [
                { breakpoint: 992, settings: { slidesToShow: 2 } },
                { breakpoint: 768, settings: { slidesToShow: 1 } }
            ]
        });
    });
</script>
