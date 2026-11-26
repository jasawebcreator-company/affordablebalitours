<?php
$footer_wa_number = abt_wa_number($data);
$footer_social_map = [
    'instagram_url' => ['icon' => 'fa-brands fa-instagram', 'label' => 'Instagram'],
    'facebook_url' => ['icon' => 'fa-brands fa-facebook-f', 'label' => 'Facebook'],
    'youtube_url' => ['icon' => 'fa-brands fa-youtube', 'label' => 'YouTube'],
    'twitter_url' => ['icon' => 'fa-brands fa-x-twitter', 'label' => 'X'],
    'telegram' => ['icon' => 'fa-brands fa-telegram', 'label' => 'Telegram'],
    'messenger' => ['icon' => 'fa-brands fa-facebook-messenger', 'label' => 'Messenger'],
    'line' => ['icon' => 'fa-brands fa-line', 'label' => 'LINE'],
];
$footer_socials = [];
foreach ($footer_social_map as $social_key => $social) {
    $social_value = trim((string) ($data->social->$social_key ?? ''));
    if ($social_value === '' || !preg_match('#^https?://#i', $social_value)) {
        continue;
    }
    $footer_socials[] = ['icon' => $social['icon'], 'link' => $social_value, 'label' => $social['label']];
}
if ($footer_wa_number !== '') {
    $footer_socials[] = ['icon' => 'fa-brands fa-whatsapp', 'link' => 'https://wa.me/' . $footer_wa_number, 'label' => 'WhatsApp'];
}
$footer_phone = trim((string) ($data->company->company_phone ?? ''));
$footer_email = trim((string) ($data->company->company_email ?? ''));
$footer_address = trim((string) ($data->company->company_address ?? ''));
$footer_brand = abt_brand($data);
$footer = json_decode(json_encode([
    'logo' => $data->web->site_logo_alternative ?? '',
    'brand' => $footer_brand,
    'desc' => 'Private Bali tours, thoughtful travel experiences and flexible itineraries created for the way you want to explore.',
    'note' => 'Your Bali. Your Way.',
    'socials' => $footer_socials,
    'contact' => [
        'title' => 'Contact Us',
        'items' => array_values(array_filter([
            $footer_address !== '' ? ['icon' => 'fa-solid fa-location-dot', 'label' => $footer_address, 'link' => 'https://www.google.com/maps/search/?api=1&query=' . urlencode($footer_address), 'external' => true] : null,
            $footer_wa_number !== '' ? ['icon' => 'fa-brands fa-whatsapp', 'label' => abt_phone_label($footer_wa_number), 'link' => 'https://wa.me/' . $footer_wa_number, 'external' => true] : null,
            $footer_email !== '' ? ['icon' => 'fa-regular fa-envelope', 'label' => $footer_email, 'link' => 'mailto:' . $footer_email, 'external' => false] : null,
        ])),
        'chat' => ['label' => "Let's talk about your trip", 'link' => abt_wa_link($data, 'Hello ' . $footer_brand . ', I would like to plan a private Bali tour.')],
    ],
    'tripadvisor' => ['title' => 'Tripadvisor'],
    'copyright' => '© ' . date('Y') . ' ' . $footer_brand . '. All rights reserved.',
    'tagline' => 'Private journeys, made personal.',
    'floating' => ['label' => 'Chat with us', 'link' => abt_wa_link($data, 'Hello ' . $footer_brand . ', I would like to plan a custom Bali tour.')],
]));
?>

