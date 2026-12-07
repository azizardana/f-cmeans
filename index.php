<?php
include 'functions.php';
if (empty($_SESSION['login']))
    header("location:login.php");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
   <link rel="icon" type="image/png" href="assets/images/logo2.png" />
    <title>Sistem FCM Kepuasan Mahasiswa FT-UNA</title>
    <link href="assets/css/cerulean-bootstrap.min.css" rel="stylesheet" />
    <link href="assets/css/general.css" rel="stylesheet" />
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
</head>

<body>

    <div class="una-layout" id="unaLayout">

        <!-- SIDEBAR -->
        <aside class="una-sidebar" id="unaSidebar">

            <!-- BRAND -->
            <div class="sidebar-brand">
                <img src="assets/images/logo2.png" alt="Logo UNA" width="52" class="sidebar-logo">
                <div class="sidebar-brand-text">
                    <span class="sidebar-brand-title">Sistem FCM</span>
                    <span class="sidebar-brand-title">Kepuasan Mahasiswa</span>
                    <span class="sidebar-brand-sub">FT &mdash; Universitas Asahan</span>
                </div>
            </div>

            <!-- DIVIDER -->
            <div class="sidebar-divider"></div>

            <!-- MENU -->
            <ul class="sidebar-nav">
                <li class="sidebar-nav-label">Menu Utama</li>
                <li>
                    <a href="?" class="sidebar-link <?= (empty($mod)) ? 'active' : '' ?>" data-tooltip="Dashboard">
                        <i class="glyphicon glyphicon-home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="?m=kriteria" class="sidebar-link <?= ($mod == 'kriteria') ? 'active' : '' ?>" data-tooltip="Periode">
                        <i class="glyphicon glyphicon-calendar"></i>
                        <span>Kriteria</span>
                    </a>
                </li>
                <li>
                    <a href="?m=alternatif" class="sidebar-link <?= ($mod == 'alternatif') ? 'active' : '' ?>" data-tooltip="Industri">
                        <i class="glyphicon glyphicon-th"></i>
                        <span>Alternatif</span>
                    </a>
                </li>
                <li>
                    <a href="?m=hitung" class="sidebar-link <?= ($mod == 'hitung') ? 'active' : '' ?>" data-tooltip="Perhitungan">
                        <i class="glyphicon glyphicon-stats"></i>
                        <span>Perhitungan</span>
                    </a>
                </li>

                <li class="sidebar-nav-label" style="margin-top: 12px;">Akun</li>
                <li>
                    <a href="?m=password" class="sidebar-link <?= ($mod == 'password') ? 'active' : '' ?>" data-tooltip="Password">
                        <i class="glyphicon glyphicon-lock"></i>
                        <span>Password</span>
                    </a>
                </li>
                <li>
                    <a href="aksi.php?act=logout" class="sidebar-link sidebar-logout" data-tooltip="Logout">
                        <i class="glyphicon glyphicon-log-out"></i>
                        <span>Logout</span>
                    </a>
                </li>
            </ul>

            <!-- USER INFO -->
            <div class="sidebar-user">
                <div class="sidebar-user-avatar">
                    <i class="glyphicon glyphicon-user"></i>
                </div>
                <div class="sidebar-user-info">
                    <span class="sidebar-user-name"><?= $_SESSION['login'] ?? 'Admin' ?></span>
                    <span class="sidebar-user-role">Administrator</span>
                </div>
            </div>

        </aside>

        <!-- MAIN AREA -->
        <div class="una-main-area">

            <!-- TOPBAR -->
            <header class="una-topbar">
                <button class="topbar-toggle" id="sidebarToggle" type="button">
                    <span></span><span></span><span></span>
                </button>
                <div class="topbar-title">
                    <?php
                    $titles = [
                        ''          => 'Dashboard',
                        'kriteria'  => 'Kriteria',
                        'alternatif'=> 'Alternatif',
                        'hitung'    => 'Perhitungan',
                        'password'  => 'Ubah Password',
                    ];
                    echo $titles[$mod] ?? 'Dashboard';
                    ?>
                </div>
                <div class="topbar-right">
                    <span class="topbar-user">
                        <i class="glyphicon glyphicon-user"></i>
                        <?= $_SESSION['login'] ?? 'Admin' ?>
                    </span>
                </div>
            </header>

            <!-- KONTEN -->
            <main class="una-main">
                <div class="una-content <?= (empty($mod)) ? 'una-content--home' : '' ?>">
                    <?php
                    if (file_exists($mod . '.php'))
                        include $mod . '.php';
                    else
                        include 'home.php';
                    ?>
                </div>
            </main>

            <!-- FOOTER -->
            <footer class="una-footer">
                <div class="una-footer-inner">
                    <span>&copy; <?= date('Y') ?> Sistem FCM Kepuasan Mahasiswa &bull; Fakultas Teknik &bull; <strong>Universitas Asahan</strong></span>
                </div>
            </footer>

        </div>

    </div>

    <!-- OVERLAY mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <script type="text/javascript">
        $('.form-control').attr('autocomplete', 'off');

        const layout  = $('#unaLayout');
        const sidebar = $('#unaSidebar');
        const overlay = $('#sidebarOverlay');
        const toggle  = $('#sidebarToggle');

        /* Deteksi apakah tampilan mobile */
        function isMobile() {
            return window.innerWidth <= 768;
        }

        /* Klik tombol toggle */
        toggle.on('click', function () {
            if (isMobile()) {
                /* Mobile: sidebar geser keluar/masuk dari kiri */
                sidebar.toggleClass('open');
                overlay.toggleClass('show');
                toggle.toggleClass('active');
            } else {
                /* Desktop: sidebar collapse jadi ikon saja */
                sidebar.toggleClass('collapsed');
                layout.toggleClass('sidebar-collapsed');
                toggle.toggleClass('active');

                /* Simpan preferensi di localStorage */
                localStorage.setItem('sidebarCollapsed', sidebar.hasClass('collapsed') ? '1' : '0');
            }
        });

        /* Tutup sidebar saat overlay diklik (mobile) */
        overlay.on('click', function () {
            sidebar.removeClass('open');
            overlay.removeClass('show');
            toggle.removeClass('active');
        });

        /* Pulihkan kondisi terakhir saat halaman dimuat (desktop saja) */
        if (!isMobile() && localStorage.getItem('sidebarCollapsed') === '1') {
            sidebar.addClass('collapsed');
            layout.addClass('sidebar-collapsed');
            toggle.addClass('active');
        }

        /* Saat resize window, bersihkan kelas yang tidak sesuai */
        $(window).on('resize', function () {
            if (isMobile()) {
                /* Di mobile, hapus kelas collapsed, pakai open/close */
                sidebar.removeClass('collapsed');
                layout.removeClass('sidebar-collapsed');
            } else {
                /* Di desktop, hapus kelas mobile open */
                sidebar.removeClass('open');
                overlay.removeClass('show');

                /* Terapkan ulang preferensi tersimpan */
                if (localStorage.getItem('sidebarCollapsed') === '1') {
                    sidebar.addClass('collapsed');
                    layout.addClass('sidebar-collapsed');
                    toggle.addClass('active');
                } else {
                    toggle.removeClass('active');
                }
            }
        });
    </script>

</body>
</html>