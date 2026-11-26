<?php
$paralax = json_decode(json_encode([
    'image' => 'https://jwc.gotra-resources.my.id/web-upload/1761896431-product_image-31-10-2025-XOY1o50UBZjKwzWH.webp',
    'eyebrow' => 'Discover the real Bali',
    'title' => "Don't just visit Bali.<br><em>Make it your own.</em>",
    'desc' => 'Dreaming of hidden waterfalls, timeless temples, beautiful beaches or a little of everything? Your perfect trip starts with a conversation.',
    'button' => ['label' => 'Create My Custom Tour', 'link' => abt_wa_link($data, 'Hello ' . abt_brand($data) . '! I would like to create a custom Bali tour.')],
]));
?>

<style>
    .paralax-cta {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 465px;
        overflow: hidden;
        background-color: #2b3437;
        background-position: center 49%;
        background-size: cover;
        background-attachment: fixed;
        text-align: center;
        color: var(--white);

        @media (max-width: 991.98px) {
            background-attachment: scroll;
        }

        & .paralax-shade {
            position: absolute;
            inset: 0;
            background: rgba(15, 28, 31, .78);
        }

        & .paralax-content {
            position: relative;
            z-index: 1;
            padding: 92px 15px;
        }

        & h2 {
            margin: 21px 0 18px;
            font-size: clamp(2rem, 3.4vw, 3.2rem);
            line-height: 1.1;
            color: var(--white);

            & em {
                font-family: var(--serif);
                font-weight: 400;
                color: #ffa2a7;
            }

            @media (max-width: 575.98px) {
                font-size: 2.1rem;
            }
        }

        & p {
            max-width: 600px;
            margin: 0 auto 27px;
            font-size: 14px;
            line-height: 1.8;
            color: #e5ebea;
        }
    }
</style>

<section class="paralax-cta" id="book-now" style="background-image: url('<?= $paralax->image ?>');" data-reveal-section>
    <div class="paralax-shade"></div>
    <div class="container-global paralax-content">
        <span class="eyebrow is-light" data-reveal><span class="dot"></span> <?= $paralax->eyebrow ?></span>
        <h2 data-reveal><?= $paralax->title ?></h2>
        <p data-reveal><?= $paralax->desc ?></p>
        <div data-reveal>
            <a class="btn-abt btn-coral is-large" href="<?= $paralax->button->link ?>" target="_blank" rel="noopener"><?= $paralax->button->label ?> <i class="fa-solid fa-arrow-right i-diag"></i></a>
        </div>
    </div>
</section>
