<?php
$login  = htmlspecialchars($_SESSION['login'] ?? 'Admin');
$admins = $db->get_results("SELECT user, pass FROM tb_admin");
$total  = count($admins);
?>

<style>
.pw-card { background:#fff; border-radius:14px; border:1px solid #D8EAEA; overflow:hidden; box-shadow:0 2px 16px rgba(0,0,0,0.05); margin-bottom:20px; }
.pw-card-head { padding:16px 20px; display:flex; align-items:center; gap:10px; background:linear-gradient(135deg,#138D8B,#0A6B69); }
.pw-card-head-icon { width:34px; height:34px; border-radius:8px; background:rgba(255,255,255,0.15); display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.pw-card-head-icon i { font-size:15px; color:#fff; }
.pw-card-head-text h4 { font-size:13px; font-weight:700; color:#fff; margin:0; }
.pw-card-head-text p  { font-size:10.5px; color:rgba(255,255,255,0.6); margin:0; }
.pw-card-body { padding:24px; }

/* ── Form Edit (tersembunyi, muncul via JS) ── */
.pw-edit-panel {
    display       : none;
    background    : #F0FAF9;
    border        : 1.5px solid #138D8B;
    border-radius : 12px;
    padding       : 20px 22px;
    margin-bottom : 20px;
    animation     : fadeSlideIn 0.22s ease;
}

@keyframes fadeSlideIn {
    from { opacity:0; transform:translateY(-8px); }
    to   { opacity:1; transform:translateY(0); }
}

.pw-edit-panel.show { display:block; }

.pw-edit-title {
    font-size   : 12.5px;
    font-weight : 700;
    color       : #0A5C5A;
    margin-bottom: 16px;
    display     : flex;
    align-items : center;
    gap         : 7px;
}

.pw-edit-title i { color:#138D8B; }

.pw-tips { background:#fff; border:1px solid #C0E0DF; border-radius:10px; padding:12px 14px; margin-bottom:18px; }
.pw-tips-title { font-size:10.5px; font-weight:700; color:#138D8B; margin-bottom:6px; display:flex; align-items:center; gap:5px; }
.pw-tips ul { list-style:none; padding:0; margin:0; display:flex; gap:20px; flex-wrap:wrap; }
.pw-tips ul li { font-size:11px; color:#4A8A8A; display:flex; align-items:center; gap:5px; }
.pw-tips ul li::before { content:''; width:4px; height:4px; border-radius:50%; background:#138D8B; flex-shrink:0; }

.pw-form-row { display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin-bottom:18px; }
@media(max-width:768px){ .pw-form-row{ grid-template-columns:1fr; } }
.pw-form-group { display:flex; flex-direction:column; gap:6px; }
.pw-label { font-size:11.5px; font-weight:600; color:#2C4A4A; }
.pw-label .req { color:#E05252; }

.pw-btn-row { display:flex; align-items:center; gap:10px; }
.pw-btn { padding:9px 24px; border:none; border-radius:9px; background:linear-gradient(135deg,#138D8B,#0A6B69); color:#fff; font-size:12.5px; font-weight:600; cursor:pointer; transition:all .2s; }
.pw-btn:hover { transform:translateY(-1px); box-shadow:0 5px 16px rgba(19,141,139,0.35); }
.pw-btn-cancel { padding:9px 20px; border:1px solid #C0E0DF; border-radius:9px; background:#fff; color:#138D8B; font-size:12.5px; font-weight:600; cursor:pointer; transition:all .2s; }
.pw-btn-cancel:hover { background:#EEF9F8; }

/* ── Tabel ── */
.pw-tbl-wrap { overflow-x:auto; }
.pw-tbl { width:100%; border-collapse:collapse; }
.pw-tbl thead tr th { background:linear-gradient(135deg,#138D8B,#0A6B69); color:#fff; font-size:12px; font-weight:600; padding:12px 16px; text-align:left; }
.pw-tbl thead tr th:first-child { width:50px; text-align:center; }
.pw-tbl tbody tr td { padding:13px 16px; font-size:13px; color:#2C4A4A; border-bottom:1px solid #EEF4F4; vertical-align:middle; }
.pw-tbl tbody tr:last-child td { border-bottom:none; }
.pw-tbl tbody tr:hover td { background:#F0FAF9; }
.pw-tbl tbody tr:nth-child(even) td { background:#F8FAFA; }
.pw-tbl tbody tr:nth-child(even):hover td { background:#F0FAF9; }

.pw-num { text-align:center; color:#9BBCBC; font-size:12px; }
.pw-ava { width:34px; height:34px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-size:13px; font-weight:700; color:#fff; margin-right:8px; vertical-align:middle; }
.pw-ava.active  { background:linear-gradient(135deg,#138D8B,#0A6B69); }
.pw-ava.offline { background:linear-gradient(135deg,#B0BFBF,#8A9E9E); }
.pw-uname { font-weight:600; color:#0A5C5A; }
.pw-pass-cell { font-family:monospace; letter-spacing:2px; color:#9BBCBC; font-size:15px; }

.pw-badge { display:inline-flex; align-items:center; gap:5px; font-size:10.5px; font-weight:600; padding:4px 10px; border-radius:10px; }
.pw-badge.active  { background:#D5F5E3; color:#1E6B3A; }
.pw-badge.offline { background:#F2F3F4; color:#7F8C8D; }
.pw-dot { width:6px; height:6px; border-radius:50%; flex-shrink:0; }
.pw-dot.active  { background:#27AE60; }
.pw-dot.offline { background:#BDC3C7; }

/* ── Aksi tombol di tabel ── */
.pw-action-wrap { display:flex; gap:6px; align-items:center; }

.btn-edit-pw {
    display      : inline-flex;
    align-items  : center;
    gap          : 5px;
    padding      : 5px 12px;
    border-radius: 7px;
    border       : 1px solid #138D8B;
    background   : #E0F4F4;
    color        : #0A5C5A;
    font-size    : 11.5px;
    font-weight  : 600;
    cursor       : pointer;
    transition   : all .18s;
}
.btn-edit-pw:hover { background:#138D8B; color:#fff; }

.btn-del-pw {
    display      : inline-flex;
    align-items  : center;
    gap          : 5px;
    padding      : 5px 12px;
    border-radius: 7px;
    border       : 1px solid #E05252;
    background   : #FADBD8;
    color        : #C0392B;
    font-size    : 11.5px;
    font-weight  : 600;
    cursor       : pointer;
    transition   : all .18s;
    text-decoration: none;
}
.btn-del-pw:hover { background:#C0392B; color:#fff; }

.pw-footer-meta { padding:12px 20px; background:#FAFEFE; border-top:1px solid #EEF4F4; font-size:11.5px; color:#7A9E9E; }

/* ── Alert notif ── */
.pw-alert { border-radius:10px; padding:12px 16px; font-size:12.5px; margin-bottom:16px; display:flex; align-items:center; gap:8px; }
.pw-alert.success { background:#D5F5E3; color:#1E6B3A; border:1px solid #A9DFBF; }
.pw-alert.error   { background:#FADBD8; color:#922B21; border:1px solid #F1948A; }
</style>

<?php if ($_POST) include 'aksi.php' ?>

<!-- ── TABEL PENGGUNA ── -->
<div class="pw-card">
    <div class="pw-card-head">
        <div class="pw-card-head-icon"><i class="glyphicon glyphicon-user"></i></div>
        <div class="pw-card-head-text">
            <h4>Daftar Pengguna</h4>
            <p>Akun yang terdaftar di sistem</p>
        </div>
    </div>

    <!-- Form Edit (muncul saat tombol Edit diklik) -->
    <div class="pw-card-body" id="editPanelWrap" style="display:none; padding-bottom:0;">
        <div class="pw-edit-panel show" id="editPanel">

            <div class="pw-edit-title">
                <i class="glyphicon glyphicon-pencil"></i>
                Ubah Password &mdash; <span id="editTargetLabel" style="color:#138D8B;"></span>
            </div>

            <div class="pw-tips">
                <div class="pw-tips-title"><i class="glyphicon glyphicon-info-sign"></i> Tips keamanan</div>
                <ul>
                    <li>Minimal 8 karakter</li>
                    <li>Kombinasikan huruf besar, kecil &amp; angka</li>
                    <li>Jangan gunakan password yang mudah ditebak</li>
                </ul>
            </div>

            <form method="post" action="?m=password&act=password_ubah" id="editForm">
                <input type="hidden" name="target_user" id="editTargetUser" value="">
                <div class="pw-form-row">
                    <div class="pw-form-group">
                        <label class="pw-label">Password Lama <span class="req">*</span></label>
                        <input class="form-control" type="password" name="pass1" placeholder="Password lama" required />
                    </div>
                    <div class="pw-form-group">
                        <label class="pw-label">Password Baru <span class="req">*</span></label>
                        <input class="form-control" type="password" name="pass2" placeholder="Password baru" required />
                    </div>
                    <div class="pw-form-group">
                        <label class="pw-label">Konfirmasi Password <span class="req">*</span></label>
                        <input class="form-control" type="password" name="pass3" placeholder="Ulangi password baru" required />
                    </div>
                </div>
                <div class="pw-btn-row">
                    <button type="submit" class="pw-btn">
                        <i class="glyphicon glyphicon-save"></i> Simpan Password
                    </button>
                    <button type="button" class="pw-btn-cancel" onclick="tutupForm()">
                        <i class="glyphicon glyphicon-remove"></i> Batal
                    </button>
                </div>
            </form>

        </div>
    </div>

    <div class="pw-tbl-wrap">
        <table class="pw-tbl">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Username</th>
                    <th>Password</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($admins) : ?>
                    <?php foreach ($admins as $i => $row) :
                        $isActive = ($row->user === $_SESSION['login']);
                        $initial  = strtoupper(substr($row->user, 0, 1));
                        $userEnc  = htmlspecialchars($row->user);
                    ?>
                    <tr>
                        <td class="pw-num"><?= $i + 1 ?></td>
                        <td>
                            <span class="pw-ava <?= $isActive ? 'active' : 'offline' ?>"><?= $initial ?></span>
                            <span class="pw-uname"><?= $userEnc ?></span>
                        </td>
                        <td><span class="pw-pass-cell">••••••••</span></td>
                        <td>
                            <span class="pw-badge <?= $isActive ? 'active' : 'offline' ?>">
                                <span class="pw-dot <?= $isActive ? 'active' : 'offline' ?>"></span>
                                <?= $isActive ? 'Aktif' : 'Offline' ?>
                            </span>
                        </td>
                        <td>
                            <div class="pw-action-wrap">
                                <!-- Tombol Edit -->
                                <button class="btn-edit-pw" onclick="bukaForm('<?= $userEnc ?>')">
                                    <i class="glyphicon glyphicon-pencil"></i> Edit
                                </button>
                                <!-- Tombol Hapus -->
                                <a class="btn-del-pw"
                                   href="aksi.php?act=hapus_admin&user=<?= urlencode($row->user) ?>"
                                   onclick="return konfirmasiHapus('<?= $userEnc ?>')">
                                    <i class="glyphicon glyphicon-trash"></i> Hapus
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach ?>
                <?php else : ?>
                    <tr>
                        <td colspan="5" style="text-align:center;padding:24px;color:#9BBCBC;">
                            <i class="glyphicon glyphicon-inbox"></i> Tidak ada pengguna
                        </td>
                    </tr>
                <?php endif ?>
            </tbody>
        </table>
    </div>

    <div class="pw-footer-meta">
        <i class="glyphicon glyphicon-info-sign"></i>
        Total <?= $total ?> pengguna terdaftar &mdash;
        <em>Klik tombol <strong>Edit</strong> pada baris pengguna untuk mengubah password.</em>
    </div>
</div>

<script>
function bukaForm(username) {
    // Set target username ke hidden input & label
    document.getElementById('editTargetUser').value  = username;
    document.getElementById('editTargetLabel').textContent = username;

    // Reset semua input password
    var form = document.getElementById('editForm');
    form.querySelectorAll('input[type="password"]').forEach(function(el){ el.value = ''; });

    // Tampilkan panel
    var wrap = document.getElementById('editPanelWrap');
    wrap.style.display = 'block';

    // Scroll smooth ke form
    setTimeout(function(){
        wrap.scrollIntoView({ behavior:'smooth', block:'start' });
    }, 50);
}

function tutupForm() {
    document.getElementById('editPanelWrap').style.display = 'none';
}

function konfirmasiHapus(username) {
    return confirm(
        'Hapus pengguna "' + username + '"?\n\nTindakan ini tidak bisa dibatalkan.'
    );
}
</script>