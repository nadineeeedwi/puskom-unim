<?php
$nama_user = $admin_name ?? 'Administrator PUSKOM';
$role = $this->session->userdata('role');
?>

<div class="content-area">

    <div class="welcome-section">
        <div class="welcome-text">
            <h2>Selamat Datang, <?= $nama_user ?>!</h2>
            <p>Anda dapat mengelola data mahasiswa, pembayaran, dan jadwal pelatihan PUSKOM UNIM dari dashboard ini.</p>
        </div>
        <div class="welcome-date">
            <i class="bi bi-calendar3"></i>
            <span><?= date('d F Y') ?></span>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
            <div class="stat-info">
                <div class="stat-value"><?= $total_mahasiswa ?? 1 ?></div>
                <div class="stat-label">TOTAL MAHASISWA</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
            <div class="stat-info">
                <div class="stat-value"><?= $pending_verifikasi ?? 0 ?></div>
                <div class="stat-label">PENDING VERIFIKASI</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-wallet2"></i></div>
            <div class="stat-info">
                <div class="stat-value"><?= $pending_pembayaran ?? 0 ?></div>
                <div class="stat-label">PENDING PEMBAYARAN</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-calendar-check"></i></div>
            <div class="stat-info">
                <div class="stat-value"><?= $total_jadwal ?? 1 ?></div>
                <div class="stat-label">TOTAL JADWAL</div>
            </div>
        </div>
    </div>

</div>

</div>
</div>
<style>
    /* WELCOME SECTION */
    .welcome-section {
        background: white;
        border-radius: 12px;
        border: 1px solid #ffe0d0;
        padding: 24px 28px;
        margin-bottom: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        box-shadow: 0 4px 12px rgba(249, 115, 22, 0.02);
    }

    .welcome-text h2 {
        font-size: 1.3rem;
        font-weight: 700;
        color: #f97316;
        margin: 0 0 6px 0;
    }

    .welcome-text p {
        color: #666;
        font-size: 0.85rem;
        margin: 0;
    }

    .welcome-date {
        background: #fff5f0;
        padding: 8px 16px;
        border-radius: 30px;
        display: flex;
        align-items: center;
        gap: 8px;
        color: #f97316;
        font-size: 0.82rem;
        font-weight: 500;
    }

    .welcome-date i {
        font-size: 1rem;
    }

    /* STATISTIK GRID */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }

    .stat-card {
        background: white;
        border-radius: 12px;
        border: 1px solid #ffe0d0;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 24px rgba(249, 115, 22, 0.12);
        border-color: #f97316;
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        background: #fff5f0;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .stat-icon i {
        font-size: 1.4rem;
        color: #f97316;
    }

    .stat-info {
        flex: 1;
    }

    .stat-value {
        font-size: 1.6rem;
        font-weight: 800;
        color: #333;
        line-height: 1.2;
    }

    .stat-label {
        font-size: 0.7rem;
        font-weight: 600;
        color: #888;
        letter-spacing: 0.5px;
        margin-top: 2px;
    }

    /* RESPONSIVE */
    @media (max-width: 1200px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
    }

    @media (max-width: 768px) {
        .welcome-section {
            padding: 18px 20px;
            margin-bottom: 20px;
        }

        .welcome-text h2 {
            font-size: 1.1rem;
        }

        .welcome-text p {
            font-size: 0.75rem;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .stat-card {
            padding: 15px;
        }

        .stat-value {
            font-size: 1.4rem;
        }
    }
</style>