<?php
$active_menu = $active_menu ?? 'dashboard';
$admin_name = $admin_name ?? 'Administrator PUSKOM';
?>

<div class="sidebar-white" id="adminSidebar">
    <div class="sidebar-header">
        <h3><i class="bi bi-person-workspace mr-2"></i>PUSKOM UNIM</h3>
        <p>Admin Panel</p>
    </div>

    <div class="nav flex-column">
        <div class="nav-item">
            <a href="<?= base_url('admin/dashboard') ?>" class="nav-link <?= ($active_menu == 'dashboard') ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </div>
        <div class="nav-item">
            <a href="<?= base_url('admin/mahasiswa') ?>" class="nav-link <?= ($active_menu == 'mahasiswa') ? 'active' : '' ?>">
                <i class="bi bi-people"></i> Data Mahasiswa
            </a>
        </div>
        <div class="nav-item">
            <a href="<?= base_url('admin/pembayaran') ?>" class="nav-link <?= ($active_menu == 'pembayaran') ? 'active' : '' ?>">
                <i class="bi bi-credit-card"></i> Pembayaran
            </a>
        </div>
        <div class="nav-item">
            <a href="<?= base_url('admin/jadwal') ?>" class="nav-link <?= ($active_menu == 'jadwal') ? 'active' : '' ?>">
                <i class="bi bi-calendar-week"></i> Jadwal
            </a>
        </div>
        <div class="nav-item">
            <a href="<?= base_url('admin/profile') ?>" class="nav-link <?= ($active_menu == 'profile') ? 'active' : '' ?>">
                <i class="bi bi-person-circle"></i> Profile
            </a>
        </div>
    </div>

    <hr>

    <a href="<?= base_url('auth/logout') ?>" class="logout-btn">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>
</div>

<script>
    $(document).ready(function() {
        function addMobileToggle() {
            if ($('#mobileToggleBtn').length === 0 && $('.topbar-white').length > 0) {
                $('.topbar-white').prepend('<button class="mobile-toggle me-2" id="mobileToggleBtn"><i class="bi bi-list"></i></button>');
            }
        }

        addMobileToggle();

        $('#mobileToggleBtn').on('click', function() {
            $('#adminSidebar').toggleClass('open');
        });

        $(document).on('click', function(e) {
            if ($(window).width() <= 768) {
                if (!$(e.target).closest('#adminSidebar').length && !$(e.target).closest('#mobileToggleBtn').length) {
                    $('#adminSidebar').removeClass('open');
                }
            }
        });

        $(window).on('resize', function() {
            if ($(window).width() > 768) {
                $('#adminSidebar').removeClass('open');
            } else {
                addMobileToggle();
            }
        });
    });
</script>