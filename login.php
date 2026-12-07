<?php include 'functions.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="robots" content="noindex, nofollow" />
    <link rel="icon" href="assets/favicon.ico" />
    <title>LOGIN - Implementasi Algoritma FCM</title>

    <link href="assets/css/cerulean-bootstrap.min.css" rel="stylesheet" />
    <link href="assets/css/style-login.css" rel="stylesheet" />

    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
</head>

<body>

    <div class="login-wrapper">

        <!-- KOLOM KIRI: Logo + Judul -->
        <div class="left-col">

            <div class="container-logo">
                <img src="assets/images/logo2.png" 
                     alt="Logo Universitas Asahan" 
                     width="150" 
                     class="logo-una">
            </div>

            <div class="judul-skripsi">
                <h2>Implementasi Algoritma Fuzzy C-Means</h2>
                <div class="judul-divider"></div>
                <h4>
                    Dalam Clustering Tingkat Kepuasan Mahasiswa <br>
                    Terhadap Fasilitas Pendidikan Fakultas Teknik <br>
                    Universitas Asahan
                </h4>
            </div>

        </div>

        <!-- KOLOM KANAN: Panel Login -->
        <div class="right-col">
            <div class="custom-panel">

                <div class="panel-head">
                    <h3>Login Sistem</h3>
                    <p>Masukkan username dan password admin</p>
                </div>

                <form class="form-signin" action="?act=login" method="post" autocomplete="off">
                    <?php if ($_POST) include 'aksi.php' ?>

                    <div class="form-group">
                        <div class="input-group">
                            <span class="input-group-addon custom-addon">
                                <i class="glyphicon glyphicon-user"></i>
                            </span>
                            <input type="text" 
                                   class="form-control" 
                                   placeholder="Username"
                                   name="user" 
                                   autofocus 
                                   required 
                                   autocomplete="off" />
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 28px;">
                        <div class="input-group">
                            <span class="input-group-addon custom-addon">
                                <i class="glyphicon glyphicon-lock"></i>
                            </span>
                            <input type="password" 
                                   class="form-control" 
                                   placeholder="Password"
                                   name="pass" 
                                   required 
                                   autocomplete="off" />
                        </div>
                    </div>

                    <button class="btn btn-block custom-btn" type="submit">
                        Masuk &nbsp;<i class="glyphicon glyphicon-log-in"></i>
                    </button>

                </form>

                <div class="panel-footer-note">
                    &copy; 2026 Program Studi Teknik Informatika &bull; Fakultas Teknik <br>
                    <span>Universitas Asahan</span>
                </div>

            </div>
        </div>

    </div>

</body>
</html>