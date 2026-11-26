<?php
$single = $data->result;
$single_brand = abt_brand($data);

$single_images = [];
if (!empty($single->img_cover_url)) {
    $single_images[] = $single->img_cover_url;
}
foreach ($data->images ?? [] as $image) {
    if (!empty($image->url) && !in_array($image->url, $single_images, true)) {
        $single_images[] = $image->url;
    }
}
if (empty($single_images) && !empty($single->img_thumb_url)) {
    $single_images[] = $single->img_thumb_url;
}

$single_specs = [];
$single_info = [];
$single_fields = json_decode($single->custom_fields ?? '[]') ?: [];
usort($single_fields, function ($a, $b) {
    return ($a->sort ?? 0) <=> ($b->sort ?? 0);
});
foreach ($single_fields as $field) {
    $cells = [];
    $cells_lower = [];
    foreach ($field->cells ?? [] as $cell) {
        $cells[$cell->label] = trim($cell->value ?? '');
        $cells_lower[strtolower(trim($cell->label ?? ''))] = trim($cell->value ?? '');
    }
    if (strtolower($cells_lower['type'] ?? trim($field->name ?? '')) === 'pricing') continue;
    if (($cells['value'] ?? '') === '') continue;
    $spec = (object) [
        'name' => $cells['name'] ?? '',
        'label' => ucwords(str_replace(['_', '-'], ' ', $cells['name'] ?? '')),
        'value' => trim($cells['value'] . ' ' . ($cells['unit'] ?? '')),
        'icon' => !empty($cells['icon']) ? $cells['icon'] : 'fa-solid fa-circle-info',
    ];
    $single_specs[] = $spec;
    $single_info[strtolower($spec->name)] = $spec;
}

$single_is_car = abt_is_car($single, $data) || (isset($data->cat_data->slug) && strpos($data->cat_data->slug, 'driver') !== false);
$single_location = $single_info['location']->value ?? (trim((string) ($single->custom_field_2 ?? '')) !== '' ? $single->custom_field_2 : 'Bali, Indonesia');
$single_category = !empty($data->cat_data->name) ? $data->cat_data->name : abt_category_name($data, $single);

$single_prices = [];
$single_price_hidden = (!empty($data->web->hide_price) && $data->web->hide_price !== '0') || (!empty($single->hide_price) && $single->hide_price !== '0');
if (!$single_price_hidden) {
    foreach ($single_fields as $field) {
        $cells = [];
        foreach ($field->cells ?? [] as $cell) {
            $cells[strtolower(trim($cell->label ?? ''))] = trim($cell->value ?? '');
        }
        if (strtolower($cells['type'] ?? trim($field->name ?? '')) !== 'pricing') continue;
        $price_value = $cells['value'] ?? '';
        if (!is_numeric($price_value) || $price_value <= 0) continue;
        $single_prices[] = (object) [
            'name' => $cells['name'] ?? ($field->value ?? ''),
            'value' => number_format((float) $price_value, 0, '.', ','),
            'currency' => abt_currency($price_value),
            'unit' => $cells['unit'] ?? '',
        ];
    }
}

if (empty($single_prices) && abt_show_price($single, $data)) {
    $single_unit = trim((string) ($single->custom_field_5 ?? ''));
    $single_prices[] = (object) [
        'name' => $single_is_car ? 'Price per vehicle' : 'Starting from',
        'value' => number_format((float) $single->price, 0, '.', ','),
        'currency' => abt_currency($single->price),
        'unit' => $single_unit !== '' ? $single_unit : ($single_is_car ? abt_car_hours($single) . ' hours' : 'person'),
    ];
}

$single_type = trim((string) ($single_info['type']->value ?? '')) !== '' ? $single_info['type']->value : ($single_is_car ? 'Private Car Charter' : $single_category);

$single_url = base_url(ROUTE_PRODUCT_VIEW . $single->slug);
$single_whatsapp_link = abt_wa_link($data, 'Hello ' . $single_brand . "! I'd like to book " . abt_plain($single->title) . '. Could you share availability and the final price for my travel date? ' . $single_url);
$single_phone = abt_phone_label($data->social->whatsapp ?? ($data->company->company_phone ?? ''));

