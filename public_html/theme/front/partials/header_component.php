<?php
$menu = json_decode(json_encode(simplify_menu($data->menu->primary_menu ?? [])));
$header_is_home = ($data->site_position ?? '') === 'home';
$header_current = rtrim((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? '') . strtok($_SERVER['REQUEST_URI'] ?? '', '?'), '/');
$header_address = trim((string) ($data->company->company_address ?? ''));
$header_area = $header_address !== '' ? trim(implode(', ', array_slice(array_map('trim', explode(',', $header_address)), -3))) : 'Bali, Indonesia';
$header = json_decode(json_encode([
    'logo' => $data->web->site_logo_alternative ?? '',
    'brand' => abt_brand($data),
    'area' => $header_area,
    'email' => trim((string) ($data->company->company_email ?? '')),
    'tagline' => 'Your Bali, Your Way.',
    'phone' => abt_phone_label($data->social->whatsapp ?? ($data->company->company_phone ?? '')),
    'whatsapp' => abt_wa_link($data),
    'button' => ['label' => 'Plan My Trip', 'link' => abt_wa_link($data, 'Hello ' . abt_brand($data) . '! I would like to plan a custom Bali tour.')],
]));
?>

<style>
    .site-topbar {
        background: var(--ink-deep);
        color: #c8cfd0;
        font-size: 11px;
        line-height: 1.4;

        & .topbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            min-height: 38px;
        }

        & .topbar-group {
            display: flex;
            align-items: center;
            gap: 26px;

            & span,
            & a {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                color: #c4cccf;
            }

            & a:hover {
                color: var(--white);
            }

            & i {
                font-size: 12px;
                color: #ffa6a8;
            }
        }

        & .topbar-caption {
            font-weight: 700;
            letter-spacing: .05em;
            color: var(--white) !important;
        }

        @media (max-width: 991.98px) {
            display: none;
        }
    }

    .site-header {
        position: sticky;
        top: 0;
        z-index: 1050;
        background: #23292e;
        border-bottom: 1px solid rgba(255, 255, 255, .075);
        box-shadow: 0 5px 30px rgba(0, 0, 0, .07);
        transition: background .25s ease, box-shadow .25s ease;

        &.is-scrolled {
            background: rgba(28, 34, 38, .97);
            box-shadow: 0 10px 30px rgba(0, 0, 0, .18);
            backdrop-filter: blur(14px);
        }

        & .navbar {
            min-height: var(--header-h);
            padding: 4px 15px;

            @media (max-width: 1199.98px) {
                min-height: 72px;
            }
        }

        & .navbar-brand {
            display: flex;
            align-items: center;
            flex: 0 0 auto;
            margin-right: 18px;
            padding: 0;

            & img {
                width: auto;
                height: 62px;
                max-width: none;
                object-fit: contain;
            }

            @media (max-width: 1199.98px) {
                & img {
                    height: 56px;
                }
            }

            @media (max-width: 575.98px) {
                & img {
                    height: 50px;
                }
            }
        }

        & .navbar-nav {
            align-items: center;

            & .nav-link {
                padding: 16px 11px;
                font-size: 12px;
                font-weight: 700;
                white-space: nowrap;
                color: #f0f0f0;

                &:hover,
                &.active {
                    color: var(--coral);
                }

                @media (max-width: 1399.98px) {
                    padding: 14px 8px;
                    font-size: 11px;
                }
            }

            & .dropdown-toggle::after {
                margin-left: 6px;
                vertical-align: 2px;
                border-top-width: 4px;
                border-right-width: 4px;
                border-left-width: 4px;
            }
        }

        & .dropdown-menu {
            min-width: 220px;
            margin-top: 4px;
            padding: 10px;
            border: 1px solid #eeeeee;
            border-radius: 12px;
            box-shadow: 0 15px 45px rgba(21, 30, 36, .15);

            & .dropdown-item {
                padding: 9px 12px;
                border-radius: 7px;
                font-size: 12px;
                font-weight: 600;
                color: var(--ink);

                &:hover,
                &:focus,
                &.active {
                    background: var(--coral-pale);
                    color: var(--coral-strong);
                }
            }
        }

        & .header-cta {
            padding: 12px 17px;
            font-size: 12px;
        }

        & .navbar-toggler {
            display: none;
            place-items: center;
            width: 46px;
            height: 42px;
            padding: 0;
            border: 1px solid rgba(255, 255, 255, .35);
            border-radius: 9px;
            color: var(--white);
            font-size: 18px;

            &:focus {
                outline: none;
                box-shadow: 0 0 0 2px rgba(244, 88, 99, .45);
            }
        }

        @media (max-width: 1199.98px) {
            & .navbar-toggler {
                display: grid;
            }

            & .navbar-collapse {
                margin: 0 -15px;
                padding: 10px 16px 18px;
                border-radius: 0 0 12px 12px;
                background: #23292e;
            }

            & .navbar-nav {
                align-items: stretch;

                & .nav-link {
                    padding: 10px;
                    font-size: 13px;
                }
            }

            & .dropdown-menu {
                margin: 0;
                padding: 5px 8px;
                border: 0;
                background: #2b3438;
                box-shadow: none;

                & .dropdown-item {
                    color: var(--white);

                    &:hover,
                    &:focus {
                        background: #394347;
                        color: var(--white);
                    }
                }
            }

            & .header-cta {
                width: 100%;
                margin-top: 12px;
            }
        }
    }

    .site-header:not(.is-home) {
        background: var(--white);
        border-bottom-color: #ece8e3;
        box-shadow: 0 5px 30px rgba(20, 28, 33, .06);

        &.is-scrolled {
            background: rgba(255, 255, 255, .97);
            box-shadow: 0 10px 30px rgba(20, 28, 33, .08);
            backdrop-filter: blur(14px);
        }

        & .navbar-toggler {
            border-color: #d9dfe0;
            color: var(--ink);
        }

        @media (min-width: 1200px) {
            & .navbar-nav .nav-link {
                color: var(--ink);

                &:hover,
                &.active {
                    color: var(--coral);
                }
            }
        }
    }

    .site-topbar.is-home {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1040;
        background: transparent;
        border-bottom: 1px solid rgba(255, 255, 255, .12);
    }

    .site-header.is-home {
        position: fixed;
        top: 38px;
        left: 0;
        right: 0;
        background: transparent;
        border-bottom: 1px solid rgba(255, 255, 255, .14);
        box-shadow: none;
        transition: top .3s ease, background .3s ease, box-shadow .3s ease, border-color .3s ease;

        @media (max-width: 991.98px) {
            top: 0;
        }

        &.is-scrolled {
            top: 0;
            background: rgba(255, 255, 255, .97);
            border-bottom-color: #ece8e3;
            box-shadow: 0 10px 30px rgba(20, 28, 33, .08);
            backdrop-filter: blur(14px);

            & .navbar-toggler {
                border-color: #d9dfe0;
                color: var(--ink);
            }

            @media (min-width: 1200px) {
                & .navbar-nav .nav-link {
                    color: var(--ink);

                    &:hover,
                    &.active {
                        color: var(--coral);
                    }
                }
            }
        }
    }
