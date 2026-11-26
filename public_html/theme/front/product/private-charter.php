<?php
$charter_brand = abt_brand($data);
$charter_cars = abt_sort_cars(isset($data->result) && is_array($data->result) ? $data->result : []);
$charter_min = 0;
foreach ($charter_cars as $charter_car) {
    $charter_price = (float) ($charter_car->price ?? 0);
    if ($charter_price > 0 && ($charter_min === 0 || $charter_price < $charter_min)) {
        $charter_min = $charter_price;
    }
}
$charter_min_label = $charter_min > 0 ? 'From ' . abt_currency($charter_min) . ' ' . ($charter_min > 1000 ? rtrim(rtrim(number_format($charter_min / 1000, 1, '.', ''), '0'), '.') . 'K' : number_format($charter_min)) . ' / 10 Hours' : '10-hour private charter';
$charter_wa = function ($text) use ($data) {
    return abt_wa_link($data, $text);
};
$charter = json_decode(json_encode([
    'hero' => [
        'eyebrow' => 'Private Bali Car Charter',
        'title' => 'Explore Bali,<br><em>your way.</em><br><span>We\'ll take the wheel.</span>',
        'desc' => 'A comfortable private car, a friendly local driver, and the freedom to enjoy Bali at your own pace. Choose your vehicle and make the day yours.',
        'primary' => ['label' => 'Explore Our Vehicles', 'link' => '#fleet'],
        'secondary' => ['label' => 'Request a Quote', 'link' => $charter_wa('Hello ' . $charter_brand . '! I would like to request a quote for a private Bali car charter.')],
        'points' => ['Private vehicle', 'Driver & fuel included', '10-hour charter'],
        'bottom' => 'Discover Bali with comfort & freedom',
        'stamp' => ['title' => 'Private Charter', 'text' => $charter_min_label],
        'slides' => [
            ['image' => base_url('assets/front/img/abt/hero-bali-1.webp'), 'alt' => 'Travelers visiting a Balinese temple garden'],
            ['image' => base_url('assets/front/img/abt/hero-bali-2.webp'), 'alt' => 'Lush green Balinese temple landscape'],
            ['image' => base_url('assets/front/img/abt/hero-bali-3.webp'), 'alt' => 'Tropical gardens and beautiful Bali scenery'],
        ],
        'explore' => 'Explore Bali',
    ],
    'fleet' => [
        'eyebrow' => 'Our Private Charter Fleet',
        'title' => 'Find your perfect <em>ride in Bali.</em>',
        'desc' => 'From a comfortable family car to a spacious group vehicle, find the private charter that fits your journey. All options include a driver, fuel and mineral water.',
        'aside' => 'One vehicle.<br>Your people. Your plans.',
        'note' => '* Listed overtime is 10% of the charter price per extra hour. Routes, pickup coverage, extra costs and availability must be confirmed before booking.',
        'empty' => 'Private charter vehicles are coming soon. Message us on WhatsApp for availability.',
    ],
    'why' => [
        'image' => base_url('assets/front/img/abt/hero-bali-2.webp'),
        'note' => ['title' => 'Your day in Bali,<br>made easy.', 'small' => 'Discover more at your own pace'],
        'eyebrow' => 'Why Choose Our Private Charter',
        'title' => 'More freedom.<br><em>More of Bali.</em>',
        'lead' => 'Discover the island without the hassle of driving or following a crowded group schedule. Our private car charter lets you focus on the journey while a local driver handles the road.',
        'features' => [
            ['icon' => 'fa-solid fa-route', 'title' => 'Flexible Travel Plans', 'text' => 'Share the places you want to visit and discuss a route that works for your day.'],
            ['icon' => 'fa-solid fa-user-group', 'title' => 'Your Own Private Vehicle', 'text' => 'Enjoy the journey with your own travel companions, not a shared sightseeing group.'],
            ['icon' => 'fa-solid fa-car-side', 'title' => 'Local Driver, Comfortable Ride', 'text' => 'Relax in an air-conditioned vehicle while a local driver takes care of the journey.'],
            ['icon' => 'fa-regular fa-clock', 'title' => 'Clear 10-Hour Options', 'text' => 'Compare the listed vehicle prices and inclusions before requesting your booking.'],
        ],
        'button' => ['label' => 'Plan My Private Charter', 'link' => $charter_wa('Hello ' . $charter_brand . '! I would like to plan a private car charter in Bali.')],
    ],
    'faq' => [
        'eyebrow' => 'Frequently Asked Questions',
        'title' => 'Questions before<br><em>you hit the road?</em>',
        'desc' => "Find out how our private car charter works, what's included, and what to prepare before your Bali trip.",
        'button' => ['label' => 'Ask Us on WhatsApp', 'link' => $charter_wa('Hello ' . $charter_brand . ', I have a question about your private Bali car charter.')],
        'aside' => 'Need a special route or multiple days?<br><b>Just tell us your plans.</b>',
        'items' => [
            ['q' => 'What is included in the private charter price?', 'a' => 'The charter includes a private air-conditioned vehicle with a driver, fuel and mineral water for a 10-hour charter. Please confirm any other expenses, including parking, entrance fees and meals, before booking.'],
            ['q' => 'Can we choose our own places to visit in Bali?', 'a' => 'Yes. Share your preferred destinations with our team and we can discuss a practical route. The final itinerary depends on driving time, pickup location, and the charter coverage agreed at booking.'],
            ['q' => 'How long is the private car charter?', 'a' => 'The listed charter rate covers 10 hours. Overtime is charged at 10% of the charter price per additional hour. Confirm your expected schedule and overtime terms with our team.'],
            ['q' => 'Which vehicle should I choose for my group?', 'a' => 'Toyota Avanza and Mitsubishi XPander are recommended for 4 guests, while Toyota Hiace is recommended for 10. If you have luggage, children or special requirements, ask us to recommend a suitable vehicle.'],
            ['q' => 'Can the driver pick us up from our hotel or villa?', 'a' => 'Please share the full hotel or villa location when you inquire. Our team will confirm whether your pickup area is covered and whether any additional charge applies.'],
            ['q' => 'Is this a private charter or a shared tour?', 'a' => 'This is a private vehicle with a driver for your own group. It is not a shared group sightseeing tour.'],
            ['q' => 'How do I request availability and book?', 'a' => 'Choose a vehicle, click Check Availability, and share your date, guest count, pickup location and planned destinations through WhatsApp. Our team can then confirm availability and booking details.'],
        ],
    ],
]));
$charter_total = count($charter->hero->slides);
?>