$single_agent = json_decode(json_encode([
    'eyebrow' => $single_is_car ? 'Private car charter' : 'Your Bali, your way',
    'title' => $single_is_car ? 'Book this car' : 'Plan this trip',
    'desc' => $single_is_car ? 'Tell us your travel date, pickup area and the places you want to visit. We will confirm availability and the final price.' : "Message our team on WhatsApp. We'll help confirm availability, adjust the route to your pace and send a personalized quote.",
    'button' => 'Book Via WhatsApp',
    'icon' => 'fa-brands fa-whatsapp',
    'link' => $single_whatsapp_link,
    'phone' => $single_phone,
    'perks' => $single_is_car ? ['Private air-conditioned vehicle', 'Driver & fuel included', 'Flexible route around Bali', 'Mineral water provided'] : ['Private experience for your group', 'Local Bali driver', 'Flexible itinerary', 'Personalized quote'],
    'more' => ['label' => $single_is_car ? 'See all vehicles' : 'See all tours', 'link' => !empty($data->cat_data->slug) ? base_url(ROUTE_PRODUCT . $data->cat_data->slug) : base_url(ROUTE_PRODUCT . 'all')],
]));

$single_breadcrumb = json_decode(json_encode([
    ['link' => base_url(), 'label' => 'Home'],
    ['link' => base_url(ROUTE_PRODUCT . (!empty($data->cat_data->slug) ? $data->cat_data->slug : 'all')), 'label' => !empty($data->cat_data->name) ? $data->cat_data->name : 'All Tours'],
    ['link' => '', 'label' => abt_plain($single->title)],
]));
?>

