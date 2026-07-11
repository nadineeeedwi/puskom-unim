<div class="container">
    <style>
        body {
            background-color: #fdf6ec;
            /* Background cream senada */
        }

        .card-custom {
            max-width: 850px;
            /* Membatasi lebar maksimal form agar tidak terlalu melar di layar PC */
            margin: 0 auto;
            border-radius: 12px !important;
            overflow: hidden;
            border: none;
        }

        .card-header-custom {
            background-color: #ff6b00 !important;
            /* Warna oranye PUSKOM */
            color: white;
            padding: 18px 20px !important;
        }

        .card-header-custom h5 {
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin: 0;
        }

        .form-group {
            margin-bottom: 1rem;
            /* Jarak vertikal antar baris yang pas */
        }

        .form-group label {
            font-weight: 600;
            color: #495057;
            font-size: 13px;
            /* Ukuran label sedikit diperkecil agar rapi */
            margin-bottom: 0.3rem;
        }

        /* Mengatur tinggi dan ukuran font input agar seimbang & tidak terpotong */
        .form-control {
            height: 38px !important;
            /* Tinggi standar komponen UI modern */
            border-radius: 6px !important;
            border: 1px solid #ced4da;
            font-size: 13.5px;
            padding: 6px 12px;
            line-height: 1.5;
            color: #495057;
        }

        /* Khusus area Alamat (Textarea) */
        textarea.form-control {
            height: auto !important;
            min-height: 38px;
        }

        /* Efek fokus */
        .form-control:focus {
            border-color: #ff6b00;
            box-shadow: 0 0 0 0.2rem rgba(255, 107, 0, 0.2);
        }

        /* Ukuran Tombol Daftar */
        .btn-custom-orange {
            background-color: #ff6b00;
            border-color: #ff6b00;
            color: white;
            font-weight: bold;
            height: 42px;
            /* Tinggi tombol diselaraskan dengan input */
            font-size: 15px;
            border-radius: 6px;
            transition: all 0.2s ease-in-out;
        }

        .btn-custom-orange:hover {
            background-color: #e05e00;
            border-color: #e05e00;
            color: white;
        }

        /* Reset background biru akibat autofill Chrome */
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus {
            -webkit-text-fill-color: #495057;
            -webkit-box-shadow: 0 0 0px 1000px #ffffff inset;
            transition: background-color 5000s ease-in-out 0s;
        }

        .login-link {
            font-size: 14px;
            color: #ff6b00;
            font-weight: 500;
            text-decoration: none;
        }

        .login-link:hover {
            color: #e05e00;
            text-decoration: underline;
        }
    </style>

    <div class="row justify-content-center align-items-center" style="min-height: 100vh; padding: 30px 0;">
        <div class="col-12">
            <div class="card card-custom shadow-lg">
                <div class="card-header text-center card-header-custom">
                    <h5>Registrasi Mahasiswa PUSKOM UNIM</h5>
                </div>
                <div class="card-body p-4">
                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show p-2 mb-3" style="font-size: 13px;">
                            <?= $this->session->flashdata('error') ?>
                            <button type="button" class="close py-2" data-dismiss="alert">&times;</button>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('auth/do_register') ?>" method="post">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>NIM *</label>
                                    <input type="text" name="nim" class="form-control" placeholder="Masukkan NIM" required>
                                </div>
                                <div class="form-group">
                                    <label>Nama Lengkap *</label>
                                    <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama sesuai ijazah" required>
                                </div>
                                <div class="form-group">
                                    <label>Tempat Lahir *</label>
                                    <input type="text" name="tempat_lahir" class="form-control" placeholder="Kota lahir" required>
                                </div>
                                <div class="form-group">
                                    <label>Tanggal Lahir *</label>
                                    <input type="date" name="tanggal_lahir" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Jenis Kelamin *</label>
                                    <select name="jenis_kelamin" class="form-control" required>
                                        <option value="" disabled selected>-- Pilih Jenis Kelamin --</option>
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Agama *</label>
                                    <select name="agama" class="form-control" required>
                                        <option value="" disabled selected>-- Pilih Agama --</option>
                                        <option>Islam</option>
                                        <option>Kristen</option>
                                        <option>Katholik</option>
                                        <option>Hindu</option>
                                        <option>Budha</option>
                                        <option>Khonghuchu</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Alamat *</label>
                                    <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat lengkap rumah" required></textarea>
                                </div>
                                <div class="form-group">
                                    <label>No HP *</label>
                                    <input type="text" name="no_hp" class="form-control" placeholder="Contoh: 0812345xxx" required>
                                </div>
                                <div class="form-group">
                                    <label>Email *</label>
                                    <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
                                </div>
                                <div class="form-group">
                                    <label>Jurusan *</label>
                                    <select name="jurusan" class="form-control" required>
                                        <option value="" disabled selected>-- Pilih Jurusan --</option>
                                        <option>Akutansi</option>
                                        <option>Ilmu Komunikasi</option>
                                        <option>Ilmu Pemerintahan</option>
                                        <option>Informatika</option>
                                        <option>Manajemen</option>
                                        <option>Pendidikan Bahasa Indonesia</option>
                                        <option>Pendidikan Bahasa Inggris</option>
                                        <option>Pendidikan Kepelatihan Olahraga</option>
                                        <option>Pendidikan Matematika</option>
                                        <option>Pendidikan Agama Islam</option>
                                        <option>Teknik Industri</option>
                                        <option>Teknik Mesin</option>
                                        <option>Teknik Sipil</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Password *</label>
                                    <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
                                </div>
                                <div class="form-group">
                                    <label>Konfirmasi Password *</label>
                                    <input type="password" name="confirm_password" class="form-control" placeholder="Ulangi password" required>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3">
                            <button type="submit" class="btn btn-custom-orange btn-block">Daftar</button>
                        </div>
                    </form>
                    <hr class="my-3">
                    <div class="text-center">
                        <a href="<?= base_url('auth/login') ?>" class="login-link">Sudah punya akun? Login disini</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>