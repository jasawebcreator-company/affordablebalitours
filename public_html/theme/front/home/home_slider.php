<?php
$hero_slides = [];
$hero_raw = isset($item->data) ? (array) $item->data : [];
foreach ($hero_raw as $hero_row) {
    if (!is_object($hero_row)) {
        continue;
    }
    $hero_slides[] = $hero_row;
}
$hero_first = $hero_slides[0] ?? (object) [];
$hero_images = [];
foreach ($hero_slides as $hero_row) {
    if (!empty($hero_row->img)) {
        $hero_images[] = ['src' => $hero_row->img, 'alt' => abt_plain($hero_row->title ?? '') ?: 'Bali destination'];
    }
}
if (empty($hero_images)) {
    $hero_images = [
        ['src' => base_url('assets/front/img/abt/hero-bali-1.webp'), 'alt' => 'Travelers exploring a beautiful Balinese temple garden'],
        ['src' => base_url('assets/front/img/abt/hero-bali-2.webp'), 'alt' => 'A Balinese temple surrounded by lush tropical greenery'],
        ['src' => base_url('assets/front/img/abt/hero-bali-3.webp'), 'alt' => 'Lush landscaped gardens in Bali'],
    ];
}
$hero_brand = abt_brand($data);
$hero_cta_link = trim((string) ($hero_first->url ?? ''));
$hero = json_decode(json_encode([
    'kicker' => 'Private journeys, made personal',
    'title' => abt_heading_break($hero_first->title ?? '', 'Custom Bali Tours,|Designed Around You.'),
    'text' => trim((string) ($hero_first->text ?? '')) !== '' ? $hero_first->text : 'No fixed schedules. No one-size-fits-all adventures. Just your kind of Bali, from iconic temples and hidden waterfalls to meaningful local experiences.',
    'primary' => [
        'label' => trim((string) ($hero_first->text_url ?? '')) !== '' ? $hero_first->text_url : 'Plan My Custom Tour',
        'link' => $hero_cta_link !== '' ? $hero_cta_link : abt_wa_link($data, 'Hello ' . $hero_brand . '! I would like to plan a custom Bali tour.'),
    ],
    'secondary' => ['label' => 'Explore Our Tours', 'link' => base_url(ROUTE_PRODUCT . 'all')],
    'trust' => ['Private experiences', 'Local drivers', 'Flexible itineraries'],
    'vertical' => 'Discover Bali differently',
    'explore' => 'Explore the island',
    'images' => $hero_images,
]));
$hero_total = count($hero->images);
$hero_primary_external = strpos($hero->primary->link, 'wa.me') !== false;
?>