</style>

<a class="skip-link" href="#main-content">Skip to content</a>

<div class="site-topbar <?= $header_is_home ? 'is-home' : '' ?>">
    <div class="container-global topbar-inner">
        <div class="topbar-group">
            <span><i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($header->area) ?></span>
            <?php if ($header->email !== ''): ?>
                <a href="mailto:<?= $header->email ?>"><i class="fa-regular fa-envelope"></i> <?= $header->email ?></a>
            <?php endif; ?>
        </div>
        <div class="topbar-group">
            <span class="topbar-caption"><?= $header->tagline ?></span>
            <?php if ($header->phone !== ''): ?>
                <a href="<?= $header->whatsapp ?>" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> <?= $header->phone ?></a>
            <?php endif; ?>
        </div>
    </div>
</div>

<header class="site-header <?= $header_is_home ? 'is-home' : '' ?>" id="site-header">
    <nav class="navbar navbar-expand-xl navbar-dark container-global" aria-label="Main navigation">
        <a class="navbar-brand" href="<?= base_url() ?>" aria-label="<?= htmlspecialchars($header->brand) ?> homepage">
            <?php if (!empty($header->logo)): ?>
                <img src="<?= $header->logo ?>" alt="<?= htmlspecialchars($header->brand) ?> logo" width="110" height="62">
            <?php else: ?>
                <span class="text-white"><?= htmlspecialchars($header->brand) ?></span>
            <?php endif; ?>
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <i class="fa-solid fa-bars"></i>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto">
                <?php foreach ($menu as $menu_index => $menu_item): ?>
                    <?php $menu_link = trim((string) ($menu_item->link ?? '')); ?>
                    <?php if (!empty($menu_item->child)): ?>
                        <?php
                        $menu_active = false;
                        foreach ($menu_item->child as $menu_child) {
                            if (rtrim((string) $menu_child->link, '/') === $header_current) {
                                $menu_active = true;
                            }
                        }
                        ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle <?= $menu_active ? 'active' : '' ?>" href="#" id="menuDrop<?= $menu_index ?>" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><?= $menu_item->label ?></a>
                            <div class="dropdown-menu" aria-labelledby="menuDrop<?= $menu_index ?>">
                                <?php if ($menu_link !== '' && $menu_link !== '#'): ?>
                                    <a class="dropdown-item" href="<?= $menu_link ?>"><?= $menu_item->label ?></a>
                                <?php endif; ?>
                                <?php foreach ($menu_item->child as $menu_child): ?>
                                    <a class="dropdown-item <?= rtrim((string) $menu_child->link, '/') === $header_current ? 'active' : '' ?>" href="<?= $menu_child->link !== '' ? $menu_child->link : '#' ?>"><?= $menu_child->label ?></a>
                                <?php endforeach; ?>
                            </div>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link <?= rtrim($menu_link, '/') === $header_current ? 'active' : '' ?>" href="<?= $menu_link !== '' ? $menu_link : '#' ?>"><?= $menu_item->label ?></a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
            <a class="btn-abt btn-coral header-cta" href="<?= $header->button->link ?>" target="_blank" rel="noopener"><?= $header->button->label ?> <i class="fa-solid fa-arrow-right i-diag"></i></a>
        </div>
    </nav>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const header = document.getElementById('site-header');
        const onScroll = function () {
            header.classList.toggle('is-scrolled', window.scrollY > (header.classList.contains('is-home') ? 10 : 40));
        };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });

        if (window.Motion) {
            Motion.animate(header.querySelectorAll('.navbar-brand, .navbar-nav > li, .header-cta'), { opacity: [0, 1], y: [-12, 0] }, { duration: 0.6, delay: Motion.stagger(0.04), ease: [0.22, 1, 0.36, 1] });
        }
    });
</script>