<style>
    .site-footer {
        background: #1c2226;
        color: var(--white);

        & .footer-top {
            display: grid;
            grid-template-columns: 1.4fr 1.3fr 1fr;
            gap: 40px;
            padding: 75px 0 70px;

            @media (max-width: 991.98px) {
                grid-template-columns: 1fr 1fr;
                gap: 42px 30px;
            }

            @media (max-width: 575.98px) {
                grid-template-columns: 1fr;
                padding: 52px 0;
            }
        }

        & .footer-brand {
            display: flex;
            align-items: center;
            width: 215px;
            height: 100px;
            margin: -10px 0 16px;
            overflow: hidden;

            & img {
                width: 225px;
                height: 129px;
                max-width: none;
                object-fit: contain;
            }
        }

        & p {
            max-width: 300px;
            font-size: 12px;
            line-height: 1.9;
            color: #abb3b6;
        }

        & .footer-note {
            margin-top: 19px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .21em;
            text-transform: uppercase;
            color: #f799a0;
        }

        & .footer-socials {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
            margin-top: 22px;

            & a {
                display: grid;
                place-items: center;
                width: 38px;
                height: 38px;
                border: 1px solid rgba(255, 255, 255, .16);
                border-radius: 50%;
                font-size: 14px;
                color: #dfe4e6;
                transition: background .2s ease, border-color .2s ease, color .2s ease;

                &:hover {
                    background: var(--coral);
                    border-color: var(--coral);
                    color: var(--white);
                }
            }
        }

        & h3 {
            margin: 13px 0 23px;
            font-size: 15px;
            letter-spacing: 0;
            color: var(--white);
        }

        & ul {
            margin: 0;
            padding: 0;
            list-style: none;

            & li {
                margin-bottom: 11px;
            }

            & a {
                font-size: 12px;
                color: #aeb9bd;

                &:hover {
                    color: var(--white);
                }
            }
        }

        & .footer-contact li {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: 12px;
            line-height: 1.9;
            color: #b4bdc0;

            & i {
                width: 16px;
                margin-top: 4px;
                font-size: 15px;
                color: var(--coral);
            }
        }

        & .footer-chat {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            margin-top: 15px;
            padding-bottom: 4px;
            border-bottom: 1px solid var(--coral);
            font-size: 12px;
            font-weight: 700;
            color: var(--white);

            &:hover {
                color: #ff959a;
            }
        }

        & .footer-tripadvisor {
            display: inline-block;
            padding: 12px;
            border-radius: 12px;
            background: var(--white);

            & ul {
                margin: 0;
                padding: 0;
                list-style: none;

                & li {
                    margin: 0;
                }
            }

            & img {
                display: block;
                max-width: 150px;
                height: auto;
            }
        }

        & .footer-bottom {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 22px 0;
            border-top: 1px solid rgba(255, 255, 255, .12);
            font-size: 10px;
            color: #a5aaac;

            @media (max-width: 767.98px) {
                flex-direction: column;
            }
        }
    }
</style>

<footer class="site-footer" id="site-footer" data-reveal-section>
    <div class="container-global">
        <div class="footer-top">
            <div data-reveal>
                <a class="footer-brand" href="<?= base_url() ?>">
                    <?php if (!empty($footer->logo)): ?>
                        <img src="<?= $footer->logo ?>" alt="<?= htmlspecialchars($footer->brand) ?> logo" loading="lazy" width="225" height="129">
                    <?php else: ?>
                        <span><?= htmlspecialchars($footer->brand) ?></span>
                    <?php endif; ?>
                </a>
                <p><?= $footer->desc ?></p>
                <div class="footer-note"><?= $footer->note ?></div>
                <?php if (!empty($footer->socials)): ?>
                    <div class="footer-socials">
                        <?php foreach ($footer->socials as $social): ?>
                            <a href="<?= $social->link ?>" target="_blank" rel="noopener" aria-label="<?= $social->label ?>"><i class="<?= $social->icon ?>"></i></a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            <div data-reveal>
                <h3><?= $footer->contact->title ?></h3>
                <ul class="footer-contact">
                    <?php foreach ($footer->contact->items as $contact_item): ?>
                        <li>
                            <i class="<?= $contact_item->icon ?>"></i>
                            <a href="<?= $contact_item->link ?>" <?= $contact_item->external ? 'target="_blank" rel="noopener"' : '' ?>><?= htmlspecialchars($contact_item->label) ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <a class="footer-chat" href="<?= $footer->contact->chat->link ?>" target="_blank" rel="noopener"><?= $footer->contact->chat->label ?> <i class="fa-solid fa-arrow-right i-diag"></i></a>
            </div>
            <div data-reveal>
                <h3><?= $footer->tripadvisor->title ?></h3>
                <div class="footer-tripadvisor">
                    <div id="TA_certificateOfExcellence442" class="TA_certificateOfExcellence"><ul id="sxjhHw9RBd" class="TA_links xObEMLCF"><li id="c88uAFhWd" class="a2a00dwTj9"><a target="_blank" href="https://www.tripadvisor.com/Attraction_Review-g297695-d26686359-Reviews-Affordable_Bali_Tour-Gianyar_Gianyar_Regency_Bali.html"><img src="https://static.tacdn.com/img2/travelers_choice/widgets/tchotel_2026_L.png" alt="TripAdvisor" class="widCOEImg" id="CDSWIDCOELOGO"/></a></li></ul></div><script async src="https://www.jscache.com/wejs?wtype=certificateOfExcellence&amp;uniq=442&amp;locationId=26686359&amp;lang=en_US&amp;year=2026&amp;display_version=2" data-loadtrk onload="this.loadtrk=true"></script>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <span><?= $footer->copyright ?></span>
            <span><?= $footer->tagline ?></span>
        </div>
    </div>
</footer>

<a class="floating-whatsapp" href="<?= $footer->floating->link ?>" target="_blank" rel="noopener" aria-label="Chat with <?= htmlspecialchars($footer->brand) ?> on WhatsApp"><i class="fa-brands fa-whatsapp"></i><span><?= $footer->floating->label ?></span></a>
