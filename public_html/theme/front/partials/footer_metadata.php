<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.main a[href^="http"]').forEach(function (link) {
            if (link.hostname !== window.location.hostname && !link.hasAttribute('target')) {
                link.setAttribute('target', '_blank');
                link.setAttribute('rel', 'noopener noreferrer');
            }
        });
    });
</script>
