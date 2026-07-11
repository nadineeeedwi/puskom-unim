<div class="main-content">

    <div class="content-body">

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h4 class="fw-bold mb-1" style="color: #f97316;">
                    <?= $page_title ?? 'Daftar Peserta' ?>
                </h4>
                <p class="text-muted mb-0">
                    <?= $page_subtitle ?? 'Lihat dan kelola peserta jadwal pelatihan' ?>: <strong><?= $jadwal->judul ?? '' ?></strong>
                </p>
            </div>
            <a href="<?= base_url('admin/jadwal') ?>" class="btn btn-outline-orange">
                <i class="bi bi-arrow-left"></i> Kembali ke Jadwal
            </a>
        </div>

        <div class="content-card mb-4">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-borderless table-sm mb-0">
                        <tr>
                            <td width="120"><strong>Judul</strong></td>
                            <td>: <?= $jadwal->judul ?? '-' ?></td>
                        </tr>
                        <tr>
                            <td><strong>Tanggal</strong></td>
                            <td>: <?= date('d F Y', strtotime($jadwal->tanggal ?? '')) ?></td>
                        </tr>
                        <tr>
                            <td><strong>Waktu</strong></td>
                            <td>: <?= $jadwal->waktu_mulai ?? '-' ?> - <?= $jadwal->waktu_selesai ?? '-' ?></td>
                        </tr>
                        <tr>
                            <td><strong>Tempat</strong></td>
                            <td>: <?= $jadwal->tempat ?? '-' ?></td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-borderless table-sm mb-0">
                        <tr>
                            <td width="120"><strong>Kuota</strong></td>
                            <td>: <?= $jadwal->kuota ?? '-' ?> peserta</td>
                        </tr>
                        <tr>
                            <td><strong>Terdaftar</strong></td>
                            <td>: <?= count($peserta) ?> peserta</td>
                        </tr>
                        <tr>
                            <td><strong>Sisa Kuota</strong></td>
                            <td>: <?= ($jadwal->kuota ?? 0) - count($peserta) ?> peserta</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="content-card">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
                <h5 class="fw-semibold mb-0" style="color: #f97316;">
                    <i class="bi bi-people-fill me-2"></i> Daftar Peserta
                </h5>
                <span class="badge-pending">Total: <?= count($peserta) ?> Peserta</span>
            </div>

            <?php if (empty($peserta)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-inbox fs-1" style="color: #ccc;"></i>
                    <p class="text-muted mt-3">Belum ada peserta yang mendaftar untuk jadwal ini.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-custom table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIM</th>
                                <th>Nama Lengkap</th>
                                <th>Email</th>
                                <th>Tanggal Daftar</th>
                                <th>Status Kehadiran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($peserta as $p): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $p->nim ?? '-' ?></td>
                                    <td><?= $p->nama_lengkap ?? '-' ?></td>
                                    <td><?= $p->email ?? '-' ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($p->tanggal_daftar ?? '')) ?></td>
                                    <td>
                                        <?php if ($p->status_kehadiran == 'hadir'): ?>
                                            <span class="badge-success"><i class="bi bi-check-circle"></i> Hadir</span>
                                        <?php elseif ($p->status_kehadiran == 'tidak_hadir'): ?>
                                            <span class="badge-pending"><i class="bi bi-x-circle"></i> Tidak Hadir</span>
                                        <?php else: ?>
                                            <span class="badge-pending"><i class="bi bi-clock"></i> Belum Absen</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <form action="<?= base_url('admin/update_kehadiran/' . $p->id_pendaftaran) ?>" method="POST" class="d-inline">
                                            <select name="status_kehadiran" class="form-control form-control-sm d-inline" style="width: auto; display: inline-block;" onchange="this.form.submit()">
                                                <option value="">- Pilih Status -</option>
                                                <option value="hadir" <?= ($p->status_kehadiran == 'hadir') ? 'selected' : '' ?>>Hadir</option>
                                                <option value="tidak_hadir" <?= ($p->status_kehadiran == 'tidak_hadir') ? 'selected' : '' ?>>Tidak Hadir</option>
                                            </select>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<style>
    /* Style tambahan untuk tabel */
    .table-custom {
        width: 100%;
        border-collapse: collapse;
    }

    .table-custom thead th {
        background: #fff5f0;
        color: #f97316;
        font-weight: 600;
        padding: 12px 15px;
        border-bottom: 2px solid #ffe0d0;
    }

    .table-custom tbody td {
        padding: 12px 15px;
        border-bottom: 1px solid #f0e6df;
        vertical-align: middle;
    }

    .table-custom tbody tr:hover {
        background: #fffaf5;
    }

    .badge-pending {
        background: #fff3e0;
        color: #f97316;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .badge-success {
        background: #e8f5e9;
        color: #2e7d32;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .btn-outline-orange {
        background: transparent;
        border: 1px solid #f97316;
        color: #f97316;
        border-radius: 12px;
        padding: 8px 20px;
        transition: all 0.2s;
    }

    .btn-outline-orange:hover {
        background: #f97316;
        color: white;
        text-decoration: none;
    }

    .content-card {
        background: white;
        border-radius: 20px;
        border: 1px solid #ffe0d0;
        padding: 1.5rem 2rem;
    }

    .content-body {
        padding-left: 1.5rem;
        padding-right: 1.5rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .table-custom thead {
            display: none;
        }

        .table-custom tbody tr {
            display: block;
            margin-bottom: 15px;
            border: 1px solid #ffe0d0;
            border-radius: 12px;
            padding: 10px;
        }

        .table-custom tbody td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: none;
            padding: 8px 10px;
        }

        .table-custom tbody td:before {
            content: attr(data-label);
            font-weight: 600;
            color: #f97316;
            width: 40%;
        }
    }
</style>

<script>
    $(document).ready(function() {
        // Untuk responsive table - menambahkan data-label
        $('.table-custom tbody td').each(function() {
            var index = $(this).index();
            var label = $('.table-custom thead th').eq(index).text();
            $(this).attr('data-label', label);
        });

        // Tombol toggle mobile untuk sidebar jika dibutuhkan
        if ($('#mobileToggleBtn').length === 0) {
            $('.topbar-white .d-flex:first-child').prepend( <
                button class = "mobile-toggle me-2"
                id = "mobileToggleBtn" > < i class = "bi bi-list" > < /i></button >
            );
        }

        $('#mobileToggleBtn').on('click', function() {
            $('#adminSidebar').toggleClass('open');
        });

        // Dropdown Bootstrap 4
        $('.dropdown-toggle').dropdown();
    });
</script>