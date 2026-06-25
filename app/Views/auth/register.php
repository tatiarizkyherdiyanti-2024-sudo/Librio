<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Daftar Librio</title>

    <link rel="stylesheet"
          href="<?= base_url('adminlte/plugins/fontawesome-free/css/all.min.css') ?>">

    <link rel="stylesheet"
          href="<?= base_url('adminlte/dist/css/adminlte.min.css') ?>">

</head>

<body class="hold-transition register-page">

<div class="register-box">

    <div class="register-logo">

        <b>Librio</b>
        <br>
        <small>Perpustakaan Digital</small>

    </div>

    <div class="card card-outline card-primary">

        <div class="card-body register-card-body">

            <p class="login-box-msg">

                Buat Akun Pengguna

            </p>

            <form action="<?= base_url('proses-register') ?>" method="post">

                <!-- nama -->
                <div class="input-group mb-3">

                    <input type="text"
                           name="nama"
                           class="form-control"
                           placeholder="Nama Lengkap"
                           required>

                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-user"></span>
                        </div>
                    </div>

                </div>

                <!-- email -->
                <div class="input-group mb-3">

                    <input type="email"
                           name="email"
                           class="form-control"
                           placeholder="Email"
                           required>

                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-envelope"></span>
                        </div>
                    </div>

                </div>

                <!-- password -->
                <div class="input-group mb-3">

                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Password"
                           required>

                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>

                </div>

                <button type="submit"
                        class="btn btn-primary btn-block">

                    Daftar

                </button>

            </form>

            <br>

            <div class="text-center">

                <a href="<?= base_url('login') ?>">

                    Sudah punya akun?
                    Login

                </a>

            </div>

        </div>

    </div>

</div>

<script src="<?= base_url('adminlte/plugins/jquery/jquery.min.js') ?>"></script>

<script src="<?= base_url('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

<script src="<?= base_url('adminlte/dist/js/adminlte.min.js') ?>"></script>

</body>
</html>