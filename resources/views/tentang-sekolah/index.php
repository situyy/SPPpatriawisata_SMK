<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Sekolah | SMK Patria Wisata</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    
    <style>
        /* Variabel Warna */
        :root {
            --primary-color: #670f0fff; /* Biru tua khas Patria Wisata */
            --secondary-color: #b5283fff; /* Kuning/Warning untuk aksen */
            --bg-light-primary: #f8f9fa; /* Latar belakang ringan */
        }

        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: white; 
            overflow-x: hidden;
        }
        
        /* === 1. Navbar Styling (Solid) === */
        .navbar { 
            background-color: var(--primary-color) !important; 
            padding: 15px 0; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1); 
        }
        .navbar-brand { font-weight: 700; font-size: 24px; color: white !important; }
        .nav-link { color: rgba(255,255,255,0.8) !important; font-weight: 500; margin-left: 20px; }
        .nav-link:hover { color: white !important; }
        .btn-login-style { background-color: white !important; border-color: white !important; color: var(--primary-color) !important; }

        /* === 2. Section Title Styling === */
        .section-title {
            text-align: center;
            margin-bottom: 50px; /* Jarak lebih luas */
            position: relative;
            color: var(--primary-color);
        }
        .section-title h2 { font-size: 36px; margin-bottom: 10px; font-weight: 700; }
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px; /* Garis lebih tebal */
            background-color: var(--secondary-color);
        }
        
        /* === 3. Card Visi Misi/Keunggulan Styling === */
        .white-card {
            background: white; /* Mengubah background menjadi putih solid */
            border: 1px solid #dee2e6; /* Menambahkan border tipis */
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            height: 100%;
            transition: box-shadow 0.3s, transform 0.3s;
        }
        .white-card:hover {
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transform: translateY(-5px);
        }
        .icon-small { font-size: 24px; margin-right: 15px; } /* Ikon lebih besar */
        .program-title { color: var(--primary-color); font-weight: 700; font-size: 22px; margin-bottom: 15px; }


        /* === 4. Program Keahlian Specific Styling (Perbaikan Utama) === */
        .program-keahlian-card {
            background-color: white;
            border-radius: 12px; /* Lebih rounded */
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
            height: 100%;
        }
        .program-keahlian-card:hover {
            transform: translateY(-5px);
        }
        .program-image { 
            height: 280px; 
            overflow: hidden; 
        }
        .program-image img { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
            transition: transform 0.4s;
        }
        .program-keahlian-card:hover .program-image img {
            transform: scale(1.05);
        }
        .program-content { 
            padding: 25px; 
        }
        .program-content h4 {
            color: var(--primary-color);
            font-weight: 700;
            font-size: 26px; /* Judul lebih besar */
            margin-bottom: 5px;
        }
        .program-content .small-desc {
            font-size: 14px;
            color: #6c757d;
            margin-bottom: 15px;
            font-weight: 500;
        }
        .program-content ul {
            list-style-type: none;
            padding-left: 0;
            margin-top: 20px;
        }
        .program-content ul li {
            margin-bottom: 10px;
            padding-left: 25px; 
            position: relative; 
        }
        .program-content ul li::before {
            content: '\f058'; /* Icon check circle */
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            position: absolute;
            left: 0;
            color: var(--secondary-color);
            font-size: 16px;
            top: 2px;
        }
 /* Styling Galeri Kegiatan */
        .galeri-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            height: 100%;
            text-align: center;
        }
        .galeri-img-container {
            width: 100%;
            height: 250px; 
            overflow: hidden;
            border-radius: 10px 10px 0 0;
        }
        .galeri-img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover; 
            transition: transform 0.5s ease;
        }
        .galeri-card:hover img {
            transform: scale(1.05);
        }
        .galeri-content {
            padding: 20px;
        }
        .galeri-content h4 {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 0;
        }
        /* === 5. Footer Styling (Dirapikan) === */
        .footer-section h3 {
            color: white;
            margin-bottom: 20px;
            font-size: 22px;
            position: relative;
            padding-bottom: 10px;
            display: inline-block;
        }
        .footer-section h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0; /* Rata kiri */
            width: 50px;
            height: 3px;
            background-color: var(--secondary-color);
        }
        .footer-section p {
            text-align: left; /* Rata kiri */
        }
        .footer-section a {
             transition: color 0.3s;
        }
        .footer-section a:hover {
             color: var(--secondary-color) !important;
        }

        .text-primary {
                color: var(--primary-color) !important;
            }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top" style="background-color: var(--primary-color);">
        <div class="container">
            <a class="navbar-brand" href="#">SMK PATRIA WISATA</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="/">Beranda</a> 
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#profil-sekolah">Profil Sekolah</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#program-keahlian">Program Keahlian</a>
                    </li>
                    <li class="nav-item ms-3">

                      
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="profil-sekolah" class="py-5 bg-white">
        <div class="container">
            <div class="section-title">
                <h2 class="text-uppercase">PROFIL SEKOLAH</h2>
            </div>
            
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <p class="lead text-muted mx-auto">
                        SMK Patria Wisata adalah sekolah kejuruan dibidang pariwisata, untuk program keahlian Perhotelan, Tata Boga dan Usaha Perjalanan Wisata. 
                        Didirikan pada tanggal 30 januari 1987. Lembaga Pendidkan Kejuruan ini berdiri dibawah naungan yayasan Wimar Asih. 
                        Akan tetapi SMK Patria Wisata baru operasional pada tanggal 01 Agustus 1987 dengan nama : “ sekolah menengah Industri Pariwisata( SMIP) Patria Wisata”. 
                        Pada tahun 2004 SMK Patria Wisata Akreditasi yang ke 2 (Dua) Menyandang status Akreditasi A.
                    </p>
                  
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="visi-misi" class="py-5" style="background-color: var(--primary-color);">
        <div class="container">
             <div class="section-title">
                <h2 class="text-white">VISI MISI</h2>
            </div>
            <div class="row g-4 text-dark">
                <div class="col-md-6">
                    <div class="white-card">
                        <h4 class="program-title"><i class="fas fa-eye icon-small" style="color: var(--secondary-color);"></i> VISI</h4>
                        <p class="text-secondary">Mencetak generasi yang berakhlak mulia dan unggul di bidang pariwisata,berbudaya santun dan beriman,peduli lingkungan bersih dan hijau.mampu berkompetisisi di era global.</p>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="white-card">
                        <h4 class="program-title"><i class="fas fa-list-ul icon-small" style="color: var(--secondary-color);"></i> MISI</h4>
                        <ul class="list-unstyled text-secondary">
                            <li><i class="fas fa-check-circle me-2 text-success"></i> Misi utamanya adalah mendidik dan menghasilkan sumber daya manusia atau tenaga kerja yang:</li>
                            <li><i class="fas fa-check-circle me-2 text-success"></i> A.beriman dan bertakwa kepada Tuhan yang Maha Esa.</li>
                            <li><i class="fas fa-check-circle me-2 text-success"></i> B.Siap kerja dan trampil secara propesional.</li>
                            <li><i class="fas fa-check-circle me-2 text-success"></i> C.mandiri,tangguh,disiplin,jujur,taat,patuh,santun dan bertanggung jawab.</li>
                            <li><i class="fas fa-check-circle me-2 text-success"></i> D.memiliki pengetahuan dan spesialisasi/keahlian.</li>
                            <li><i class="fas fa-check-circle me-2 text-success"></i> E.memiliki percakapan kerja yang produktf,kreatif dan efisien.</li>
                            <li><i class="fas fa-check-circle me-2 text-success"></i> F.senantiasa mengembangkan diri secara berkelanjutan.</li>
                            <li><i class="fas fa-check-circle me-2 text-success"></i> G.mampu beriiwausahaan dan mandiri sehingga dapat menciptakan lapangan kerja.</li>
                        </ul>
                        </ul>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="keunggulan" class="py-5 bg-light">
        <div class="container">
            <div class="section-title">
                <h2>KEUNGGULAN SMK PATRIA WISATA</h2>
            </div>
            <div class="row g-4 text-center">
                <div class="col-md-4">
                    <div class="white-card">
                        <div class="text-center mb-3">
                             <i class="fas fa-laptop-code text-warning" style="font-size: 40px;"></i>
                        </div>
                        <h5 class="fw-bold text-primary">Fasilitas Modern</h5>
                        <p class="text-muted small">SMK Patria Wisata menyediakan fasilitas praktik yang mendukung pembelajaran kejuruan secara langsung dalam bidang Pariwisata, Tata Boga dan Perhotelan.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="white-card">
                        <div class="text-center mb-3">
                             <i class="fas fa-handshake text-warning" style="font-size: 40px;"></i>
                        </div>
                        <h5 class="fw-bold text-primary">Kerja Sama dengan Dunia Industri</h5>
                        <p class="text-muted small">SMK Patria Wisata memiliki sistem praktik kerja dan hubungan dengan industri terkait, terutama di bidang pariwisata dan kuliner (Prakerin / Praktik Kerja Industri).</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="white-card">
                        <div class="text-center mb-3">
                             <i class="fas fa-user-graduate text-warning" style="font-size: 40px;"></i>
                        </div>
                        <h5 class="fw-bold text-primary">Lulusan Siap Kerja dan Kompeten</h5>
                        <p class="text-muted small">Banyak lulusan SMK Patria Wisata terserap bekerja di industri pariwisata, seperti hotel, kuliner, dan layanan wisata. Bahkan sebagian memilih berwirausaha atau melanjutkan ke perguruan tinggi.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section id="program-keahlian" class="py-5" style="background-color: var(--bg-light-primary);">
        <div class="container">
            <div class="section-title">
                <h2 class="text-uppercase">PROGRAM KEAHLIAN / JURUSAN</h2>
            </div>
            <div class="row g-4 justify-content-center">
            
                <div class="col-lg-6">
                    <div class="program-keahlian-card">
                        <div class="program-image">
                            <img src="https://lh3.googleusercontent.com/p/AF1QipNHW_honSyqUO_fYdcMygROPoE_zp15zNihBFS2=s1360-w1360-h1020-rw" alt="Tata Boga">
                        </div>
                        <div class="program-content">
                            <h4>TATA BOGA</h4>
                            <p class="small-desc">Tata Boga</p>
                            <ul>
                                <li>Menguasai teknik pengolahan dan penyajian makanan.</li>
                                <li>Mempelajari hygiene, sanitasi, dan keselamatan kerja dapur.</li>
                                <li>Praktik memasak di dapur praktik berstandar industri.</li>
                                <li>Membekali siswa dengan keterampilan usaha kuliner.</li>
                            </ul>
                        </div>
                    </div>
                </div>

        
                <div class="col-lg-6">
                    <div class="program-keahlian-card">
                        <div class="program-image">
                            <img src="https://lh3.googleusercontent.com/gps-cs-s/AG0ilSwYZW9MST7BpQ8UnfqoRM-EC3yXlzNoixTZKec-ZyBlxt2-65R1de3c9nVqZMqw0HLROn8CY6xAJtlCUsKPw9STjEgNiTbl-68yS94zr2T7c1OIF9VUyVITfuwSYNyo-Njaevs7=s1360-w1360-h1020-rw" alt="Perhotelan">
                        </div>
                        <div class="program-content">
                            <h4>PERHOTELAN</h4>
                            <p class="small-desc">Perhotelan</p>
                            <ul>
                                <li>Mempelajari pelayanan front office dan housekeeping hotel.</li>
                                <li>Menguasai standar pelayanan tamu sesuai industri perhotelan.</li>
                                <li>Praktik langsung di laboratorium hotel dan guest house sekolah.</li>
                                <li>Dibekali etika kerja, komunikasi, dan pelayanan prima.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="program-keahlian-card">
                        <div class="program-image">
                            <img src="https://lh3.googleusercontent.com/p/AF1QipMBoPp8AbBR8bReT0T6znFhvoYOuExQnzmJOR4s=s1360-w1360-h1020-rw" alt="Usaha Perjalanan Wisata">
                        </div>
                        <div class="program-content">
                            <h4>UPW</h4>
                            <p class="small-desc">Usaha Perjalanan Wisata</p>
                            <ul>
                                <li>Mempelajari pengelolaan perjalanan wisata dan paket tour.</li>
                                <li>Menguasai pelayanan reservasi dan ticketing.</li>
                                <li>Praktik komunikasi layanan wisata dan guiding dasar.</li>
                                <li>Dibekali pengetahuan destinasi wisata dan pelayanan pelanggan.</li>
                            </ul>
                        </div>
                    </div>
                </div> 

            </div>
        </div>
    </section>
 <section id="galeri" class="py-5 bg-light">
        <div class="container">
            <div class="section-title">
                <h2 style="color: var(--primary-color);">GALERI KEGIATAN</h2>
            </div>
            
            <div class="row justify-content-center g-4">
                
                <div class="col-lg-5 col-md-6">
                    <div class="galeri-card">
                        <div class="galeri-img-container">
                            <img src="https://lh3.googleusercontent.com/p/AF1QipOfgd32gv9AtJ_Rn9wiwU-JpnGLARj21rWQHn2Q=s1360-w1360-h1020-rw" alt="Kegiatan Tata Boga">
                        </div>
                        <div class="galeri-content">
                            <h4>Kegiatan TATA BOGA</h4>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-5 col-md-6">
                    <div class="galeri-card">
                        <div class="galeri-img-container">
                            <img src="https://ski.sch.id/img/news/2023/200.webp?20230706095652=" alt="Kegiatan Seni musik">
                        </div>
                        <div class="galeri-content">
                            <h4>Kegiatan SENI MUSIK</h4>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <footer class="text-white py-5 text-center" id="kontak" style="background-color: var(--primary-color) !important;">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6 col-lg-4 text-md-start footer-section">
                    <h3>Kontak Kami</h3>
                    <p><i class="fas fa-map-marker-alt me-2"></i> Jalan Pejaten Barat Raya no. 20</p>
                    <p><i class="fas fa-phone me-2"></i> (021) 781-5814</p>
                    <p><i class="fas fa-envelope me-2"></i> admin@smk-patriawisata.sch.id</p>
                </div>
                
               

                
                </div>
            </div>
            <hr class="mt-4 mb-3">
  
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>