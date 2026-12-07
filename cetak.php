<?php include 'functions.php'; ?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan &mdash; Sistem FCM Kepuasan Mahasiswa</title>
    <style>
        /* ── RESET ── */
        * {
            box-sizing : border-box;
            margin     : 0;
            padding    : 0;
        }

        /* ── BASE ── */
        body {
            font-family : Verdana, Geneva, sans-serif;
            font-size   : 11px;
            color       : #111;
            background  : #fff;
            line-height : 1.5;
        }

        .wrapper {
            width   : 960px;
            margin  : 0 auto;
            padding : 20px 20px 50px;
        }

        /* ── TABEL DEFAULT (fallback) ── */
        table {
            width           : 100%;
            border-collapse : collapse;
            margin-bottom   : 10px;
            font-size       : 10px;
        }

        td, th {
            border         : 1px solid #aaa;
            padding        : 4px 6px;
            vertical-align : middle;
        }

        thead th {
            background  : #e8e8e8;
            font-weight : bold;
            text-align  : center;
        }

        tbody tr:nth-child(even) {
            background : #f9f9f9;
        }

        /* ── HEADING DEFAULT (fallback) ── */
        h1 {
            font-size     : 15px;
            border-bottom : 3px double #000;
            padding       : 4px 0;
            margin-bottom : 15px;
        }

        /* ── PRINT ── */
        @media print {
            html, body {
                width  : 100%;
                height : 100%;
            }

            .wrapper {
                width   : 100%;
                padding : 8mm 10mm 15mm;
            }

            /* Pastikan background warna ikut tercetak */
            * {
                -webkit-print-color-adjust : exact !important;
                print-color-adjust         : exact !important;
            }

            thead {
                display : table-header-group;
            }

            tr {
                page-break-inside : avoid;
            }

            a {
                text-decoration : none;
                color           : inherit;
            }
        }

        /* ── LOADING INDICATOR (hilang saat print) ── */
        #loading-overlay {
            position        : fixed;
            inset           : 0;
            background      : #fff;
            display         : flex;
            align-items     : center;
            justify-content : center;
            font-family     : Verdana, sans-serif;
            font-size       : 13px;
            color           : #555;
            z-index         : 9999;
        }

        @media print {
            #loading-overlay { display: none !important; }
        }
    </style>
</head>

<body>

    <!-- Overlay "Mempersiapkan dokumen..." -->
    <div id="loading-overlay">
        &#9203; Mempersiapkan dokumen cetak&hellip;
    </div>

    <div class="wrapper">
        <?php
        if (is_file($mod . '_cetak.php'))
            include $mod . '_cetak.php';
        ?>
    </div>

    <script>
        // Tunggu semua konten selesai render, baru print
        window.addEventListener('load', function () {
            // Sembunyikan overlay
            var overlay = document.getElementById('loading-overlay');

            // Beri jeda singkat agar browser sempat render warna/tabel
            setTimeout(function () {
                if (overlay) overlay.style.display = 'none';
                window.print();
            }, 600);
        });
    </script>

</body>
</html>