<?php
$custom_page_brand = abt_brand($data);
$custom_page_image = !empty($data->result->img_cover_url) ? $data->result->img_cover_url : base_url('assets/front/img/abt/custom-bali-photo.webp');
$custom_page = json_decode(json_encode([
    'top' => [
        'eyebrow' => 'Custom Bali Trip',
        'title' => 'Build Your Own <em>Bali Tour.</em>',
        'lead' => "Already have places in mind? Tell us where you want to go, what you want to experience, and how much time you have. We'll help arrange a private trip that follows your plan and travel pace.",
        'features' => ['Private trip', 'Flexible itinerary', 'Local Bali driver'],
        'button' => 'Request My Custom Tour',
        'note' => 'Personalized quote based on your route, travel date and group size.',
        'image' => $custom_page_image,
        'sticker' => 'Your destinations. Your schedule. Your Bali.',
    ],
    'steps' => [
        'eyebrow' => 'How It Works',
        'title' => 'Three simple steps to your own Bali adventure.',
        'desc' => "Start with your travel ideas. We'll help create a practical journey that feels like yours.",
        'items' => [
            ['title' => 'Tell Us Your Plan', 'text' => 'Share destinations, activities, hotel location, and travel date.'],
            ['title' => 'We Arrange Your Route', 'text' => 'We organize a practical itinerary based on your travel plan.'],
            ['title' => 'Explore Bali Your Way', 'text' => 'Travel privately with your local Bali driver.'],
        ],
    ],
    'experience' => [
        'eyebrow' => 'Create Your Own Experience',
        'title' => 'Choose the places that matter to you.',
        'desc' => 'Explore cultural landmarks, scenic landscapes, beautiful beaches, adventure activities or a combination of experiences. Your final itinerary can be discussed around your schedule and pickup location.',
        'tags' => ['Temples & Culture', 'Rice Terraces', 'Waterfalls', 'Beaches & Sunsets', 'Adventure Activities', 'Nusa Penida', 'Local Experiences'],
        'expect_title' => 'What to expect',
        'expect' => ['A route discussed around your requested destinations', 'Private travel arrangements for your group', 'Practical planning with a local Bali team', 'A quotation with agreed services and inclusions'],
        'notice' => 'Custom Tour has no fixed public price. The final itinerary, vehicle, entrance fees, meals, guide services and cancellation terms will be confirmed when you request a quote.',
    ],
    'form' => [
        'eyebrow' => 'Your Bali, Your Way',
        'title' => "Let's make your Bali trip yours.",
        'desc' => "Tell us about your travel date, group size and the places you want to see. We'll use your details to start planning a flexible itinerary with you.",
        'safe' => 'The form opens WhatsApp with your details. It does not place a booking or charge a payment.',
        'tag' => "Let's make it yours",
        'card_title' => 'Build your dream Bali trip.',
        'card_desc' => "Tell us what you have in mind and we'll help you plan it.",
        'guests' => ['1 guest', '2 guests', '3 guests', '4 guests', '5 guests', '6+ guests'],
        'durations' => ['Half day', '1 day', '2–3 days', '4–6 days', '7+ days', 'Not sure yet'],
        'interests' => [
            ['label' => 'Temples & Culture', 'icon' => 'fa-solid fa-place-of-worship'],
            ['label' => 'Nature & Waterfalls', 'icon' => 'fa-solid fa-tree'],
            ['label' => 'Beaches & Sunset', 'icon' => 'fa-solid fa-sun'],
            ['label' => 'Adventure', 'icon' => 'fa-solid fa-bolt'],
            ['label' => 'Food & Local Life', 'icon' => 'fa-solid fa-mug-hot'],
            ['label' => 'Nusa Penida', 'icon' => 'fa-solid fa-water'],
        ],
        'submit' => 'Send My Tour Request',
        'notice' => 'Opens WhatsApp with your trip details. No payment or reservation is made by submitting.',
    ],
]));
$custom_page_wa = abt_wa_number($data);
?>

