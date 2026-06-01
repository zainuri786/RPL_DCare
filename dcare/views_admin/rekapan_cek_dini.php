<section id="view-rekapanCekDini" class="view-section hidden flex-col items-center flex-1 px-4 w-full animate-fade-in">
    <div class="w-full max-w-6xl mt-8">
        <h1 class="text-3xl font-bold text-gray-900">Rekapan Riwayat Cek Dini</h1>
        <p class="text-gray-600 mt-1 font-medium">Data hasil skrining risiko diabetes seluruh pasien.</p>
        
        <div class="bg-white rounded-3xl shadow-sm overflow-hidden border border-gray-100 mt-6">
            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
                            <th class="p-4 font-bold">ID User</th>
                            <th class="p-4 font-bold">Tanggal Cek</th>
                            <th class="p-4 font-bold">Skor Risiko</th>
                            <th class="p-4 font-bold">Hasil Diagnosis</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php
                        try {
                            // Menggunakan variabel $conn sesuai koneksi.php Anda
                            $query_cek = mysqli_query($conn, "SELECT * FROM screening_diabetes");
                            
                            if($query_cek && mysqli_num_rows($query_cek) > 0) {
                                while($row = mysqli_fetch_assoc($query_cek)) {
                        ?>
                        <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                            <td class="p-4 font-semibold text-gray-800">USR-<?= $row['id_user'] ?? '?' ?></td>
                            
                            <td class="p-4 text-gray-600"><?= $row['tanggal_screening'] ?? '-' ?></td>
                            
                            <td class="p-4 font-bold text-gray-400 text-xs uppercase tracking-wider">
                                Terlampir <i class="fa-solid fa-arrow-right ml-1"></i>
                            </td>
                            
                            <td class="p-4">
                                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold">
                                    <?= $row['hasil_screening'] ?? 'Menunggu' ?>
                               </span>
                            </td>
                        </tr>
                        <?php 
                                } 
                            } else { 
                                echo '<tr><td colspan="4" class="p-6 text-center text-gray-500 italic">Belum ada data Cek Dini dari user.</td></tr>';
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