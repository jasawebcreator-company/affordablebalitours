<?php
$blog_single = $data->result;
$blog_single_read = max(1, ceil(str_word_count(strip_tags($blog_single->content ?? '')) / 200));
$blog_single_date_raw = !empty($blog_single->publish_date) && strpos((string) $blog_single->publish_date, '0000') !== 0 ? $blog_single->publish_date : ($blog_single->created_at ?? '');
$blog_single_date = !empty($blog_single_date_raw) ? date('d M Y', strtotime($blog_single_date_raw)) : '';
$blog_single_cover = !empty($blog_single->img_cover_url) ? $blog_single->img_cover_url : ($blog_single->img_thumb_url ?? '');
$blog_single_breadcrumb = json_decode(json_encode([
    ['link' => base_url(), 'label' => 'Home'],
    ['link' => base_url(ROUTE_BLOG . 'all'), 'label' => 'Travel Blog'],
    ['link' => '', 'label' => abt_plain($blog_single->title)],
]));
$blog_single_cta = json_decode(json_encode([
    'eyebrow' => 'Your Bali, Your Way',
    'title' => "Don't just visit Bali. <em>Make it your own.</em>",
    'desc' => 'Dreaming of hidden waterfalls, timeless temples or beautiful beaches? Your perfect trip starts with a conversation.',
    'button' => ['label' => 'Plan My Custom Tour', 'link' => abt_wa_link($data, 'Hello ' . abt_brand($data) . '! I would like to plan a custom Bali tour.')],
]));
?>

<style>
    .blog-detail-section {
        padding: 34px 0 100px;
        background: #fcfaf6;

        @media (max-width: 767.98px) {
            padding: 24px 0 70px;
        }

        & .blog-detail-breadcrumb {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 0 0 34px;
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

        & .blog-detail-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 350px;
            align-items: start;
            gap: 50px;

            @media (max-width: 991.98px) {
                grid-template-columns: 1fr;
            }
        }

        & .blog-detail-main > .eyebrow {
            margin-bottom: 16px;
        }

        & h1 {
            margin: 0 0 18px;
            font-size: clamp(2rem, 3.2vw, 3rem);
            line-height: 1.07;
            letter-spacing: -.055em;
            color: #122e40;
        }

        & .blog-detail-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 10px 22px;
            margin-bottom: 28px;
            font-size: 12px;
            font-weight: 600;
            color: #73818a;

            & .meta-item {
                display: inline-flex;
                align-items: center;
                gap: 8px;
            }

            & i {
                color: var(--coral);
            }
        }

        & .blog-detail-cover {
            height: 470px;
            margin-bottom: 36px;
            overflow: hidden;
            border-radius: 22px;
            background: #a0b6b9;

            & img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            @media (max-width: 767.98px) {
                height: 300px;
            }
        }

        & .blog-detail-content {
            font-size: 16px;
            line-height: 1.95;
            color: #52646d;

            & h2,
            & h3,
            & h4 {
                margin: 34px 0 14px;
                color: #162e3b;
            }

            & h2 {
                font-size: 30px;
            }

            & h3 {
                font-size: 23px;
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
                margin: 10px 0;
                border-radius: 14px;
            }

            & blockquote {
                margin: 26px 0;
                padding: 18px 22px;
                border-left: 3px solid var(--coral);
                background: var(--white);
                font-family: var(--display);
                font-size: 19px;
                color: var(--ink);
            }

            & a {
                color: var(--coral-strong);
                text-decoration: underline;
            }
        }

        & .blog-detail-sidebar {
            position: sticky;
            top: calc(var(--header-h) + 24px);
            display: flex;
            flex-direction: column;
            gap: 24px;

            @media (max-width: 991.98px) {
                position: static;
            }
        }

        & .blog-detail-cta {
            padding: 30px 28px;
            border-radius: 20px;
            background: #18252b;
            color: var(--white);

            & h3 {
                margin: 14px 0 12px;
                font-size: 27px;
                line-height: 1.15;
                color: var(--white);

                & em {
                    font-family: var(--serif);
                    font-weight: 400;
                    color: #ffa2a7;
                }
            }

            & p {
                font-size: 13px;
                line-height: 1.85;
                color: #c7d2d2;
            }

            & .btn-abt {
                width: 100%;
            }
        }

        & .sidebar-widget {
            padding: 26px 24px;
            border: 1px solid #ede8e0;
            border-radius: 18px;
            background: var(--white);

            & h3 {
                margin: 0 0 18px;
                font-size: 19px;
            }
        }

        & .latest-articles-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        & .latest-article-item {
            display: grid;
            grid-template-columns: 78px 1fr;
            gap: 14px;
            align-items: center;

            & .thumb-wrapper {
                height: 66px;
                overflow: hidden;
                border-radius: 10px;
                background: #a0b6b9;

                & img {
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                }
            }

            & h4 {
                margin: 0 0 4px;
                font-size: 14px;
                line-height: 1.35;
                letter-spacing: -.02em;
                transition: color .2s ease;
            }

            & .item-details > div {
                display: -webkit-box;
                overflow: hidden;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                font-size: 11px;
                line-height: 1.6;
                color: #8a9192;
            }

            &:hover h4 {
                color: var(--coral);
            }
        }
    }
