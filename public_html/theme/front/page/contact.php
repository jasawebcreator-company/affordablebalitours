<?php
$page_hero = [
    'kicker' => 'Contact Us',
    'title' => "Let's talk about",
    'accent' => 'your trip.',
    'desc' => 'Share your travel date, group size and the places you would love to see. Our local team will help you plan a private Bali journey.',
    'image' => 'https://jwc.gotra-resources.my.id/web-upload/1747991802-23-05-2025-cubOmqQ6Mo4kpR3rhJ2WN91gZvBtVdXG.webp',
    'breadcrumb' => [
        ['label' => 'Home', 'link' => base_url()],
        ['label' => 'Contact', 'link' => ''],
    ],
];
$contact_brand = abt_brand($data);
$contact_email = trim((string) ($data->company->company_email ?? ''));
$contact_phone = trim((string) ($data->company->company_phone ?? ''));
$contact_address = trim((string) ($data->company->company_address ?? ''));
$contact_wa_number = abt_wa_number($data);
$contact_items = json_decode(json_encode(array_values(array_filter([
    $contact_wa_number !== '' ? ['icon' => 'fa-brands fa-whatsapp', 'title' => 'WhatsApp', 'label' => abt_phone_label($contact_wa_number), 'link' => 'https://wa.me/' . $contact_wa_number, 'external' => true] : null,
    $contact_phone !== '' ? ['icon' => 'fa-solid fa-phone', 'title' => 'Phone', 'label' => abt_phone_label($contact_phone), 'link' => 'tel:' . preg_replace('/[^\d+]/', '', $contact_phone), 'external' => false] : null,
    $contact_email !== '' ? ['icon' => 'fa-regular fa-envelope', 'title' => 'Email', 'label' => $contact_email, 'link' => 'mailto:' . $contact_email, 'external' => false] : null,
    $contact_address !== '' ? ['icon' => 'fa-solid fa-location-dot', 'title' => 'Address', 'label' => $contact_address, 'link' => 'https://www.google.com/maps/search/?api=1&query=' . urlencode($contact_address), 'external' => true] : null,
]))));
$contact_social_map = [
    'instagram_url' => ['label' => 'Instagram', 'icon' => 'fa-brands fa-instagram', 'base' => 'https://instagram.com/'],
    'facebook_url' => ['label' => 'Facebook', 'icon' => 'fa-brands fa-facebook-f', 'base' => 'https://facebook.com/'],
    'twitter_url' => ['label' => 'X', 'icon' => 'fa-brands fa-x-twitter', 'base' => 'https://x.com/'],
    'youtube_url' => ['label' => 'YouTube', 'icon' => 'fa-brands fa-youtube', 'base' => 'https://youtube.com/'],
    'googleplus_url' => ['label' => 'Google', 'icon' => 'fa-brands fa-google', 'base' => ''],
    'whatsapp' => ['label' => 'WhatsApp', 'icon' => 'fa-brands fa-whatsapp', 'base' => 'https://wa.me/'],
    'telegram' => ['label' => 'Telegram', 'icon' => 'fa-brands fa-telegram', 'base' => 'https://t.me/'],
    'messenger' => ['label' => 'Messenger', 'icon' => 'fa-brands fa-facebook-messenger', 'base' => 'https://m.me/'],
    'line' => ['label' => 'LINE', 'icon' => 'fa-brands fa-line', 'base' => 'https://line.me/ti/p/~'],
    'bbm' => ['label' => 'BBM', 'icon' => 'fa-solid fa-comment-dots', 'base' => ''],
];
$contact_socials = [];
foreach ($contact_social_map as $social_key => $social) {
    $social_value = trim((string) ($data->social->$social_key ?? ''));
    if ($social_value === '') {
        continue;
    }
    if (preg_match('#^https?://#i', $social_value)) {
        $social_link = $social_value;
    } elseif ($social_key === 'whatsapp') {
        $social_link = $social['base'] . $contact_wa_number;
    } elseif ($social['base'] !== '') {
        $social_link = $social['base'] . ltrim($social_value, '@');
    } else {
        $social_link = '';
    }
    if ($social_link === '') {
        continue;
    }
    $contact_socials[] = (object) ['label' => $social['label'], 'icon' => $social['icon'], 'link' => $social_link];
}
$contact = json_decode(json_encode([
    'eyebrow' => 'Get in touch',
    'title' => 'Your perfect trip starts <em>with a conversation.</em>',
    'desc' => 'The fastest way to reach us is WhatsApp. Tell us your plans and we will reply with route ideas, vehicle options and a personalized quote.',
    'button' => ['label' => 'Chat on WhatsApp', 'link' => abt_wa_link($data, 'Hello ' . $contact_brand . "! I would like to plan a private Bali tour.\n\nTravel date:\nNumber of guests:\nPickup location:\nPlaces I would love to visit:")],
    'social_title' => 'Follow our journeys',
    'map' => $contact_address !== '' ? 'https://maps.google.com/maps?q=' . urlencode($contact_address) . '&z=14&output=embed' : '',
]));
?>