<style>
    .custom-page {
        background: #fcfaf6;

        & em {
            font-family: var(--serif);
            font-style: italic;
            font-weight: 400;
            color: var(--coral);
        }

        & .custom-eyebrow-line {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .16em;
            text-transform: uppercase;
            color: var(--coral);

            &::before {
                content: "";
                width: 31px;
                height: 2px;
                background: var(--coral);
            }
        }

        & .custom-top {
            position: relative;
            isolation: isolate;
            display: flex;
            align-items: center;
            min-height: 640px;
            overflow: hidden;
            background: #1b2a2f;
            color: var(--white);

            @media (max-width: 767.98px) {
                min-height: 600px;
            }
        }

        & .custom-top-bg {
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

        & .custom-top-overlay {
            position: absolute;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            background:
                linear-gradient(90deg, rgba(12, 20, 24, .8) 0%, rgba(12, 20, 24, .58) 45%, rgba(12, 20, 24, .26) 100%),
                linear-gradient(0deg, rgba(12, 20, 24, .5) 0%, transparent 40%);

            @media (max-width: 767.98px) {
                background: linear-gradient(90deg, rgba(12, 20, 24, .8), rgba(12, 20, 24, .62));
            }
        }

        & .custom-top-row {
            position: relative;
            width: 100%;
            padding-top: 90px;
            padding-bottom: 110px;

            @media (max-width: 767.98px) {
                padding-top: 64px;
                padding-bottom: 96px;
            }
        }

        & .custom-top-copy {
            max-width: 720px;

            & .custom-eyebrow-line {
                color: #ffa6ab;

                &::before {
                    background: var(--coral-soft);
                }
            }
        }

        & .custom-title {
            margin: 0 0 25px;
            font-size: clamp(2.4rem, 4vw, 3.6rem);
            line-height: 1.04;
            letter-spacing: -.06em;
            color: var(--white);
            text-shadow: 0 4px 30px rgba(0, 0, 0, .25);

            & em {
                color: #ff9aa1;
            }
        }

        & .custom-lead {
            max-width: 600px;
            font-size: 16px;
            line-height: 1.9;
            color: rgba(255, 255, 255, .86);

            @media (max-width: 767.98px) {
                font-size: 15px;
            }
        }

        & .custom-features {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 24px 0 30px;

            & span {
                padding: 9px 13px;
                border: 1px solid rgba(255, 255, 255, .28);
                border-radius: 100px;
                background: rgba(255, 255, 255, .1);
                backdrop-filter: blur(8px);
                font-size: 11px;
                font-weight: 700;
                color: var(--white);
            }

            & i {
                margin-right: 6px;
                color: var(--coral-soft);
            }
        }

        & .custom-note {
            margin: 12px 0 0;
            font-size: 12px;
            color: rgba(255, 255, 255, .7);
        }

        & .custom-sticker {
            position: absolute;
            right: 15px;
            bottom: 32px;
            max-width: 300px;
            padding: 15px 19px;
            border: 1px solid rgba(255, 255, 255, .25);
            border-radius: 13px;
            background: rgba(255, 255, 255, .12);
            backdrop-filter: blur(12px);
            font-size: 13px;
            font-weight: 700;
            color: var(--white);

            & i {
                margin-right: 8px;
                color: var(--coral-soft);
            }

            @media (max-width: 767.98px) {
                left: 20px;
                right: 20px;
                bottom: 24px;
                max-width: none;
                font-size: 12px;
            }
        }

        & .custom-top-bar {
            height: 5px;
            background: linear-gradient(90deg, var(--coral) 0%, #fba9a9 32%, var(--sand) 100%);
        }

        & .custom-block {
            padding: 85px 0;
            background: var(--white);

            &.is-alt {
                background: #f0f7f6;
            }

            & h2 {
                margin: 0 0 23px;
                font-size: clamp(1.9rem, 3vw, 2.7rem);
                color: #162e3b;
            }

            & p {
                line-height: 1.95;
            }

            @media (max-width: 767.98px) {
                padding: 68px 0;
            }
        }

        & .custom-steps-row {
            display: grid;
            grid-template-columns: 4fr 8fr;
            gap: 48px;

            @media (max-width: 991.98px) {
                grid-template-columns: 1fr;
                gap: 32px;
            }
        }

        & .custom-steps {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;

            @media (max-width: 767.98px) {
                grid-template-columns: 1fr;
            }
        }

        & .custom-step {
            height: 100%;
            padding: 28px;
            border: 1px solid #e3eced;
            border-radius: 16px;
            background: var(--white);

            & h3 {
                margin-bottom: 13px;
                color: #152f3d;
            }

            & p {
                margin: 0;
                font-size: 14px;
                line-height: 1.85;
            }

            @media (max-width: 575.98px) {
                padding: 22px;
            }
        }

        & .custom-step-number {
            display: grid;
            place-items: center;
            width: 40px;
            height: 40px;
            margin-bottom: 15px;
            border-radius: 50%;
            background: var(--teal);
            box-shadow: 0 7px 22px rgba(17, 158, 170, .15);
            font-size: 14px;
            font-weight: 800;
            color: var(--white);
        }

        & .custom-experience-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 48px;

            @media (max-width: 991.98px) {
                grid-template-columns: 1fr;
                gap: 32px;
            }

            & h3 {
                color: #162e3b;
            }
        }

        & .custom-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
            margin: 22px 0;

            & span {
                padding: 10px 15px;
                border: 1px solid #dde7e8;
                border-radius: 9px;
                background: var(--white);
                font-size: 12px;
                font-weight: 700;
                color: #334f5a;
                transition: border-color .2s ease, color .2s ease, background .2s ease;

                &:hover {
                    border-color: var(--coral);
                    background: var(--coral-pale);
                    color: var(--coral-strong);
                }
            }
        }

        & .custom-list {
            padding-left: 20px;
            line-height: 2.1;
            color: #52646d;

            & li::marker {
                color: var(--coral);
            }
        }

        & .custom-notice {
            padding: 18px 20px;
            border-left: 3px solid var(--coral);
            background: #fcfaf6;
            font-size: 12px;
            color: #657980;
        }

        & .custom-form-section {
            padding: 92px 0;
            background: #18252b;

            @media (max-width: 767.98px) {
                padding: 68px 0;
            }
        }

        & .custom-form-row {
            display: grid;
            grid-template-columns: 5fr 7fr;
            align-items: start;
            gap: 48px;

            @media (max-width: 991.98px) {
                grid-template-columns: 1fr;
                gap: 36px;
            }

            & > div:first-child h2 {
                margin: 15px 0 18px;
                font-size: clamp(1.9rem, 3vw, 2.7rem);
                color: var(--white);
            }
        }

        & .custom-intro {
            font-size: 14px;
            line-height: 1.95;
            color: #c7d2d2;

            & i {
                margin-right: 6px;
                color: #ff9da4;
            }
        }

        & .planner-card {
            position: relative;
            padding: 38px 37px 30px;
            border-radius: 20px;
            background: var(--white);
            box-shadow: 0 30px 75px rgba(0, 0, 0, .15);
            color: var(--ink);

            @media (max-width: 1199.98px) {
                padding: 30px 25px;
            }

            @media (max-width: 575.98px) {
                padding: 24px 18px 23px;
                border-radius: 15px;
            }
        }

        & .planner-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 25px;

            & h3 {
                margin: 13px 0 5px;
                font-size: 29px;
                color: #142e3e;

                @media (max-width: 575.98px) {
                    font-size: 25px;
                }
            }

            & p {
                margin: 0;
                font-size: 12px;
                color: #7a8285;
            }
        }

        & .planner-tag {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 5px;
            background: var(--coral-pale);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--coral-strong);
        }

        & .planner-icon {
            display: grid;
            place-items: center;
            flex: 0 0 52px;
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: var(--coral);
            font-size: 19px;
            color: var(--white);
            transform: rotate(-20deg);

            @media (max-width: 575.98px) {
                flex-basis: 42px;
                width: 42px;
                height: 42px;
                font-size: 16px;
            }
        }

        & .planner-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;

            & .is-full {
                grid-column: 1 / -1;
            }

            @media (max-width: 767.98px) {
                grid-template-columns: 1fr;
            }
        }

        & .planner-label {
            display: block;
            margin-bottom: 7px;
            font-size: 11px;
            font-weight: 700;
            color: #364046;

            & small {
                font-size: 10px;
                font-weight: 400;
                color: #98a0a3;
            }

            & b {
                color: var(--coral-strong);
            }
        }

        & .planner-input {
            width: 100%;
            min-height: 47px;
            padding: 11px 13px;
            border: 1px solid #e6e7e7;
            border-radius: 9px;
            background: #fafafa;
            font-size: 12px;
            color: #344047;
            transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;

            &:focus {
                outline: none;
                border-color: var(--coral);
                background: var(--white);
                box-shadow: 0 0 0 3px rgba(244, 88, 99, .12);
            }

            &.is-invalid {
                border-color: #dc3545;
            }
        }

        & textarea.planner-input {
            min-height: 81px;
            resize: vertical;
        }

        & .interest-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        & .interest-chip {
            padding: 11px 13px;
            border: 1px solid #e1e4e5;
            border-radius: 9px;
            background: var(--white);
            font-size: 11px;
            font-weight: 700;
            line-height: 1.3;
            color: #5e656b;
            transition: border-color .22s ease, background .22s ease, color .22s ease;

            & i {
                margin-right: 5px;
                font-size: 13px;
                color: var(--coral);
            }

            &:hover,
            &[aria-pressed="true"] {
                border-color: var(--coral);
                background: var(--coral-pale);
                color: var(--coral-strong);
            }

            @media (max-width: 575.98px) {
                padding: 9px;
                font-size: 10px;
            }
        }

        & .planner-submit {
            width: 100%;
            padding: 16px;
            font-size: 13px;
        }

        & .planner-notice {
            margin: 12px 0 0;
            font-size: 10px;
            text-align: center;
            color: #93999a;

            & i {
                margin-right: 5px;
                color: var(--coral-strong);
            }
        }
    }
