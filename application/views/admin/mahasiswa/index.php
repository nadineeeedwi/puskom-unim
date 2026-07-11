<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-4">
        <h1 style="color: #F97316; font-weight: 700; font-size: 24px;">
            <i class="fas fa-users me-2"></i> Data Mahasiswa
        </h1>
        <span class="badge" style="background: #ecfdf5; color: #10b981; padding: 8px 16px; border-radius: 30px;">
            <i class="fas fa-user-check"></i> Total: <?= count($mahasiswa) ?> Mahasiswa
        </span>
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
        <div class="card-header">
            <h6 class="m-0" style="color: #F97316; font-weight: 700;">
                <i class="fas fa-list-ul"></i> Daftar Mahasiswa
            </h6>
        </div>
        <div class="card-body" style="padding: 0;">
            <div class="table-responsive">
                <table class="table table-hover" style="margin-bottom: 0;">
                    <thead style="background: #F97316;">
                        <tr>
                            <th style="color: white; border: none; padding: 14px 16px;">No</th>
                            <th style="color: white; border: none; padding: 14px 16px;">NIM</th>
                            <th style="color: white; border: none; padding: 14px 16px;">Nama Lengkap</th>
                            <th style="color: white; border: none; padding: 14px 16px;">Jurusan</th>
                            <th style="color: white; border: none; padding: 14px 16px;">Email</th>
                            <th style="color: white; border: none; padding: 14px 16px;">Status</th>
                            <th style="color: white; border: none; padding: 14px 16px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($mahasiswa as $m): ?>
                            <tr>
                                <td style="padding: 14px 16px;"><?= $no++ ?></td>
                                <td style="padding: 14px 16px;">
                                    <span class="badge" style="background: #f1f5f9; color: #475569; padding: 6px 12px; border-radius: 20px;"><?= $m->nim ?></span>
                                </td>
                                <td style="padding: 14px 16px;"><strong><?= $m->nama_lengkap ?></strong></td>
                                <td style="padding: 14px 16px;"><?= $m->jurusan ?></td>
                                <td style="padding: 14px 16px;"><?= $m->email ?></td>
                                <td style="padding: 14px 16px;">
                                    <?php if ($m->status_verifikasi == 'terverifikasi'): ?>
                                        <span class="badge" style="background: #ecfdf5; color: #10b981; padding: 6px 12px; border-radius: 20px;">Terverifikasi</span>
                                    <?php elseif ($m->status_verifikasi == 'pending'): ?>
                                        <span class="badge" style="background: #fff7ed; color: #F97316; padding: 6px 12px; border-radius: 20px;">Pending</span>
                                    <?php else: ?>
                                        <span class="badge" style="background: #fef2f2; color: #ef4444; padding: 6px 12px; border-radius: 20px;">Ditolak</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button class="btn btn-sm" data-toggle="modal" data-target="#verifModal<?= $m->id_mahasiswa ?>" style="background: #F97316; color: white; border-radius: 10px; padding: 6px 14px;">
                                        <i class="fas fa-check-double"></i> Verifikasi
                                    </button>
                                </td>
                            </tr>

                            <!-- Modal Verifikasi -->
                            <div class="modal fade" id="verifModal<?= $m->id_mahasiswa ?>" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content" style="border-radius: 20px; overflow: hidden;">
                                        <div class="modal-header" style="background: #F97316; border: none; padding: 1rem 1.5rem;">
                                            <h5 class="modal-title" style="color: white; font-weight: 700;">Verifikasi Mahasiswa</h5>
                                            <button type="button" class="close" data-dismiss="modal" style="color: white;">&times;</button>
                                        </div>
                                        <form action="<?= base_url('admin/verifikasi/' . $m->id_mahasiswa) ?>" method="post">
                                            <div class="modal-body" style="padding: 1.5rem;">
                                                <p><strong>Nama:</strong> <?= $m->nama_lengkap ?></p>
                                                <p><strong>NIM:</strong> <?= $m->nim ?></p>
                                                <div class="form-group">
                                                    <label style="font-weight: 600;">Status Verifikasi</label>
                                                    <select name="status" class="form-control" style="border-radius: 10px;">
                                                        <option value="terverifikasi">Terverifikasi</option>
                                                        <option value="pending">Pending</option>
                                                        <option value="ditolak">Ditolak</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer" style="background: #f8fafc; border: none;">
                                                <button type="submit" class="btn btn-primary" style="background: #F97316; border-radius: 10px;">Simpan</button>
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