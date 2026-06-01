<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

session_start();
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>D-Care - Manajemen Diabetes Anda</title>
    <?php include 'components/head.php'; ?> 
</head>
<body id="app-body" class="bg-view-green transition-colors duration-1000 min-h-screen flex flex-col">

    <?php 
        // Logika Navbar
        if (isset($_SESSION['role'])) {
            if ($_SESSION['role'] == 'admin') {
                include 'components/navbar_admin.php';
            } else if ($_SESSION['role'] == 'user') {
                include 'components/navbar_user.php';
            }
        } else {
            include 'components/navbar_user.php'; 
        }
    ?>

    <main class="flex-1 flex flex-col w-full relative">
        
        <?php 
            // Logika View Section
            if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
                include 'views_admin/home.php'; 
                include 'views_admin/artikel.php'; 
                include 'views_admin/pengguna.php'; 
                include 'views_admin/rekapan_cek_dini.php';      // MENU BARU
                include 'views_admin/rekapan_monitoring.php';    // MENU BARU
            } else {
                include 'views_user/home.php'; 
                include 'views_user/login.php'; 
                include 'views_user/signup.php'; 
                include 'views_user/cek_dini.php';
                include 'views_user/hasil_analisis.php';
                include 'views_user/monitoring.php';
                include 'views_user/chatbot.php';
                include 'views_user/riwayat.php';
                include 'views_user/input_monitoring.php';
            }
        ?>

        <?php include 'components/message_box.php'; ?>

    </main>

    <?php include 'components/footer.php'; ?>
    <?php include 'components/scripts.php'; ?>

</body>
</html>