<?php
$why = json_decode(json_encode([
    'image' => 'https://jwc.gotra-resources.my.id/web-upload/1747989830-23-05-2025-VZLsl4F7eNQWDutUykC2Sr53OAMgjHPE.webp',
    'image_alt' => 'Tropical rice terraces in Ubud, Bali',
    'sticker' => ['title' => 'Good trips are personal.', 'text' => 'Made for your pace, your interests and your moments.'],
    'eyebrow' => 'Why Choose Us',
    'title' => 'More than a tour.<br><em>Your kind of Bali.</em>',
    'desc' => 'We believe the best Bali memories begin with a journey that feels right for you. Enjoy the freedom of private travel, thoughtful planning and the insight of local drivers.',
    'features' => [
        ['icon' => 'fa-solid fa-signs-post', 'title' => 'Made Around You', 'text' => 'Shape the route, stops and experiences around the places that inspire you.'],
        ['icon' => 'fa-solid fa-hand-holding-heart', 'title' => 'Local Knowledge', 'text' => 'Explore with drivers and local guides who know Bali beyond the usual routes.'],
        ['icon' => 'fa-solid fa-car-side', 'title' => 'Private Comfort', 'text' => 'Travel in a private, air-conditioned vehicle suited to your group.'],
        ['icon' => 'fa-regular fa-comments', 'title' => 'Easy Planning', 'text' => 'Tell us your ideas. Our team can help organize a realistic travel plan.'],
    ],
]));
?>

<style>
    .why-section {
        background: var(--white);

        & .why-row {
            display: grid;
            grid-template-columns: 5fr 7fr;
            align-items: center;
            gap: 60px;

            @media (max-width: 991.98px) {
                grid-template-columns: 1fr;
                gap: 50px;
            }
        }

        & .why-image-wrap {
            position: relative;
            height: 562px;
            padding: 20px 45px 35px 0;

            & > img {
                position: relative;
                z-index: 1;
                width: 100%;
                height: 100%;
                border-radius: 190px 190px 18px 18px;
                object-fit: cover;
                object-position: 47% center;
            }

            @media (max-width: 991.98px) {
                width: 100%;
                max-width: 520px;
                height: 510px;
                margin: auto;
                padding-right: 40px;
            }

            @media (max-width: 767.98px) {
                height: 475px;
            }

            @media (max-width: 575.98px) {
                height: 425px;
                padding: 16px 36px 32px 0;
            }
        }

        & .why-arch {
            position: absolute;
            inset: 0 25px 12px 15px;
            z-index: 0;
            border: 1px solid #efb2ae;
            border-radius: 220px 220px 20px 20px;
        }

        & .why-sticker {
            position: absolute;
            right: 5px;
            bottom: 74px;
            z-index: 3;
            width: 233px;
            padding: 19px 20px;
            border-radius: 13px;
            background: var(--white);
            box-shadow: 0 18px 50px rgba(25, 38, 39, .14);

            & > span {
                display: grid;
                place-items: center;
                width: 40px;
                height: 40px;
                margin-bottom: 10px;
                border-radius: 11px;
                background: var(--coral-pale);
                font-size: 18px;
                color: var(--coral-strong);
            }

            & strong {
                display: block;
                font-family: var(--display);
                font-size: 17px;
                line-height: 1.2;
            }

            & small {
                display: block;
                margin-top: 7px;
                font-size: 10px;
                line-height: 1.65;
                color: #778186;
            }

            @media (max-width: 575.98px) {
                right: 0;
                bottom: 65px;
                width: 195px;
                padding: 13px;

                & strong {
                    font-size: 15px;
                }
            }
        }

        & .section-title {
            font-size: clamp(1.9rem, 3vw, 2.8rem);
        }

        & .why-features {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;

            @media (max-width: 575.98px) {
                gap: 10px;
            }
        }

        & .why-feature {
            height: 100%;
            padding: 21px;
            border: 1px solid var(--line);
            border-radius: 13px;
            transition: border-color .2s ease;

            &:hover {
                border-color: #f3bdc1;
            }

            & h3 {
                margin: 0 0 8px;
                font-size: 17px;
            }

            & p {
                margin: 0;
                font-size: 12px;
                line-height: 1.8;
                color: #707b81;
            }

            @media (max-width: 575.98px) {
                padding: 15px;

                & h3 {
                    font-size: 14px;
                }

                & p {
                    font-size: 11px;
                }
            }
        }

        & .why-feature-icon {
            display: grid;
            place-items: center;
            width: 43px;
            height: 43px;
            margin-bottom: 15px;
            border-radius: 11px;
            background: var(--coral-pale);
            font-size: 18px;
            color: var(--coral-strong);
        }
    }
</style>

<section class="section-space why-section" id="why-us" data-reveal-section>
    <div class="container-global why-row">
        <div class="why-image-wrap" data-why-image>
            <img src="<?= $why->image ?>" alt="<?= $why->image_alt ?>" loading="lazy">
            <div class="why-sticker" data-why-sticker>
                <span><i class="fa-regular fa-compass"></i></span>
                <strong><?= $why->sticker->title ?></strong>
                <small><?= $why->sticker->text ?></small>
            </div>
            <div class="why-arch" aria-hidden="true"></div>
        </div>
        <div>
            <span class="eyebrow" data-reveal><span class="dot"></span> <?= $why->eyebrow ?></span>
            <h2 class="section-title" data-reveal><?= $why->title ?></h2>
            <p class="section-lead" data-reveal><?= $why->desc ?></p>
            <div class="why-features">
                <?php foreach ($why->features as $feature): ?>
                    <div class="why-feature" data-reveal-card data-hover-lift>
                        <div class="why-feature-icon"><i class="<?= $feature->icon ?>"></i></div>
                        <h3><?= $feature->title ?></h3>
                        <p><?= $feature->text ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const { animate, inView } = Motion;
        const ease = [0.22, 1, 0.36, 1];
        const section = document.getElementById('why-us');
        const image = section.querySelector('[data-why-image]');
        const sticker = section.querySelector('[data-why-sticker]');
        image.style.opacity = 0;
        inView(section, function () {
            animate(image, { opacity: [0, 1], x: [-50, 0] }, { duration: 1, ease: ease });
            animate(sticker, { opacity: [0, 1], y: [30, 0], scale: [0.92, 1] }, { duration: 0.8, delay: 0.45, ease: ease });
        }, { amount: 0.15 });
    });
</script>
