<style>
:root {
    --coral: #f45863;
    --coral-strong: #e54b57;
    --coral-pale: #fff0ee;
    --coral-soft: #ff9ba1;
    --ink: #20272d;
    --ink-deep: #151b20;
    --ink-soft: #4a5359;
    --ink-navy: #0e2c41;
    --cream: #fbf7f2;
    --sand: #f4eee6;
    --paper: #f8f6f3;
    --aqua-soft: #e8f6f8;
    --teal: #149eaa;
    --border: #e7e3dd;
    --line: #ede9e5;
    --muted: #78818a;
    --white: #ffffff;
    --radius: 20px;
    --shadow: 0 20px 55px rgba(20, 28, 33, .09);
    --display: 'Outfit', 'DM Sans', Arial, sans-serif;
    --body: 'DM Sans', Arial, sans-serif;
    --serif: Georgia, 'Times New Roman', serif;
    --header-h: 84px;
    --colors: var(--coral);
    --color2: var(--ink);
    --color3: var(--ink-deep);
    --color4: var(--ink);
    --color5: var(--muted);
    --color6: var(--cream);
    --color7: var(--border);
    --color8: var(--coral-strong);
}

*,
*::before,
*::after {
    box-sizing: border-box;
}

html {
    scroll-padding-top: var(--header-h);
}

body {
    margin: 0;
    background: var(--white);
    color: var(--ink);
    font-family: var(--body);
    font-size: 15px;
    line-height: 1.7;
    -webkit-font-smoothing: antialiased;
    overflow-x: hidden;

    & ::selection {
        background: var(--coral);
        color: var(--white);
    }
}

h1,
h2,
h3,
h4,
h5,
h6 {
    font-family: var(--display);
    line-height: 1.13;
    letter-spacing: -.04em;
    font-weight: 600;
    color: var(--ink);
    margin-top: 0;
}

h2 {
    font-size: clamp(1.9rem, 3vw, 2.8rem);
}

h3 {
    font-size: 1.25rem;
}

p {
    margin-top: 0;
    color: var(--ink-soft);
}

a {
    color: inherit;
    text-decoration: none;
    transition: color .2s ease;

    &:hover {
        color: var(--coral);
        text-decoration: none;
    }

    &:focus-visible {
        outline: 3px solid #fdb7ba;
        outline-offset: 3px;
    }
}

img {
    max-width: 100%;
}

button {
    cursor: pointer;
    font: inherit;

    &:focus-visible {
        outline: 3px solid #fdb7ba;
        outline-offset: 3px;
    }
}

.main {
    overflow-x: clip;
}

.container-global,
.container-flat {
    width: 100%;
    max-width: 1240px;
    margin: 0 auto;
    padding: 0 15px;

    @media (max-width: 575.98px) {
        padding: 0 20px;
    }
}

.section-space {
    padding: 102px 0;

    @media (max-width: 991.98px) {
        padding: 78px 0;
    }

    @media (max-width: 767.98px) {
        padding: 65px 0;
    }
}

.grid-row {
    display: flex;
    flex-wrap: wrap;
    margin: 0 -12px;

    & > [class*="col-"] {
        padding: 0 12px;
        margin-bottom: 24px;
    }
}

.btn-abt,
.button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
    padding: 14px 22px;
    border-radius: 9px;
    border: 1px solid transparent;
    font-family: var(--body);
    font-size: 13px;
    font-weight: 800;
    letter-spacing: .01em;
    line-height: 1.3;
    white-space: normal;
    transition: background .24s ease, color .24s ease, border-color .24s ease, box-shadow .24s ease;

    & i {
        transition: transform .25s ease;
    }

    &:hover i {
        transform: translate(3px, -3px);
    }

    &.is-large {
        padding: 16px 24px;
        font-size: 14px;
    }

    &.is-block {
        width: 100%;
    }
}