</style>

<section class="blog-detail-section" id="blog-detail">
    <div class="container-global">
        <ol class="blog-detail-breadcrumb" data-blog-detail-anim>
            <?php foreach ($blog_single_breadcrumb as $crumb): ?>
                <li>
                    <?php if ($crumb->link): ?>
                        <a href="<?= $crumb->link ?>"><?= $crumb->label ?></a>
                    <?php else: ?>
                        <span><?= $crumb->label ?></span>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ol>
        <div class="blog-detail-grid">
            <main class="blog-detail-main">
                <span class="eyebrow" data-blog-detail-anim><span class="dot"></span> Travel Blog</span>
                <h1 data-blog-detail-anim><?= $blog_single->title ?></h1>
                <div class="blog-detail-meta" data-blog-detail-anim>
                    <div class="meta-item">
                        <i class="fa-regular fa-user"></i>
                        <span><?= htmlspecialchars(abt_brand($data)) ?></span>
                    </div>
                    <?php if ($blog_single_date !== ''): ?>
                        <div class="meta-item">
                            <i class="fa-regular fa-calendar"></i>
                            <span><?= $blog_single_date ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="meta-item">
                        <i class="fa-solid fa-book-open"></i>
                        <span><?= $blog_single_read ?> min read</span>
                    </div>
                </div>
                <?php if (!empty($blog_single_cover)): ?>
                    <div class="blog-detail-cover" data-blog-detail-anim>
                        <img src="<?= $blog_single_cover ?>" alt="<?= htmlspecialchars(abt_plain($blog_single->title)) ?>">
                    </div>
                <?php endif; ?>
                <div class="blog-detail-content" data-blog-detail-anim>
                    <?= $blog_single->content ?>
                </div>
            </main>
            <aside class="blog-detail-sidebar" data-blog-detail-anim>
                <div class="blog-detail-cta">
                    <span class="eyebrow is-light"><span class="dot"></span> <?= $blog_single_cta->eyebrow ?></span>
                    <h3><?= $blog_single_cta->title ?></h3>
                    <p><?= $blog_single_cta->desc ?></p>
                    <a class="btn-abt btn-coral" href="<?= $blog_single_cta->button->link ?>" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-whatsapp"></i> <span><?= $blog_single_cta->button->label ?></span></a>
                </div>
                <?php $func->sidebar('mainblog'); ?>
            </aside>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const { animate, stagger, hover } = Motion;
        const section = document.getElementById('blog-detail');
        animate(section.querySelectorAll('[data-blog-detail-anim]'), { opacity: [0, 1], y: [30, 0] }, { duration: 0.8, delay: stagger(0.08), ease: [0.22, 1, 0.36, 1] });
        hover(section.querySelectorAll('.blog-detail-cta, .sidebar-widget'), function (el) {
            animate(el, { y: -4 }, { type: 'spring', stiffness: 300, damping: 22 });
            return function () {
                animate(el, { y: 0 }, { type: 'spring', stiffness: 300, damping: 22 });
            };
        });
    });
</script>
