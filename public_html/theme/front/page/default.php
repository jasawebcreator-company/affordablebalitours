<?php
$page_hero = [
    'kicker' => abt_brand($data),
    'title' => $data->result->title ?? '',
    'desc' => trim((string) ($data->result->custom_field_1 ?? '')),
    'image' => $data->result->img_cover_url ?? '',
];
$page_default_content = trim((string) ($data->result->content ?? ''));
?>

<?php include __DIR__ . '/../partials/page_hero.php'; ?>

<?php if ($page_default_content !== ''): ?>
<style>
    .page-default {
        padding: 80px 0 100px;
        background: var(--white);

        & .page-default-content {
            max-width: 860px;
            margin: 0 auto;
            font-size: 16px;
            line-height: 1.95;
            color: #52646d;

            & h2,
            & h3,
            & h4 {
                margin: 32px 0 14px;
                color: #162e3b;
            }

            & ul,
            & ol {
                padding-left: 20px;
            }

            & li::marker {
                color: var(--coral);
            }

            & img {
                height: auto;
                border-radius: 14px;
            }

            & a {
                color: var(--coral-strong);
                text-decoration: underline;
            }
        }
    }
</style>

<section class="page-default" id="page-default" data-reveal-section>
    <div class="container-global">
        <div class="page-default-content" data-reveal><?= $page_default_content ?></div>
    </div>
</section>
<?php endif; ?>