.btn-coral,
.button-brand {
    background: var(--coral);
    border-color: var(--coral);
    color: var(--white);
    box-shadow: 0 8px 26px rgba(244, 88, 99, .23);

    &:hover,
    &:focus {
        background: var(--coral-strong);
        border-color: var(--coral-strong);
        color: var(--white);
        box-shadow: 0 13px 28px rgba(244, 88, 99, .25);
    }
}

.btn-soft {
    background: transparent;
    border-color: #ced5d4;
    color: #213942;

    &:hover {
        background: var(--white);
        border-color: #ef8490;
        color: var(--coral-strong);
    }
}

.btn-dark {
    background: var(--ink);
    border-color: var(--ink);
    color: var(--white);

    &:hover {
        background: #343e45;
        border-color: #343e45;
        color: var(--white);
    }
}

.btn-outline {
    background: var(--white);
    border-color: #d9dfe0;
    color: var(--ink);

    &:hover {
        background: var(--coral-pale);
        border-color: var(--coral);
        color: var(--coral);
    }
}

.eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 11px;
    margin: 0;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .21em;
    line-height: 1.4;
    color: var(--coral-strong);
    text-transform: uppercase;

    & .dot {
        display: inline-block;
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--coral);
    }

    &.is-light {
        color: #ffa0a5;
    }

    @media (max-width: 575.98px) {
        font-size: 9px;
        letter-spacing: .16em;
    }
}

.section-title {
    margin: 14px 0 15px;

    & em {
        font-family: var(--serif);
        font-style: italic;
        font-weight: 400;
        letter-spacing: -.055em;
        color: var(--coral-strong);
    }

    & span {
        font-weight: inherit;
    }

    @media (max-width: 575.98px) {
        font-size: 1.95rem;
    }
}

.section-heading {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 48px;
    margin-bottom: 40px;

    & p {
        max-width: 595px;
        margin: 0;
        font-size: 14px;
        line-height: 1.9;
        color: #667078;
    }

    @media (max-width: 991.98px) {
        flex-direction: column;
        align-items: flex-start;
        gap: 18px;
    }

    @media (max-width: 767.98px) {
        margin-bottom: 32px;

        & p {
            font-size: 13px;
        }
    }
}

.section-lead {
    max-width: 630px;
    margin: 0 0 23px;
    font-size: 14px;
    line-height: 1.95;
    color: #657179;
}

.section-side-copy {
    max-width: 425px;
    margin: 0 0 6px auto;
    font-size: 14px;
    line-height: 1.85;
    color: #68747a;

    @media (max-width: 991.98px) {
        margin-left: 0;
        max-width: 540px;
    }
}

.text-link {
    display: inline-flex;
    align-items: center;
    gap: 14px;
    padding-bottom: 7px;
    border-bottom: 1px solid var(--coral);
    font-size: 12px;
    font-weight: 800;
    letter-spacing: .075em;
    text-transform: uppercase;
    white-space: nowrap;
    color: var(--ink);

    & i {
        transition: transform .25s ease;
    }

    &:hover {
        color: var(--coral-strong);

        & i {
            transform: translate(3px, -3px);
        }
    }
}

.price-disclaimer {
    margin: 24px 0 0;
    font-size: 11px;
    line-height: 1.7;
    color: #919196;
}