<style>
    .single-property {
        padding: 34px 0 100px;
        background: #fcfaf6;

        @media (max-width: 767.98px) {
            padding: 24px 0 70px;
        }

        & .single-breadcrumb {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 0 0 24px;
            padding: 0 0 16px;
            border-bottom: 1px solid #ede8e0;
            list-style: none;
            font-size: 12px;
            font-weight: 600;
            color: #73818a;

            & li + li::before {
                content: "/";
                margin-right: 8px;
                color: #c3c9cb;
            }

            & a:hover {
                color: var(--coral);
            }

            & span {
                color: var(--ink);
            }
        }

        & .single-gallery {
            display: grid;
            grid-template-columns: 1fr 150px;
            gap: 14px;
            margin-bottom: 46px;

            &.single {
                grid-template-columns: 1fr;
            }

            @media (max-width: 991.98px) {
                grid-template-columns: 1fr;
            }
        }

        & .single-main {
            position: relative;
            overflow: hidden;
            border-radius: 22px;
            background: #718a81;

            & .single-main-slide img {
                width: 100%;
                height: 540px;
                object-fit: cover;

                @media (max-width: 991.98px) {
                    height: 440px;
                }

                @media (max-width: 575.98px) {
                    height: 300px;
                }
            }
        }

        & .single-arrow {
            position: absolute;
            top: 50%;
            z-index: 2;
            display: grid;
            place-items: center;
            width: 46px;
            height: 46px;
            margin-top: -23px;
            border: 1px solid rgba(255, 255, 255, .7);
            border-radius: 50%;
            background: rgba(255, 255, 255, .18);
            backdrop-filter: blur(5px);
            color: var(--white);
            transition: background .2s ease, border-color .2s ease;

            &:hover {
                background: var(--coral);
                border-color: var(--coral);
            }

            &.single-prev {
                left: 18px;
            }

            &.single-next {
                right: 18px;
            }
        }

        & .single-counter {
            position: absolute;
            right: 20px;
            bottom: 18px;
            z-index: 2;
            padding: 6px 13px;
            border-radius: 30px;
            background: rgba(21, 27, 32, .6);
            font-family: var(--display);
            font-size: 13px;
            font-weight: 700;
            color: var(--white);
        }

        & .single-thumbs {
            & .slick-slide {
                padding: 0 0 10px;

                @media (max-width: 991.98px) {
                    padding: 0 5px;
                }
            }

            & .single-thumb {
                overflow: hidden;
                border: 2px solid transparent;
                border-radius: 12px;
                cursor: pointer;
                opacity: .65;
                transition: opacity .2s ease, border-color .2s ease;

                & img {
                    width: 100%;
                    height: 120px;
                    object-fit: cover;

                    @media (max-width: 991.98px) {
                        height: 74px;
                    }
                }
            }

            & .slick-current .single-thumb {
                border-color: var(--coral);
                opacity: 1;
            }
        }

        & .single-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 370px;
            align-items: start;
            gap: 50px;

            @media (max-width: 991.98px) {
                grid-template-columns: 1fr;
                gap: 36px;
            }
        }

        & .single-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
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

        & .single-title {
            max-width: 820px;
            margin: 18px 0 16px;
            font-size: clamp(2rem, 3.2vw, 3rem);
            line-height: 1.05;
            letter-spacing: -.055em;
            color: #122e40;
        }

        & .single-location {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
            font-size: 13px;
            font-weight: 600;
            color: #73818a;

            & i {
                color: var(--coral);
            }
        }

        & .single-subtitle {
            max-width: 680px;
            font-size: 16px;
            line-height: 1.9;
            color: #667781;
        }

        & .single-price {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin: 24px 0 28px;
        }

        & .single-price-item {
            padding: 15px 20px;
            border: 1px solid #ece3dc;
            border-radius: 14px;
            background: var(--white);

            & small {
                display: block;
                font-size: 10px;
                font-weight: 800;
                letter-spacing: .12em;
                text-transform: uppercase;
                color: #8a9192;
            }

            & strong {
                font-family: var(--display);
                font-size: 26px;
                letter-spacing: -.035em;
                color: var(--coral-strong);

                & span {
                    font-family: var(--body);
                    font-size: 12px;
                    font-weight: 600;
                    letter-spacing: 0;
                    color: #858d91;
                }
            }
        }

        & .single-specs {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 12px;
            margin-bottom: 30px;
        }

        & .single-spec {
            display: flex;
            flex-direction: column;
            gap: 4px;
            padding: 16px;
            border: 1px solid #e8e6e0;
            border-radius: 13px;
            background: var(--white);

            & i {
                margin-bottom: 6px;
                font-size: 16px;
                color: var(--coral);
            }

            & strong {
                font-family: var(--display);
                font-size: 16px;
                color: var(--ink);
            }

            & span {
                font-size: 11px;
                color: #8a9192;
            }
        }

        & .single-description {
            padding: 34px;
            border: 1px solid #ede8e0;
            border-radius: 18px;
            background: var(--white);

            @media (max-width: 575.98px) {
                padding: 22px;
            }
        }

        & .single-content {
            font-size: 15px;
            line-height: 1.95;
            color: #52646d;

            & h2,
            & h3,
            & h4 {
                margin: 26px 0 12px;
                color: #162e3b;

                &:first-child {
                    margin-top: 0;
                }
            }

            & h2 {
                font-size: 28px;
            }

            & h3 {
                font-size: 22px;
            }

            & p {
                color: #52646d;
            }

            & ul,
            & ol {
                padding-left: 20px;
                line-height: 2.05;
            }

            & li::marker {
                color: var(--coral);
            }

            & img {
                height: auto;
                border-radius: 12px;
            }

            & table {
                width: 100%;
                margin-bottom: 20px;
                border-collapse: collapse;

                & td,
                & th {
                    padding: 10px 12px;
                    border: 1px solid #ece8e4;
                }
            }

            & a {
                color: var(--coral-strong);
                text-decoration: underline;
            }
        }

        & .single-empty {
            margin: 0;
            color: var(--muted);
        }

        & .single-aside {
            position: sticky;
            top: calc(var(--header-h) + 24px);
            align-self: start;

            @media (max-width: 991.98px) {
                position: static;
            }
        }

        & .single-agent {
            padding: 32px 30px;
            border-radius: 20px;
            background: #18252b;
            box-shadow: 0 30px 70px rgba(0, 0, 0, .12);
            color: var(--white);

            & h3 {
                margin: 12px 0 10px;
                font-size: 30px;
                color: var(--white);
            }

            & p {
                font-size: 13px;
                line-height: 1.85;
                color: #c7d2d2;
            }

            & .btn-abt {
                width: 100%;
                margin-top: 6px;
            }
        }

        & .single-agent-eyebrow {
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .2em;
            text-transform: uppercase;
            color: #ffa1a8;
        }

        & .single-agent-perks {
            margin: 18px 0 22px;
            padding: 18px 0 0;
            border-top: 1px solid rgba(255, 255, 255, .12);
            list-style: none;

            & li {
                display: flex;
                align-items: center;
                gap: 10px;
                margin-bottom: 9px;
                font-size: 12px;
                color: #e3e9ea;
            }

            & i {
                color: var(--coral-soft);
            }
        }

        & .single-agent-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 16px;
            font-size: 12px;
            font-weight: 700;
            color: #e3e9ea;

            &:hover {
                color: var(--coral-soft);
            }
        }

        & .single-agent-phone {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 12px;
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, .12);
            font-size: 13px;
            font-weight: 700;
            color: var(--white);

            & i {
                color: var(--coral-soft);
            }

            &:hover {
                color: var(--coral-soft);
            }
        }
    }