<style>
    .pc-page {
        & em {
            font-family: var(--serif);
            font-style: italic;
            font-weight: 400;
            letter-spacing: -.045em;
            color: var(--coral);
        }

        & .pc-kicker {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 20px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .19em;
            text-transform: uppercase;
            color: #ee5662;

            & span {
                display: inline-block;
                flex: 0 0 34px;
                height: 2px;
                background: var(--coral);
            }

            @media (max-width: 575.98px) {
                gap: 8px;
                font-size: 9px;

                & span {
                    flex-basis: 23px;
                }
            }
        }

        & .pc-title {
            margin: 0 0 19px;
            font-size: clamp(1.9rem, 3vw, 2.8rem);
            font-weight: 700;
            line-height: 1.09;
            letter-spacing: -.055em;
            color: #172e3a;
        }

        & .pc-btn-outline {
            background: transparent;
            border-color: #cdd5d5;
            color: #263b44;

            &:hover {
                background: #293a41;
                border-color: #293a41;
                color: var(--white);
            }
        }
    }

    .pc-hero {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        background: #1b2a2f;
        color: var(--white);

        & .pc-slides {
            position: absolute;
            inset: 0;
            z-index: -2;

            & .slick-list,
            & .slick-track,
            & .pc-slide {
                height: 100%;
            }
        }

        & .pc-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scale(1.06);
            transition: transform 7s ease;
        }

        & .slick-current .pc-slide img,
        & .pc-slide.is-static img {
            transform: scale(1);
        }

        & .pc-hero-overlay {
            position: absolute;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            background:
                linear-gradient(90deg, rgba(12, 20, 24, .8) 0%, rgba(12, 20, 24, .58) 45%, rgba(12, 20, 24, .26) 100%),
                linear-gradient(0deg, rgba(12, 20, 24, .55) 0%, transparent 38%);

            @media (max-width: 767.98px) {
                background:
                    linear-gradient(90deg, rgba(12, 20, 24, .8), rgba(12, 20, 24, .62)),
                    linear-gradient(0deg, rgba(12, 20, 24, .5), transparent 45%);
            }
        }

        & .pc-hero-inner {
            position: relative;
            display: flex;
            align-items: center;
            min-height: 680px;
            padding-top: 80px;
            padding-bottom: 130px;

            @media (max-width: 991.98px) {
                min-height: 640px;
            }

            @media (max-width: 767.98px) {
                min-height: 620px;
                padding-top: 120px;
                padding-bottom: 120px;
            }
        }

        & .pc-hero-copy {
            max-width: 720px;

            & .pc-kicker {
                color: #ffa6ab;

                & span {
                    background: var(--coral-soft);
                }
            }
        }

        & h1 {
            margin: 25px 0 24px;
            font-size: clamp(2.5rem, 4vw, 3.6rem);
            font-weight: 700;
            line-height: 1.04;
            letter-spacing: -.06em;
            color: var(--white);
            text-shadow: 0 4px 30px rgba(0, 0, 0, .25);

            & em {
                color: #ff9aa1;
            }

            & > span {
                display: inline-block;
                font-size: .8em;
                letter-spacing: -.06em;
            }

            @media (max-width: 575.98px) {
                margin: 19px 0 21px;
                font-size: clamp(2.3rem, 10vw, 2.8rem);
            }
        }

        & .pc-hero-desc {
            max-width: 560px;
            margin: 0 0 30px;
            font-size: 15px;
            line-height: 1.9;
            color: rgba(255, 255, 255, .86);

            @media (max-width: 575.98px) {
                margin-bottom: 22px;
                font-size: 13px;
                line-height: 1.8;
            }
        }

        & .pc-hero-ctas {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;

            & .btn-abt {
                min-height: 53px;
                padding: 13px 21px;
                font-size: 12px;
            }

            @media (max-width: 575.98px) {
                display: grid;
                grid-template-columns: 1fr;

                & .btn-abt {
                    width: 100%;
                    justify-content: space-between;
                }
            }
        }

        & .pc-btn-glass {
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

        & .pc-hero-points {
            display: flex;
            flex-wrap: wrap;
            gap: 11px 18px;
            margin-top: 35px;
            font-size: 11px;
            font-weight: 700;
            color: #f0eee8;

            & > div {
                display: flex;
                align-items: center;
                gap: 7px;
            }

            & i {
                display: inline-grid;
                place-items: center;
                width: 17px;
                height: 17px;
                border: 1px solid rgba(255, 155, 161, .8);
                border-radius: 50%;
                font-size: 8px;
                color: var(--coral-soft);
            }

            @media (max-width: 575.98px) {
                margin-top: 23px;
                gap: 9px 14px;
                font-size: 10px;
            }
        }

        & .pc-hero-bottom {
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

        & .pc-hero-word {
            display: flex;
            align-items: center;
            gap: 13px;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .17em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, .78);

            & span {
                width: 60px;
                height: 1px;
                background: rgba(255, 255, 255, .45);
            }

            @media (max-width: 767.98px) {
                display: none;
            }
        }

        & .pc-hero-nav {
            display: flex;
            align-items: center;
            gap: 22px;
            margin-left: auto;
        }

        & .pc-count {
            display: flex;
            align-items: center;
            gap: 13px;
            font-family: var(--display);
            font-weight: 700;

            & span:last-child {
                opacity: .63;
            }

            & .pc-count-line {
                display: block;
                width: 52px;
                height: 1px;
                background: rgba(255, 255, 255, .7);

                @media (max-width: 575.98px) {
                    width: 25px;
                }
            }
        }

        & .pc-arrows {
            display: flex;
            align-items: center;
            gap: 8px;

            & .pc-arrow-caption {
                margin-right: 10px;
                font-size: 9px;
                font-weight: 800;
                letter-spacing: .14em;
                text-transform: uppercase;

                @media (max-width: 767.98px) {
                    display: none;
                }
            }

            & button {
                display: grid;
                place-items: center;
                width: 46px;
                height: 46px;
                border: 1px solid rgba(255, 255, 255, .6);
                border-radius: 50%;
                background: rgba(255, 255, 255, .1);
                backdrop-filter: blur(6px);
                color: var(--white);
                transition: background .2s ease, border-color .2s ease;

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

        & .pc-stamp {
            position: absolute;
            top: 36px;
            right: 15px;
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 13px 16px;
            border-radius: 12px;
            background: var(--white);
            box-shadow: 0 20px 35px rgba(23, 43, 55, .25);
            color: #203844;

            & > span {
                font-size: 30px;
                line-height: 1;
                color: var(--coral);
            }

            & b {
                display: block;
                font-family: var(--display);
                font-size: 11px;
                letter-spacing: .055em;
                text-transform: uppercase;
            }

            & small {
                display: block;
                margin-top: 3px;
                font-size: 9px;
                font-weight: 800;
                letter-spacing: .04em;
                text-transform: uppercase;
                color: #72858a;
            }

            @media (max-width: 767.98px) {
                top: 24px;
                left: 20px;
                right: auto;
                padding: 10px 13px;

                & > span {
                    font-size: 24px;
                }

                & b {
                    font-size: 9px;
                }

                & small {
                    font-size: 8px;
                }
            }
        }
    }

    .pc-hero-accent {
        height: 5px;
        background: linear-gradient(90deg, var(--coral) 0%, var(--coral) 50%, #f9b0a0 50%, #f9b0a0 100%);
    }

    .pc-fleet {
        padding: 103px 0 108px;
        background: var(--white);

        @media (max-width: 991.98px) {
            padding: 78px 0 82px;
        }

        @media (max-width: 575.98px) {
            padding: 66px 0 70px;
        }

        & .pc-fleet-top {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 30px;
            margin-bottom: 39px;

            & p {
                max-width: 650px;
                margin: 0;
                font-size: 14px;
                line-height: 1.9;
                color: #728087;
            }

            @media (max-width: 575.98px) {
                margin-bottom: 25px;

                & p {
                    font-size: 13px;
                }
            }
        }

        & .pc-fleet-aside {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            flex: 0 0 auto;
            padding-left: 22px;
            border-left: 1px solid #e5e6e3;
            font-size: 12px;
            font-weight: 700;
            line-height: 1.5;
            color: #77878b;

            & span {
                font-size: 35px;
                color: var(--coral);
            }

            @media (max-width: 991.98px) {
                display: none;
            }
        }

        & .pc-fleet-note {
            margin: 6px 0 0;
            font-size: 11px;
            line-height: 1.9;
            color: #97a0a3;
        }
    }

    .pc-why {
        display: grid;
        grid-template-columns: 43% 57%;
        min-height: 715px;
        background: #eaf5f5;

        @media (max-width: 991.98px) {
            grid-template-columns: 1fr;
        }

        & .pc-why-visual {
            position: relative;
            min-height: 715px;
            overflow: hidden;
            background: #345f5b;

            & > img {
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform .7s ease;
            }

            &::after {
                content: "";
                position: absolute;
                inset: 0;
                background: linear-gradient(0deg, rgba(20, 49, 58, .79), transparent 58%);
            }

            &:hover > img {
                transform: scale(1.04);
            }

            @media (max-width: 991.98px) {
                min-height: 450px;
            }

            @media (max-width: 575.98px) {
                min-height: 350px;
            }
        }

        & .pc-why-note {
            position: absolute;
            left: clamp(30px, 7vw, 120px);
            bottom: 56px;
            z-index: 1;
            color: var(--white);

            & > span {
                display: block;
                margin-bottom: 15px;
                font-size: 35px;
                color: #f5a9a2;
            }

            & strong {
                display: block;
                margin-bottom: 19px;
                font-size: clamp(1.9rem, 2.8vw, 2.6rem);
                font-weight: 600;
                line-height: 1.08;
                letter-spacing: -.05em;
            }

            & small {
                display: block;
                font-size: 10px;
                font-weight: 800;
                letter-spacing: .19em;
                text-transform: uppercase;
            }

            @media (max-width: 575.98px) {
                left: 25px;
                bottom: 28px;
            }
        }

        & .pc-why-content {
            display: flex;
            align-items: center;
            padding: 86px clamp(38px, 7vw, 118px) 88px 78px;

            @media (max-width: 1199.98px) {
                padding: 65px 43px;
            }

            @media (max-width: 991.98px) {
                padding: 76px 7vw;
            }

            @media (max-width: 575.98px) {
                padding: 58px 22px 64px;
            }
        }

        & .pc-why-inner {
            max-width: 720px;
        }

        & .pc-why-lead {
            max-width: 610px;
            margin-bottom: 37px;
            font-size: 14px;
            line-height: 1.9;
            color: #6f838d;

            @media (max-width: 575.98px) {
                margin-bottom: 30px;
                font-size: 13px;
            }
        }

        & .pc-why-features {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 27px 28px;

            & article {
                display: flex;
                align-items: flex-start;
                gap: 14px;
            }

            & h3 {
                margin: 0 0 6px;
                font-size: 17px;
                font-weight: 700;
                letter-spacing: -.025em;
                color: #153341;
            }

            & p {
                margin: 0;
                font-size: 12px;
                line-height: 1.85;
                color: #758c95;
            }

            @media (max-width: 575.98px) {
                grid-template-columns: 1fr;
                gap: 24px;
            }
        }

        & .pc-why-icon {
            display: grid;
            place-items: center;
            flex: 0 0 38px;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--white);
            box-shadow: 0 8px 20px rgba(147, 187, 186, .14);
            font-size: 15px;
            color: var(--coral);
        }

        & .pc-why-btn {
            margin-top: 35px;
            min-height: 50px;
            padding: 12px 22px;
            font-size: 12px;

            @media (max-width: 575.98px) {
                width: 100%;
            }
        }
    }

    .pc-faq {
        padding: 103px 0 108px;
        background: #f9f7f3;

        @media (max-width: 991.98px) {
            padding: 78px 0 82px;
        }

        @media (max-width: 575.98px) {
            padding: 66px 0 70px;
        }

        & .pc-faq-row {
            display: grid;
            grid-template-columns: 5fr 7fr;
            gap: 60px;

            @media (max-width: 991.98px) {
                grid-template-columns: 1fr;
                gap: 40px;
            }
        }

        & .pc-faq-desc {
            max-width: 380px;
            margin: 0;
            font-size: 14px;
            line-height: 1.9;
            color: #728087;
        }

        & .pc-faq-cta {
            margin-top: 29px;
            min-height: 49px;
            padding: 12px 21px;
            font-size: 12px;
        }

        & .pc-faq-aside {
            margin-top: 65px;
            padding-left: 16px;
            border-left: 3px solid var(--coral);
            font-size: 12px;
            line-height: 1.75;
            color: #87979d;

            & b {
                color: #273f49;
            }

            @media (max-width: 991.98px) {
                margin-top: 30px;
            }
        }

        & .pc-faq-list {
            border-top: 1px solid #dededb;
        }

        & .pc-faq-item {
            border-bottom: 1px solid #dededb;

            & summary {
                position: relative;
                display: flex;
                align-items: baseline;
                padding: 25px 44px 25px 2px;
                list-style: none;
                cursor: pointer;
                font-family: var(--display);
                font-size: 17px;
                font-weight: 650;
                line-height: 1.4;
                letter-spacing: -.022em;
                color: #1d3844;
                transition: color .2s ease;

                &::-webkit-details-marker {
                    display: none;
                }

                &::after {
                    content: "+";
                    position: absolute;
                    top: 20px;
                    right: 5px;
                    font-size: 26px;
                    font-weight: 400;
                    color: var(--coral);
                }

                &:hover {
                    color: #dc4c58;
                }

                @media (max-width: 575.98px) {
                    padding-top: 20px;
                    padding-bottom: 20px;
                    font-size: 15px;

                    &::after {
                        top: 16px;
                    }
                }
            }

            &[open] summary {
                color: #dc4c58;

                &::after {
                    content: "−";
                }
            }

            & .pc-faq-num {
                flex: 0 0 auto;
                margin-right: 15px;
                font-family: var(--body);
                font-size: 11px;
                font-weight: 700;
                letter-spacing: .04em;
                color: #a7b3b4;
            }

            & .pc-faq-answer {
                max-width: 680px;
                padding: 0 45px 25px 35px;
                font-size: 13px;
                line-height: 2;
                color: #738891;

                @media (max-width: 575.98px) {
                    padding-left: 31px;
                    padding-right: 10px;
                }
            }
        }
    }
</style>

<div class="pc-page" id="private-charter">
    <section class="pc-hero" id="hero" aria-label="Private Bali charter hero">
        <div class="pc-slides" data-pc-slides>
            <?php foreach ($charter->hero->slides as $slide_index => $slide): ?>
                <div class="pc-slide <?= $charter_total < 2 ? 'is-static' : '' ?>">
                    <img src="<?= $slide->image ?>" alt="<?= $slide->alt ?>" <?= $slide_index === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="pc-hero-overlay" aria-hidden="true"></div>
        <div class="container-global pc-hero-inner">
            <div class="pc-stamp" data-pc-hero-fade><span>✳</span><div><b><?= $charter->hero->stamp->title ?></b><small><?= $charter->hero->stamp->text ?></small></div></div>
            <div class="pc-hero-copy">
                <div class="pc-kicker" data-pc-hero-anim><span></span> <?= $charter->hero->eyebrow ?></div>
                <h1 data-pc-hero-anim><?= $charter->hero->title ?></h1>
                <p class="pc-hero-desc" data-pc-hero-anim><?= $charter->hero->desc ?></p>
                <div class="pc-hero-ctas" data-pc-hero-anim>
                    <a class="btn-abt btn-coral" href="<?= $charter->hero->primary->link ?>"><?= $charter->hero->primary->label ?> <i class="fa-solid fa-arrow-right i-diag"></i></a>
                    <a class="btn-abt pc-btn-glass" href="<?= $charter->hero->secondary->link ?>" target="_blank" rel="noopener"><?= $charter->hero->secondary->label ?> <i class="fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="pc-hero-points" data-pc-hero-anim>
                    <?php foreach ($charter->hero->points as $point): ?>
                        <div><i class="fa-solid fa-check"></i> <?= $point ?></div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="pc-hero-bottom" data-pc-hero-fade>
                <span class="pc-hero-word"><?= $charter->hero->bottom ?> <span></span></span>
                <div class="pc-hero-nav">
                    <div class="pc-count"><span class="pc-current">01</span><span class="pc-count-line"></span><span><?= str_pad($charter_total, 2, '0', STR_PAD_LEFT) ?></span></div>
                    <?php if ($charter_total > 1): ?>
                        <div class="pc-arrows">
                            <span class="pc-arrow-caption"><?= $charter->hero->explore ?></span>
                            <button type="button" class="pc-prev" aria-label="Previous slide"><i class="fa-solid fa-arrow-left"></i></button>
                            <button type="button" class="pc-next" aria-label="Next slide"><i class="fa-solid fa-arrow-right"></i></button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <div class="pc-hero-accent" aria-hidden="true"></div>

    <section class="pc-fleet" id="fleet" data-reveal-section>
        <div class="container-global">
            <div class="pc-fleet-top">
                <div>
                    <div class="pc-kicker" data-reveal><span></span> <?= $charter->fleet->eyebrow ?></div>
                    <h2 class="pc-title" data-reveal><?= $charter->fleet->title ?></h2>
                    <p data-reveal><?= $charter->fleet->desc ?></p>
                </div>
                <div class="pc-fleet-aside" data-reveal><span>✳</span><div><?= $charter->fleet->aside ?></div></div>
            </div>
            <?php if (!empty($charter_cars)): ?>
                <div class="grid-row">
                    <?php foreach ($charter_cars as $card_index => $product): ?>
                        <div class="col-md-6 col-xl-4" data-reveal-card>
                            <?php include __DIR__ . '/../home/wrapper/cards/car.php'; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <p class="pc-fleet-note" data-reveal><?= $charter->fleet->note ?></p>
            <?php else: ?>
                <div class="list-empty" data-reveal><i class="fa-solid fa-car-side"></i><?= $charter->fleet->empty ?></div>
            <?php endif; ?>
        </div>
    </section>

    <section class="pc-why" id="why-us" data-reveal-section>
        <div class="pc-why-visual" data-reveal>
            <img src="<?= $charter->why->image ?>" alt="Beautiful tropical scenery on a Bali private charter journey" loading="lazy">
            <div class="pc-why-note"><span>✳</span><strong><?= $charter->why->note->title ?></strong><small><?= $charter->why->note->small ?></small></div>
        </div>
        <div class="pc-why-content">
            <div class="pc-why-inner">
                <div class="pc-kicker" data-reveal><span></span> <?= $charter->why->eyebrow ?></div>
                <h2 class="pc-title" data-reveal><?= $charter->why->title ?></h2>
                <p class="pc-why-lead" data-reveal><?= $charter->why->lead ?></p>
                <div class="pc-why-features">
                    <?php foreach ($charter->why->features as $feature): ?>
                        <article data-reveal-card>
                            <div class="pc-why-icon"><i class="<?= $feature->icon ?>"></i></div>
                            <div>
                                <h3><?= $feature->title ?></h3>
                                <p><?= $feature->text ?></p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
                <a class="btn-abt btn-coral pc-why-btn" href="<?= $charter->why->button->link ?>" target="_blank" rel="noopener" data-reveal><?= $charter->why->button->label ?> <i class="fa-solid fa-arrow-right i-diag"></i></a>
            </div>
        </div>
    </section>

    <section class="pc-faq" id="faq" data-reveal-section>
        <div class="container-global pc-faq-row">
            <div>
                <div class="pc-kicker" data-reveal><span></span> <?= $charter->faq->eyebrow ?></div>
                <h2 class="pc-title" data-reveal><?= $charter->faq->title ?></h2>
                <p class="pc-faq-desc" data-reveal><?= $charter->faq->desc ?></p>
                <div data-reveal>
                    <a class="btn-abt pc-btn-outline pc-faq-cta" href="<?= $charter->faq->button->link ?>" target="_blank" rel="noopener"><?= $charter->faq->button->label ?> <i class="fa-solid fa-arrow-right i-diag"></i></a>
                </div>
                <div class="pc-faq-aside" data-reveal><?= $charter->faq->aside ?></div>
            </div>
            <div class="pc-faq-list" data-pc-faq>
                <?php foreach ($charter->faq->items as $faq_index => $faq_item): ?>
                    <details class="pc-faq-item" data-reveal-card <?= $faq_index === 0 ? 'open' : '' ?>>
                        <summary><span class="pc-faq-num"><?= str_pad($faq_index + 1, 2, '0', STR_PAD_LEFT) ?></span><?= $faq_item->q ?></summary>
                        <div class="pc-faq-answer"><?= $faq_item->a ?></div>
                    </details>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const { animate, stagger } = Motion;
        const ease = [0.22, 1, 0.36, 1];
        const hero = document.getElementById('hero');
        const $slides = $(hero).find('[data-pc-slides]');
        const current = hero.querySelector('.pc-current');

        if ($slides.children().length > 1) {
            $slides.slick({
                fade: true,
                autoplay: true,
                autoplaySpeed: 5800,
                speed: 1000,
                rows: 0,
                pauseOnHover: false,
                prevArrow: $(hero).find('.pc-prev'),
                nextArrow: $(hero).find('.pc-next')
            });
            $slides.on('afterChange', function (event, slick, index) {
                current.textContent = String(index + 1).padStart(2, '0');
            });
        }

        animate(hero.querySelectorAll('[data-pc-hero-anim]'), { opacity: [0, 1], y: [30, 0] }, { duration: 0.85, delay: stagger(0.09, { startDelay: 0.15 }), ease: ease });
        animate(hero.querySelector('[data-pc-slides]'), { opacity: [0, 1], scale: [1.05, 1] }, { duration: 1.4, ease: ease });
        animate(hero.querySelectorAll('[data-pc-hero-fade]'), { opacity: [0, 1] }, { duration: 1, delay: 0.7 });

        const faqItems = Array.from(document.querySelectorAll('[data-pc-faq] details'));
        faqItems.forEach(function (detail) {
            detail.addEventListener('toggle', function () {
                if (!detail.open) {
                    return;
                }
                faqItems.forEach(function (other) {
                    if (other !== detail) {
                        other.open = false;
                    }
                });
                animate(detail.querySelector('.pc-faq-answer'), { opacity: [0, 1], y: [-8, 0] }, { duration: 0.35 });
            });
        });
    });
</script>