.tour-card {
    display: flex;
    flex-direction: column;
    height: 100%;
    overflow: hidden;
    background: var(--white);
    border: 1px solid var(--line);
    border-radius: 18px;
    box-shadow: 0 4px 16px rgba(29, 39, 44, .035);
    transition: box-shadow .3s ease, border-color .3s ease;

    &:hover {
        border-color: #f3d3d0;
        box-shadow: var(--shadow);

        & .tour-card-photo img {
            transform: scale(1.07);
        }

        & .tour-card-arrow {
            background: var(--coral);
            border-color: var(--coral);
            color: var(--white);
        }
    }

    & .tour-card-photo {
        position: relative;
        display: block;
        flex: 0 0 auto;
        height: 240px;
        margin: 10px 10px 0;
        overflow: hidden;
        border-radius: 13px;
        background: #bac6c5;

        & img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .6s ease;
        }

        &::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(0deg, rgba(15, 24, 28, .62) 0%, transparent 46%);
            pointer-events: none;
        }

        @media (max-width: 575.98px) {
            height: 225px;
        }
    }

    & .tour-card-badge {
        position: absolute;
        top: 14px;
        left: 14px;
        z-index: 1;
        padding: 7px 12px;
        border-radius: 30px;
        background: rgba(255, 255, 255, .94);
        box-shadow: 0 3px 16px rgba(0, 0, 0, .08);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .02em;
        color: var(--ink);
    }

    & .tour-card-price {
        position: absolute;
        left: 16px;
        bottom: 14px;
        z-index: 1;
        display: flex;
        align-items: baseline;
        gap: 6px;
        color: var(--white);

        & small {
            font-size: 11px;
            font-weight: 600;
            opacity: .85;
        }

        & strong {
            font-family: var(--display);
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -.035em;
        }
    }

    & .tour-card-body {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        padding: 20px 22px 22px;

        @media (max-width: 575.98px) {
            padding: 18px 18px 20px;
        }
    }

    & .tour-card-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 6px 16px;
        font-size: 11px;
        font-weight: 600;
        color: #828b8d;

        & span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        & i {
            color: var(--coral);
        }
    }

    & h3 {
        display: -webkit-box;
        margin: 10px 0 10px;
        overflow: hidden;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        font-size: 19px;
        line-height: 1.32;

        & a:hover {
            color: var(--coral);
        }
    }

    & .tour-card-excerpt {
        display: -webkit-box;
        margin: 0 0 18px;
        overflow: hidden;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        font-size: 13px;
        line-height: 1.75;
        color: #6a757b;
    }

    & .tour-card-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: auto;
        padding-top: 16px;
        border-top: 1px solid #efebe7;
    }

    & .tour-card-link {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .02em;
        color: var(--ink);

        & i {
            font-size: 11px;
            color: var(--coral);
            transition: transform .25s ease;
        }

        &:hover {
            color: var(--coral-strong);

            & i {
                transform: translateX(4px);
            }
        }
    }

    & .tour-card-arrow {
        display: grid;
        place-items: center;
        width: 38px;
        height: 38px;
        border: 1px solid #ece6e4;
        border-radius: 50%;
        color: var(--coral);
        transition: background .25s ease, color .25s ease, border-color .25s ease;
    }
}

