<div class="container-fluid px-4">
    <div class="pt-3 pb-2 mb-4">
        <h1 style="color: #F97316; font-weight: 700; font-size: 24px;">
            <i class="fas fa-user-circle me-2"></i> Profile Admin
        </h1>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success" style="background: #ecfdf5; border-left: 4px solid #10b981; border-radius: 12px;">
            <i class="fas fa-check-circle"></i> <?= $this->session->flashdata('success') ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h6 class="m-0" style="color: #F97316; font-weight: 700;">
                <i class="fas fa-edit"></i> Edit Profil
            </h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url('admin/update_profile') ?>" method="post">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" class="form-control" value="<?= $admin->username ?>" readonly disabled style="background: #f1f5f9;">
                </div>
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" value="<?= $admin->nama_lengkap ?>" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?= $admin->email ?>" required>
                </div>
                <button type="submit" class="btn btn-primary" style="background: #F97316; border-radius: 10px;">Update Profil</button>
            </form>
        </div>
    </div>
</div>