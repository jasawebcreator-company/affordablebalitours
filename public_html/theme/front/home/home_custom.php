<?php
$custom = json_decode(json_encode([
    'image' => base_url('assets/front/img/abt/custom-bali-photo.webp'),
    'image_alt' => 'Couple discovering a scenic Balinese temple garden',
    'tag' => 'Explore Bali Your Way',
    'eyebrow' => 'Custom Bali Trip',
    'title' => 'Already Have Places in Mind?<br>Build Your Own Bali Tour',
    'desc' => "Tell us where you want to go, what you want to experience, and how much time you have. We'll help arrange a private trip that follows your plan and travel pace.",
    'steps' => [
        ['title' => 'Tell Us Your Plan', 'text' => 'Share destinations, activities, hotel location, and travel date.'],
        ['title' => 'We Arrange Your Route', 'text' => 'We organize a practical itinerary based on your travel plan.'],
        ['title' => 'Explore Bali Your Way', 'text' => 'Travel privately with your local Bali driver.'],
    ],
    'button' => ['label' => 'Plan My Custom Tour', 'link' => abt_wa_link($data, 'Hello ' . abt_brand($data) . "! I would like to plan a Custom Bali Tour.\n\nTravel date:\nNumber of guests:\nTrip duration:\nPickup location:\nPlaces I would love to visit:\n\nCould you suggest an itinerary and send me a personalized quote? Thank you!")],
    'note' => 'Design a tour that fits your journey.',
]));
?>

<style>
    .custom-showcase {
        display: grid;
        grid-template-columns: 41% 59%;
        min-height: 690px;
        overflow: hidden;
        background: var(--aqua-soft);

        &:hover .custom-visual > img {
            transform: scale(1.035);
        }

        @media (max-width: 991.98px) {
            grid-template-columns: 1fr;
        }

        & .custom-visual {
            position: relative;
            min-height: 690px;
            overflow: hidden;
            background: #50645d;

            & > img {
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
                object-position: 48% center;
                transition: transform .6s ease;
            }

            &::after {
                content: "";
                position: absolute;
                inset: 0;
                background: linear-gradient(0deg, rgba(7, 28, 28, .36), transparent 28%);
            }

            @media (max-width: 991.98px) {
                min-height: 430px;
            }

            @media (max-width: 767.98px) {
                min-height: 390px;
            }

            @media (max-width: 575.98px) {
                min-height: 310px;
            }
        }

        & .custom-tag {
            position: absolute;
            left: 36px;
            bottom: 34px;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .16em;
            text-transform: uppercase;
            color: var(--white);
            text-shadow: 0 2px 10px rgba(0, 0, 0, .45);

            & i {
                font-size: 13px;
            }

            @media (max-width: 575.98px) {
                left: 22px;
                bottom: 21px;
            }
        }

        & .custom-info {
            display: flex;
            align-items: center;
            padding: 65px clamp(30px, 5.8vw, 112px) 63px;
            background: var(--aqua-soft);

            @media (max-width: 1199.98px) {
                padding: 65px 48px;
            }

            @media (max-width: 991.98px) {
                padding: 72px 7vw;
            }

            @media (max-width: 575.98px) {
                padding: 54px 22px 60px;
            }
        }

        & .custom-inner {
            width: 100%;
            max-width: 915px;
            margin: auto;
        }

        & .custom-eyebrow {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 28px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .21em;
            text-transform: uppercase;
            color: #e4545f;

            & span {
                width: 39px;
                height: 2px;
                background: var(--coral);
            }
        }

        & h2 {
            margin: 0 0 28px;
            font-size: clamp(1.9rem, 2.9vw, 2.8rem);
            font-weight: 650;
            line-height: 1.08;
            letter-spacing: -.053em;
            color: var(--ink-navy);

            @media (max-width: 1199.98px) {
                font-size: clamp(1.9rem, 3.2vw, 2.6rem);
            }

            @media (max-width: 575.98px) {
                font-size: clamp(1.8rem, 7.5vw, 2.1rem);
            }
        }

        & .custom-desc {
            max-width: 800px;
            margin-bottom: 40px;
            font-size: 15px;
            line-height: 1.85;
            color: #637f8b;

            @media (max-width: 767.98px) {
                font-size: 14px;
            }
        }

        & .custom-steps {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-bottom: 32px;

            @media (max-width: 575.98px) {
                grid-template-columns: 1fr;
                gap: 21px;
            }
        }

        & .custom-step-number {
            display: grid;
            place-items: center;
            width: 40px;
            height: 40px;
            margin-bottom: 21px;
            border-radius: 50%;
            background: var(--teal);
            box-shadow: 0 7px 22px rgba(17, 158, 170, .15);
            font-size: 14px;
            font-weight: 800;
            color: var(--white);

            @media (max-width: 575.98px) {
                width: 34px;
                height: 34px;
                margin-bottom: 7px;
                font-size: 12px;
            }
        }

        & h3 {
            margin: 0 0 8px;
            font-size: clamp(17px, 1.25vw, 20px);
            line-height: 1.3;
            letter-spacing: -.025em;
            color: var(--ink-navy);
        }

        & .custom-steps p {
            margin: 0;
            font-size: 13px;
            line-height: 1.9;
            color: #66818b;
        }

        & .custom-action {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 18px;

            & .btn-abt {
                border-radius: 7px;

                @media (max-width: 575.98px) {
                    width: 100%;
                }
            }
        }

        & .custom-note {
            font-size: 11px;
            font-weight: 600;
            color: #76939d;
        }
    }
</style>

<section class="custom-showcase" id="custom-tour" aria-labelledby="customTitle" data-reveal-section>
    <div class="custom-visual" data-custom-visual>
        <img src="<?= $custom->image ?>" alt="<?= $custom->image_alt ?>" loading="lazy">
        <div class="custom-tag"><i class="fa-solid fa-location-dot"></i> <?= $custom->tag ?></div>
    </div>
    <div class="custom-info">
        <div class="custom-inner">
            <div class="custom-eyebrow" data-reveal><span></span> <?= $custom->eyebrow ?></div>
            <h2 id="customTitle" data-reveal><?= $custom->title ?></h2>
            <p class="custom-desc" data-reveal><?= $custom->desc ?></p>
            <div class="custom-steps">
                <?php foreach ($custom->steps as $step_index => $step): ?>
                    <div data-reveal-card>
                        <div class="custom-step-number"><?= $step_index + 1 ?></div>
                        <h3><?= $step->title ?></h3>
                        <p><?= $step->text ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="custom-action" data-reveal>
                <a class="btn-abt btn-coral is-large" href="<?= $custom->button->link ?>" target="_blank" rel="noopener"><?= $custom->button->label ?> <i class="fa-solid fa-arrow-right"></i></a>
                <span class="custom-note"><?= $custom->note ?></span>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const { animate, inView } = Motion;
        const section = document.getElementById('custom-tour');
        const visual = section.querySelector('[data-custom-visual]');
        visual.style.opacity = 0;
        inView(section, function () {
            animate(visual, { opacity: [0, 1], clipPath: ['inset(0 100% 0 0)', 'inset(0 0% 0 0)'] }, { duration: 1.2, ease: [0.22, 1, 0.36, 1] });
        }, { amount: 0.15 });
    });
</script>
