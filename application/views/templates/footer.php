</div><!-- penutup app-layout -->

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    function ensureMobileToggle() {
        var sidebarId = $('#adminSidebar').length ? 'adminSidebar' : ($('#mahasiswaSidebar').length ? 'mahasiswaSidebar' : null);
        if(sidebarId && $('#mobileToggleBtn').length === 0 && $('.topbar-white').length > 0) {
            $('.topbar-white').prepend('<button class="mobile-toggle me-2" id="mobileToggleBtn"><i class="bi bi-list"></i></button>');
            $('#mobileToggleBtn').off('click').on('click', function() { $('#' + sidebarId).toggleClass('open'); });
        }
    }
    ensureMobileToggle();
    $(document).on('click', function(e) {
        if($(window).width() <= 768) {
            var sidebarId = $('#adminSidebar').length ? '#adminSidebar' : '#mahasiswaSidebar';
            if($(sidebarId).length && !$(e.target).closest(sidebarId).length && !$(e.target).closest('#mobileToggleBtn').length) {
                $(sidebarId).removeClass('open');
            }
        }
    });
    $(window).on('resize', function() {
        if($(window).width() > 768) {
            var sidebarId = $('#adminSidebar').length ? '#adminSidebar' : '#mahasiswaSidebar';
            $(sidebarId).removeClass('open');
        } else { ensureMobileToggle(); }
    });
});
</script>

</body>
</html>