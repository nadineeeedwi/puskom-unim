<?php
// Ambil nama dari session 'nama', jika kosong tampilkan 'Pengguna'
$nama_user = $this->session->userdata('nama') ? $this->session->userdata('nama') : 'Pengguna';
$role = $this->session->userdata('role');
?>

<div class="main-content">
    <div class="topbar-white">
        <div class="user-info">
            <i class="bi bi-bell fs-5" style="color: #f97316; cursor: pointer;"></i>
            <div class="dropdown">
                <div class="user-avatar" data-toggle="dropdown">
                    <i class="bi bi-person-circle"></i>
                    <span style="color: #333;"><?= htmlspecialchars($nama_user) ?></span>
                    <i class="bi bi-chevron-down" style="font-size: 0.8rem;"></i>
                </div>
                <div class="dropdown-menu dropdown-menu-right">
                    <?php if ($role == 'admin'): ?>
                        <a class="dropdown-item" href="<?= base_url('admin/profile') ?>">
                            <i class="bi bi-person"></i> Profile
                        </a>
                    <?php else: ?>
                        <a class="dropdown-item" href="<?= base_url('mahasiswa/biodata') ?>">
                            <i class="bi bi-person"></i> Profil Saya
                        </a>
                    <?php endif; ?>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="<?= base_url('auth/logout') ?>">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>