</style>

<div class="custom-page" id="custom-bali-tour">
    <section class="custom-top" data-reveal-section>
        <div class="custom-top-bg" data-custom-top-bg>
            <img src="<?= $custom_page->top->image ?>" alt="Couple on a private Bali trip" fetchpriority="high">
        </div>
        <div class="custom-top-overlay" aria-hidden="true"></div>
        <div class="container-global custom-top-row">
            <div class="custom-top-copy">
                <span class="custom-eyebrow-line" data-reveal><?= $custom_page->top->eyebrow ?></span>
                <h1 class="custom-title" data-reveal><?= $custom_page->top->title ?></h1>
                <p class="custom-lead" data-reveal><?= $custom_page->top->lead ?></p>
                <div class="custom-features" data-reveal>
                    <?php foreach ($custom_page->top->features as $feature): ?>
                        <span><i class="fa-solid fa-circle-check"></i><?= $feature ?></span>
                    <?php endforeach; ?>
                </div>
                <div data-reveal>
                    <a class="btn-abt btn-coral is-large" href="#request-tour"><?= $custom_page->top->button ?> <i class="fa-solid fa-arrow-right"></i></a>
                    <p class="custom-note"><?= $custom_page->top->note ?></p>
                </div>
            </div>
            <div class="custom-sticker" data-reveal><i class="fa-regular fa-compass"></i> <?= $custom_page->top->sticker ?></div>
        </div>
    </section>
    <div class="custom-top-bar" aria-hidden="true"></div>

    <section class="custom-block is-alt" data-reveal-section>
        <div class="container-global custom-steps-row">
            <div>
                <span class="custom-eyebrow-line" data-reveal><?= $custom_page->steps->eyebrow ?></span>
                <h2 data-reveal><?= $custom_page->steps->title ?></h2>
                <p data-reveal><?= $custom_page->steps->desc ?></p>
            </div>
            <div class="custom-steps">
                <?php foreach ($custom_page->steps->items as $step_index => $step): ?>
                    <article class="custom-step" data-reveal-card data-hover-lift>
                        <div class="custom-step-number"><?= $step_index + 1 ?></div>
                        <h3><?= $step->title ?></h3>
                        <p><?= $step->text ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="custom-block" data-reveal-section>
        <div class="container-global custom-experience-row">
            <div>
                <span class="custom-eyebrow-line" data-reveal><?= $custom_page->experience->eyebrow ?></span>
                <h2 data-reveal><?= $custom_page->experience->title ?></h2>
                <p data-reveal><?= $custom_page->experience->desc ?></p>
                <div class="custom-tags" data-reveal>
                    <?php foreach ($custom_page->experience->tags as $tag): ?>
                        <span><?= htmlspecialchars($tag) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
            <div data-reveal-card>
                <h3><?= $custom_page->experience->expect_title ?></h3>
                <ul class="custom-list">
                    <?php foreach ($custom_page->experience->expect as $expect): ?>
                        <li><?= $expect ?></li>
                    <?php endforeach; ?>
                </ul>
                <p class="custom-notice"><?= $custom_page->experience->notice ?></p>
            </div>
        </div>
    </section>

    <section class="custom-form-section" id="request-tour" data-reveal-section>
        <div class="container-global custom-form-row">
            <div>
                <span class="eyebrow is-light" data-reveal><span class="dot"></span> <?= $custom_page->form->eyebrow ?></span>
                <h2 data-reveal><?= $custom_page->form->title ?></h2>
                <p class="custom-intro" data-reveal><?= $custom_page->form->desc ?></p>
                <p class="custom-intro" data-reveal><i class="fa-solid fa-shield-halved"></i> <?= $custom_page->form->safe ?></p>
            </div>
            <div class="planner-card" data-reveal-card>
                <div class="planner-head">
                    <div>
                        <span class="planner-tag"><?= $custom_page->form->tag ?></span>
                        <h3><?= $custom_page->form->card_title ?></h3>
                        <p><?= $custom_page->form->card_desc ?></p>
                    </div>
                    <div class="planner-icon" aria-hidden="true"><i class="fa-regular fa-paper-plane"></i></div>
                </div>
                <form id="customTourForm" novalidate data-wa="<?= $custom_page_wa ?>" data-brand="<?= htmlspecialchars($custom_page_brand) ?>">
                    <div class="planner-grid">
                        <div>
                            <label class="planner-label" for="guestName">Your name <small>(optional)</small></label>
                            <input class="planner-input" id="guestName" type="text" maxlength="80" autocomplete="name" placeholder="Your name">
                        </div>
                        <div>
                            <label class="planner-label" for="tourDate">Travel date</label>
                            <input class="planner-input" id="tourDate" type="date">
                        </div>
                        <div>
                            <label class="planner-label" for="guestCount">Number of guests <b>*</b></label>
                            <select class="planner-input" id="guestCount" required>
                                <option value="" disabled selected>Select travelers</option>
                                <?php foreach ($custom_page->form->guests as $guest): ?>
                                    <option><?= $guest ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="planner-label" for="tourDuration">Trip duration <b>*</b></label>
                            <select class="planner-input" id="tourDuration" required>
                                <option value="" disabled selected>Select duration</option>
                                <?php foreach ($custom_page->form->durations as $duration): ?>
                                    <option><?= $duration ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="is-full">
                            <label class="planner-label" for="pickupArea">Pickup location <small>(optional)</small></label>
                            <input class="planner-input" id="pickupArea" type="text" maxlength="120" placeholder="e.g. Ubud, Seminyak, Canggu, Sanur">
                        </div>
                        <div class="is-full">
                            <span class="planner-label">What would you love to explore? <small>(choose any)</small></span>
                            <div class="interest-grid">
                                <?php foreach ($custom_page->form->interests as $interest): ?>
                                    <button type="button" class="interest-chip" aria-pressed="false" data-interest="<?= htmlspecialchars($interest->label) ?>"><i class="<?= $interest->icon ?>"></i> <?= htmlspecialchars($interest->label) ?></button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="is-full">
                            <label class="planner-label" for="tourNotes">Anything else we should know? <small>(optional)</small></label>
                            <textarea class="planner-input" id="tourNotes" rows="3" maxlength="1000" placeholder="Places on your wish list, hotel area, special requests..."></textarea>
                        </div>
                        <div class="is-full">
                            <button type="submit" class="btn-abt btn-coral planner-submit"><?= $custom_page->form->submit ?> <i class="fa-brands fa-whatsapp"></i></button>
                            <p class="planner-notice"><i class="fa-solid fa-shield-halved"></i> <?= $custom_page->form->notice ?></p>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <?= $func->sidebar('customtour'); ?>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const topBg = document.querySelector('[data-custom-top-bg]');
        if (topBg && window.Motion) {
            Motion.animate(topBg, { opacity: [0, 1], scale: [1.08, 1] }, { duration: 1.4, ease: [0.22, 1, 0.36, 1] });
        }
        const form = document.getElementById('customTourForm');
        if (!form) {
            return;
        }
        const chips = Array.from(form.querySelectorAll('.interest-chip'));
        const dateInput = document.getElementById('tourDate');
        const now = new Date();
        dateInput.min = new Date(now.getTime() - now.getTimezoneOffset() * 60000).toISOString().slice(0, 10);

        chips.forEach(function (chip) {
            chip.addEventListener('click', function () {
                chip.setAttribute('aria-pressed', String(chip.getAttribute('aria-pressed') !== 'true'));
                if (window.Motion) {
                    Motion.animate(chip, { scale: [0.94, 1] }, { type: 'spring', stiffness: 420, damping: 18 });
                }
            });
        });

        const value = function (id) {
            return (document.getElementById(id).value || '').replace(/[\r\n]+/g, ' ').trim();
        };

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            form.querySelectorAll('.is-invalid').forEach(function (el) {
                el.classList.remove('is-invalid');
            });
            const missing = ['guestCount', 'tourDuration'].map(function (id) {
                return document.getElementById(id);
            }).filter(function (el) {
                return !el.value;
            });
            if (missing.length) {
                missing.forEach(function (el) {
                    el.classList.add('is-invalid');
                });
                missing[0].focus();
                return;
            }
            const interests = chips.filter(function (chip) {
                return chip.getAttribute('aria-pressed') === 'true';
            }).map(function (chip) {
                return chip.dataset.interest;
            });
            const message = [
                'Hello ' + form.dataset.brand + '! I would like to plan a Custom Bali Tour.',
                '',
                'Name: ' + (value('guestName') || 'Not provided'),
                'Travel date: ' + (value('tourDate') || 'Flexible / not decided'),
                'Number of guests: ' + value('guestCount'),
                'Tour duration: ' + value('tourDuration'),
                'Pickup location: ' + (value('pickupArea') || 'Not decided'),
                'Travel interests: ' + (interests.length ? interests.join(', ') : 'Open to suggestions'),
                'Special requests: ' + (value('tourNotes') || 'None at the moment'),
                '',
                'Could you suggest an itinerary and send me a personalized quote? Thank you!'
            ].join('\n');
            window.open('https://wa.me/' + form.dataset.wa + '?text=' + encodeURIComponent(message), '_blank', 'noopener,noreferrer');
        });
    });
</script>
