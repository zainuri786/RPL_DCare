<?php
// Pastikan sesi sudah dimulai dan koneksi database terpanggil di index.php
$id_user = $_SESSION['id_user'] ?? 1; // Menunggu modul sesi dari Akmal
$tanggal_hari_ini = date('Y-m-d');

// 1. Ambil data hari ini
$query_today = mysqli_query($conn, "SELECT * FROM monitoring_kesehatan WHERE id_user = '$id_user' AND DATE(tanggal_monitoring) = '$tanggal_hari_ini' LIMIT 1");
$data_today = mysqli_fetch_assoc($query_today);

// Siapkan nilai (Jika belum ada input, tampilkan 0)
$air = $data_today['gelas_air'] ?? 0;
$olahraga = $data_today['menit_olahraga'] ?? 0;
$gula = $data_today['gula_darah'] ?? 0;
$status_gula = $data_today['status_gula'] ?? 'Belum Input';

// Kalkulasi Persentase untuk Progress Bar (Maksimal 100%)
$persen_air = min(($air / 8) * 100, 100);
$persen_olahraga = min(($olahraga / 30) * 100, 100);

// 2. Query untuk Grafik (Ambil 7 data terakhir, urutkan DESC, lalu balik urutannya)
$query_grafik = mysqli_query($conn, "SELECT tanggal_monitoring, gula_darah FROM monitoring_kesehatan WHERE id_user = '$id_user' ORDER BY tanggal_monitoring DESC LIMIT 7");
$data_grafik = [];
if($query_grafik) {
    while ($row = mysqli_fetch_assoc($query_grafik)) {
        $data_grafik[] = $row;
    }
}
$data_grafik = array_reverse($data_grafik); // Balik agar urut dari kiri ke kanan
?>

