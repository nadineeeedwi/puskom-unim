<div class="container-fluid px-4">
    <div class="pt-3 pb-2 mb-4">
        <h1 style="color: #F97316; font-weight: 700; font-size: 24px;">
            <i class="fas fa-credit-card me-2"></i> Data Pembayaran
        </h1>
        <p class="text-muted mb-0">Kelola dan verifikasi pembayaran mahasiswa</p>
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
                <i class="fas fa-list-ul"></i> Daftar Pembayaran
            </h6>
        </div>
        <div class="card-body" style="padding: 0;">
            <div class="table-responsive">
                <table class="table table-hover" style="margin-bottom: 0; vertical-align: middle;">
                    <thead style="background: #F97316;">
                        <tr>
                            <th style="color: white; border: none; padding: 14px 16px;">No</th>
                            <th style="color: white; border: none; padding: 14px 16px;">NIM</th>
                            <th style="color: white; border: none; padding: 14px 16px;">Nama Mahasiswa</th>
                            <th style="color: white; border: none; padding: 14px 16px;">Bukti Bayar</th>
                            <th style="color: white; border: none; padding: 14px 16px;">Tgl Upload</th>
                            <th style="color: white; border: none; padding: 14px 16px;">Status</th>
                            <th style="color: white; border: none; padding: 14px 16px; width: 180px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($pembayaran)): ?>
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 60px;">
                                    <i class="fas fa-inbox" style="font-size: 48px; color: #cbd5e1; display: block; margin-bottom: 16px;"></i>
                                    <span style="color: #94a3b8;">Belum ada data pembayaran</span>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1;
                            foreach ($pembayaran as $row): ?>
                                <tr>
                                    <td style="padding: 14px 16px;"><?= $no++ ?></td>
                                    <td style="padding: 14px 16px;">
                                        <span class="badge" style="background: #f1f5f9; color: #475569; padding: 6px 12px; border-radius: 20px;"><?= $row->nim ?></span>
                                    </td>
                                    <td style="padding: 14px 16px;"><strong><?= $row->nama ?></strong></td>

                                    <td style="padding: 14px 16px;">
                                        <?php
                                        $ext = pathinfo($row->bukti_pembayaran, PATHINFO_EXTENSION);
                                        if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])): ?>
                                            <a href="<?= base_url('uploads/pembayaran/' . $row->bukti_pembayaran) ?>" target="_blank">
                                                <img src="<?= base_url('uploads/pembayaran/' . $row->bukti_pembayaran) ?>"
                                                    alt="Bukti Bayar"
                                                    style="max-width: 100px; max-height: 70px; object-fit: cover; border-radius: 8px; border: 1px solid #e2e8f0; transition: transform 0.2s;">
                                            </a>
                                        <?php else: ?>
                                            <a href="<?= base_url('uploads/pembayaran/' . $row->bukti_pembayaran) ?>" target="_blank" class="btn btn-sm btn-light" style="border-radius: 10px; font-size: 12px; border: 1px solid #cbd5e1;">
                                                <i class="fas fa-file-pdf text-danger"></i> Lihat PDF
                                            </a>
                                        <?php endif; ?>
                                    </td>

                                    <td style="padding: 14px 16px;"><?= date('d-m-Y', strtotime($row->tanggal_upload)) ?><br><small class="text-muted"><?= date('H:i', strtotime($row->tanggal_upload)) ?></small></td>

                                    <td style="padding: 14px 16px;">
                                        <?php if ($row->status_pembayaran == 'pending'): ?>
                                            <span class="badge" style="background: #fff7ed; color: #F97316; padding: 6px 12px; border-radius: 20px;">Pending</span>
                                        <?php elseif ($row->status_pembayaran == 'valid'): ?>
                                            <span class="badge" style="background: #ecfdf5; color: #10b981; padding: 6px 12px; border-radius: 20px;">Valid</span>
                                        <?php else: ?>
                                            <span class="badge" style="background: #fef2f2; color: #ef4444; padding: 6px 12px; border-radius: 20px;">Ditolak</span>
                                        <?php endif; ?>
                                    </td>

                                    <td style="padding: 14px 16px;">
                                        <div style="display: flex; gap: 6px; width: 100%;">
                                            <button type="button" class="btn btn-sm" data-toggle="modal" data-target="#modalDetail<?= $row->id_pembayaran ?>" style="background: #F97316; color: white; border-radius: 10px; padding: 6px 12px; font-size: 13px; flex: 1;">
                                                Detail
                                            </button>

                                            <a href="<?= site_url('admin/hapus_pembayaran/' . $row->id_pembayaran) ?>" class="btn btn-sm" style="background: #fef2f2; color: #dc2626; border-radius: 10px; padding: 6px 12px; font-size: 13px; display: flex; align-items: center; justify-content: center;" onclick="return confirm('Yakin hapus?')">Hapus</a>
                                        </div>
                                    </td>
                                </tr>

                                <div class="modal fade" id="modalDetail<?= $row->id_pembayaran ?>" tabindex="-1" role="dialog" aria-labelledby="modalDetailLabel<?= $row->id_pembayaran ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content" style="border-radius: 16px; overflow: hidden;">
                                            <div class="modal-header" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                                                <h5 class="modal-title" id="modalDetailLabel<?= $row->id_pembayaran ?>" style="color: #F97316; font-weight: 700; font-size: 18px;">
                                                    <i class="fas fa-user-check me-2"></i> Detail & Verifikasi
                                                </h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background: none; border: none; font-size: 24px;">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>

                                            <form action="<?= site_url('admin/update_pembayaran/' . $row->id_pembayaran) ?>" method="post">
                                                <div class="modal-body" style="padding: 20px;">
                                                    <div style="margin-bottom: 16px;">
                                                        <label class="text-muted mb-1" style="font-size: 13px; display: block;">Mahasiswa</label>
                                                        <strong style="font-size: 16px; color: #1e293b;"><?= $row->nama ?></strong>
                                                        <span class="badge ms-2" style="background: #f1f5f9; color: #475569; padding: 4px 10px; border-radius: 12px; font-size: 12px;"><?= $row->nim ?></span>
                                                    </div>

                                                    <div class="form-group" style="margin-bottom: 16px;">
                                                        <label style="font-weight: 600; color: #475569; font-size: 14px; margin-bottom: 6px; display: block;">Status Pembayaran</label>
                                                        <select name="status" class="form-control" style="border-radius: 10px; border: 1px solid #e2e8f0; padding: 8px 12px; font-size: 14px; width: 100%;">
                                                            <option value="pending" <?= $row->status_pembayaran == 'pending' ? 'selected' : '' ?>>Pending</option>
                                                            <option value="valid" <?= $row->status_pembayaran == 'valid' ? 'selected' : '' ?>>Valid</option>
                                                            <option value="ditolak" <?= $row->status_pembayaran == 'ditolak' ? 'selected' : '' ?>>Ditolak</option>
                                                        </select>
                                                    </div>

                                                    <div class="form-group" style="margin-bottom: 0;">
                                                        <label style="font-weight: 600; color: #475569; font-size: 14px; margin-bottom: 6px; display: block;">Detail Alasan / Keterangan</label>
                                                        <textarea name="keterangan" placeholder="Tuliskan alasan penolakan atau keterangan tambahan disini..." rows="3" style="border-radius: 10px; border: 1px solid #e2e8f0; padding: 8px 12px; font-size: 13px; resize: none; width: 100%;"><?= isset($row->keterangan) ? $row->keterangan : '' ?></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer" style="background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 12px 20px;">
                                                    <button type="button" class="btn btn-light" data-dismiss="modal" style="border-radius: 10px; font-size: 14px; padding: 6px 16px;">Batal</button>
                                                    <button type="submit" class="btn" style="background: #F97316; color: white; border-radius: 10px; font-size: 14px; padding: 6px 16px; font-weight: 600;">Simpan Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>