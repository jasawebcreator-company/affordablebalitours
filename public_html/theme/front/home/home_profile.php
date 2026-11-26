<?php
$profile_company = $data->company ?? (object) [];
$profile_name = trim(strip_tags((string) ($profile_company->company_name ?? '')));
$profile = json_decode(json_encode([
    'eyebrow' => 'About ' . abt_brand($data),
    'title' => $profile_name !== '' ? htmlspecialchars($profile_name) : 'More than a tour. <em>Your kind of Bali.</em>',
    'desc' => trim((string) ($profile_company->company_desc ?? '')),
    'image' => !empty($profile_company->company_image) ? $profile_company->company_image : 'https://jwc.gotra-resources.my.id/web-upload/1747989830-23-05-2025-VZLsl4F7eNQWDutUykC2Sr53OAMgjHPE.webp',
    'sticker' => ['title' => 'Your Bali, Your Way.', 'text' => 'Private journeys planned around your pace and interests.'],
    'points' => [
        ['icon' => 'fa-solid fa-route', 'title' => 'Custom itineraries', 'text' => 'Routes shaped around the places you want to see.'],
        ['icon' => 'fa-solid fa-car-side', 'title' => 'Private transport', 'text' => 'Modern, air-conditioned vehicles with local drivers.'],
        ['icon' => 'fa-solid fa-hand-holding-heart', 'title' => 'Local team', 'text' => 'Based in Batubulan, Gianyar and ready to help you plan.'],
    ],
    'button' => ['label' => 'Plan My Trip', 'link' => abt_wa_link($data, 'Hello ' . abt_brand($data) . '! I would like to plan a private Bali tour.')],
]));
?>

<style>
    .profile-section {
        background: var(--white);

        & .profile-row {
            display: grid;
            grid-template-columns: 5fr 7fr;
            align-items: center;
            gap: 64px;

            @media (max-width: 991.98px) {
                grid-template-columns: 1fr;
                gap: 50px;
            }
        }

        & .profile-photo {
            position: relative;
            height: 560px;
            padding: 20px 45px 35px 0;

            & > img {
                position: relative;
                z-index: 1;
                width: 100%;
                height: 100%;
                border-radius: 190px 190px 18px 18px;
                object-fit: cover;
            }

            @media (max-width: 991.98px) {
                width: 100%;
                max-width: 520px;
                height: 500px;
                margin: auto;
            }

            @media (max-width: 575.98px) {
                height: 420px;
                padding: 16px 36px 32px 0;
            }
        }

        & .profile-arch {
            position: absolute;
            inset: 0 25px 12px 15px;
            border: 1px solid #efb2ae;
            border-radius: 220px 220px 20px 20px;
        }

        & .profile-sticker {
            position: absolute;
            right: 5px;
            bottom: 74px;
            z-index: 2;
            width: 230px;
            padding: 19px 20px;
            border-radius: 13px;
            background: var(--white);
            box-shadow: 0 18px 50px rgba(25, 38, 39, .14);

            & strong {
                display: block;
                font-family: var(--serif);
                font-size: 19px;
                font-style: italic;
                font-weight: 400;
                color: var(--coral-strong);
            }

            & small {
                display: block;
                margin-top: 6px;
                font-size: 11px;
                line-height: 1.65;
                color: #778186;
            }
        }

        & .section-title {
            font-size: clamp(1.9rem, 3vw, 2.8rem);
        }

        & .profile-desc {
            margin-bottom: 28px;

            & p {
                font-size: 14px;
                line-height: 1.95;
                color: #657179;
                text-align: left !important;
            }

            & strong {
                color: var(--ink);
            }
        }

        & .profile-points {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 30px;

            @media (max-width: 767.98px) {
                grid-template-columns: 1fr;
            }
        }

        & .profile-point {
            padding: 19px;
            border: 1px solid var(--line);
            border-radius: 13px;

            & i {
                display: grid;
                place-items: center;
                width: 40px;
                height: 40px;
                margin-bottom: 13px;
                border-radius: 11px;
                background: var(--coral-pale);
                font-size: 16px;
                color: var(--coral-strong);
            }

            & h3 {
                margin: 0 0 6px;
                font-size: 16px;
            }

            & p {
                margin: 0;
                font-size: 12px;
                line-height: 1.75;
                color: #707b81;
            }
        }
    }
</style>

<section class="section-space profile-section" id="profile" data-reveal-section>
    <div class="container-global profile-row">
        <div class="profile-photo" data-reveal>
            <img src="<?= $profile->image ?>" alt="<?= htmlspecialchars(abt_brand($data)) ?>" loading="lazy">
            <div class="profile-sticker">
                <strong><?= $profile->sticker->title ?></strong>
                <small><?= $profile->sticker->text ?></small>
            </div>
            <div class="profile-arch" aria-hidden="true"></div>
        </div>
        <div>
            <span class="eyebrow" data-reveal><span class="dot"></span> <?= $profile->eyebrow ?></span>
            <h2 class="section-title" data-reveal><?= $profile->title ?></h2>
            <?php if ($profile->desc !== ''): ?>
                <div class="profile-desc" data-reveal><?= $profile->desc ?></div>
            <?php endif; ?>
            <div class="profile-points">
                <?php foreach ($profile->points as $point): ?>
                    <div class="profile-point" data-reveal-card data-hover-lift>
                        <i class="<?= $point->icon ?>"></i>
                        <h3><?= $point->title ?></h3>
                        <p><?= $point->text ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
            <div data-reveal>
                <a class="btn-abt btn-coral is-large" href="<?= $profile->button->link ?>" target="_blank" rel="noopener"><?= $profile->button->label ?> <i class="fa-solid fa-arrow-right i-diag"></i></a>
            </div>
        </div>
    </div>
</section>