</style>

<section class="single-property" id="single-property">
    <div class="container-global">
        <ol class="single-breadcrumb single-anim">
            <?php foreach ($single_breadcrumb as $crumb): ?>
                <li>
                    <?php if ($crumb->link): ?>
                        <a href="<?= $crumb->link ?>"><?= $crumb->label ?></a>
                    <?php else: ?>
                        <span><?= $crumb->label ?></span>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ol>

        <?php if (!empty($single_images)): ?>
            <div class="single-gallery single-anim <?= count($single_images) < 2 ? 'single' : '' ?>">
                <div class="single-main">
                    <div class="single-main-slider">
                        <?php foreach ($single_images as $i => $image): ?>
                            <div class="single-main-slide">
                                <img src="<?= $image ?>" alt="<?= htmlspecialchars(abt_plain($single->title)) ?> <?= $i + 1 ?>" <?= $i > 0 ? 'loading="lazy"' : '' ?>>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php if (count($single_images) > 1): ?>
                        <button type="button" class="single-arrow single-prev" aria-label="Previous image"><i class="fa-solid fa-arrow-left"></i></button>
                        <button type="button" class="single-arrow single-next" aria-label="Next image"><i class="fa-solid fa-arrow-right"></i></button>
                        <span class="single-counter"><span class="single-current">1</span> / <?= count($single_images) ?></span>
                    <?php endif; ?>
                </div>
                <?php if (count($single_images) > 1): ?>
                    <div class="single-thumbs">
                        <?php foreach ($single_images as $i => $image): ?>
                            <div class="single-thumb">
                                <img src="<?= $image ?>" alt="Thumbnail <?= $i + 1 ?>" loading="lazy">
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="single-layout">
            <div class="single-info">
                <div class="single-head single-anim">
                    <span class="single-badge"><?= htmlspecialchars($single_type) ?></span>
                </div>
                <h1 class="single-title single-anim"><?= $single->title ?></h1>
                <p class="single-location single-anim"><i class="fa-solid fa-location-dot"></i><?= htmlspecialchars($single_location) ?></p>
                <?php if (!empty(trim($single->custom_field_1 ?? ''))): ?>
                    <p class="single-subtitle single-anim"><?= $single->custom_field_1 ?></p>
                <?php endif; ?>

                <?php if (!empty($single_prices)): ?>
                    <div class="single-price single-anim">
                        <?php foreach ($single_prices as $price): ?>
                            <div class="single-price-item">
                                <small><?= htmlspecialchars($price->name) ?></small>
                                <strong><?= $price->currency ?> <?= $price->value ?><?php if ($price->unit !== ''): ?> <span>/ <?= htmlspecialchars($price->unit) ?></span><?php endif; ?></strong>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($single_specs)): ?>
                    <div class="single-specs single-anim">
                        <?php foreach ($single_specs as $spec): ?>
                            <div class="single-spec">
                                <i class="<?= $spec->icon ?>"></i>
                                <strong><?= htmlspecialchars($spec->value) ?></strong>
                                <span><?= htmlspecialchars($spec->label) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="single-description single-anim">
                    <div class="single-content">
                        <?php if (!empty(trim($single->content ?? ''))): ?>
                            <?= $single->content ?>
                        <?php else: ?>
                            <p class="single-empty">No information available yet. Please message our team on WhatsApp for more details.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <aside class="single-aside single-anim">
                <div class="single-agent">
                    <span class="single-agent-eyebrow"><?= $single_agent->eyebrow ?></span>
                    <h3><?= $single_agent->title ?></h3>
                    <p><?= $single_agent->desc ?></p>
                    <ul class="single-agent-perks">
                        <?php foreach ($single_agent->perks as $perk): ?>
                            <li><i class="fa-solid fa-circle-check"></i><?= $perk ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <a href="<?= $single_agent->link ?>" target="_blank" rel="noopener noreferrer" class="btn-abt btn-coral is-large"><i class="<?= $single_agent->icon ?>"></i> <span><?= $single_agent->button ?></span></a>
                    <a href="<?= $single_agent->more->link ?>" class="single-agent-link"><?= $single_agent->more->label ?> <i class="fa-solid fa-arrow-right"></i></a>
                    <?php if ($single_agent->phone): ?>
                        <a href="<?= abt_wa_link($data) ?>" target="_blank" rel="noopener" class="single-agent-phone"><i class="fa-brands fa-whatsapp"></i><?= htmlspecialchars($single_agent->phone) ?></a>
                    <?php endif; ?>
                </div>
            </aside>
        </div>
    </div>
