<?php
session_start();
if (isset($_SESSION['username'])) {
    if ($_SESSION['level'] == 'admin') {
        header("Location: dashboard/admin.php");
        exit;
    } elseif ($_SESSION['level'] == 'guru') {
        header("Location: dashboard/guru.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD Digital - Sistem Informasi Akademik</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }

        /* Navbar Styling */
        .navbar {
            transition: all 0.3s;
            padding: 1rem 0;
        }
        .navbar-scrolled {
            background-color: white;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
            padding: 0.5rem 0;
        }
        .nav-link {
            font-weight: 500;
            color: #555 !important;
        }
        .nav-link:hover, .nav-link.active {
            color: #0d6efd !important;
        }

        /* Hero Section */
        .hero-section {
            padding: 150px 0 100px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            position: relative;
            overflow: hidden;
        }
        .hero-title {
            font-size: 3rem;
            font-weight: 700;
            line-height: 1.2;
            color: #2c3e50;
        }
        .hero-subtitle {
            font-size: 1.1rem;
            color: #6c757d;
            margin: 20px 0 30px;
        }
        
        /* Floating Shapes for Background */
        .shape {
            position: absolute;
            opacity: 0.1;
            z-index: 0;
        }
        .shape-1 { top: -50px; right: -50px; width: 300px; height: 300px; background: #0d6efd; border-radius: 50%; filter: blur(50px); }
        .shape-2 { bottom: 50px; left: -50px; width: 200px; height: 200px; background: #198754; border-radius: 50%; filter: blur(50px); }

        /* Feature Cards */
        .feature-card {
            border: none;
            border-radius: 15px;
            padding: 30px;
            background: white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            height: 100%;
        }
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        .icon-box {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 20px;
        }

        /* Footer */
        footer {
            background-color: #2c3e50;
            color: white;
            padding: 50px 0 20px;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg fixed-top" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="#">
                <i class="bi bi-mortarboard-fill text-primary me-2"></i>SIAKAD<span class="text-primary">.Digital</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link active" href="#">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#fitur">Fitur</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                </ul>
                <div class="d-flex gap-2">
                    <a href="auth/login.php" class="btn btn-outline-primary px-4 fw-semibold">Login</a>
                    <a href="auth/register.php" class="btn btn-primary px-4 fw-semibold">Daftar Guru</a>
                </div>
            </div>
        </div>
    </nav>

    <section class="hero-section">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        
        <div class="container position-relative z-1">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <span class="badge bg-primary-subtle text-primary mb-3 px-3 py-2 rounded-pill fw-bold">Versi 2.0 Telah Rilis! 🚀</span>
                    <h1 class="hero-title">Sistem Informasi Akademik Sekolah Terpadu</h1>
                    <p class="hero-subtitle">
                        Platform digital untuk memantau perkembangan akademik siswa, input nilai guru, dan manajemen data sekolah yang lebih efisien dan transparan.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="auth/login.php" class="btn btn-primary btn-lg px-5 shadow-sm">
                            Mulai Sekarang <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                        <a href="#fitur" class="btn btn-outline-secondary btn-lg px-4">
                            Pelajari Lebih Lanjut
                        </a>
                    </div>
                    
                    <div class="mt-5 d-flex gap-4 text-muted">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-check-circle-fill text-success me-2"></i> 100% Online
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-check-circle-fill text-success me-2"></i> Real-time Data
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6 text-center">
                    <div class="position-relative">
                        <img src="https://img.freepik.com/free-vector/learning-concept-illustration_114360-6186.jpg" 
                             alt="Ilustrasi Sekolah" 
                             class="img-fluid rounded-4 shadow-lg" 
                             style="max-width: 90%; transform: rotate(2deg);">
                        
                        <div class="card position-absolute bg-white shadow p-3 rounded-4" style="bottom: -20px; left: 0; width: 200px; transform: rotate(-5deg);">
                            <div class="d-flex align-items-center">
                                <div class="bg-success text-white rounded-circle p-2 me-2">
                                    <i class="bi bi-check-lg"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Status Nilai</small>
                                    <strong>Sudah Input</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="fitur" class="py-5 bg-white">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h6 class="text-primary fw-bold text-uppercase">Kenapa Memilih Kami?</h6>
                <h2 class="fw-bold">Fitur Unggulan SIAKAD</h2>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="icon-box bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-journal-check"></i>
                        </div>
                        <h4>Manajemen Nilai</h4>
                        <p class="text-muted">Guru dapat menginput nilai harian, UTS, dan UAS secara mudah. Siswa dapat melihat hasil studi secara real-time.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="icon-box bg-success bg-opacity-10 text-success">
                            <i class="bi bi-people"></i>
                        </div>
                        <h4>Multi-User Access</h4>
                        <p class="text-muted">Tersedia portal khusus untuk Admin, Guru, dan Siswa dengan hak akses yang terintegrasi dan aman.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="icon-box bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>
                        <h4>Laporan Otomatis</h4>
                        <p class="text-muted">Cetak laporan hasil belajar dan transkrip nilai siswa secara otomatis dalam format PDF yang rapi.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold text-white mb-3">SIAKAD Digital</h5>
                    <p class="text-white-50">Sistem Informasi Akademik Sekolah Terpadu untuk kemudahan administrasi pendidikan.</p>
                </div>
                <div class="col-md-2 mb-4">
                    <h6 class="fw-bold text-white mb-3">Link</h6>
                    <ul class="list-unstyled text-white-50">
                        <li><a href="#" class="text-decoration-none text-white-50">Beranda</a></li>
                        <li><a href="#" class="text-decoration-none text-white-50">Tentang</a></li>
                        <li><a href="#" class="text-decoration-none text-white-50">Kontak</a></li>
                    </ul>
                </div>
                <div class="col-md-2 mb-4">
                    <h6 class="fw-bold text-white mb-3">Bantuan</h6>
                    <ul class="list-unstyled text-white-50">
                        <li><a href="#" class="text-decoration-none text-white-50">Panduan Guru</a></li>
                        <li><a href="#" class="text-decoration-none text-white-50">Panduan Siswa</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h6 class="fw-bold text-white mb-3">Hubungi Kami</h6>
                    <p class="text-white-50">
                        <i class="bi bi-geo-alt me-2"></i> Jl. Pendidikan No. 1, Jakarta<br>
                        <i class="bi bi-envelope me-2"></i> admin@sekolah.sch.id
                    </p>
                </div>
            </div>
            <hr class="border-secondary">
            <div class="text-center text-white-50">
                <small>&copy; 2026 SIAKAD Team. All rights reserved.</small>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Efek Navbar berubah warna saat di-scroll
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                document.getElementById('mainNavbar').classList.add('navbar-scrolled');
            } else {
                document.getElementById('mainNavbar').classList.remove('navbar-scrolled');
            }
        });
    </script>
</body>
</html>