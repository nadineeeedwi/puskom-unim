<div class="sidebar-wrapper">
    <div class="sidebar-header">
        <div class="header-icon-box">
            <i class="bi bi-mortarboard-fill"></i>
        </div>
        <div class="header-text-box">
            <h1>PUSKOM UNIM</h1>
            <p>Mahasiswa Panel</p>
        </div>
    </div>

    <ul class="sidebar-menu">
        <li class="<?= ($this->uri->segment(2) == 'biodata') ? 'active' : '' ?>">
            <a href="<?= base_url('mahasiswa/biodata') ?>">
                <i class="bi bi-person-vcard"></i>
                <span>Biodata</span>
            </a>
        </li>
        <li class="<?= ($this->uri->segment(2) == 'jadwal') ? 'active' : '' ?>">
            <a href="<?= base_url('mahasiswa/jadwal') ?>">
                <i class="bi bi-calendar3"></i>
                <span>Jadwal</span>
            </a>
        </li>
        <li class="<?= ($this->uri->segment(2) == 'pembayaran') ? 'active' : '' ?>">
            <a href="<?= base_url('mahasiswa/pembayaran') ?>">
                <i class="bi bi-credit-card-2-back"></i>
                <span>Pembayaran</span>
            </a>
        </li>
    </ul>

    <div class="sidebar-footer">
        <a href="<?= base_url('auth/logout') ?>" class="btn-logout">
            <i class="bi bi-box-arrow-right"></i>
            <span>Logout</span>
        </a>
    </div>
</div>

<style>
    .sidebar-wrapper {
        width: 260px;
        height: 100vh;
        background: white;
        border-right: 1px solid #ffe0d0;
        display: flex;
        flex-direction: column;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1000;
    }

    .sidebar-header {
        padding: 24px 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid #fff5f0;
    }

    .header-icon-box {
        width: 42px;
        height: 42px;
        background: #f97316;
        color: white;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        box-shadow: 0 4px 10px rgba(249, 115, 22, 0.2);
    }

    .header-text-box h1 {
        font-size: 1.05rem;
        font-weight: 800;
        color: #f97316;
        margin: 0;
        letter-spacing: 0.5px;
    }

    .header-text-box p {
        font-size: 0.78rem;
        color: #666;
        margin: 2px 0 0 0;
        font-weight: 500;
    }

    .sidebar-menu {
        list-style: none;
        padding: 20px 12px;
        margin: 0;
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .sidebar-menu li a {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 12px 16px;
        color: #555;
        font-size: 0.9rem;
        font-weight: 600;
        text-decoration: none;
        border-radius: 10px;
        transition: all 0.2s ease;
    }

    .sidebar-menu li a i {
        font-size: 1.2rem;
        color: #888;
        transition: all 0.2s ease;
    }

    .sidebar-menu li:hover a {
        background: #fff5f0;
        color: #f97316;
    }

    .sidebar-menu li:hover a i {
        color: #f97316;
    }

    .sidebar-menu li.active a {
        background: #f97316;
        color: white;
    }

    .sidebar-menu li.active a i {
        color: white;
    }

    .sidebar-footer {
        padding: 20px;
        border-top: 1px solid #fff5f0;
    }

    .btn-logout {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 12px;
        width: 100%;
        background: #fff5f0;
        color: #e11d48;
        font-size: 0.9rem;
        font-weight: 700;
        text-decoration: none;
        border-radius: 10px;
        transition: all 0.2s ease;
    }

    .btn-logout:hover {
        background: #ffe4e6;
        color: #be123c;
    }
</style>