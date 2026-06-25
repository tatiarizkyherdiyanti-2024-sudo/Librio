<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="utf-8">

<title>Librio Login</title>

<link rel="stylesheet"
href="<?= base_url('adminlte/plugins/fontawesome-free/css/all.min.css') ?>">

<link rel="stylesheet"
href="<?= base_url('adminlte/dist/css/adminlte.min.css') ?>">

<style>

body{
    background: linear-gradient(
        135deg,
        #0d6efd,
        #1e3c72
    );
}

.login-box{
    width:420px;
}

.brand-title{
    color:white;
    text-align:center;
    margin-bottom:20px;
}

.brand-title h1{
    font-weight:bold;
}

</style>

</head>

<body class="hold-transition login-page">

<div>

    <div class="brand-title">

        <i class="fas fa-book-reader fa-4x"></i>

        <h1>Librio</h1>

        <p>Digital Library System</p>

    </div>

    <div class="login-box">

        <div class="card card-outline card-primary">

            <div class="card-header text-center">

                <h3>Login</h3>

            </div>

            <div class="card-body">

                <?php if(session()->getFlashdata('error')): ?>

                    <div class="alert alert-danger">

                        <?= session()->getFlashdata('error') ?>

                    </div>

                <?php endif; ?>

                <form action="<?= base_url('login/proses') ?>" method="post">

                    <div class="input-group mb-3">

                        <input type="email"
                               name="email"
                               class="form-control"
                               placeholder="Email">

                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-envelope"></span>
                            </div>
                        </div>

                    </div>

                    <div class="input-group mb-3">

                        <input type="password"
                               name="password"
                               class="form-control"
                               placeholder="Password">

                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>

                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary btn-block">

                        Login

                    </button>

                </form>

                <hr>

                <div class="text-center">

                    <a href="<?= base_url('register') ?>">

                        Belum punya akun?
                        Daftar

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="<?= base_url('adminlte/plugins/jquery/jquery.min.js') ?>"></script>

<script src="<?= base_url('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

</body>
</html>