<style>
    .hero-cover {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        padding-top: 122px;

        @media (max-width: 1199.98px) {
            padding-top: 110px;
        }

        @media (max-width: 991.98px) {
            padding-top: 72px;
        }
        background: #1b2a2f;
        color: var(--white);

        & .hero-slides {
            position: absolute;
            inset: 0;
            z-index: -2;

            & .slick-list,
            & .slick-track,
            & .hero-slide {
                height: 100%;
            }

            & .hero-slide img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                object-position: center;
                filter: saturate(1.05);
                transform: scale(1.06);
                transition: transform 7s ease;
            }

            & .slick-current .hero-slide img,
            & .hero-slide.is-static img {
                transform: scale(1);
            }
        }

        & .hero-overlay {
            position: absolute;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            background:
                linear-gradient(90deg, rgba(12, 20, 24, .78) 0%, rgba(12, 20, 24, .58) 42%, rgba(12, 20, 24, .28) 100%),
                linear-gradient(0deg, rgba(12, 20, 24, .55) 0%, transparent 38%);

            @media (max-width: 767.98px) {
                background:
                    linear-gradient(90deg, rgba(12, 20, 24, .78), rgba(12, 20, 24, .62)),
                    linear-gradient(0deg, rgba(12, 20, 24, .5), transparent 45%);
            }
        }

        & .hero-inner {
            position: relative;
            display: flex;
            align-items: center;
            min-height: 720px;
            padding-top: 90px;
            padding-bottom: 130px;

            @media (max-width: 991.98px) {
                min-height: 660px;
            }

            @media (max-width: 767.98px) {
                min-height: 640px;
                padding-top: 64px;
                padding-bottom: 120px;
            }
        }

        & .hero-copy {
            max-width: 760px;
        }

        & .hero-kicker {
            display: flex;
            align-items: center;
            gap: 16px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .2em;
            text-transform: uppercase;
            color: #ffa6ab;

            & span {
                width: 31px;
                height: 1px;
                background: var(--coral-soft);
            }

            @media (max-width: 575.98px) {
                font-size: 9px;
                letter-spacing: .14em;
            }
        }

        & h1 {
            margin: 25px 0 27px;
            font-size: clamp(2.8rem, 4.4vw, 4.2rem);
            font-weight: 650;
            line-height: 1.03;
            letter-spacing: -.065em;
            color: var(--white);
            text-shadow: 0 4px 30px rgba(0, 0, 0, .25);

            & em {
                font-family: var(--serif);
                font-style: italic;
                font-weight: 400;
                letter-spacing: -.058em;
                color: #ff9aa1;
            }

            @media (max-width: 991.98px) {
                font-size: clamp(2.6rem, 5.4vw, 3.6rem);
            }

            @media (max-width: 767.98px) {
                font-size: clamp(2.4rem, 7vw, 3.1rem);
            }

            @media (max-width: 575.98px) {
                font-size: clamp(2.2rem, 9vw, 2.7rem);
            }
        }

        & .hero-lede {
            max-width: 580px;
            margin-bottom: 32px;
            font-size: 16px;
            line-height: 1.9;
            color: rgba(255, 255, 255, .86);

            @media (max-width: 767.98px) {
                font-size: 14px;
            }
        }

        & .hero-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;

            @media (max-width: 575.98px) {
                display: grid;
                grid-template-columns: 1fr;

                & .btn-abt {
                    width: 100%;
                }
            }
        }

        & .btn-glass {
            background: rgba(255, 255, 255, .1);
            border-color: rgba(255, 255, 255, .45);
            backdrop-filter: blur(12px);
            color: var(--white);

            &:hover {
                background: rgba(255, 255, 255, .22);
                border-color: var(--white);
                color: var(--white);
            }
        }

        & .hero-trust {
            display: flex;
            flex-wrap: wrap;
            gap: 14px 22px;
            margin-top: 38px;
            font-size: 12px;
            font-weight: 600;
            color: #f0eee8;

            & span {
                display: inline-flex;
                align-items: center;
                gap: 8px;
            }

            & i {
                color: var(--coral-soft);
            }

            @media (max-width: 575.98px) {
                margin-top: 26px;
                gap: 10px 15px;
                font-size: 11px;
            }
        }

        & .hero-bottom {
            position: absolute;
            left: 15px;
            right: 15px;
            bottom: 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 22px;

            @media (max-width: 575.98px) {
                left: 20px;
                right: 20px;
                bottom: 24px;
            }
        }

        & .hero-vertical {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, .78);

            & span {
                width: 66px;
                height: 1px;
                background: rgba(255, 255, 255, .45);
            }

            @media (max-width: 767.98px) {
                display: none;
            }
        }

        & .hero-nav {
            display: flex;
            align-items: center;
            gap: 22px;
            margin-left: auto;
        }

        & .hero-pagination {
            display: flex;
            align-items: center;
            gap: 14px;
            font-family: var(--display);
            font-size: 15px;
            font-weight: 700;

            & span:last-child {
                opacity: .65;
            }

            & .hero-pagination-line {
                width: 45px;
                height: 1px;
                background: rgba(255, 255, 255, .7);

                @media (max-width: 575.98px) {
                    width: 25px;
                }
            }
        }

        & .hero-controls {
            display: flex;
            align-items: center;
            gap: 8px;

            & .hero-small-label {
                margin-right: 10px;
                font-size: 10px;
                font-weight: 700;
                letter-spacing: .12em;
                text-transform: uppercase;

                @media (max-width: 767.98px) {
                    display: none;
                }
            }
        }

        & .hero-arrow {
            display: grid;
            place-items: center;
            width: 46px;
            height: 46px;
            border: 1px solid rgba(255, 255, 255, .6);
            border-radius: 50%;
            background: rgba(255, 255, 255, .1);
            backdrop-filter: blur(6px);
            color: var(--white);
            transition: background .25s ease, border-color .25s ease;

            &:hover {
                background: var(--coral);
                border-color: var(--coral);
            }

            @media (max-width: 575.98px) {
                width: 38px;
                height: 38px;
            }
        }
    }

    .hero-accent-bar {
        height: 5px;
        background: linear-gradient(90deg, var(--coral) 0%, #fba9a9 32%, var(--sand) 100%);
    }
</style>

<section class="hero-cover" id="home" aria-label="Custom private Bali tours">
    <div class="hero-slides" data-hero-slides>
        <?php foreach ($hero->images as $hero_index => $hero_image): ?>
            <div class="hero-slide <?= $hero_total < 2 ? 'is-static' : '' ?>">
                <img src="<?= $hero_image->src ?>" alt="<?= htmlspecialchars($hero_image->alt) ?>" <?= $hero_index === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="hero-overlay" aria-hidden="true"></div>
    <div class="container-global hero-inner">
        <div class="hero-copy">
            <div class="hero-kicker" data-hero-anim><span></span> <?= $hero->kicker ?></div>
            <h1 data-hero-anim><?= $hero->title ?></h1>
            <p class="hero-lede" data-hero-anim><?= $hero->text ?></p>
            <div class="hero-buttons" data-hero-anim>
                <a class="btn-abt btn-coral is-large" href="<?= $hero->primary->link ?>" <?= $hero_primary_external ? 'target="_blank" rel="noopener"' : '' ?>><?= $hero->primary->label ?> <i class="fa-solid fa-arrow-right i-diag"></i></a>
                <a class="btn-abt btn-glass is-large" href="<?= $hero->secondary->link ?>"><?= $hero->secondary->label ?> <i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <div class="hero-trust" data-hero-anim>
                <?php foreach ($hero->trust as $trust): ?>
                    <span><i class="fa-solid fa-circle-check"></i> <?= $trust ?></span>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="hero-bottom" data-hero-fade>
            <span class="hero-vertical"><?= $hero->vertical ?> <span></span></span>
            <div class="hero-nav">
                <div class="hero-pagination" aria-live="polite"><span class="hero-current">01</span><span class="hero-pagination-line"></span><span><?= str_pad($hero_total, 2, '0', STR_PAD_LEFT) ?></span></div>
                <?php if ($hero_total > 1): ?>
                    <div class="hero-controls">
                        <span class="hero-small-label"><?= $hero->explore ?></span>
                        <button type="button" class="hero-arrow hero-prev" aria-label="Previous destination"><i class="fa-solid fa-arrow-left"></i></button>
                        <button type="button" class="hero-arrow hero-next" aria-label="Next destination"><i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<div class="hero-accent-bar" aria-hidden="true"></div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const { animate, stagger, hover } = Motion;
        const ease = [0.22, 1, 0.36, 1];
        const section = document.getElementById('home');
        const $slides = $(section).find('[data-hero-slides]');
        const current = section.querySelector('.hero-current');

        if ($slides.children().length > 1) {
            $slides.slick({
                fade: true,
                autoplay: true,
                autoplaySpeed: 6000,
                speed: 1000,
                arrows: true,
                dots: false,
                rows: 0,
                pauseOnHover: false,
                prevArrow: $(section).find('.hero-prev'),
                nextArrow: $(section).find('.hero-next')
            });
            $slides.on('afterChange', function (event, slick, index) {
                current.textContent = String(index + 1).padStart(2, '0');
            });
        }

        animate(section.querySelector('[data-hero-slides]'), { opacity: [0, 1], scale: [1.05, 1] }, { duration: 1.4, ease: ease });
        animate(section.querySelectorAll('[data-hero-anim]'), { opacity: [0, 1], y: [34, 0] }, { duration: 0.9, delay: stagger(0.1, { startDelay: 0.25 }), ease: ease });
        animate(section.querySelectorAll('[data-hero-fade]'), { opacity: [0, 1] }, { duration: 1, delay: 0.8 });

        hover(section.querySelectorAll('.hero-buttons .btn-abt'), function (el) {
            animate(el, { y: -3 }, { type: 'spring', stiffness: 380, damping: 22 });
            return function () {
                animate(el, { y: 0 }, { type: 'spring', stiffness: 380, damping: 22 });
            };
        });
    });
</script>
