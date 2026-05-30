<?php
$id_user = $_SESSION['id_user'] ?? 1; 
$query_riwayat = mysqli_query($conn, "SELECT * FROM monitoring_kesehatan WHERE id_user = '$id_user' ORDER BY tanggal_monitoring DESC");
?>
<section id="view-riwayat" class="view-section hidden flex-col items-center flex-1 px-4 w-full max-w-4xl mx-auto py-6 animate-fade-in">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Riwayat Pemeriksaan</h1>
        <p class="text-gray-600 mt-1 font-medium">Daftar rekam medis dan hasil monitoring terdahulu Anda.</p>
    </div>

    <div class="bg-[#a5dbb7] p-6 md:p-8 rounded-[2rem] w-full shadow-xl border-b-4 border-r-4 border-[#8ebf9e] space-y-5">
        
        <?php 
        // 1. Cek apakah ada data di database
        if (mysqli_num_rows($query_riwayat) > 0) : 
            
            // 2. Lakukan perulangan (Looping) untuk setiap data monitoring
            while ($row = mysqli_fetch_assoc($query_riwayat)) : 
                
                // Menentukan warna badge status secara dinamis
                if ($row['status_gula'] == 'Aman') {
                    $badge_class = 'bg-green-100 text-green-700 border-green-200';
                    $icon_status = 'fa-check';
                } else {
                    $badge_class = 'bg-red-100 text-red-700 border-red-200';
                    $icon_status = 'fa-triangle-exclamation';
                }
        ?>
        
        <div class="bg-white p-5 rounded-2xl shadow-sm hover:shadow-md transition-all flex flex-col md:flex-row justify-between items-start md:items-center gap-4 border-l-4 border-blue-400 hover:-translate-y-1">
            <div>
                <h3 class="font-bold text-gray-800 text-lg flex items-center gap-2">
                    <i class="fa-solid fa-clipboard-check text-blue-400"></i> Data Monitoring Harian
                </h3>
                <p class="text-sm text-gray-500 mt-1">
                    <i class="fa-regular fa-calendar-days mr-1"></i> <?= date('d M Y, H:i', strtotime($row['tanggal_monitoring'])) ?> WIB
                </p>
                <p class="text-xs text-gray-600 mt-2 bg-gray-50 p-2 rounded w-full md:max-w-md border border-gray-100">
                    Gula: <strong><?= $row['gula_darah'] ?> mg/dL</strong> | Air: <strong><?= $row['gelas_air'] ?> Gelas</strong> | Olahraga: <strong><?= $row['menit_olahraga'] ?> Menit</strong>
                </p>
            </div>
            
            <div class="flex flex-col md:items-end gap-2 w-full md:w-auto">
                <span class="<?= $badge_class ?> px-4 py-1.5 rounded-full text-sm font-bold border text-center w-full md:w-auto">
                    <i class="fa-solid <?= $icon_status ?>"></i> Status: <?= $row['status_gula'] ?>
                </span>
            </div>
        </div>

        <?php 
            endwhile; // Penutup Looping
        else : 
        ?>
        
        <div class="bg-white/60 p-8 rounded-2xl flex flex-col items-center justify-center border-2 border-dashed border-[#8ebf9e]">
            <i class="fa-solid fa-folder-open text-4xl text-gray-400 mb-2"></i>
            <p class="text-gray-600 font-bold">Belum Ada Riwayat Data</p>
            <p class="text-gray-500 text-sm text-center">Silakan lakukan input data harian di menu Monitoring terlebih dahulu.</p>
        </div>

        <?php endif; ?>

    </div>
</section>