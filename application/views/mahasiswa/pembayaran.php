<div style="margin-left: 260px; width: calc(100% - 260px); box-sizing: border-box; padding: 20px;">

    <div class="container-fluid">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom">
            <h1 class="h2" style="color: #f97316; font-weight: 700;"> Upload Bukti Pembayaran </h1>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Form Upload Pembayaran</h6>
            </div>
            <div class="card-body">
                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
                <?php endif; ?>
                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
                <?php endif; ?>

                <?php if ($pembayaran): ?>
                    <div class="alert alert-info">
                        <strong>Status Pembayaran Saat Ini:</strong>
                        <?php
                        if ($pembayaran->status_pembayaran == 'valid') {
                            echo '<span class="badge badge-success">✓ VALID</span>';
                        } elseif ($pembayaran->status_pembayaran == 'pending') {
                            echo '<span class="badge badge-warning">⏳ PENDING</span>';
                        } else {
                            echo '<span class="badge badge-danger">✗ DITOLAK</span>';
                        }
                        ?>
                        <?php if ($pembayaran->keterangan): ?>
                            <br><small class="text-muted">Keterangan: <?= $pembayaran->keterangan ?></small>
                        <?php endif; ?>
                    </div>

                    <?php if ($pembayaran->bukti_pembayaran): ?>
                        <div class="text-center mb-3">
                            <p>Bukti Pembayaran Sebelumnya:</p>
                            <?php
                            $ext = pathinfo($pembayaran->bukti_pembayaran, PATHINFO_EXTENSION);
                            if (in_array($ext, ['jpg', 'jpeg', 'png'])): ?>
                                <img src="<?= base_url('uploads/pembayaran/' . $pembayaran->bukti_pembayaran) ?>" class="img-fluid" style="max-height: 200px;">
                            <?php else: ?>
                                <a href="<?= base_url('uploads/pembayaran/' . $pembayaran->bukti_pembayaran) ?>" target="_blank" class="btn btn-sm btn-info">
                                    Lihat File PDF
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <?php if ($this->session->flashdata('success')): ?>
                    <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                        ✅ <?php echo $this->session->flashdata('success'); ?>
                    </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('error')): ?>
                    <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                        ❌ <?php echo $this->session->flashdata('error'); ?>
                    </div>
                <?php endif; ?>


                <form action="<?= base_url('mahasiswa/upload_pembayaran') ?>" method="post" enctype="multipart/form-data">
                    <div class="form-group mb-3">
                        <label class="form-label">Upload Bukti Pembayaran</label>
                        <input type="file" name="bukti_pembayaran" class="form-control" accept="image/*,.pdf" required>
                        <small class="text-muted d-block mt-1">Format: JPG, JPEG, PNG, PDF (Max 2MB)</small>
                    </div>
                    <button type="submit" class="btn btn-primary px-4">Upload</button>
                </form>
            </div>
        </div>
    </div>

</div>

<style>
    @media (max-width: 768px) {
        div[style*="margin-left"] {
            margin-left: 0 !important;
            width: 100% !important;
        }
    }
</style>