.car-card {
    display: flex;
    flex-direction: column;
    height: 100%;
    overflow: hidden;
    background: var(--white);
    border: 1px solid #e8e5e0;
    border-radius: 17px;
    transition: box-shadow .25s ease, border-color .25s ease;

    &:hover {
        box-shadow: 0 23px 40px rgba(18, 45, 56, .08);

        & .car-card-photo img {
            transform: scale(1.025);
        }
    }

    &.is-featured {
        border-color: #f2aeae;
        box-shadow: 0 12px 36px rgba(214, 90, 97, .055);
    }

    & .car-card-photo {
        position: relative;
        display: block;
        flex: 0 0 auto;
        height: 228px;
        overflow: hidden;
        background: linear-gradient(160deg, #eef6f7 0%, #dde9eb 100%);

        &::before {
            content: "";
            position: absolute;
            top: -70px;
            right: -50px;
            width: 230px;
            height: 230px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .55);
        }

        & img {
            position: relative;
            width: 100%;
            height: 100%;
            padding: 30px 18px 10px;
            object-fit: contain;
            mix-blend-mode: multiply;
            transition: transform .4s ease;
        }

        @media (max-width: 1199.98px) {
            height: 217px;
        }
    }

    & .car-card-badge {
        position: absolute;
        top: 18px;
        left: 18px;
        z-index: 1;
        padding: 9px 11px;
        border-radius: 5px;
        background: var(--white);
        box-shadow: 0 4px 15px rgba(16, 34, 43, .06);
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .13em;
        text-transform: uppercase;
        color: #25424c;
    }

    & .car-card-body {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        padding: 26px 26px 23px;

        @media (max-width: 1199.98px) {
            padding: 22px;
        }
    }

    & .car-card-eyebrow {
        margin-bottom: 7px;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--coral-strong);
    }

    & h3 {
        margin: 0 0 8px;
        font-size: 26px;
        font-weight: 700;
        letter-spacing: -.045em;

        & a:hover {
            color: var(--coral);
        }

        @media (max-width: 1199.98px) {
            font-size: 24px;
        }
    }

    & .car-card-sub {
        min-height: 44px;
        margin: 0 0 20px;
        font-size: 12px;
        line-height: 1.8;
        color: #879398;
    }

    & .car-card-price {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 10px;
        margin: 12px 0 20px;
        padding: 17px 0 16px;
        border-top: 1px solid #ededeb;
        border-bottom: 1px solid #ededeb;
    }

    & .car-card-prefix {
        display: block;
        margin-bottom: 3px;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: #859297;
    }

    & .car-card-amount {
        font-family: var(--display);
        font-size: 29px;
        font-weight: 700;
        line-height: 1.1;
        letter-spacing: -.055em;
        color: var(--coral);

        @media (max-width: 1199.98px) {
            font-size: 25px;
        }
    }

    & .car-card-duration {
        padding: 7px 8px;
        border: 1px solid #e7e8e5;
        border-radius: 6px;
        background: #f7f7f3;
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
        white-space: nowrap;
        color: #60747a;
    }

    & .car-card-benefits {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 13px 11px;
        margin-bottom: 24px;
        font-size: 11px;
        font-weight: 600;
        color: #586f77;

        & span {
            display: flex;
            align-items: flex-start;
            gap: 7px;
        }

        & i {
            margin-top: 2px;
            font-size: 11px;
            color: #df5660;
        }
    }

    & .car-card-button {
        justify-content: space-between;
        width: 100%;
        min-height: 47px;
        margin-top: auto;
        padding: 11px 17px;
        border-radius: 8px;
        font-family: var(--display);
        font-size: 12px;
        font-weight: 700;

        & i {
            font-size: 14px;
        }
    }

    & .btn-line {
        background: var(--white);
        border-color: #bbc9cd;
        color: #223a44;

        &:hover {
            background: #253b45;
            border-color: #253b45;
            color: var(--white);
        }
    }

    & .car-card-footnote {
        margin-top: 13px;
        font-size: 10px;
        line-height: 1.55;
        color: #939fa1;
    }
}

.blog-card {
    height: 100%;
    overflow: hidden;
    background: var(--white);
    border: 1px solid #ece8e3;
    border-radius: 15px;
    transition: box-shadow .25s ease;

    &:hover {
        box-shadow: var(--shadow);

        & .blog-card-photo img {
            transform: scale(1.06);
        }
    }

    & .blog-card-photo {
        display: block;
        height: 220px;
        overflow: hidden;
        background: #a0b6b9;

        & img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .45s ease;
        }

        @media (max-width: 767.98px) {
            height: 240px;
        }
    }

    & .blog-card-body {
        padding: 25px 24px 26px;
    }

    & .blog-card-meta {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .1em;
        text-transform: uppercase;
        color: var(--coral-strong);

        & i {
            margin: 0 4px;
            font-size: 4px;
            vertical-align: middle;
            color: #a5aab0;
        }
    }

    & h3 {
        min-height: 88px;
        margin: 13px 0 24px;
        font-size: 22px;
        line-height: 1.36;

        & a:hover {
            color: var(--coral-strong);
        }

        @media (max-width: 991.98px) {
            min-height: auto;
        }

        @media (max-width: 575.98px) {
            font-size: 20px;
        }
    }
}

.read-more {
    display: inline-flex;
    align-items: center;
    gap: 11px;
    padding-bottom: 6px;
    border-bottom: 1px solid #f4a5ab;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .04em;
    color: var(--ink);

    & i {
        transition: transform .25s ease;
    }

    &:hover {
        color: var(--coral);

        & i {
            transform: translate(3px, -3px);
        }
    }
}

