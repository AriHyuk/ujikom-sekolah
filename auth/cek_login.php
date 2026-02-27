<?php 
session_start(); 
include "../config/koneksi.php"; 
 
$username = $_POST['username']; 
$password_input = $_POST['password']; 
 
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ? AND status = 'aktif'");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$cek = mysqli_num_rows($result); 
 
if($cek > 0){ 
    $data = mysqli_fetch_assoc($result); 
    
    // Verifikasi Password (Support MD5 lama dan Bcrypt baru)
    $password_db = $data['password'];
    $is_password_correct = false;
    
    // Cek apakah hash md5 (biasanya panjangnya 32 karakter)
    if (strlen($password_db) === 32 && ctype_xdigit($password_db)) {
        if (md5($password_input) === $password_db) {
            $is_password_correct = true;
        }
    } else {
        // Cek pakai password_verify (Bcrypt)
        if (password_verify($password_input, $password_db)) {
            $is_password_correct = true;
        }
    }
    
    if($is_password_correct){
        $_SESSION['id_user'] = $data['id_user']; 
        $_SESSION['username'] = $data['username']; 
        $_SESSION['level'] = $data['level']; 
        $_SESSION['nip'] = $data['nip']; 
     
        if($data['level']=='admin'){ 
            header("location:../dashboard/admin.php"); 
        } else { 
            header("location:../dashboard/guru.php"); 
        } 
    } else {
        echo "<script>alert('Password salah!');location='login.php';</script>"; 
    }
}else{ 
    echo "<script>alert('Username tidak ditemukan atau akun tidak aktif!');location='login.php';</script>"; 
} 
?>