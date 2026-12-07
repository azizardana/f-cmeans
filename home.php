<?php
$mn = ['Januari','Februari','Maret','April','Mei','Juni','Juli',
       'Agustus','September','Oktober','November','Desember'];
$dy = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
$hari     = $dy[date('w')];
$tgl_full = $hari.', '.date('d').' '.$mn[(int)date('n')-1].' '.date('Y');
$tgl_date = date('d').' '.$mn[(int)date('n')-1].' '.date('Y');
$tahun    = date('Y');
$login    = htmlspecialchars($_SESSION['login'] ?? 'Admin');
?>

<style>
.una-content--home { margin: -28px -28px -16px; }
@media (max-width: 768px) { .una-content--home { margin: -20px -16px -12px; } }

/* ===================== KEYFRAME ANIMATIONS ===================== */
@keyframes bgZoom {
    0%   { transform: scale(1); }
    50%  { transform: scale(1.06); }
    100% { transform: scale(1); }
}
@keyframes fadeInDown {
    from { opacity: 0; transform: translateY(-24px); }
    to   { opacity: 1; transform: translateY(0); }
}
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(24px); }
    to   { opacity: 1; transform: translateY(0); }
}
@keyframes fadeInLeft {
    from { opacity: 0; transform: translateX(-30px); }
    to   { opacity: 1; transform: translateX(0); }
}
@keyframes fadeInRight {
    from { opacity: 0; transform: translateX(30px); }
    to   { opacity: 1; transform: translateX(0); }
}
@keyframes pulseDot {
    0%, 100% { opacity: 1; transform: scale(1); box-shadow: 0 0 0 0 rgba(244,180,26,0.6); }
    50%       { opacity: 0.8; transform: scale(1.3); box-shadow: 0 0 0 6px rgba(244,180,26,0); }
}
@keyframes pulseGreen {
    0%, 100% { box-shadow: 0 0 0 0 rgba(93,202,165,0.7); }
    50%       { box-shadow: 0 0 0 5px rgba(93,202,165,0); }
}
@keyframes floatOrb1 {
    0%, 100% { transform: translate(0, 0) scale(1); }
    33%       { transform: translate(30px, -20px) scale(1.05); }
    66%       { transform: translate(-20px, 15px) scale(0.97); }
}
@keyframes floatOrb2 {
    0%, 100% { transform: translate(0, 0) scale(1); }
    33%       { transform: translate(-25px, 20px) scale(1.04); }
    66%       { transform: translate(20px, -15px) scale(0.96); }
}
@keyframes floatOrb3 {
    0%, 100% { transform: translate(0, 0); }
    50%       { transform: translate(15px, -25px); }
}
@keyframes shimmer {
    0%   { background-position: -400px 0; }
    100% { background-position: 400px 0; }
}
@keyframes borderGlow {
    0%, 100% { border-color: rgba(244,180,26,0.28); }
    50%       { border-color: rgba(244,180,26,0.65); }
}
@keyframes clockPulse {
    0%, 100% { text-shadow: 0 0 8px rgba(255,255,255,0.1); }
    50%       { text-shadow: 0 0 18px rgba(255,255,255,0.35); }
}
@keyframes scanline {
    0%   { top: -10%; }
    100% { top: 110%; }
}
@keyframes particles {
    0%   { transform: translateY(0) translateX(0) scale(1); opacity: 0.6; }
    100% { transform: translateY(-120px) translateX(20px) scale(0); opacity: 0; }
}

/* ===================== WRAPPER ===================== */
.hw { width: 100%; padding-bottom: 0; }

/* ===================== HERO ===================== */
.hw-hero {
    position: relative;
    overflow: hidden;
    border-radius: 0;
    padding: 48px 48px 44px;
    border-bottom: 1px solid rgba(244,180,26,0.15);
    min-height: calc(100vh - 58px - 51px);
    display: flex;
    flex-direction: column;
    justify-content: center;
}

/* Background image dengan zoom animation */
.hw-bg {
    position: absolute; inset: 0;
    background: url('assets/images/image.png') center center / cover no-repeat;
    animation: bgZoom 18s ease-in-out infinite;
    z-index: 0;
}

