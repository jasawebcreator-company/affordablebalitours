<?php
$page_hero_result = isset($data->result) && is_object($data->result) ? $data->result : null;
$page_hero_title = $page_hero_result && !empty($page_hero_result->title) ? $page_hero_result->title : '';
$page_hero_default_image = 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1800&q=80';
$page_hero = array_merge([
    'kicker' => 'Affordable Bali Tours',
    'title' => $page_hero_title,
    'accent' => '',
    'desc' => '',
    'image' => '',
], isset($page_hero) ? (array) $page_hero : []);
if (trim((string) $page_hero['image']) === '') {
    $page_hero['image'] = $page_hero_result && !empty($page_hero_result->img_cover_url) ? $page_hero_result->img_cover_url : $page_hero_default_image;
}
if (!isset($page_hero['breadcrumb'])) {
    $page_hero['breadcrumb'] = [
        ['label' => 'Home', 'link' => base_url()],
        ['label' => trim(strip_tags($page_hero['title'] . ' ' . $page_hero['accent'])), 'link' => ''],
    ];
}
$page_hero = json_decode(json_encode($page_hero));
?>

<style>
    .page-hero {
        position: relative;
        isolation: isolate;
        display: flex;
        align-items: center;
        min-height: 440px;
        overflow: hidden;
        background: #1b2a2f;
        color: var(--white);

        @media (max-width: 767.98px) {
            min-height: 380px;
        }

        & .page-hero-bg {
            position: absolute;
            inset: 0;
            z-index: -2;

            & img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                object-position: center;
            }
        }

        & .page-hero-overlay {
            position: absolute;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            background:
                linear-gradient(90deg, rgba(12, 20, 24, .8) 0%, rgba(12, 20, 24, .58) 50%, rgba(12, 20, 24, .3) 100%),
                linear-gradient(0deg, rgba(12, 20, 24, .45) 0%, transparent 45%);

            @media (max-width: 767.98px) {
                background: linear-gradient(90deg, rgba(12, 20, 24, .78), rgba(12, 20, 24, .62));
            }
        }

        & .page-hero-content {
            width: 100%;
            padding-top: 80px;
            padding-bottom: 80px;

            @media (max-width: 767.98px) {
                padding-top: 60px;
                padding-bottom: 60px;
            }
        }

        & .page-hero-inner {
            max-width: 720px;
        }

        & .page-hero-kicker {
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
        }

        & h1 {
            margin: 20px 0 18px;
            font-size: clamp(2.3rem, 3.6vw, 3.4rem);
            font-weight: 650;
            line-height: 1.06;
            letter-spacing: -.055em;
            color: var(--white);
            text-shadow: 0 4px 30px rgba(0, 0, 0, .25);

            & em {
                font-family: var(--serif);
                font-style: italic;
                font-weight: 400;
                letter-spacing: -.05em;
                color: #ff9aa1;
            }
        }

        & .page-hero-desc {
            max-width: 580px;
            margin-bottom: 26px;
            font-size: 15px;
            line-height: 1.9;
            color: rgba(255, 255, 255, .86);

            @media (max-width: 767.98px) {
                font-size: 14px;
            }
        }

        & .page-hero-breadcrumb {
            display: inline-flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 0;
            padding: 9px 16px;
            border: 1px solid rgba(255, 255, 255, .22);
            border-radius: 30px;
            background: rgba(255, 255, 255, .08);
            backdrop-filter: blur(8px);
            list-style: none;
            font-size: 12px;
            font-weight: 600;
            color: rgba(255, 255, 255, .75);

            & li + li::before {
                content: "/";
                margin-right: 8px;
                color: rgba(255, 255, 255, .4);
            }

            & a {
                color: rgba(255, 255, 255, .8);

                &:hover {
                    color: var(--coral-soft);
                }
            }

            & span {
                color: var(--white);
            }
        }
    }

    .page-hero-bar {
        height: 5px;
        background: linear-gradient(90deg, var(--coral) 0%, #fba9a9 32%, var(--sand) 100%);
    }
</style>

<section class="page-hero" id="page-hero">
    <div class="page-hero-bg" data-page-hero-bg>
        <img src="<?= $page_hero->image ?>" alt="<?= htmlspecialchars(abt_plain($page_hero->title . ' ' . $page_hero->accent)) ?>">
    </div>
    <div class="page-hero-overlay" aria-hidden="true"></div>
    <div class="container-global page-hero-content">
        <div class="page-hero-inner">
            <div class="page-hero-kicker" data-page-hero-anim><span></span> <?= $page_hero->kicker ?></div>
            <h1 data-page-hero-anim><?= $page_hero->title ?><?php if (!empty($page_hero->accent)): ?> <em><?= $page_hero->accent ?></em><?php endif; ?></h1>
            <?php if (!empty($page_hero->desc)): ?>
                <p class="page-hero-desc" data-page-hero-anim><?= $page_hero->desc ?></p>
            <?php endif; ?>
            <ol class="page-hero-breadcrumb" data-page-hero-anim>
                <?php foreach ($page_hero->breadcrumb as $crumb): ?>
                    <li>
                        <?php if (!empty($crumb->link)): ?>
                            <a href="<?= $crumb->link ?>"><?= $crumb->label ?></a>
                        <?php else: ?>
                            <span><?= $crumb->label ?></span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </div>
</section>
<div class="page-hero-bar" aria-hidden="true"></div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const { animate, stagger } = Motion;
        const ease = [0.22, 1, 0.36, 1];
        const hero = document.getElementById('page-hero');
        animate(hero.querySelector('[data-page-hero-bg]'), { opacity: [0, 1], scale: [1.08, 1] }, { duration: 1.4, ease: ease });
        animate(hero.querySelectorAll('[data-page-hero-anim]'), { opacity: [0, 1], y: [30, 0] }, { duration: 0.85, delay: stagger(0.1, { startDelay: 0.2 }), ease: ease });
    });
</script>
