<section id="view-rekapanMonitoring" class="view-section hidden flex-col items-center flex-1 px-4 w-full animate-fade-in">
    <div class="w-full max-w-6xl mt-8">
        <h1 class="text-3xl font-bold text-gray-900">Rekapan Data Monitoring</h1>
        <p class="text-gray-600 mt-1 font-medium">Pantauan parameter kesehatan harian seluruh pasien.</p>
        
        <div class="bg-white rounded-3xl shadow-sm overflow-hidden border border-gray-100 mt-6">
            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
                            <th class="p-4 font-bold">ID User</th>
                            <th class="p-4 font-bold">Tanggal Input</th>
                            <th class="p-4 font-bold">Gula Darah</th>
                            <th class="p-4 font-bold">Aktivitas (Air & Olahraga)</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php
                        try {
                            // Menggunakan variabel $conn
                            $query_mon = mysqli_query($conn, "SELECT * FROM monitoring_kesehatan");
                            
                            if($query_mon && mysqli_num_rows($query_mon) > 0) {
                                while($row = mysqli_fetch_assoc($query_mon)) {
                        ?>
                        <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                            <td class="p-4 font-semibold text-gray-800">USR-<?= $row['id_user'] ?? '?' ?></td>
                            
                            <td class="p-4 text-gray-600"><?= $row['tanggal'] ?? '2026-06-01' ?></td>
                            
                            <td class="p-4 font-bold text-red-500"><?= $row['gula_darah'] ?? '0' ?> mg/dL</td>
                            
                            <td class="p-4 text-gray-600"><?= $row['gelas_air'] ?? '0' ?> Gelas | <?= $row['menit_olahraga'] ?? '0' ?> Menit</td>
                        </tr>
                        <?php 
                                } 
                            } else { 
                                echo '<tr><td colspan="4" class="p-6 text-center text-gray-500 italic">Belum ada data Monitoring dari user.</td></tr>';
                            }
                        } catch (Throwable $e) {
                            echo '<tr><td colspan="4" class="p-6 text-center text-red-600 bg-red-50"><strong>Sistem Mendeteksi Error:</strong> ' . $e->getMessage() . '</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>