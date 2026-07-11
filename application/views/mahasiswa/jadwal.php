<div class="custom-layout-wrapper">

    <div class="main-content">
        <div class="content-body container-fluid px-4">

            <div class="hero-white">
                <h2>Jadwal Pelatihan PUSKOM</h2>
                <p>Daftar jadwal pelatihan yang tersedia di PUSKOM UNIM</p>
            </div>

            <div class="content-card">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
                    <h5 class="fw-semibold mb-0" style="color: #f97316;">
                        <i class="bi bi-calendar-week me-2"></i> Jadwal Tersedia
                    </h5>
                    <span class="badge-pending">Total: <?= count($jadwal ?? []) ?> Jadwal</span>
                </div>

                <?php if (empty($jadwal)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-calendar-x fs-1" style="color: #ccc;"></i>
                        <p class="text-muted mt-3">Belum ada jadwal pelatihan tersedia.</p>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($jadwal as $j): ?>
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card border-0 shadow-sm rounded-4 h-100" style="border: 1px solid #ffe0d0;">
                                    <div class="card-body d-flex flex-column justify-content-between">
                                        <div>
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <h6 class="fw-bold mb-0" style="color: #f97316;"><?= $j->judul ?></h6>
                                                <?php
                                                $sudah_daftar = false;
                                                if (!empty($jadwal_terdaftar_ids)):
                                                    $sudah_daftar = in_array($j->id_jadwal, $jadwal_terdaftar_ids);
                                                endif;
                                                ?>
                                                <?php if ($sudah_daftar): ?>
                                                    <span class="badge-success"><i class="bi bi-check-circle"></i> Terdaftar</span>
                                                <?php endif; ?>
                                            </div>
                                            <p class="text-muted small mb-2"><?= substr($j->deskripsi ?? '', 0, 80) ?>...</p>
                                            <hr class="my-2" style="border-color: #ffe0d0;">

                                            <div class="small text-secondary">
                                                <div class="mb-1"><i class="bi bi-geo-alt me-2" style="color: #f97316;"></i> <?= $j->tempat ?></div>
                                                <div class="mb-1"><i class="bi bi-calendar me-2" style="color: #f97316;"></i> <?= date('d F Y', strtotime($j->tanggal)) ?></div>
                                                <div class="mb-1"><i class="bi bi-clock me-2" style="color: #f97316;"></i> <?= substr($j->waktu_mulai, 0, 5) ?> - <?= substr($j->waktu_selesai, 0, 5) ?></div>

                                                <div class="mb-2">
                                                    <i class="bi bi-people me-2" style="color: #f97316;"></i>
                                                    Kuota: <strong><?= $j->total_peserta ?></strong> / <?= $j->kuota ?> peserta
                                                    <?php if ($j->total_peserta >= $j->kuota): ?>
                                                        <span class="text-danger fw-bold small ms-1">(Penuh)</span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>

                                        <div>
                                            <?php if (!$sudah_daftar): ?>
                                                <?php if ($j->total_peserta >= $j->kuota): ?>
                                                    <button class="btn btn-sm w-100 mt-2 text-center fw-semibold" disabled style="background: #fef2f2; color: #ef4444; border: 1px solid #fee2e2; border-radius: 8px; padding: 8px; cursor: not-allowed;">
                                                        <i class="bi bi-exclamation-triangle-fill me-1"></i> Kuota Sudah Terpenuhi
                                                    </button>
                                                <?php elseif ($is_verified ?? false): ?>
                                                    <a href="<?= base_url('mahasiswa/daftar_jadwal/' . $j->id_jadwal) ?>" class="btn-orange btn-sm w-100 mt-2 text-center" onclick="return confirm('Yakin ingin mendaftar jadwal ini?')">
                                                        <i class="bi bi-plus-circle"></i> Daftar Sekarang
                                                    </a>
                                                <?php else: ?>
                                                    <button class="btn-outline-orange btn-sm w-100 mt-2 text-center" disabled style="opacity: 0.5;">
                                                        <i class="bi bi-lock"></i> Verifikasi Akun Dulu
                                                    </button>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <a href="<?= base_url('mahasiswa/pembayaran') ?>" class="btn-outline-orange btn-sm w-100 mt-2 text-center">
                                                    <i class="bi bi-credit-card"></i> Lanjutkan Pembayaran
                                                </a>
                                            <?php endif; ?>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>

<style>
    .custom-layout-wrapper {
        padding-left: 260px;
        width: 100%;
        box-sizing: border-box;
        background-color: #fffaf5;
    }

    .main-content {
        width: 100%;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    .content-body {
        padding-top: 1.5rem;
        padding-bottom: 2rem;
        box-sizing: border-box;
    }

    .hero-white {
        background: white;
        border-radius: 20px;
        border: 1px solid #ffe0d0;
        padding: 1.5rem 2rem;
        margin-bottom: 1.5rem;
    }

    .hero-white h2 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #f97316;
        margin-bottom: 0.5rem;
    }

    .hero-white p {
        color: #666;
        margin-bottom: 0;
    }

    .badge-success {
        background: #e8f5e9;
        color: #2e7d32;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .badge-pending {
        background: #fff3e0;
        color: #f97316;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
    }

    .card {
        transition: transform 0.2s;
        background: white;
    }

    .card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(249, 115, 22, 0.1) !important;
    }

    /* Pendukung kelas tombol bawaan kamu jika dibutuhkan */
    .btn-orange {
        background: #f97316;
        color: white;
        border: none;
        padding: 8px;
        border-radius: 8px;
        display: block;
        text-decoration: none;
        font-weight: 600;
    }

    .btn-orange:hover {
        background: #ea580c;
        color: white;
    }

    .btn-outline-orange {
        background: transparent;
        color: #f97316;
        border: 1px solid #f97316;
        padding: 8px;
        border-radius: 8px;
        display: block;
        text-decoration: none;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .custom-layout-wrapper {
            padding-left: 0 !important;
        }
    }
</style>