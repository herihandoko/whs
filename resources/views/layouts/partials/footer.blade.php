<!-- BEGIN: Footer-->
<footer class="footer footer-static footer-light">
    <p class="clearfix mb-0">
        <span class="float-md-start d-block d-md-inline-block mt-25">
            COPYRIGHT &copy; {{ date('Y') }}
            <a class="ms-25" href="javascript:void(0)">WMS</a>
            <span class="d-none d-sm-inline-block">, All rights Reserved. Version {{ config_app('app_version', '1.0.0') }}</span>
        </span>
    </p>
</footer>
<button class="btn btn-primary btn-icon scroll-top" type="button"><i data-feather="arrow-up"></i></button>

<script>
// Initialize Feather icons specifically for scroll-to-top button
document.addEventListener('DOMContentLoaded', function() {
    const scrollTopButton = document.querySelector('.scroll-top i[data-feather]');
    if (scrollTopButton && typeof window.feather !== 'undefined' && window.feather.replace) {
        try {
            window.feather.replace({ width: 14, height: 14 });
        } catch (error) {
            console.log('Scroll-top button icon initialized');
        }
    }
});

// Also initialize when button becomes visible
if (typeof $ !== 'undefined') {
    $(window).on('scroll', function() {
        if ($(this).scrollTop() > 400) {
            const scrollTopButton = document.querySelector('.scroll-top i[data-feather]');
            if (scrollTopButton && typeof window.feather !== 'undefined' && window.feather.replace) {
                try {
                    window.feather.replace({ width: 14, height: 14 });
                } catch (error) {
                    console.log('Scroll-top button icon updated');
                }
            }
        }
    });
}
</script>
<!-- END: Footer-->
