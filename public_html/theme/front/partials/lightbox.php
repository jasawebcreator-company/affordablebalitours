<?php if (empty($GLOBALS['jas_lightbox_loaded'])): ?>
<?php $GLOBALS['jas_lightbox_loaded'] = true; ?>
<style>
    .jas-lightbox {
        position: fixed;
        inset: 0;
        z-index: 2000;
        display: none;
        align-items: center;
        justify-content: center;
        background: rgba(18, 24, 28, .95);

        &.is-open {
            display: flex;
        }

        & .jas-lightbox-stage {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: min(1100px, 86vw);
            height: min(78vh, 760px);
            overflow: hidden;
        }

        & .jas-lightbox-img {
            max-width: 100%;
            max-height: 100%;
            border-radius: 12px;
            object-fit: contain;
            cursor: zoom-in;
            transition: transform .35s ease;

            &.is-zoomed {
                transform: scale(1.8);
                cursor: zoom-out;
            }
        }

        & .jas-lightbox-btn {
            position: absolute;
            display: grid;
            place-items: center;
            width: 46px;
            height: 46px;
            border: 1px solid rgba(255, 255, 255, .45);
            border-radius: 50%;
            background: rgba(255, 255, 255, .1);
            font-size: 16px;
            color: var(--white);
            transition: background .2s ease, border-color .2s ease;

            &:hover {
                background: var(--coral);
                border-color: var(--coral);
            }

            &.is-close {
                top: 22px;
                right: 22px;
            }

            &.is-zoom {
                top: 22px;
                right: 80px;
            }

            &.is-prev {
                top: 50%;
                left: 22px;
                margin-top: -23px;
            }

            &.is-next {
                top: 50%;
                right: 22px;
                margin-top: -23px;
            }

            @media (max-width: 575.98px) {
                width: 40px;
                height: 40px;

                &.is-prev {
                    left: 10px;
                }

                &.is-next {
                    right: 10px;
                }
            }
        }

        & .jas-lightbox-count {
            position: absolute;
            left: 50%;
            bottom: 22px;
            transform: translateX(-50%);
            font-family: var(--display);
            font-size: 13px;
            font-weight: 700;
            letter-spacing: .12em;
            color: #eeeeee;
        }
    }
</style>
<div class="jas-lightbox" id="jas-lightbox" aria-hidden="true" data-lenis-prevent>
    <button type="button" class="jas-lightbox-btn is-zoom" data-lightbox-action="zoom" aria-label="Zoom photo"><i class="fa-solid fa-magnifying-glass-plus"></i></button>
    <button type="button" class="jas-lightbox-btn is-close" data-lightbox-action="close" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
    <button type="button" class="jas-lightbox-btn is-prev" data-lightbox-action="prev" aria-label="Previous photo"><i class="fa-solid fa-arrow-left"></i></button>
    <div class="jas-lightbox-stage">
        <img class="jas-lightbox-img" src="" alt="">
    </div>
    <button type="button" class="jas-lightbox-btn is-next" data-lightbox-action="next" aria-label="Next photo"><i class="fa-solid fa-arrow-right"></i></button>
    <span class="jas-lightbox-count"></span>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const { animate } = Motion;
        const box = document.getElementById('jas-lightbox');
        const img = box.querySelector('.jas-lightbox-img');
        const count = box.querySelector('.jas-lightbox-count');
        let items = [];
        let index = 0;

        const render = function () {
            const item = items[index];
            img.classList.remove('is-zoomed');
            img.src = item.getAttribute('href');
            img.alt = item.getAttribute('data-title') || 'Affordable Bali Tours gallery photo';
            count.textContent = String(index + 1).padStart(2, '0') + ' / ' + String(items.length).padStart(2, '0');
            animate(img, { opacity: [0, 1] }, { duration: 0.35 });
        };

        const open = function (trigger) {
            const group = trigger.getAttribute('data-lightbox');
            items = Array.from(document.querySelectorAll('[data-lightbox="' + group + '"]')).filter(function (el) {
                return !el.closest('.slick-cloned');
            });
            index = Math.max(0, items.indexOf(trigger));
            box.classList.add('is-open');
            box.setAttribute('aria-hidden', 'false');
            render();
            animate(box, { opacity: [0, 1] }, { duration: 0.3 });
            if (window.lenis) {
                window.lenis.stop();
            }
        };

        const close = function () {
            box.classList.remove('is-open');
            box.setAttribute('aria-hidden', 'true');
            if (window.lenis) {
                window.lenis.start();
            }
        };

        const step = function (dir) {
            index = (index + dir + items.length) % items.length;
            render();
        };

        document.addEventListener('click', function (e) {
            const trigger = e.target.closest('[data-lightbox]');
            if (!trigger) {
                return;
            }
            e.preventDefault();
            open(trigger.closest('.slick-cloned') ? document.querySelector('[data-lightbox="' + trigger.getAttribute('data-lightbox') + '"][href="' + trigger.getAttribute('href') + '"]') : trigger);
        });

        box.addEventListener('click', function (e) {
            const action = e.target.closest('[data-lightbox-action]');
            if (action) {
                const type = action.getAttribute('data-lightbox-action');
                if (type === 'close') {
                    close();
                }
                if (type === 'prev') {
                    step(-1);
                }
                if (type === 'next') {
                    step(1);
                }
                if (type === 'zoom') {
                    img.classList.toggle('is-zoomed');
                }
                return;
            }
            if (e.target === img) {
                img.classList.toggle('is-zoomed');
                return;
            }
            if (e.target === box || e.target.classList.contains('jas-lightbox-stage')) {
                close();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (!box.classList.contains('is-open')) {
                return;
            }
            if (e.key === 'Escape') {
                close();
            }
            if (e.key === 'ArrowLeft') {
                step(-1);
            }
            if (e.key === 'ArrowRight') {
                step(1);
            }
        });

        let touchX = 0;
        box.addEventListener('touchstart', function (e) {
            touchX = e.changedTouches[0].clientX;
        }, { passive: true });
        box.addEventListener('touchend', function (e) {
            const diff = e.changedTouches[0].clientX - touchX;
            if (Math.abs(diff) > 50 && !img.classList.contains('is-zoomed')) {
                step(diff < 0 ? 1 : -1);
            }
        }, { passive: true });
    });
</script>
<?php endif; ?>
