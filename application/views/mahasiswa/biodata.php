<?php
$nama_user = $admin_name ?? 'Administrator PUSKOM';
$role = $this->session->userdata('role');
?>

<div class="main-content">
    <div class="content-area">

        <div class="form-container-card">

            <div class="form-main-header">
                <i class="bi bi-file-earmark-text-fill"></i>
                <span>Pendaftaran Mahasiswa Baru</span>
            </div>

            <form action="<?= base_url('mahasiswa/simpan_biodata') ?>" method="POST">

                <div class="form-section-title">A. IDENTITAS PRIBADI</div>

                <div class="form-group-row">
                    <label>Jalur Masuk</label>
                    <div class="input-field-box">
                        <select name="jalur_masuk" class="form-control-custom">
                            <option value="Jalur Tes">Jalur Tes</option>
                            <option value="Jalur Beasiswa Kabupaten">Jalur Beasiswa Kabupaten</option>
                            <option value="Beasiswa Subsidi">Beasiswa Subsidi</option>
                        </select>
                    </div>
                </div>

                <div class="form-group-row">
                    <label><span class="req">*</span> Nama</label>
                    <div class="input-field-box">
                        <input type="text" name="nama" class="form-control-custom" value="<?= $biodata['nama'] ?? '' ?>" required>
                        <small class="note-red">* diisi sesuai ijazah</small>
                    </div>
                </div>

                <div class="form-group-row">
                    <label><span class="req">*</span> Email</label>
                    <div class="input-field-box">
                        <input type="email" name="email" class="form-control-custom" value="<?= $biodata['email'] ?? '' ?>" required>
                    </div>
                </div>

                <div class="form-group-row">
                    <label><span class="req">*</span> Tempat Lahir</label>
                    <div class="input-field-box">
                        <input type="text" name="tempat_lahir" class="form-control-custom" value="<?= $biodata['tempat_lahir'] ?? '' ?>" required>
                        <small class="note-red">* diisi sesuai ijazah</small>
                    </div>
                </div>

                <div class="form-group-row">
                    <label><span class="req">*</span> Tanggal Lahir</label>
                    <div class="input-field-box">
                        <input type="date" name="tanggal_lahir" class="form-control-custom" value="<?= $biodata['tanggal_lahir'] ?? '' ?>" required>
                    </div>
                </div>

                <div class="form-group-row">
                    <label>Jenis Kelamin</label>
                    <div class="input-field-box radio-group">
                        <label class="radio-inline"><input type="radio" name="jenis_kelamin" value="Laki-laki" checked> Laki - laki</label>
                        <label class="radio-inline"><input type="radio" name="jenis_kelamin" value="Perempuan"> Perempuan</label>
                    </div>
                </div>

                <div class="form-group-row">
                    <label>Tinggi Badan</label>
                    <div class="input-field-box inline-unit">
                        <input type="text" name="tinggi_badan" class="form-control-custom short-input" value="<?= $biodata['tinggi_badan'] ?? '' ?>">
                        <span class="unit-text">Cm</span>
                    </div>
                </div>

                <div class="form-group-row">
                    <label>Berat Badan</label>
                    <div class="input-field-box inline-unit">
                        <input type="text" name="berat_badan" class="form-control-custom short-input" value="<?= $biodata['berat_badan'] ?? '' ?>">
                        <span class="unit-text">Kg</span>
                    </div>
                </div>

                <div class="form-group-row">
                    <label>Status Masuk</label>
                    <div class="input-field-box">
                        <select name="status_masuk" class="form-control-custom">
                            <option value="Baru">Baru</option>
                            <option value="Pindahan">Pindahan</option>
                        </select>
                    </div>
                </div>

                <div class="form-group-row">
                    <label><span class="req">*</span> Program Studi Pilihan 1</label>
                    <div class="input-field-box">
                        <select name="prodi_1" class="form-control-custom" required>
                            <option value="AKUNTANSI (S1)">AKUNTANSI (S1)</option>
                            <option value="ILMU KOMUNIKASI (S1)">ILMU KOMUNIKASI (S1)</option>
                            <option value="ILMU PEMERINTAHAN (S1)">ILMU PEMERINTAHAN (S1)</option>
                            <option value="INFORMATIKA (S1)">INFORMATIKA (S1)</option>
                            <option value="MANAJEMEN (S1)">MANAJEMEN (S1)</option>
                            <option value="PENDIDIKAN BAHASA INDONESIA (S1)">PENDIDIKAN BAHASA INDONESIA (S1)</option>
                            <option value="PENDIDIKAN BAHASA INGGRIS (S1)">PENDIDIKAN BAHASA INGGRIS (S1)</option>
                            <option value="PENDIDIKAN KEPELATIHAN OLAHRAGA (S1)">PENDIDIKAN KEPELATIHAN OLAHRAGA (S1)</option>
                            <option value="PENDIDIKAN MATEMATIKA (S1)">PENDIDIKAN MATEMATIKA (S1)</option>
                            <option value="PENDIDIKAN AGAMA ISLAM (S1)">PENDIDIKAN AGAMA ISLAM (S1)</option>
                            <option value="TEKNIK INDUSTRI (S1)">TEKNIK INDUSTRI (S1)</option>
                            <option value="TEKNIK MESIN (S1)">TEKNIK MESIN (S1)</option>
                            <option value="TEKNIK SIPIL (S1)">TEKNIK SIPIL (S1)</option>
                        </select>
                    </div>
                </div>

                <div class="form-group-row">
                    <label><span class="req">*</span> Program Studi Pilihan 2</label>
                    <div class="input-field-box">
                        <select name="prodi_2" class="form-control-custom" required>
                            <option value="AKUNTANSI (S1)">AKUNTANSI (S1)</option>
                            <option value="ILMU KOMUNIKASI (S1)">ILMU KOMUNIKASI (S1)</option>
                            <option value="ILMU PEMERINTAHAN (S1)">ILMU PEMERINTAHAN (S1)</option>
                            <option value="INFORMATIKA (S1)">INFORMATIKA (S1)</option>
                            <option value="MANAJEMEN (S1)">MANAJEMEN (S1)</option>
                            <option value="PENDIDIKAN BAHASA INDONESIA (S1)">PENDIDIKAN BAHASA INDONESIA (S1)</option>
                            <option value="PENDIDIKAN BAHASA INGGRIS (S1)">PENDIDIKAN BAHASA INGGRIS (S1)</option>
                            <option value="PENDIDIKAN KEPELATIHAN OLAHRAGA (S1)">PENDIDIKAN KEPELATIHAN OLAHRAGA (S1)</option>
                            <option value="PENDIDIKAN MATEMATIKA (S1)">PENDIDIKAN MATEMATIKA (S1)</option>
                            <option value="PENDIDIKAN AGAMA ISLAM (S1)">PENDIDIKAN AGAMA ISLAM (S1)</option>
                            <option value="TEKNIK INDUSTRI (S1)">TEKNIK INDUSTRI (S1)</option>
                            <option value="TEKNIK MESIN (S1)">TEKNIK MESIN (S1)</option>
                            <option value="TEKNIK SIPIL (S1)">TEKNIK SIPIL (S1)</option>
                        </select>
                    </div>
                </div>

                <div class="form-group-row">
                    <label>Pilihan Kelas</label>
                    <div class="input-field-box">
                        <select name="pilihan_kelas" class="form-control-custom">
                            <option value="Pagi">Pagi</option>
                        </select>
                    </div>
                </div>

                <div class="form-group-row">
                    <label>Kewarganegaraan</label>
                    <div class="input-field-box radio-group">
                        <label class="radio-inline"><input type="radio" name="kewarganegaraan" value="WNI" checked> WNI</label>
                        <label class="radio-inline"><input type="radio" name="kewarganegaraan" value="WNI Keturunan"> WNI Keturunan</label>
                        <label class="radio-inline"><input type="radio" name="kewarganegaraan" value="WNA"> WNA</label>
                    </div>
                </div>

                <div class="form-group-row">
                    <label><span class="req">*</span> Agama</label>
                    <div class="input-field-box">
                        <select name="agama" class="form-control-custom" required>
                            <option value="1 - ISLAM">1 - ISLAM</option>
                            <option value="2 - KRISTEN">2 - KRISTEN</option>
                            <option value="3 - KATOLIK">3 - KATOLIK</option>
                            <option value="4 - HINDU">4 - HINDU</option>
                            <option value="5 - BUDHA">5 - BUDHA</option>
                            <option value="7 - KHONGHUCHU">7 - KHONGHUCHU</option>
                        </select>
                    </div>
                </div>

                <div class="form-group-row">
                    <label><span class="req">*</span> Status Sipil</label>
                    <div class="input-field-box">
                        <select name="status_sipil" class="form-control-custom" required>
                            <option value="1 - Belum Menikah">1 - Belum Menikah</option>
                            <option value="2 - Menikah">2 - Menikah</option>
                            <option value="3 - Janda">3 - Janda</option>
                            <option value="4 - Duda">4 - Duda</option>
                        </select>
                    </div>
                </div>

                <div class="form-group-row">
                    <label><span class="req">*</span> No KTP</label>
                    <div class="input-field-box">
                        <input type="text" name="no_ktp" class="form-control-custom" value="<?= $biodata['no_ktp'] ?? '' ?>" required>
                    </div>
                </div>

                <div class="form-group-row">
                    <label><span class="req">*</span> NISN</label>
                    <div class="input-field-box">
                        <input type="text" name="nisn" class="form-control-custom" value="<?= $biodata['nisn'] ?? '' ?>" required>
                    </div>
                </div>

                <div class="form-group-row">
                    <label><span class="req">*</span> Nomor Telp/HP</label>
                    <div class="input-field-box">
                        <input type="text" name="no_telp" class="form-control-custom" value="<?= $biodata['no_telp'] ?? '' ?>" required>
                    </div>
                </div>

                <div class="form-group-row">
                    <label><span class="req">*</span> Alamat Lengkap</label>
                    <div class="input-field-box inline-layouts">
                        <input type="text" name="alamat" class="form-control-custom address-input" value="<?= $biodata['alamat'] ?? '' ?>" required>
                        <span class="label-inline"><span class="req">*</span> RT</span>
                        <input type="text" name="rt" class="form-control-custom mini-input" value="<?= $biodata['rt'] ?? '' ?>" required>
                        <span class="label-inline"><span class="req">*</span> RW</span>
                        <input type="text" name="rw" class="form-control-custom mini-input" value="<?= $biodata['rw'] ?? '' ?>" required>
                    </div>
                </div>

                <div class="form-group-row">
                    <label><span class="req">*</span> Desa/Kelurahan</label>
                    <div class="input-field-box">
                        <input type="text" name="desa" class="form-control-custom" value="<?= $biodata['desa'] ?? '' ?>" required>
                    </div>
                </div>

                <div class="form-group-row">
                    <label><span class="req">*</span> Kecamatan</label>
                    <div class="input-field-box">
                        <input type="text" name="kecamatan" class="form-control-custom" value="<?= $biodata['kecamatan'] ?? '' ?>" required>
                    </div>
                </div>

                <div class="form-group-row">
                    <label><span class="req">*</span> Kabupaten/Kota</label>
                    <div class="input-field-box">
                        <input type="text" name="kabupaten" class="form-control-custom" value="<?= $biodata['kabupaten'] ?? '' ?>" required>
                    </div>
                </div>

                <div class="form-group-row">
                    <label><span class="req">*</span> Ijazah yang digunakan</label>
                    <div class="input-field-box">
                        <select name="ijazah_used" class="form-control-custom" required>
                            <option value="1 - SMA">1 - SMA</option>
                            <option value="2 - SMK">2 - SMK</option>
                            <option value="3 - MA">3 - MA</option>
                        </select>
                    </div>
                </div>

                <div class="form-group-row">
                    <label><span class="req">*</span> Nama Sekolah</label>
                    <div class="input-field-box">
                        <input type="text" name="nama_sekolah" class="form-control-custom" value="<?= $biodata['nama_sekolah'] ?? '' ?>" required>
                    </div>
                </div>

                <div class="form-group-row">
                    <label><span class="req">*</span> Alamat Sekolah</label>
                    <div class="input-field-box">
                        <input type="text" name="alamat_sekolah" class="form-control-custom" value="<?= $biodata['alamat_sekolah'] ?? '' ?>" required>
                    </div>
                </div>

                <div class="form-group-row">
                    <label><span class="req">*</span> Provinsi Sekolah</label>
                    <div class="input-field-box">
                        <select name="provinsi_sekolah" class="form-control-custom" required>
                            <option value="JAWA TIMUR">JAWA TIMUR</option>
                            <option value="JAWA TENGAH">JAWA TENGAH</option>
                            <option value="JAWA BARAT">JAWA BARAT</option>
                        </select>
                    </div>
                </div>

                <div class="form-group-row">
                    <label>Jurusan</label>
                    <div class="input-field-box radio-group">
                        <label class="radio-inline"><input type="radio" name="jurusan_sekolah" value="IPA" checked> IPA</label>
                        <label class="radio-inline"><input type="radio" name="jurusan_sekolah" value="IPS"> IPS</label>
                        <label class="radio-inline"><input type="radio" name="jurusan_sekolah" value="Bahasa"> Bahasa</label>
                        <label class="radio-inline"><input type="radio" name="jurusan_sekolah" value="Lainnya"> Lainnya</label>
                    </div>
                </div>

                <div class="form-group-row">
                    <label><span class="req">*</span> Tahun Lulus</label>
                    <div class="input-field-box">
                        <input type="text" name="tahun_lulus" class="form-control-custom" value="<?= $biodata['tahun_lulus'] ?? '' ?>" required>
                    </div>
                </div>

                <div class="form-group-row">
                    <label><span class="req">*</span> Nomor Ijazah</label>
                    <div class="input-field-box">
                        <input type="text" name="nomor_ijazah" class="form-control-custom" value="<?= $biodata['nomor_ijazah'] ?? '' ?>" required>
                    </div>
                </div>

                <div class="form-group-row">
                    <label>Prestasi</label>
                    <div class="input-field-box">
                        <select name="prestasi" class="form-control-custom">
                            <option value="---------">---------</option>
                            <option value="Akademik">Akademik</option>
                            <option value="Non-Akademik">Non-Akademik</option>
                        </select>
                    </div>
                </div>

                <div class="form-section-title">B. DATA KELUARGA</div>

                <div class="form-group-row">
                    <label>Nama Ayah</label>
                    <div class="input-field-box">
                        <input type="text" name="nama_ayah" class="form-control-custom" value="<?= $biodata['nama_ayah'] ?? '' ?>">
                    </div>
                </div>

                <div class="form-group-row">
                    <label>Nama Ibu<span class="req">*</span></label>
                    <div class="input-field-box">
                        <input type="text" name="nama_ibu" class="form-control-custom" value="<?= $biodata['nama_ibu'] ?? '' ?>" required>
                    </div>
                </div>

                <div class="form-group-row">
                    <label>Alamat Orang Tua</label>
                    <div class="input-field-box">
                        <input type="text" name="alamat_orang_tua" class="form-control-custom" value="<?= $biodata['alamat_orang_tua'] ?? '' ?>">
                    </div>
                </div>

                <div class="form-group-row">
                    <label>Nomor Telp Orang Tua/Wali</label>
                    <div class="input-field-box">
                        <input type="text" name="telp_orang_tua" class="form-control-custom" value="<?= $biodata['telp_orang_tua'] ?? '' ?>">
                    </div>
                </div>

                <div class="form-group-row">
                    <label>Pekerjaan Ayah</label>
                    <div class="input-field-box">
                        <select name="pekerjaan_ayah" class="form-control-custom">
                            <option value="Tidak Bekerja">Tidak Bekerja</option>
                            <option value="PNS">PNS</option>
                            <option value="Karyawan Swasta">Karyawan Swasta</option>
                            <option value="Wiraswasta">Wiraswasta</option>
                            <option value="Petani">Petani</option>
                            <option value="Pensiunan">Pensiunan</option>
                        </select>
                    </div>
                </div>

                <div class="form-group-row">
                    <label>Pekerjaan Ibu</label>
                    <div class="input-field-box">
                        <select name="pekerjaan_ibu" class="form-control-custom">
                            <option value="Tidak Bekerja">Tidak Bekerja</option>
                            <option value="Ibu Rumah Tangga">Ibu Rumah Tangga</option>
                            <option value="PNS">PNS</option>
                            <option value="Karyawan Swasta">Karyawan Swasta</option>
                            <option value="Wiraswasta">Wiraswasta</option>
                            <option value="Petani">Petani</option>
                            <option value="Pensiunan">Pensiunan</option>
                        </select>
                    </div>
                </div>

                <div class="form-group-row">
                    <label>Pendidikan Ayah</label>
                    <div class="input-field-box">
                        <select name="pendidikan_ayah" class="form-control-custom">
                            <option value="Tidak Tamat SD">Tidak Tamat SD</option>
                            <option value="Tamat SD">Tamat SD</option>
                            <option value="Tamat SLTP">Tamat SLTP</option>
                            <option value="Tamat SLTA">Tamat SLTA</option>
                            <option value="Diploma">Diploma</option>
                            <option value="Sarjana">Sarjana</option>
                            <option value="Sarjana Muda">Sarjana Muda</option>
                            <option value="Pasca Sarjana">Pasca Sarjana</option>
                        </select>
                    </div>
                </div>

                <div class="form-group-row">
                    <label>Pendidikan Ibu</label>
                    <div class="input-field-box">
                        <select name="pendidikan_ibu" class="form-control-custom">
                            <option value="Tidak Tamat SD">Tidak Tamat SD</option>
                            <option value="Tamat SD">Tamat SD</option>
                            <option value="Tamat SLTP">Tamat SLTP</option>
                            <option value="Tamat SLTA">Tamat SLTA</option>
                            <option value="Diploma">Diploma</option>
                            <option value="Sarjana">Sarjana</option>
                            <option value="Sarjana Muda">Sarjana Muda</option>
                            <option value="Pasca Sarjana">Pasca Sarjana</option>
                        </select>
                    </div>
                </div>

                <div class="form-section-title">C. JALUR BEBAS TES DAN BEASISWA SUBSIDI</div>

                <div class="form-group-row">
                    <label>Ujian Nasional</label>
                    <div class="input-field-box">
                        <input type="text" name="nilai_un" class="form-control-custom" value="<?= $biodata['nilai_un'] ?? '' ?>">
                    </div>
                </div>

                <div class="form-group-row">
                    <label>Nilai Semester 3</label>
                    <div class="input-field-box">
                        <input type="text" name="nilai_sem3" class="form-control-custom" value="<?= $biodata['nilai_sem3'] ?? '' ?>">
                    </div>
                </div>

                <div class="form-group-row">
                    <label>Nilai Semester 4</label>
                    <div class="input-field-box">
                        <input type="text" name="nilai_sem4" class="form-control-custom" value="<?= $biodata['nilai_sem4'] ?? '' ?>">
                    </div>
                </div>

                <div class="form-group-row">
                    <label>Nilai Semester 5</label>
                    <div class="input-field-box">
                        <input type="text" name="nilai_sem5" class="form-control-custom" value="<?= $biodata['nilai_sem5'] ?? '' ?>">
                    </div>
                </div>

                <div class="form-section-title">D. REKOMENDASI</div>

                <div class="rekomendasi-note">
                    Siapa yang merekomendasikan untuk masuk UNIM? (jika tidak ada dapat dikosongkan)
                </div>

                <div class="form-group-row">
                    <label>Nama/NIM</label>
                    <div class="input-field-box">
                        <input type="text" name="rekomendasi_nama" class="form-control-custom" value="<?= $biodata['rekomendasi_nama'] ?? '' ?>">
                    </div>
                </div>

                <div class="form-group-row">
                    <label>Prodi</label>
                    <div class="input-field-box">
                        <input type="text" name="rekomendasi_prodi" class="form-control-custom" value="<?= $biodata['rekomendasi_prodi'] ?? '' ?>">
                    </div>
                </div>

                <div class="form-actions">
                    <div class="form-group text-right" style="margin-top: 20px;">
                        <button type="submit" class="btn btn-info" style="min-width: 100px; margin-right: 5px;">Daftar</button>

                        <button type="reset" class="btn btn-primary" style="min-width: 100px;">Reset</button>
                    </div>
                </div>

            </form>
        </div>

    </div>