<section id="view-monitoring" class="view-section hidden flex-col items-center flex-1 px-4 w-full max-w-5xl mx-auto py-6 animate-fade-in">
    <div class="w-full flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
        <div class="bg-[#b3be93] px-12 py-3 rounded-full shadow-md border border-[#a2ad83] transform hover:scale-105 transition-transform cursor-default">
            <h1 class="text-3xl font-semibold text-gray-800">Monitoring Kesehatan</h1>
        </div>
        <button onclick="navigateTo('inputMonitoring')" class="bg-[#6b4cde] text-white px-6 py-3 rounded-full font-bold hover:bg-purple-700 transition-all shadow-lg active:scale-95 flex items-center gap-2 hover:-translate-y-1">
            <i class="fa-solid fa-plus-circle text-xl"></i> Input Data Harian
        </button>
    </div>

    <div class="bg-[#d5deac] p-6 md:p-8 rounded-[2rem] w-full shadow-xl hover:shadow-2xl flex flex-col md:flex-row gap-6 border-b-4 border-r-4 border-[#b9c68c] transition-shadow duration-300">
        
        <div class="bg-[#c2cc8d] w-full md:w-1/3 rounded-[1.5rem] min-h-[300px] shadow-inner flex flex-col items-center justify-center hover:bg-[#b8c283] transition-colors group cursor-pointer border-2 border-dashed border-[#a6af77]">
           <i class="fa-regular fa-image text-5xl text-[#a6af77] group-hover:scale-125 transition-transform duration-300"></i>
           <p class="text-[#8c9462] font-semibold mt-4">Foto Profil / Data</p>
        </div>

        <div class="flex flex-col gap-4 flex-1">
            <div class="bg-[#e4ebc5] p-5 rounded-2xl shadow-sm hover:shadow-md hover:-translate-y-1 transition-all">
                <p class="text-gray-800 font-semibold text-sm">Air Minum</p>
                <p class="text-gray-800 font-bold mb-3 text-xl"><?= $air ?> / 8 Gelas</p>
                <div class="flex items-center gap-3">
                    <span class="font-bold text-gray-800">[</span>
                    <div class="flex-1 bg-white h-5 w-full rounded-sm overflow-hidden flex border border-gray-300 shadow-inner">
                        <div class="bg-gray-800 h-full hover:bg-black transition-colors" style="width: <?= $persen_air ?>%;"></div>
                        <div class="bg-[#c5d0a5] pattern-dots w-[40%] h-full opacity-60"></div>
                    </div>
                    <span class="font-bold text-gray-800"><?= round($persen_air) ?>%</span>
                </div>
            </div>

            <div class="bg-[#e4ebc5] p-5 rounded-2xl shadow-sm hover:shadow-md hover:-translate-y-1 transition-all">
                <p class="text-gray-800 font-semibold text-sm">Olahraga</p>
                <p class="text-gray-800 font-bold mb-3 text-xl"><?= $olahraga ?> / 30 Menit</p>
                <div class="flex items-center gap-3">
                    <span class="font-bold text-gray-800">[</span>
                    <div class="flex-1 bg-white h-5 w-full rounded-sm overflow-hidden flex border border-gray-300 shadow-inner">
                        <div class="bg-gray-800 h-full hover:bg-black transition-colors" style="width: <?= $persen_olahraga ?>%;"></div>
                        <div class="bg-[#c5d0a5] pattern-dots w-[30%] h-full opacity-60"></div>
                    </div>
                    <span class="font-bold text-gray-800">] <?= round($persen_olahraga) ?>%</span>
                </div>
            </div>

            <div class="bg-[#e4ebc5] p-5 rounded-2xl shadow-sm h-full flex flex-col justify-center hover:shadow-md hover:-translate-y-1 transition-all">
                <p class="text-gray-800 font-semibold text-sm">Gula Darah Hari Ini</p>
                <p class="text-gray-800 font-bold text-2xl mt-1"><?= $gula ?> mg/dL</p>
                
                <?php 
                // Logika perubahan warna badge
                if ($status_gula == 'Aman') {
                    $warna_badge = 'text-green-700 bg-green-100';
                    $icon_badge = 'fa-circle-check';
                } elseif ($status_gula == 'Belum Input') {
                    $warna_badge = 'text-gray-600 bg-gray-200';
                    $icon_badge = 'fa-circle-question';
                } else {
                    $warna_badge = 'text-red-700 bg-red-100';
                    $icon_badge = 'fa-triangle-exclamation';
                }
                ?>
                <p class="<?= $warna_badge ?> font-bold mt-2 w-max px-3 py-1 rounded-full text-sm flex items-center gap-1">
                    <i class="fa-solid <?= $icon_badge ?>"></i> Status: <?= $status_gula ?>
                </p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-[1.5rem] w-full md:w-1/3 flex flex-col items-center justify-between shadow-sm min-h-[300px] hover:shadow-md transition-shadow">
            <h3 class="font-bold text-gray-800 mb-6 text-lg">Grafik Perkembangan</h3>
            
            <div class="flex items-end justify-around w-full h-48 border-b-2 border-gray-200 gap-2 pb-1 mt-auto">
                <?php foreach ($data_grafik as $grafik) : 
                    // Hitung tinggi bar (maksimal 200 mg/dL untuk penuh 100%)
                    $tinggi_bar = min(($grafik['gula_darah'] / 200) * 100, 100);
                ?>
                    <div class="w-full max-w-[50px] bg-pink-200 rounded-t flex items-end justify-center group relative hover:bg-pink-300 transition-all cursor-pointer" style="height: <?= $tinggi_bar ?>%;">
                        <span class="opacity-0 group-hover:opacity-100 absolute -top-8 text-xs font-bold bg-gray-800 text-white px-2 py-1 rounded transition-opacity">
                            <?= $grafik['gula_darah'] ?>
                        </span>
                    </div>
                <?php endforeach; ?>
                
                <?php if(empty($data_grafik)): ?>
                    <p class="text-sm text-gray-400 mb-4">Belum ada riwayat data</p>
                <?php endif; ?>
            </div>
        </div>

    </div>
</section>