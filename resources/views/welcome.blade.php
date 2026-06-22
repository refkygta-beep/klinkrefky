<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Klinik KDMP — Layanan Kesehatan Terpercaya</title>
<style>
  :root{
    --emas-tua:#8a6d1e;
    --emas:#c9a227;
    --emas-muda:#e6c659;
    --krem:#fbf6e9;
    --hitam-zaitun:#2a2417;
    --putih:#fffdf7;
  }

  *{margin:0;padding:0;box-sizing:border-box;}

  html{scroll-behavior:smooth;}

  body{
    font-family:'Georgia','Times New Roman',serif;
    background:var(--krem);
    color:var(--hitam-zaitun);
    line-height:1.6;
  }

  h1,h2,h3{
    font-family:'Palatino Linotype','Book Antiqua',serif;
    letter-spacing:0.5px;
  }

  a{text-decoration:none;color:inherit;}

  /* ===== NAVBAR ===== */
  header{
    position:fixed;
    top:0;left:0;right:0;
    background:var(--putih);
    border-bottom:2px solid var(--emas);
    z-index:100;
  }
  .navbar{
    max-width:1200px;
    margin:0 auto;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:16px 24px;
  }
  .logo{
    display:flex;
    align-items:center;
    gap:10px;
    font-size:1.4rem;
    font-weight:bold;
    color:var(--emas-tua);
  }
  .logo span.icon{
    width:36px;height:36px;
    border-radius:50%;
    background:linear-gradient(135deg,var(--emas-muda),var(--emas-tua));
    display:flex;align-items:center;justify-content:center;
    color:var(--putih);
    font-size:1.1rem;
  }
  nav ul{
    list-style:none;
    display:flex;
    gap:32px;
  }
  nav ul li a{
    font-size:0.95rem;
    font-weight:600;
    color:var(--hitam-zaitun);
    transition:color 0.3s;
    position:relative;
  }
  nav ul li a:hover{color:var(--emas-tua);}
  nav ul li a::after{
    content:'';
    position:absolute;
    bottom:-6px;left:0;
    width:0;height:2px;
    background:var(--emas);
    transition:width 0.3s;
  }
  nav ul li a:hover::after{width:100%;}

  .btn-nav{
    background:var(--emas-tua);
    color:var(--putih) !important;
    padding:10px 22px;
    border-radius:30px;
    font-weight:600;
  }
  .btn-nav:hover{background:var(--emas);}

  .menu-toggle{display:none;}

  /* ===== HERO ===== */
  .hero{
    margin-top:78px;
    background:radial-gradient(circle at top right, var(--emas-muda) 0%, var(--krem) 55%);
    padding:90px 24px 70px;
  }
  .hero-inner{
    max-width:1200px;
    margin:0 auto;
    display:flex;
    align-items:center;
    gap:50px;
  }
  .hero-text{flex:1;}
  .eyebrow{
    display:inline-block;
    background:var(--putih);
    border:1px solid var(--emas);
    color:var(--emas-tua);
    padding:6px 16px;
    border-radius:30px;
    font-size:0.8rem;
    font-weight:700;
    letter-spacing:1.5px;
    margin-bottom:22px;
    text-transform:uppercase;
  }
  .hero-text h1{
    font-size:3rem;
    color:var(--hitam-zaitun);
    margin-bottom:20px;
  }
  .hero-text h1 em{
    font-style:normal;
    color:var(--emas-tua);
    border-bottom:4px solid var(--emas-muda);
  }
  .hero-text p{
    font-size:1.1rem;
    max-width:480px;
    margin-bottom:30px;
    color:#4d4530;
  }
  .hero-actions{display:flex;gap:16px;flex-wrap:wrap;}
  .btn-primary{
    background:var(--emas-tua);
    color:var(--putih);
    padding:14px 30px;
    border-radius:30px;
    font-weight:700;
    box-shadow:0 8px 20px rgba(138,109,30,0.3);
    transition:transform 0.25s, background 0.25s;
    display:inline-block;
  }
  .btn-primary:hover{background:var(--emas);transform:translateY(-3px);}
  .btn-outline{
    border:2px solid var(--emas-tua);
    color:var(--emas-tua);
    padding:14px 30px;
    border-radius:30px;
    font-weight:700;
    transition:all 0.25s;
    display:inline-block;
  }
  .btn-outline:hover{background:var(--emas-tua);color:var(--putih);}

  .hero-stats{
    display:flex;
    gap:36px;
    margin-top:46px;
  }
  .hero-stats div{text-align:left;}
  .hero-stats h3{font-size:1.8rem;color:var(--emas-tua);}
  .hero-stats p{font-size:0.85rem;margin:0;color:#6b6147;}

  .hero-visual{
    flex:1;
    display:flex;
    justify-content:center;
  }
  .hero-card{
    background:var(--putih);
    border:1px solid var(--emas-muda);
    border-radius:24px;
    padding:34px;
    width:100%;
    max-width:380px;
    box-shadow:0 20px 50px rgba(138,109,30,0.18);
    position:relative;
  }
  .hero-card::before{
    content:'✚';
    position:absolute;
    top:-22px;right:-22px;
    width:54px;height:54px;
    background:linear-gradient(135deg,var(--emas-muda),var(--emas-tua));
    border-radius:50%;
    color:var(--putih);
    display:flex;align-items:center;justify-content:center;
    font-size:1.5rem;
    box-shadow:0 8px 18px rgba(138,109,30,0.35);
  }
  .hero-card h4{color:var(--emas-tua);margin-bottom:14px;font-size:1.1rem;}
  .hero-card ul{list-style:none;}
  .hero-card ul li{
    padding:10px 0;
    border-bottom:1px solid #f0e7c8;
    font-size:0.95rem;
    display:flex;
    justify-content:space-between;
  }
  .hero-card ul li:last-child{border-bottom:none;}
  .hero-card ul li span{color:var(--emas-tua);font-weight:700;}

  /* ===== SECTION TITLE ===== */
  .section{padding:80px 24px;max-width:1200px;margin:0 auto;}
  .section-head{text-align:center;max-width:600px;margin:0 auto 50px;}
  .section-head .eyebrow{margin-bottom:16px;}
  .section-head h2{font-size:2.3rem;margin-bottom:14px;}
  .section-head p{color:#5c5436;}

  /* ===== LAYANAN ===== */
  .layanan-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:28px;
  }
  .layanan-card{
    background:var(--putih);
    border:1px solid #ecdfb0;
    border-radius:18px;
    padding:34px 28px;
    transition:transform 0.3s, box-shadow 0.3s;
  }
  .layanan-card:hover{
    transform:translateY(-8px);
    box-shadow:0 18px 40px rgba(138,109,30,0.18);
    border-color:var(--emas);
  }
  .layanan-icon{
    width:54px;height:54px;
    border-radius:14px;
    background:linear-gradient(135deg,var(--emas-muda),var(--emas-tua));
    display:flex;align-items:center;justify-content:center;
    color:var(--putih);
    font-size:1.5rem;
    margin-bottom:20px;
  }
  .layanan-card h3{font-size:1.2rem;margin-bottom:10px;color:var(--hitam-zaitun);}
  .layanan-card p{font-size:0.92rem;color:#5c5436;}

  /* ===== TENTANG / KEUNGGULAN ===== */
  .tentang{
    background:var(--hitam-zaitun);
    color:var(--krem);
    padding:90px 24px;
  }
  .tentang-inner{
    max-width:1200px;
    margin:0 auto;
    display:flex;
    gap:60px;
    align-items:center;
  }
  .tentang-text{flex:1;}
  .tentang-text .eyebrow{background:transparent;border-color:var(--emas-muda);color:var(--emas-muda);}
  .tentang-text h2{font-size:2.1rem;margin-bottom:18px;color:var(--putih);}
  .tentang-text p{color:#cfc7a8;margin-bottom:26px;}
  .keunggulan-list{flex:1;display:grid;grid-template-columns:1fr 1fr;gap:20px;}
  .keunggulan-item{
    background:rgba(255,255,255,0.04);
    border:1px solid rgba(230,198,89,0.25);
    border-radius:14px;
    padding:22px;
  }
  .keunggulan-item h4{color:var(--emas-muda);font-size:1.7rem;margin-bottom:6px;}
  .keunggulan-item p{font-size:0.85rem;color:#cfc7a8;margin:0;}

  /* ===== JADWAL ===== */
  .jadwal-wrap{
    background:var(--putih);
    border:1px solid var(--emas-muda);
    border-radius:20px;
    padding:40px;
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:40px;
  }
  .jadwal-list{list-style:none;}
  .jadwal-list li{
    display:flex;
    justify-content:space-between;
    padding:14px 0;
    border-bottom:1px dashed #e6dcae;
    font-size:0.95rem;
  }
  .jadwal-list li:last-child{border-bottom:none;}
  .jadwal-list li span{font-weight:700;color:var(--emas-tua);}
  .kontak-cepat h3{color:var(--emas-tua);margin-bottom:16px;font-size:1.3rem;}
  .kontak-cepat p{margin-bottom:10px;font-size:0.95rem;}
  .kontak-cepat strong{display:block;color:var(--hitam-zaitun);}

  /* ===== TESTIMONI ===== */
  .testi-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:28px;
  }
  .testi-card{
    background:var(--krem);
    border-left:4px solid var(--emas-tua);
    border-radius:10px;
    padding:28px;
  }
  .testi-card p{font-style:italic;color:#5c5436;margin-bottom:18px;}
  .testi-nama{font-weight:700;color:var(--hitam-zaitun);}
  .testi-peran{font-size:0.82rem;color:#8a8064;}

  /* ===== CTA ===== */
  .cta{
    background:linear-gradient(120deg,var(--emas-tua),var(--emas-muda));
    border-radius:24px;
    margin:0 24px 80px;
    max-width:1152px;
    margin-left:auto;margin-right:auto;
    padding:60px;
    text-align:center;
    color:var(--putih);
  }
  .cta h2{font-size:2rem;margin-bottom:14px;}
  .cta p{margin-bottom:26px;opacity:0.95;}
  .cta .btn-primary{background:var(--hitam-zaitun);}
  .cta .btn-primary:hover{background:#1c1810;}

  /* ===== FOOTER ===== */
  footer{
    background:var(--hitam-zaitun);
    color:#cfc7a8;
    padding:60px 24px 24px;
  }
  .footer-inner{
    max-width:1200px;
    margin:0 auto;
    display:grid;
    grid-template-columns:2fr 1fr 1fr 1.2fr;
    gap:40px;
    padding-bottom:40px;
    border-bottom:1px solid rgba(230,198,89,0.2);
  }
  .footer-brand .logo{color:var(--emas-muda);margin-bottom:14px;}
  .footer-brand p{font-size:0.88rem;line-height:1.7;}
  footer h4{color:var(--putih);margin-bottom:16px;font-size:1rem;}
  footer ul{list-style:none;}
  footer ul li{margin-bottom:10px;font-size:0.88rem;}
  footer ul li a:hover{color:var(--emas-muda);}
  .footer-bottom{
    max-width:1200px;margin:0 auto;
    padding-top:24px;
    text-align:center;
    font-size:0.8rem;
    color:#9a9374;
  }

  /* ===== RESPONSIVE ===== */
  @media (max-width:900px){
    nav ul{display:none;}
    .hero-inner{flex-direction:column;}
    .hero-text h1{font-size:2.2rem;}
    .layanan-grid{grid-template-columns:1fr 1fr;}
    .tentang-inner{flex-direction:column;}
    .jadwal-wrap{grid-template-columns:1fr;}
    .testi-grid{grid-template-columns:1fr;}
    .footer-inner{grid-template-columns:1fr 1fr;}
  }
  @media (max-width:560px){
    .layanan-grid{grid-template-columns:1fr;}
    .keunggulan-list{grid-template-columns:1fr;}
    .footer-inner{grid-template-columns:1fr;}
    .hero-stats{flex-wrap:wrap;gap:20px;}
    .cta{padding:40px 24px;}
  }

  /* Accessibility: focus visible */
  a:focus-visible, button:focus-visible{
    outline:3px solid var(--emas-tua);
    outline-offset:3px;
  }

  @media (prefers-reduced-motion: reduce){
    *{transition:none !important;}
  }
</style>
</head>
<body>

<header>
  <div class="navbar">
    <a href="#" class="logo"><span class="icon">+</span> Klinik KDMP</a>
    <nav>
      <ul>
        <li><a href="#layanan">Layanan</a></li>
        <li><a href="#tentang">Tentang</a></li>
        <li><a href="#jadwal">Jadwal</a></li>
        <li><a href="#testimoni">Testimoni</a></li>
      </ul>
    </nav>
    <a href="#jadwal" class="btn-nav">Buat Jadwal</a>
  </div>
</header>

<section class="hero">
  <div class="hero-inner">
    <div class="hero-text">
      <span class="eyebrow">Klinik Keluarga &amp; Umum</span>
      <h1>Kesehatan Anda, <em>Diutamakan</em> Sepenuh Hati</h1>
      <p>Klinik KDMP menghadirkan layanan pemeriksaan, pengobatan, dan konsultasi kesehatan dengan tenaga medis berpengalaman serta fasilitas yang nyaman untuk seluruh keluarga.</p>
      <div class="hero-actions">
        <a href="#jadwal" class="btn-primary">Buat Jadwal Periksa</a>
        <a href="#layanan" class="btn-outline">Lihat Layanan</a>
      </div>
      <div class="hero-stats">
        <div><h3>15+</h3><p>Tahun Melayani</p></div>
        <div><h3>20.000+</h3><p>Pasien Terbantu</p></div>
        <div><h3>4.9/5</h3><p>Rating Pasien</p></div>
      </div>
    </div>
    <div class="hero-visual">
      <div class="hero-card">
        <h4>Jam Praktik Hari Ini</h4>
        <ul>
          <li>Poli Umum <span>08.00–20.00</span></li>
          <li>Poli Gigi <span>09.00–17.00</span></li>
          <li>Laboratorium <span>07.00–19.00</span></li>
          <li>UGD 24 Jam <span>Selalu Siap</span></li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="section" id="layanan">
  <div class="section-head">
    <span class="eyebrow">Layanan Kami</span>
    <h2>Perawatan Lengkap dalam Satu Tempat</h2>
    <p>Dari pemeriksaan rutin hingga penanganan khusus, tim medis kami siap membantu setiap kebutuhan kesehatan Anda.</p>
  </div>
  <div class="layanan-grid">
    <div class="layanan-card">
      <div class="layanan-icon">⚕</div>
      <h3>Poli Umum</h3>
      <p>Konsultasi dan pemeriksaan kesehatan harian dengan dokter umum berpengalaman.</p>
    </div>
    <div class="layanan-card">
      <div class="layanan-icon">🦷</div>
      <h3>Poli Gigi</h3>
      <p>Perawatan gigi mulai dari pembersihan, tambal, hingga cabut gigi dengan nyaman.</p>
    </div>
    <div class="layanan-card">
      <div class="layanan-icon">🧪</div>
      <h3>Laboratorium</h3>
      <p>Pemeriksaan darah, urine, dan tes penunjang lain dengan hasil akurat dan cepat.</p>
    </div>
    <div class="layanan-card">
      <div class="layanan-icon">👶</div>
      <h3>Poli Anak</h3>
      <p>Tumbuh kembang dan imunisasi anak ditangani dokter spesialis anak.</p>
    </div>
    <div class="layanan-card">
      <div class="layanan-icon">💊</div>
      <h3>Apotek Klinik</h3>
      <p>Obat resep tersedia langsung di tempat tanpa perlu antre di apotek lain.</p>
    </div>
    <div class="layanan-card">
      <div class="layanan-icon">🚑</div>
      <h3>UGD 24 Jam</h3>
      <p>Penanganan darurat siap sedia setiap saat, siang maupun malam.</p>
    </div>
  </div>
</section>

<section class="tentang" id="tentang">
  <div class="tentang-inner">
    <div class="tentang-text">
      <span class="eyebrow">Mengapa KDMP</span>
      <h2>Dipercaya Keluarga di Sekitar Anda</h2>
      <p>Klinik KDMP berkomitmen menghadirkan pelayanan kesehatan yang ramah, profesional, dan terjangkau. Kami percaya kesehatan terbaik lahir dari kepercayaan, sehingga setiap pasien diperlakukan seperti keluarga sendiri.</p>
      <a href="#jadwal" class="btn-primary">Hubungi Klinik</a>
    </div>
    <div class="keunggulan-list">
      <div class="keunggulan-item"><h4>12</h4><p>Dokter & Tenaga Medis</p></div>
      <div class="keunggulan-item"><h4>24/7</h4><p>Layanan Gawat Darurat</p></div>
      <div class="keunggulan-item"><h4>BPJS</h4><p>Bekerja Sama dengan BPJS</p></div>
      <div class="keunggulan-item"><h4>100%</h4><p>Alat Medis Steril</p></div>
    </div>
  </div>
</section>

<section class="section" id="jadwal">
  <div class="section-head">
    <span class="eyebrow">Jadwal & Kontak</span>
    <h2>Rencanakan Kunjungan Anda</h2>
    <p>Pilih waktu yang sesuai, atau hubungi kami langsung untuk membuat jadwal periksa.</p>
  </div>
  <div class="jadwal-wrap">
    <div>
      <h3 style="color:var(--emas-tua);margin-bottom:18px;">Jam Operasional</h3>
      <ul class="jadwal-list">
        <li>Senin – Jumat <span>08.00 – 20.00</span></li>
        <li>Sabtu <span>08.00 – 17.00</span></li>
        <li>Minggu & Libur <span>09.00 – 14.00</span></li>
        <li>UGD <span>Buka 24 Jam</span></li>
      </ul>
    </div>
    <div class="kontak-cepat">
      <h3>Kontak Cepat</h3>
      <p><strong>Alamat</strong>Jl. Merdeka No. 10, Jakarta</p>
      <p><strong>Telepon</strong>(021) 555-0123</p>
      <p><strong>WhatsApp</strong>0812-3456-7890</p>
      <p><strong>Email</strong>info@kdmpklinik.id</p>
    </div>
  </div>
</section>

<section class="section" id="testimoni">
  <div class="section-head">
    <span class="eyebrow">Kata Pasien</span>
    <h2>Pengalaman Mereka di KDMP</h2>
  </div>
  <div class="testi-grid">
    <div class="testi-card">
      <p>"Pelayanannya cepat dan dokternya sabar menjelaskan. Anak saya jadi tidak takut lagi ke klinik."</p>
      <div class="testi-nama">Ratna Wijaya</div>
      <div class="testi-peran">Pasien Poli Anak</div>
    </div>
    <div class="testi-card">
      <p>"Saya periksa gigi di sini, ruangannya bersih dan alatnya lengkap. Sangat nyaman."</p>
      <div class="testi-nama">Budi Santoso</div>
      <div class="testi-peran">Pasien Poli Gigi</div>
    </div>
    <div class="testi-card">
      <p>"Waktu malam-malam butuh UGD, klinik ini benar-benar siap dan menyelamatkan."</p>
      <div class="testi-nama">Siti Aminah</div>
      <div class="testi-peran">Pasien UGD</div>
    </div>
  </div>
</section>

<div class="cta">
  <h2>Siap Berkonsultasi dengan Tim Kami?</h2>
  <p>Buat jadwal hari ini dan dapatkan pelayanan kesehatan terbaik untuk Anda dan keluarga.</p>
  <a href="#jadwal" class="btn-primary">Buat Jadwal Sekarang</a>
</div>

<footer>
  <div class="footer-inner">
    <div class="footer-brand">
      <div class="logo"><span class="icon" style="background:linear-gradient(135deg,#e6c659,#8a6d1e);width:30px;height:30px;font-size:0.9rem;">+</span> Klinik KDMP</div>
      <p>Melayani kesehatan keluarga Anda dengan hati, sejak lebih dari 15 tahun.</p>
    </div>
    <div>
      <h4>Layanan</h4>
      <ul>
        <li><a href="#layanan">Poli Umum</a></li>
        <li><a href="#layanan">Poli Gigi</a></li>
        <li><a href="#layanan">Laboratorium</a></li>
        <li><a href="#layanan">UGD 24 Jam</a></li>
      </ul>
    </div>
    <div>
      <h4>Tautan</h4>
      <ul>
        <li><a href="#tentang">Tentang Kami</a></li>
        <li><a href="#jadwal">Jadwal Praktik</a></li>
        <li><a href="#testimoni">Testimoni</a></li>
      </ul>
    </div>
    <div>
      <h4>Kontak</h4>
      <ul>
        <li>Jl. Merdeka No. 10, Jakarta</li>
        <li>(021) 555-0123</li>
        <li>info@kdmpklinik.id</li>
      </ul>
    </div>
  </div>
  <p class="footer-bottom">© 2026 Klinik KDMP. Seluruh hak cipta dilindungi.</p>
</footer>

</body>
</html>