<?php
session_start();
include '../koneksi.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Tangkap data dari sesi dan form
    $id_user = $_SESSION['id_user'] ?? 1; // Default 1 (Bisa disesuaikan setelah modul Login Akmal selesai)
    $tanggal_hari_ini = date('Y-m-d');
    
    $air = $_POST['gelas_air'];
    $olahraga = $_POST['menit_olahraga'];
    $gula = $_POST['gula_darah'];
    
    // 2. Tentukan status otomatis
    $status = ($gula < 140) ? 'Aman' : 'Tinggi';

    // 3. Cek apakah user sudah pernah input data hari ini?
    $cek_data = mysqli_query($conn, "SELECT id_monitoring FROM monitoring_kesehatan WHERE id_user = '$id_user' AND DATE(tanggal_monitoring) = '$tanggal_hari_ini'");

    if (mysqli_num_rows($cek_data) > 0) {
        // Jika sudah ada, lakukan UPDATE (timpa data lama hari ini)
        $query = "UPDATE monitoring_kesehatan SET 
                    gelas_air = '$air', 
                    menit_olahraga = '$olahraga', 
                    gula_darah = '$gula', 
                    status_gula = '$status',
                    tanggal_monitoring = CURRENT_TIMESTAMP
                  WHERE id_user = '$id_user' AND DATE(tanggal_monitoring) = '$tanggal_hari_ini'";
    } else {
        // Jika belum ada, lakukan INSERT (buat baris baru)
        $query = "INSERT INTO monitoring_kesehatan (id_user, gelas_air, menit_olahraga, gula_darah, status_gula) 
                  VALUES ('$id_user', '$air', '$olahraga', '$gula', '$status')";
    }

    // 4. Eksekusi dan alihkan kembali ke halaman utama
    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Data kesehatan berhasil dicatat!'); 
                window.location.href='../index.php';
              </script>";
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($conn);
    }
}
?>