/* Overlay gradient */
.hw-overlay {
    position: absolute; inset: 0;
    background: linear-gradient(135deg,
        rgba(0,76,76,0.78) 0%,
        rgba(0,40,40,0.85) 45%,
        rgba(0,0,0,0.90) 100%);
    z-index: 1;
}

/* Scanline effect */
.hw-scanline {
    position: absolute; left: 0; right: 0;
    height: 2px;
    background: linear-gradient(90deg, transparent, rgba(244,180,26,0.08), transparent);
    animation: scanline 6s linear infinite;
    z-index: 2;
    pointer-events: none;
}

/* Floating orbs */
.hw-orb {
    position: absolute; border-radius: 50%;
    pointer-events: none; z-index: 1;
}
.hw-orb1 {
    width: 380px; height: 380px;
    right: -100px; top: -100px;
    background: radial-gradient(circle, rgba(244,180,26,0.07) 0%, transparent 70%);
    animation: floatOrb1 12s ease-in-out infinite;
}
.hw-orb2 {
    width: 300px; height: 300px;
    left: -80px; bottom: -80px;
    background: radial-gradient(circle, rgba(13,122,120,0.1) 0%, transparent 70%);
    animation: floatOrb2 15s ease-in-out infinite;
}
.hw-orb3 {
    width: 160px; height: 160px;
    right: 260px; bottom: 60px;
    background: radial-gradient(circle, rgba(93,202,165,0.06) 0%, transparent 70%);
    animation: floatOrb3 9s ease-in-out infinite;
}

/* Particles */
.hw-particles { position: absolute; inset: 0; z-index: 1; pointer-events: none; }
.hw-particle {
    position: absolute;
    width: 3px; height: 3px; border-radius: 50%;
    background: rgba(244,180,26,0.5);
    animation: particles linear infinite;
}
.hw-particle:nth-child(1)  { left: 10%; bottom: 20%; animation-duration: 5s; animation-delay: 0s; }
.hw-particle:nth-child(2)  { left: 25%; bottom: 15%; animation-duration: 7s; animation-delay: 1s; width:2px; height:2px; }
.hw-particle:nth-child(3)  { left: 40%; bottom: 30%; animation-duration: 6s; animation-delay: 2s; background: rgba(93,202,165,0.5); }
.hw-particle:nth-child(4)  { left: 60%; bottom: 10%; animation-duration: 8s; animation-delay: 0.5s; }
.hw-particle:nth-child(5)  { left: 75%; bottom: 25%; animation-duration: 5.5s; animation-delay: 1.5s; width:2px; height:2px; }
.hw-particle:nth-child(6)  { left: 88%; bottom: 18%; animation-duration: 7s; animation-delay: 3s; background: rgba(93,202,165,0.4); }
.hw-particle:nth-child(7)  { left: 50%; bottom: 5%;  animation-duration: 6.5s; animation-delay: 2.5s; }
.hw-particle:nth-child(8)  { left: 33%; bottom: 40%; animation-duration: 9s; animation-delay: 0.8s; width:2px; height:2px; }