<?php include __DIR__ . '/../partials/page_hero.php'; ?>

<style>
    .contact-page {
        padding: 90px 0 100px;
        background: var(--cream);

        @media (max-width: 767.98px) {
            padding: 60px 0 70px;
        }

        & .contact-row {
            display: grid;
            grid-template-columns: 5fr 7fr;
            gap: 56px;
            align-items: start;

            @media (max-width: 991.98px) {
                grid-template-columns: 1fr;
                gap: 36px;
            }
        }

        & .section-title {
            font-size: clamp(1.9rem, 2.8vw, 2.6rem);
        }

        & .contact-socials {
            margin-top: 32px;
            padding-top: 24px;
            border-top: 1px solid var(--border);

            & h3 {
                margin-bottom: 14px;
                font-size: 15px;
            }

            & div {
                display: flex;
                flex-wrap: wrap;
                gap: 9px;
            }

            & a {
                display: inline-flex;
                align-items: center;
                gap: 9px;
                padding: 10px 15px;
                border: 1px solid #e3ddd7;
                border-radius: 30px;
                background: var(--white);
                font-size: 12px;
                font-weight: 700;
                color: var(--ink);

                & i {
                    color: var(--coral);
                }

                &:hover {
                    border-color: var(--coral);
                    color: var(--coral);
                }
            }
        }

        & .contact-cards {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;

            @media (max-width: 575.98px) {
                grid-template-columns: 1fr;
            }
        }

        & .contact-card {
            display: flex;
            flex-direction: column;
            gap: 6px;
            height: 100%;
            padding: 24px;
            border: 1px solid #ece8e3;
            border-radius: 16px;
            background: var(--white);
            transition: border-color .2s ease, box-shadow .2s ease;

            &:hover {
                border-color: #f3bdc1;
                box-shadow: var(--shadow);
                color: var(--ink);
            }

            & i {
                display: grid;
                place-items: center;
                width: 44px;
                height: 44px;
                margin-bottom: 10px;
                border-radius: 12px;
                background: var(--coral-pale);
                font-size: 18px;
                color: var(--coral-strong);
            }

            & small {
                font-size: 10px;
                font-weight: 800;
                letter-spacing: .14em;
                text-transform: uppercase;
                color: #8a9192;
            }

            & strong {
                font-family: var(--display);
                font-size: 17px;
                font-weight: 600;
                line-height: 1.4;
                letter-spacing: -.02em;
                word-break: break-word;
            }
        }

        & .contact-map {
            height: 330px;
            margin-top: 16px;
            overflow: hidden;
            border-radius: 16px;
            background: #dfe3e1;

            & iframe {
                width: 100%;
                height: 100%;
                border: 0;
            }
        }
    }
</style>

<section class="contact-page" id="contact-page" data-reveal-section>
    <div class="container-global contact-row">
        <div>
            <span class="eyebrow" data-reveal><span class="dot"></span> <?= $contact->eyebrow ?></span>
            <h2 class="section-title" data-reveal><?= $contact->title ?></h2>
            <p class="section-lead" data-reveal><?= $contact->desc ?></p>
            <div data-reveal>
                <a class="btn-abt btn-coral is-large" href="<?= $contact->button->link ?>" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> <?= $contact->button->label ?></a>
            </div>
            <?php if (!empty($contact_socials)): ?>
                <div class="contact-socials" data-reveal>
                    <h3><?= $contact->social_title ?></h3>
                    <div>
                        <?php foreach ($contact_socials as $social): ?>
                            <a href="<?= $social->link ?>" target="_blank" rel="noopener"><i class="<?= $social->icon ?>"></i> <?= $social->label ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <div>
            <div class="contact-cards">
                <?php foreach ($contact_items as $contact_item): ?>
                    <a class="contact-card" href="<?= $contact_item->link ?>" <?= $contact_item->external ? 'target="_blank" rel="noopener"' : '' ?> data-reveal-card data-hover-lift>
                        <i class="<?= $contact_item->icon ?>"></i>
                        <small><?= $contact_item->title ?></small>
                        <strong><?= htmlspecialchars($contact_item->label) ?></strong>
                    </a>
                <?php endforeach; ?>
            </div>
            <?php if ($contact->map !== ''): ?>
                <div class="contact-map" data-reveal-card>
                    <iframe src="<?= $contact->map ?>" title="<?= htmlspecialchars($contact_brand) ?> location" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
