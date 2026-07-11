<div class="container-fluid px-4">
    <div class="pt-3 pb-2 mb-4">
        <h1 style="color: #F97316; font-weight: 700; font-size: 24px;">
            <i class="fas fa-calendar-alt me-2"></i> Kelola Jadwal
        </h1>
        <p class="text-muted mb-0">Atur jadwal pelatihan PUSKOM</p>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success" style="background: #ecfdf5; border-left: 4px solid #10b981; border-radius: 12px;">
            <i class="fas fa-check-circle"></i> <?= $this->session->flashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger" style="background: #fef2f2; border-left: 4px solid #ef4444; border-radius: 12px;">
            <i class="fas fa-exclamation-triangle"></i> <?= $this->session->flashdata('error') ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
            <h6 class="m-0" style="color: #F97316; font-weight: 700;">
                <i class="fas fa-list-ul"></i> Daftar Jadwal
            </h6>
            <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#tambahModal" style="background: #F97316; border-radius: 10px;">
                <i class="fas fa-plus"></i> Tambah Jadwal
            </button>
        </div>
        <div class="card-body" style="padding: 0;">
            <div class="table-responsive">
                <table class="table table-hover" style="margin-bottom: 0;">
                    <thead style="background: #F97316;">
                        <tr>
                            <th style="color: white; border: none; padding: 14px 16px;">No</th>
                            <th style="color: white; border: none; padding: 14px 16px;">Judul</th>
                            <th style="color: white; border: none; padding: 14px 16px;">Tanggal</th>
                            <th style="color: white; border: none; padding: 14px 16px;">Waktu</th>
                            <th style="color: white; border: none; padding: 14px 16px;">Tempat</th>
                            <th style="color: white; border: none; padding: 14px 16px;">Kuota</th>
                            <th style="color: white; border: none; padding: 14px 16px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($jadwal as $j): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><strong><?= $j->judul ?></strong></td>
                                <td><span class="badge" style="background: #fff7ed; color: #F97316; padding: 6px 12px; border-radius: 20px;"><?= date('d/m/Y', strtotime($j->tanggal)) ?></span></td>
                                <td><i class="fas fa-clock" style="color: #F97316;"></i> <?= $j->waktu_mulai ?> - <?= $j->waktu_selesai ?></td>
                                <td><i class="fas fa-map-marker-alt" style="color: #F97316;"></i> <?= $j->tempat ?></td>
                                <td><span class="badge" style="background: #e0f2fe; color: #0284c7;"><?= $j->kuota ?></span></td>
                                <td>
                                    <a href="<?= site_url('admin/peserta_jadwal/' . $j->id_jadwal) ?>" class="btn btn-sm" style="background: #F97316; color: white; border-radius: 10px;">Peserta</a>
                                    <button class="btn btn-sm" data-toggle="modal" data-target="#editModal<?= $j->id_jadwal ?>" style="background: #fef3c7; color: #d97706; border-radius: 10px;">Edit</button>
                                    <a href="<?= base_url('admin/hapus_jadwal/' . $j->id_jadwal) ?>" class="btn btn-sm" style="background: #fef2f2; color: #dc2626; border-radius: 10px;" onclick="return confirm('Yakin hapus?')">Hapus</a>
                                </td>
                            </tr>

                            <!-- Modal Edit -->
                            <div class="modal fade" id="editModal<?= $j->id_jadwal ?>" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content" style="border-radius: 20px;">
                                        <div class="modal-header" style="background: #F97316; border: none;">
                                            <h5 class="modal-title" style="color: white;">Edit Jadwal</h5>
                                            <button type="button" class="close" data-dismiss="modal" style="color: white;">&times;</button>
                                        </div>
                                        <form action="<?= base_url('admin/edit_jadwal/' . $j->id_jadwal) ?>" method="post">
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <label>Judul</label>
                                                    <input type="text" name="judul" class="form-control" value="<?= $j->judul ?>" required>
                                                </div>
                                                <div class="form-group">
                                                    <label>Deskripsi</label>
                                                    <textarea name="deskripsi" class="form-control" rows="2"><?= $j->deskripsi ?></textarea>
                                                </div>
                                                <div class="form-group">
                                                    <label>Tanggal</label>
                                                    <input type="date" name="tanggal" class="form-control" value="<?= $j->tanggal ?>" required>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label>Waktu Mulai</label>
                                                        <input type="time" name="waktu_mulai" class="form-control" value="<?= $j->waktu_mulai ?>" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label>Waktu Selesai</label>
                                                        <input type="time" name="waktu_selesai" class="form-control" value="<?= $j->waktu_selesai ?>" required>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label>Tempat</label>
                                                    <input type="text" name="tempat" class="form-control" value="<?= $j->tempat ?>" required>
                                                </div>
                                                <div class="form-group">
                                                    <label>Kuota</label>
                                                    <input type="number" name="kuota" class="form-control" value="<?= $j->kuota ?>" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary" style="background: #F97316;">Update</button>
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-header" style="background: #F97316; border: none;">
                <h5 class="modal-title" style="color: white;">Tambah Jadwal Baru</h5>
                <button type="button" class="close" data-dismiss="modal" style="color: white;">&times;</button>
            </div>
            <form action="<?= base_url('admin/tambah_jadwal') ?>" method="post">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Judul</label>
                        <input type="text" name="judul" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <label>Waktu Mulai</label>
                            <input type="time" name="waktu_mulai" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label>Waktu Selesai</label>
                            <input type="time" name="waktu_selesai" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Tempat</label>
                        <input type="text" name="tempat" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Kuota</label>
                        <input type="number" name="kuota" class="form-control" value="50" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" style="background: #F97316;">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>