.review-card {
    display: flex;
    flex-direction: column;
    height: 100%;
    padding: 30px 29px 24px;
    background: #fcfaf7;
    border: 1px solid #eee9e3;
    border-radius: 16px;

    & .review-card-mark {
        height: 62px;
        font-family: var(--serif);
        font-size: 74px;
        line-height: 1;
        color: var(--coral);
    }

    & .review-card-text {
        margin: 5px 0 22px;
        font-family: var(--display);
        font-size: 18px;
        font-weight: 500;
        line-height: 1.55;
        letter-spacing: -.02em;
        color: var(--ink);
    }

    & .review-card-author {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-top: auto;
        padding-top: 17px;
        border-top: 1px solid #e6e1da;

        & strong {
            display: block;
            font-family: var(--display);
            font-size: 14px;
            letter-spacing: -.02em;
        }

        & small {
            display: block;
            font-size: 10px;
            color: #8b9599;
        }

        & > i {
            margin-left: auto;
            font-size: 21px;
            color: #dfcac2;
        }
    }

    & .review-card-avatar {
        display: grid;
        place-items: center;
        flex: 0 0 41px;
        width: 41px;
        height: 41px;
        overflow: hidden;
        border-radius: 50%;
        background: #ffdad8;
        font-size: 12px;
        font-weight: 800;
        color: #ba4b57;

        & img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
    }

    @media (max-width: 575.98px) {
        padding: 23px;
    }
}

.list-section {
    padding: 90px 0 100px;
    background: var(--cream);

    @media (max-width: 767.98px) {
        padding: 60px 0 70px;
    }
}

.list-toolbar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 30px;
    padding-bottom: 18px;
    border-bottom: 1px solid var(--border);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .12em;
    text-transform: uppercase;
    color: #6b757b;

    & span {
        display: inline-flex;
        align-items: center;
        gap: 9px;
    }

    & i {
        color: var(--coral);
    }
}

.list-pagination {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 8px;
    margin-top: 30px;

    & a,
    & span {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-width: 44px;
        height: 44px;
        padding: 0 15px;
        justify-content: center;
        border: 1px solid var(--border);
        border-radius: 9px;
        background: var(--white);
        font-size: 13px;
        font-weight: 700;
        color: var(--ink);
    }

    & a:hover {
        border-color: var(--coral);
        color: var(--coral);
    }

    & .active {
        background: var(--coral);
        border-color: var(--coral);
        color: var(--white);
    }
}

.list-empty {
    padding: 70px 20px;
    border: 1px dashed #dcd5cc;
    border-radius: 16px;
    background: var(--white);
    text-align: center;
    color: var(--muted);

    & i {
        display: block;
        margin-bottom: 14px;
        font-size: 30px;
        color: var(--coral);
    }
}

.floating-whatsapp {
    position: fixed;
    right: 28px;
    bottom: 27px;
    z-index: 1100;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 19px;
    border-radius: 100px;
    background: #25d366;
    box-shadow: 0 8px 30px rgba(0, 0, 0, .2);
    font-size: 12px;
    font-weight: 800;
    color: var(--white);

    & i {
        font-size: 22px;
    }

    &:hover {
        background: #18bf58;
        color: var(--white);
    }

    @media (max-width: 767.98px) {
        right: 16px;
        bottom: 19px;
        padding: 11px 14px;

        & span {
            display: none;
        }

        & i {
            font-size: 23px;
        }
    }
}

.skip-link {
    position: absolute;
    top: -80px;
    left: 10px;
    z-index: 9999;
    padding: 10px 16px;
    background: var(--white);
    color: #111111;

    &:focus {
        top: 10px;
    }
}

.skiptranslate iframe {
    display: none;
}

.i-diag::before {
    display: inline-block;
    transform: rotate(-45deg);
}

@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        animation-duration: .01ms !important;
        transition-duration: .01ms !important;
    }
}
</style>
