    <meta name="theme-color" content="#171d23">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css">
    <link rel="stylesheet" href="https://unpkg.com/lenis@1.1.18/dist/lenis.css">
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
    <script src="https://unpkg.com/lenis@1.1.18/dist/lenis.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/motion@12.23.12/dist/motion.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const lenis = new Lenis({
                duration: 1.15,
                smoothWheel: true
            });

            function raf(time) {
                lenis.raf(time);
                requestAnimationFrame(raf);
            }

            requestAnimationFrame(raf);
            window.lenis = lenis;

            document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
                anchor.addEventListener('click', function (e) {
                    const hash = this.getAttribute('href');
                    if (hash.length < 2 || this.hasAttribute('data-toggle')) {
                        return;
                    }
                    const target = document.querySelector(hash);
                    if (target) {
                        e.preventDefault();
                        lenis.scrollTo(target, { offset: -88 });
                    }
                });
            });

            if (window.Motion) {
                const { animate, inView, stagger } = Motion;
                const ease = [0.22, 1, 0.36, 1];

                document.querySelectorAll('[data-reveal-section]').forEach(function (section) {
                    const items = section.querySelectorAll('[data-reveal]');
                    const cards = section.querySelectorAll('[data-reveal-card]');
                    items.forEach(function (el) {
                        el.style.opacity = 0;
                    });
                    cards.forEach(function (el) {
                        el.style.opacity = 0;
                    });
                    if (items.length) {
                        inView(section, function () {
                            animate(items, { opacity: [0, 1], y: [34, 0] }, { duration: 0.85, delay: stagger(0.09), ease: ease });
                        }, { amount: 0, margin: '0px 0px -12% 0px' });
                    }
                    cards.forEach(function (card, index) {
                        inView(card, function () {
                            animate(card, { opacity: [0, 1], y: [46, 0] }, { duration: 0.8, delay: 0.12 + (index % 3) * 0.08, ease: ease });
                        }, { amount: 0.1 });
                    });
                });

                document.querySelectorAll('[data-hover-lift]').forEach(function (el) {
                    Motion.hover(el, function () {
                        animate(el, { y: -6 }, { type: 'spring', stiffness: 320, damping: 22 });
                        return function () {
                            animate(el, { y: 0 }, { type: 'spring', stiffness: 320, damping: 22 });
                        };
                    });
                });
            }
        });
    </script>