</div>

<style>
    /* ================================================================ */
    /* PERBAIKAN LAYOUT - LEBAR KONTEN SAMA DENGAN NAVBAR              */
    /* ================================================================ */

    /* RESET */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    /* BODY - beri padding kiri sesuai lebar sidebar */
    body {
        padding-left: 230px !important;
        /* Sesuaikan dengan lebar sidebar */
        margin: 0;
        background: #f8fafc;
        min-height: 100vh;
    }

    /* MAIN WRAPPER (jika ada) - pastikan full width */
    .main-wrapper,
    .page-wrapper {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    /* KONTEN UTAMA - Lebar menyesuaikan sisa setelah sidebar */
    .main-content {
        margin-left: 0 !important;
        padding: 20px 24px 24px 24px !important;
        background-color: #f8fafc;
        min-height: 100vh;
        box-sizing: border-box;
        width: 100% !important;
        max-width: 100% !important;
        /* Lebar akan otomatis = 100% - padding-left body (230px) */
        flex: 1;
    }

    .content-area {
        width: 100%;
        max-width: 100%;
        margin: 0 !important;
        padding: 0 !important;
    }

    /* ================================================================ */
    /* DESIGN CARD - full width mengikuti konten */
    /* ================================================================ */

    .form-container-card {
        background: white;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
        overflow: hidden;
        width: 100%;
        margin: 0;
    }

    .form-main-header {
        background: #f97316;
        color: white;
        padding: 14px 20px;
        font-size: 1.1rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .form-section-title {
        background: #f1f5f9;
        padding: 12px 20px;
        font-size: 0.95rem;
        font-weight: 700;
        color: #334155;
        border-top: 1px solid #e2e8f0;
        border-bottom: 1px solid #e2e8f0;
        margin-top: 15px;
        margin-bottom: 10px;
    }

    .rekomendasi-note {
        padding: 4px 20px 12px 20px;
        font-size: 0.85rem;
        color: #64748b;
        font-style: italic;
    }

    /* ================================================================ */
    /* FORM ROW */
    /* ================================================================ */

    .form-group-row {
        display: flex;
        padding: 10px 20px;
        align-items: flex-start;
        border-bottom: 1px solid #f8fafc;
    }

    .form-group-row label {
        width: 22%;
        font-size: 0.88rem;
        color: #1e293b;
        font-weight: 600;
        padding-top: 8px;
        flex-shrink: 0;
    }

    .form-group-row label .req {
        color: #ef4444;
        font-weight: bold;
    }

    .input-field-box {
        width: 78%;
        flex: 1;
    }

    .form-control-custom {
        width: 100%;
        max-width: 550px;
        padding: 8px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 4px;
        font-size: 0.88rem;
        color: #334155;
        outline: none;
        transition: border-color 0.2s;
    }

    .form-control-custom:focus {
        border-color: #b91c1c;
        box-shadow: 0 0 0 3px rgba(185, 28, 28, 0.1);
    }

    .note-red {
        display: block;
        color: #ef4444;
        font-style: italic;
        font-size: 0.8rem;
        margin-top: 4px;
    }

    /* ================================================================ */
    /* GRUP INPUT KHUSUS */
    /* ================================================================ */

    .radio-group {
        display: flex;
        gap: 24px;
        padding-top: 6px;
        flex-wrap: wrap;
    }

    .radio-inline {
        font-weight: 500 !important;
        cursor: pointer;
        font-size: 0.88rem !important;
        width: auto !important;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .inline-unit {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .short-input {
        width: 100px !important;
        max-width: 100px !important;
    }

    .mini-input {
        width: 70px !important;
        max-width: 70px !important;
    }

    .address-input {
        max-width: 350px !important;
        flex: 1;
    }

    .inline-layouts {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .label-inline {
        font-size: 0.88rem;
        font-weight: 600;
        width: auto !important;
        color: #1e293b;
    }

    .unit-text {
        font-size: 0.88rem;
        font-weight: 600;
        color: #475569;
    }

    /* ================================================================ */
    /* FOOTER SAVE BUTTON */
    /* ================================================================ */

    .form-actions {
        padding: 20px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        text-align: right;
    }

    .btn-submit-custom {
        background: #f97316;
        color: white;
        border: none;
        padding: 10px 24px;
        font-size: 0.9rem;
        font-weight: 700;
        border-radius: 4px;
        cursor: pointer;
        transition: background 0.2s;
    }

    .btn-submit-custom:hover {
        background: #ea580c;
    }

    /* ================================================================ */
    /* RESPONSIVE - LAYAR KECIL */
    /* ================================================================ */

    @media (max-width: 992px) {
        body {
            padding-left: 0 !important;
        }

        .main-content {
            padding: 12px !important;
            margin-left: 0 !important;
            width: 100% !important;
        }

        .form-group-row {
            flex-direction: column;
            padding: 12px 15px;
        }

        .form-group-row label {
            width: 100%;
            margin-bottom: 6px;
        }

        .input-field-box {
            width: 100%;
        }

        .form-control-custom {
            max-width: 100%;
        }

        .short-input {
            width: 100% !important;
            max-width: 120px !important;
        }

        .mini-input {
            width: 100% !important;
            max-width: 80px !important;
        }

        .address-input {
            max-width: 100% !important;
        }

        .radio-group {
            gap: 12px;
        }
    }

    @media (max-width: 576px) {
        .main-content {
            padding: 8px !important;
        }

        .form-group-row {
            padding: 10px 12px;
        }

        .form-main-header {
            font-size: 0.95rem;
            padding: 12px 15px;
        }

        .form-section-title {
            font-size: 0.85rem;
            padding: 10px 15px;
        }

        .form-control-custom {
            font-size: 0.82rem;
            padding: 6px 10px;
        }

        .inline-layouts {
            gap: 8px;
        }

        .inline-layouts .label-inline {
            font-size: 0.8rem;
        }

        .btn-submit-custom {
            width: 100%;
            text-align: center;
        }

        .form-actions {
            text-align: center;
        }
    }
</style>