/* ===================== KONTEN (z-index 3 ke atas) ===================== */
.hw-top {
    position: relative; z-index: 3;
    display: flex; align-items: center; gap: 20px;
    margin-bottom: 36px;
    animation: fadeInDown 0.7s ease both;
}
.hw-ava {
    flex-shrink: 0; width: 64px; height: 64px; border-radius: 50%;
    background: rgba(244,180,26,0.12); border: 1.5px solid rgba(244,180,26,0.35);
    display: flex; align-items: center; justify-content: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    animation: borderGlow 3s ease-in-out infinite;
}
.hw-ava:hover {
    transform: scale(1.1);
    box-shadow: 0 0 20px rgba(244,180,26,0.3);
}
.hw-ava i { font-size: 26px; color: #F4B41A; }
.hw-name { flex: 1; }
.hw-name h2 { font-size: 20px; font-weight: 700; color: #fff; margin: 0 0 4px; }
.hw-name h2 span { color: #F4B41A; }
.hw-name p { font-size: 11.5px; color: rgba(255,255,255,0.4); margin: 0; }
.hw-clock { flex-shrink: 0; text-align: right; }
.hw-clock .hc-t {
    font-size: 30px; font-weight: 700; color: #fff;
    letter-spacing: 2px; font-variant-numeric: tabular-nums; line-height: 1;
    animation: clockPulse 2s ease-in-out infinite;
}
.hw-clock .hc-d { font-size: 11px; color: rgba(255,255,255,0.35); margin-top: 5px; }

.hw-sep {
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.12), transparent);
    margin-bottom: 36px; position: relative; z-index: 3;
    animation: fadeInDown 0.8s ease 0.1s both;
}

.hw-body {
    position: relative; z-index: 3;
    display: flex; gap: 40px; align-items: flex-start;
}
.hw-left {
    flex: 1;
    animation: fadeInLeft 0.8s ease 0.2s both;
}

/* Badge */
.hw-badge {
    display: inline-flex; align-items: center; gap: 6px;
    background: rgba(244,180,26,0.1); border: 1px solid rgba(244,180,26,0.28);
    border-radius: 20px; padding: 5px 14px; margin-bottom: 18px;
    position: relative; overflow: hidden;
    animation: borderGlow 3s ease-in-out infinite;
}
/* Shimmer di badge */
.hw-badge::after {
    content: '';
    position: absolute; inset: 0;
    background: linear-gradient(90deg, transparent 0%, rgba(255,255,255,0.08) 50%, transparent 100%);
    background-size: 400px 100%;
    animation: shimmer 2.5s linear infinite;
}
.hw-badge-dot {
    width: 5px; height: 5px; border-radius: 50%; background: #F4B41A; flex-shrink: 0;
    animation: pulseDot 2s ease-in-out infinite;
}
.hw-badge span { font-size: 10.5px; color: #F4B41A; font-weight: 600; letter-spacing: 0.4px; position: relative; z-index: 1; }

/* Title */
.hw-title {
    font-size: 24px; font-weight: 700; color: #fff;
    line-height: 1.45; margin-bottom: 14px;
}
.hw-title em { color: #F4B41A; font-style: normal; }

.hw-caption {
    font-size: 13px; color: rgba(255,255,255,0.5);
    line-height: 1.85; max-width: 440px;
}

/* Panel info */
.hw-info-panel {
    flex-shrink: 0; width: 230px;
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 14px; overflow: hidden;
    animation: fadeInRight 0.8s ease 0.3s both;
    backdrop-filter: blur(8px);
    transition: box-shadow 0.3s ease, transform 0.3s ease;
}
.hw-info-panel:hover {
    box-shadow: 0 8px 32px rgba(0,0,0,0.3), 0 0 0 1px rgba(244,180,26,0.15);
    transform: translateY(-3px);
}
.hw-info-head {
    padding: 11px 16px;
    border-bottom: 1px solid rgba(255,255,255,0.06);
    font-size: 10px; font-weight: 700;
    color: rgba(255,255,255,0.3);
    text-transform: uppercase; letter-spacing: 1px;
}
.hw-info-row {
    display: flex; justify-content: space-between; align-items: center;
    padding: 10px 16px; border-bottom: 1px solid rgba(255,255,255,0.04);
    transition: background 0.2s ease;
}
.hw-info-row:hover { background: rgba(255,255,255,0.04); }
.hw-info-row:last-child { border-bottom: none; }
.hw-info-k { font-size: 11px; color: rgba(255,255,255,0.38); }
.hw-info-v { font-size: 11px; font-weight: 600; color: #fff; }
.hw-info-v.gold { color: #F4B41A; }
.hw-info-v.green { display: flex; align-items: center; gap: 5px; }
.hw-info-v.green::before {
    content: ''; display: block; width: 6px; height: 6px;
    border-radius: 50%; background: #5DCAA5; flex-shrink: 0;
    animation: pulseGreen 2s ease-in-out infinite;
}

/* Footer */
.hw-foot {
    position: relative; z-index: 3;
    margin-top: 36px; padding-top: 20px;
    border-top: 1px solid rgba(255,255,255,0.05);
    text-align: center;
    animation: fadeInUp 0.8s ease 0.5s both;
}
.hw-foot p { font-size: 10.5px; color: rgba(255,255,255,0.18); letter-spacing: 0.4px; }

@media (max-width: 768px) {
    .hw-hero { padding: 32px 20px 36px; min-height: auto; }
    .hw-body { flex-direction: column; gap: 24px; }
    .hw-info-panel { width: 100%; }
    .hw-clock { display: none; }
    .hw-title { font-size: 18px; }
    .hw-orb1 { width: 220px; height: 220px; }
    .hw-orb2 { width: 180px; height: 180px; }
}
</style>

<div class="hw">
  <div class="hw-hero">

    <!-- Background image (animated zoom) -->
    <div class="hw-bg"></div>

    <!-- Overlay -->
    <div class="hw-overlay"></div>

    <!-- Scanline -->
    <div class="hw-scanline"></div>

    <!-- Floating orbs -->
    <div class="hw-orb hw-orb1"></div>
    <div class="hw-orb hw-orb2"></div>
    <div class="hw-orb hw-orb3"></div>

    <!-- Particles -->
    <div class="hw-particles">
      <div class="hw-particle"></div>
      <div class="hw-particle"></div>
      <div class="hw-particle"></div>
      <div class="hw-particle"></div>
      <div class="hw-particle"></div>
      <div class="hw-particle"></div>
      <div class="hw-particle"></div>
      <div class="hw-particle"></div>
    </div>

    <!-- Konten -->
    <div class="hw-top">
      <div class="hw-ava">
        <i class="glyphicon glyphicon-user"></i>
      </div>
      <div class="hw-name">
        <h2>Selamat Datang, <span><?= $login ?></span></h2>
        <p><?= $tgl_full ?></p>
      </div>
      <div class="hw-clock">
        <div class="hc-t" id="hc-time"><?= date('H:i:s') ?></div>
        <div class="hc-d"><?= $tgl_date ?></div>
      </div>
    </div>

    <div class="hw-sep"></div>

    <div class="hw-body">
      <div class="hw-left">
        <div class="hw-badge">
          <div class="hw-badge-dot"></div>
          <span>Skripsi &bull; Teknik Informatika &bull; FT-UNA</span>
        </div>
        <div class="hw-title">
          Implementasi Algoritma<br>
          <em>Fuzzy C-Means (FCM)</em><br>
          dalam Clustering Kepuasan Mahasiswa
        </div>
        <div class="hw-caption">
          Sistem ini digunakan untuk mengelompokkan tingkat kepuasan mahasiswa
          terhadap fasilitas pendidikan menggunakan metode Fuzzy C-Means,
          menghasilkan 3 kelompok: Tidak Puas, Cukup Puas, dan Puas.
        </div>
      </div>

      <div class="hw-info-panel">
        <div class="hw-info-head">Info Sistem</div>
        <div class="hw-info-row">
          <span class="hw-info-k">Metode</span>
          <span class="hw-info-v gold">Fuzzy C-Means</span>
        </div>
        <div class="hw-info-row">
          <span class="hw-info-k">Jumlah cluster</span>
          <span class="hw-info-v">3 kelompok</span>
        </div>
        <div class="hw-info-row">
          <span class="hw-info-k">Objek studi</span>
          <span class="hw-info-v">Mahasiswa</span>
        </div>
        <div class="hw-info-row">
          <span class="hw-info-k">Fakultas</span>
          <span class="hw-info-v">Teknik</span>
        </div>
        <div class="hw-info-row">
          <span class="hw-info-k">Universitas</span>
          <span class="hw-info-v">Asahan</span>
        </div>
        <div class="hw-info-row">
          <span class="hw-info-k">Status</span>
          <span class="hw-info-v green">Aktif</span>
        </div>
        <div class="hw-info-row">
          <span class="hw-info-k">Login sebagai</span>
          <span class="hw-info-v"><?= $login ?></span>
        </div>
      </div>
    </div>

  </div>
</div>

<script>
(function(){
  function tick(){
    var n=new Date();
    var el=document.getElementById('hc-time');
    if(!el) return;
    el.textContent=String(n.getHours()).padStart(2,'0')+':'+
                   String(n.getMinutes()).padStart(2,'0')+':'+
                   String(n.getSeconds()).padStart(2,'0');
  }
  setInterval(tick,1000);
})();
</script>