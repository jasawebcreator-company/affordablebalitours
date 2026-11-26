# Affordable Bali Tours

Website theme for [affordablebalitours.com](https://affordablebalitours.com), a private Bali tour, custom itinerary and car-with-driver service based in Batubulan, Gianyar.

The live site runs on the JWC / GotraSoft CMS (CodeIgniter). This repository holds the front-end theme and the static design reference it was built from.

## Structure

```
.
├── index.html, custom-bali-tour.html, custom-cars-page.html   Static design reference (Bootstrap 5)
├── css/, js/, assets/, vendor/                                  Assets for the static reference
└── public_html/
    ├── jwc_theme_config.php                                     Theme info + registered sidebars
    ├── assets/front/img/abt/                                    Theme images
    └── theme/front/
        ├── partials/        Header, footer, page hero, global style (format_style.php), helpers (functions.php)
        ├── home/            Homepage sections, one file per CMS component (home_{component}.php)
        │   └── wrapper/     Section wrappers + cards (tour, car, blog)
        ├── page/            Pages: about-us, contact, gallery, faq, custom-bali-tour, default
        ├── product/         Private charter layout for the "Hire Bali Private Driver" category
        ├── sidebar/         CMS sidebars (customtour, singleproduct, ...)
        ├── product.php, product_single.php, blog.php, blog_single.php
        └── 404.php
```

## Homepage components

Each homepage section is a CMS component that loads `theme/front/home/home_{component}.php`.

| Order | Component | File |
|---|---|---|
| 1 | slider | `home_slider.php` |
| 2 | product (grid 1, tours) | `home_product.php` → `wrapper/tours.php` |
| 3 | why | `home_why.php` |
| 4 | custom | `home_custom.php` |
| 5 | product (grid 2, cars) | `home_product.php` → `wrapper/cars.php` |
| 6 | review | `home_review.php` |
| 7 | blog | `home_blog.php` → `wrapper/blogs.php` |
| 8 | team | `home_team.php` |
| 9 | paralax | `home_paralax.php` |
| 10 | faq | `home_faq.php` |

Section titles use `Text|accent`; the part after `|` renders in italic serif coral.

## Stack

Bootstrap 4.3.1, Font Awesome 6, Slick, Lenis smooth scroll and Motion (vanilla) for entrance and hover animations, all from CDN. Fonts: Outfit, DM Sans and Georgia.

## Deploy

Upload changed files under `public_html/` to the server's `public_html/`. Server-only files such as database config, `jwc_config.php` and the CodeIgniter core are not tracked here.
