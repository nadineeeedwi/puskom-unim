<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Login - PUSKOM UNIM' ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #fef9f5 0%, #fff5f0 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            width: 100%;
            max-width: 480px;
            padding: 20px;
        }

        .login-card {
            background: white;
            border-radius: 32px;
            padding: 40px 36px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05), 0 5px 12px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(249, 115, 22, 0.15);
        }

        /* Logo Section - Bisa diganti */
        .logo-section {
            text-align: center;
            margin-bottom: 28px;
        }

        .logo-img {
            width: 80px;
            height: 80px;
            object-fit: contain;
            margin-bottom: 12px;
        }

        .logo-section h2 {
            font-size: 1.8rem;
            font-weight: 800;
            color: #f97316;
            margin: 0;
            letter-spacing: -0.5px;
        }

        .logo-section p {
            font-size: 0.85rem;
            color: #888;
            margin-top: 5px;
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 20px 0;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #f0e6df;
        }

        .divider span {
            padding: 0 15px;
            color: #aaa;
            font-size: 0.8rem;
        }

        .form-group label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #444;
            margin-bottom: 6px;
        }

        .form-control {
            border-radius: 14px;
            border: 1.5px solid #f0e6df;
            padding: 12px 16px;
            font-size: 0.95rem;
            transition: all 0.2s;
        }

        .form-control:focus {
            border-color: #f97316;
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.1);
            outline: none;
        }

        .input-group-text {
            background: white;
            border: 1.5px solid #f0e6df;
            border-left: none;
            border-radius: 14px;
            color: #f97316;
        }

        .input-group .form-control {
            border-right: none;
            border-radius: 14px 0 0 14px;
        }

        .btn-login {
            background: #f97316;
            border: none;
            border-radius: 14px;
            padding: 14px;
            font-weight: 700;
            font-size: 1rem;
            width: 100%;
            color: white;
            transition: all 0.2s;
            margin-top: 10px;
        }

        .btn-login:hover {
            background: #e0650a;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(249, 115, 22, 0.3);
        }

        .role-selector {
            display: flex;
            gap: 12px;
            margin-bottom: 24px;
            background: #f8f9fa;
            padding: 6px;
            border-radius: 50px;
        }

        .role-option {
            flex: 1;
            text-align: center;
            padding: 10px;
            border-radius: 40px;
            cursor: pointer;
            transition: all 0.2s;
            font-weight: 600;
            font-size: 0.9rem;
            color: #888;
        }

        .role-option i {
            margin-right: 8px;
        }

        .role-option.active {
            background: #f97316;
            color: white;
            box-shadow: 0 2px 8px rgba(249, 115, 22, 0.3);
        }

        .role-option input {
            display: none;
        }

        .register-link {
            text-align: center;
            margin-top: 24px;
            font-size: 0.85rem;
            color: #888;
        }

        .register-link a {
            color: #f97316;
            font-weight: 600;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .alert-custom {
            border-radius: 14px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 0.85rem;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 28px 24px;
            }

            .logo-img {
                width: 60px;
                height: 60px;
            }

            .logo-section h2 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="login-card">

            <!-- ========= LOGO SECTION - GANTI LOGO DISINI ========= -->
            <div class="logo-section">
                <img src="<?= base_url('assets/images/logo.png') ?>" alt="Logo PUSKOM" class="logo-img">
                <h2>PUSKOM UNIM</h2>
                <p>Akses layanan akademik & komputasi</p>
            </div>
            <!-- ========= END LOGO SECTION ========= -->

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-custom">
                    <i class="bi bi-exclamation-circle me-2"></i> <?= $this->session->flashdata('error') ?>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-custom">
                    <i class="bi bi-check-circle me-2"></i> <?= $this->session->flashdata('success') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('auth/do_login') ?>" method="POST">
                <div class="role-selector">
                    <label class="role-option active">
                        <input type="radio" name="role" value="mahasiswa" checked>
                        <i class="bi bi-person"></i> Mahasiswa
                    </label>
                    <label class="role-option">
                        <input type="radio" name="role" value="admin">
                        <i class="bi bi-shield-lock"></i> Admin PUSKOM
                    </label>
                </div>

                <div class="form-group mb-3">
                    <label>Username / NIM</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                        </div>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan NIM atau Username" required>
                    </div>
                </div>

                <div class="form-group mb-4">
                    <label>Password</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        </div>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan Password" required>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    Login <i class="bi bi-arrow-right-circle ms-2"></i>
                </button>
            </form>

            <div class="register-link">
                Belum punya akun? <a href="<?= base_url('auth/register') ?>">Daftar disini</a>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script>
        $('.role-option').click(function() {
            $('.role-option').removeClass('active');
            $(this).addClass('active');
            $(this).find('input').prop('checked', true);
        });
    </script>
</body>

</html>