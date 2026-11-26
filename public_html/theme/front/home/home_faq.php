<?php
$faq = json_decode(json_encode([
    'eyebrow' => 'Frequently Asked Questions',
    'title' => 'Good to know <em>before you go.</em>',
    'desc' => 'A few answers to help you start planning a Bali experience that fits you.',
    'button' => ['label' => 'Ask Us on WhatsApp', 'link' => abt_wa_link($data, 'Hello ' . abt_brand($data) . ', I have a question about a private Bali tour.')],
    'items' => abt_faqs(),
]));
?>

<style>
    .faq-section {
        background: var(--white);

        & .faq-row {
            display: grid;
            grid-template-columns: 5fr 7fr;
            gap: 60px;

            @media (max-width: 991.98px) {
                grid-template-columns: 1fr;
                gap: 32px;
            }
        }

        & .section-title {
            max-width: 440px;
        }

        & .faq-list {
            border-top: 1px solid #ebe8e4;
        }

        & .faq-item {
            border-bottom: 1px solid #ebe8e4;

            & summary {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 20px;
                padding: 22px 4px 22px 2px;
                list-style: none;
                cursor: pointer;
                font-family: var(--display);
                font-size: 16px;
                font-weight: 600;
                line-height: 1.5;
                letter-spacing: -.02em;
                color: var(--ink);
                transition: color .2s ease;

                &::-webkit-details-marker {
                    display: none;
                }

                &::after {
                    content: "+";
                    flex: 0 0 auto;
                    font-size: 24px;
                    font-weight: 400;
                    line-height: 1;
                    color: var(--coral);
                }

                &:hover {
                    color: var(--coral-strong);
                }

                @media (max-width: 575.98px) {
                    font-size: 14px;
                }
            }

            &[open] summary {
                color: var(--coral-strong);

                &::after {
                    content: "−";
                }
            }

            & .faq-answer {
                padding: 0 32px 20px 2px;
                font-size: 13px;
                line-height: 1.9;
                color: #647178;
            }
        }
    }
</style>

<section class="section-space faq-section" id="faq" data-reveal-section>
    <div class="container-global faq-row">
        <div>
            <span class="eyebrow" data-reveal><span class="dot"></span> <?= $faq->eyebrow ?></span>
            <h2 class="section-title" data-reveal><?= $faq->title ?></h2>
            <p class="section-lead" data-reveal><?= $faq->desc ?></p>
            <div data-reveal>
                <a class="btn-abt btn-dark" href="<?= $faq->button->link ?>" target="_blank" rel="noopener"><?= $faq->button->label ?> <i class="fa-solid fa-arrow-right i-diag"></i></a>
            </div>
        </div>
        <div class="faq-list" data-faq-list>
            <?php foreach ($faq->items as $faq_index => $faq_item): ?>
                <details class="faq-item" data-reveal-card <?= $faq_index === 0 ? 'open' : '' ?>>
                    <summary><?= $faq_item->question ?></summary>
                    <div class="faq-answer"><?= $faq_item->answer ?></div>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const list = document.querySelector('#faq [data-faq-list]');
        if (!list) {
            return;
        }
        const items = Array.from(list.querySelectorAll('details'));
        items.forEach(function (detail) {
            detail.addEventListener('toggle', function () {
                if (!detail.open) {
                    return;
                }
                items.forEach(function (other) {
                    if (other !== detail) {
                        other.open = false;
                    }
                });
                const answer = detail.querySelector('.faq-answer');
                if (window.Motion && answer) {
                    Motion.animate(answer, { opacity: [0, 1], y: [-8, 0] }, { duration: 0.35 });
                }
            });
        });
    });
</script>
