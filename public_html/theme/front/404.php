<style>
    .not-found {
        position: relative;
        overflow: hidden;
        padding: 120px 0;
        background: #faf8f2;
        text-align: center;

        & .not-found-code {
            font-family: var(--serif);
            font-size: clamp(4.5rem, 12vw, 7rem);
            font-style: italic;
            line-height: 1;
            color: var(--coral);
        }

        & h1 {
            margin: 18px 0 14px;
            font-size: clamp(1.9rem, 3vw, 2.6rem);
            color: #172f39;
        }

        & p {
            max-width: 520px;
            margin: 0 auto 30px;
            font-size: 15px;
            line-height: 1.9;
            color: #5d6c72;
        }

        & .not-found-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 11px;
        }
    }
</style>

<section class="not-found" data-reveal-section>
    <div class="container-global">
        <div class="not-found-code" data-reveal>404</div>
        <h1 data-reveal>This page took a different road.</h1>
        <p data-reveal>We're sorry, but the page you were looking for doesn't exist. Let's get your Bali journey back on track.</p>
        <div class="not-found-actions" data-reveal>
            <a class="btn-abt btn-coral is-large" href="<?= base_url() ?>">Back to Home <i class="fa-solid fa-arrow-right"></i></a>
            <a class="btn-abt btn-soft is-large" href="<?= base_url(ROUTE_PRODUCT . 'all') ?>">Explore Our Tours <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>