</section>

<?= $func->sidebar('singleproduct', $single->package_id ?? ''); ?>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const { animate, stagger, hover } = Motion;
        const ease = [0.22, 1, 0.36, 1];
        const section = document.getElementById('single-property');
        const $main = $(section).find('.single-main-slider');
        const $thumbs = $(section).find('.single-thumbs');
        const current = section.querySelector('.single-current');

        if ($thumbs.length) {
            const desktop = window.matchMedia('(min-width: 992px)');

            const initGallery = function () {
                const start = $main.hasClass('slick-initialized') ? $main.slick('slickCurrentSlide') : 0;

                if ($main.hasClass('slick-initialized')) {
                    $main.slick('unslick');
                }
                if ($thumbs.hasClass('slick-initialized')) {
                    $thumbs.slick('unslick');
                }

                $main.slick({
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    arrows: true,
                    fade: true,
                    speed: 500,
                    rows: 0,
                    initialSlide: start,
                    prevArrow: $(section).find('.single-prev'),
                    nextArrow: $(section).find('.single-next'),
                    asNavFor: $thumbs
                });

                $thumbs.slick({
                    slidesToShow: desktop.matches ? 4 : (window.innerWidth < 576 ? 4 : 5),
                    slidesToScroll: 1,
                    vertical: desktop.matches,
                    verticalSwiping: desktop.matches,
                    arrows: false,
                    focusOnSelect: true,
                    infinite: true,
                    rows: 0,
                    initialSlide: start,
                    asNavFor: $main
                });

                current.textContent = start + 1;
            };

            initGallery();

            $main.on('afterChange', function (event, slick, index) {
                current.textContent = index + 1;
            });

            desktop.addEventListener('change', initGallery);
        }

        animate(section.querySelectorAll('.single-anim'), { opacity: [0, 1], y: [30, 0] }, { duration: 0.8, delay: stagger(0.08), ease: ease });

        hover(section.querySelectorAll('.single-main, .single-agent'), function (el) {
            animate(el, { y: -4 }, { type: 'spring', stiffness: 300, damping: 22 });
            return function () {
                animate(el, { y: 0 }, { type: 'spring', stiffness: 300, damping: 22 });
            };
        });
    });
</script>
