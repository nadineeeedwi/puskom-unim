<div class="content-area">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Data Biodata Mahasiswa</h5>
        </div>
        <div class="card-body">
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
            <?php endif; ?>
            
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Prodi Pilihan 1</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach($biodata as $b): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $b->nim ?? '-' ?></td>
                            <td><?= $b->nama ?></td>
                            <td><?= $b->email ?></td>
                            <td><?= $b->prodi_1 ?></td>
                            <td>
                                <span class="badge bg-<?= $b->status == 'pending' ? 'warning' : ($b->status == 'approved' ? 'success' : 'danger') ?>">
                                    <?= ucfirst($b->status) ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-info" data-toggle="modal" data-target="#detailModal<?= $b->id_biodata ?>">
                                    <i class="bi bi-eye"></i> Detail
                                </button>
                                <form method="POST" action="<?= base_url('admin/update_biodata_status/'.$b->id_biodata) ?>" style="display:inline;">
                                    <select name="status" class="form-select form-select-sm d-inline-block" style="width:auto;">
                                        <option value="pending" <?= $b->status == 'pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="approved" <?= $b->status == 'approved' ? 'selected' : '' ?>>Approved</option>
                                        <option value="rejected" <?= $b->status == 'rejected' ? 'selected' : '' ?>>Rejected</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary">Update</button>
                                </form>
                            </td>
                        </tr>
                        
                        <!-- Modal Detail -->
                        <div class="modal fade" id="detailModal<?= $b->id_biodata ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Detail Biodata - <?= $b->nama ?></h5>
                                        <button type="button" class="btn-close" data-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p><strong>NIM:</strong> <?= $b->nim ?? '-' ?></p>
                                                <p><strong>Nama:</strong> <?= $b->nama ?></p>
                                                <p><strong>Email:</strong> <?= $b->email ?></p>
                                                <p><strong>Tempat Lahir:</strong> <?= $b->tempat_lahir ?></p>
                                                <p><strong>Tanggal Lahir:</strong> <?= date('d/m/Y', strtotime($b->tanggal_lahir)) ?></p>
                                                <p><strong>Jenis Kelamin:</strong> <?= $b->jenis_kelamin ?></p>
                                                <p><strong>No KTP:</strong> <?= $b->no_ktp ?></p>
                                                <p><strong>No Telp:</strong> <?= $b->no_telp ?></p>
                                            </div>
                                            <div class="col-md-6">
                                                <p><strong>Prodi 1:</strong> <?= $b->prodi_1 ?></p>
                                                <p><strong>Prodi 2:</strong> <?= $b->prodi_2 ?></p>
                                                <p><strong>Alamat:</strong> <?= $b->alamat ?></p>
                                                <p><strong>Nama Sekolah:</strong> <?= $b->nama_sekolah ?></p>
                                                <p><strong>Nama Ayah:</strong> <?= $b->nama_ayah ?? '-' ?></p>
                                                <p><strong>Nama Ibu:</strong> <?= $b->nama_ibu ?></p>
                                                <p><strong>Status:</strong> <?= ucfirst($b->status) ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        
                        <?php if(empty($biodata)): ?>
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data biodata</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>