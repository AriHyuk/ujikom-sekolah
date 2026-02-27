<?php 
session_start(); 
if (isset($_SESSION['username'])) {
    if ($_SESSION['level'] == 'admin') {
        header("Location: ../dashboard/admin.php");
        exit;
    } elseif ($_SESSION['level'] == 'guru') {
        header("Location: ../dashboard/guru.php");
        exit;
    }
}
?> 
<!DOCTYPE html> 
<html lang="id"> 
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIAKAD</title> 
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1a5fbc 0%, #0d3880 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden; /* Mencegah scrollbar muncul karena dekorasi background */
            position: relative;
        }

        /* Dekorasi Background (Floating Blobs) */
        .decoration {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            z-index: 0;
            opacity: 0.4;
        }
        .blob-1 {
            width: 300px;
            height: 300px;
            background: #4facfe;
            top: -50px;
            left: -50px;
        }
        .blob-2 {
            width: 250px;
            height: 250px;
            background: #00f2fe;
            bottom: -50px;
            right: -50px;
        }

        /* Kartu Login */
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 20px 50px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 400px;
            padding: 40px 30px;
            position: relative;
            z-index: 10;
            animation: slideUp 0.8s ease-out; /* Animasi Masuk */
        }

        /* Header Login */
        .icon-wrapper {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #0d6efd, #0043a8);
            color: white;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin: 0 auto 20px;
            box-shadow: 0 10px 20px rgba(13, 110, 253, 0.3);
        }

        /* Form Controls */
        .form-control {
            background-color: #f1f5f9;
            border: none;
            padding: 12px 15px;
            border-radius: 12px;
            font-size: 0.95rem;
            transition: all 0.3s;
        }
        .form-control:focus {
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.1);
        }
        
        /* Tombol Login */
        .btn-login {
            background: linear-gradient(to right, #0d6efd, #0056b3);
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
            width: 100%;
            transition: transform 0.2s;
        }
        .btn-login:hover {
            transform: scale(1.02);
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.4);
        }

        /* Tombol Kembali ke Beranda (Keren & Melayang) */
        .btn-back-home {
            position: absolute;
            top: 30px;
            left: 30px;
            background: rgba(255, 255, 255, 0.1); /* Transparan */
            backdrop-filter: blur(10px); /* Efek Kaca */
            color: white;
            padding: 10px 20px;
            border-radius: 50px;
            text-decoration: none;
            font-size: 0.9rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s;
            z-index: 20;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .btn-back-home:hover {
            background: rgba(255, 255, 255, 0.25);
            color: white;
            transform: translateX(-5px);
        }

        /* Animasi */
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsif untuk HP */
        @media (max-width: 576px) {
            .btn-back-home {
                top: 20px;
                left: 50%;
                transform: translateX(-50%);
                width: max-content;
            }
            .btn-back-home:hover {
                transform: translateX(-50%) scale(1.05);
            }
        }
    </style>
</head> 
<body> 

    <div class="decoration blob-1"></div>
    <div class="decoration blob-2"></div>

    <a href="../index.php" class="btn-back-home">
        <i class="bi bi-arrow-left"></i> Beranda
    </a>

    <div class="login-card">
        <div class="text-center mb-4">
            <div class="icon-wrapper">
                <i class="bi bi-shield-lock-fill"></i>
            </div>
            <h4 class="fw-bold text-dark">Selamat Datang</h4>
            <p class="text-muted small">Silahkan login ke akun anda</p>
        </div>

        <form action="cek_login.php" method="post"> 
            
            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary ms-1">Username</label>
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-0 position-absolute" style="z-index: 5; top: 8px; left: 5px; color: #aaa;">
                        <i class="bi bi-person"></i>
                    </span>
                    <input type="text" name="username" class="form-control ps-5" placeholder="Ketikan username..." required> 
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary ms-1">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-0 position-absolute" style="z-index: 5; top: 8px; left: 5px; color: #aaa;">
                        <i class="bi bi-key"></i>
                    </span>
                    <input type="password" name="password" class="form-control ps-5" placeholder="Ketikan password..." required> 
                </div>
            </div>

            <button class="btn btn-primary btn-login mb-3">
                MASUK SEKARANG
            </button> 
        </form> 

        <div class="text-center pt-3 border-top">
            <p class="small text-muted mb-1">Guru baru belum punya akun?</p>
            <a href="register.php" class="text-decoration-none fw-bold text-primary">Daftar Disini</a>
        </div>
    </div> 

</body> 
</html>