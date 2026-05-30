<section id="view-inputMonitoring" class="view-section hidden flex-col items-center flex-1 px-4 w-full max-w-3xl mx-auto py-6 animate-fade-in">
    <div class="w-full flex justify-between items-center mb-8">
        <h1 class="text-3xl font-semibold text-gray-800 bg-[#b3be93] px-8 py-3 rounded-full shadow-md border border-[#a2ad83]">
            Input Data Harian
        </h1>
        <button onclick="navigateTo('monitoring')" class="bg-gray-500 text-white px-6 py-3 rounded-full font-bold hover:bg-gray-600 transition-all shadow-md flex items-center gap-2">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </button>
    </div>

    <form action="proses/proses_monitoring.php" method="POST" class="bg-[#d5deac] p-8 md:p-10 rounded-[2rem] w-full shadow-xl border-b-4 border-r-4 border-[#b9c68c] flex flex-col gap-6">
        
        <div class="flex flex-col gap-2">
            <label class="font-bold text-gray-800 text-lg">Konsumsi Air Minum (Gelas)</label>
            <input type="number" name="gelas_air" min="0" max="30" class="p-4 rounded-xl border-2 border-gray-200 focus:outline-none focus:border-[#6b4cde] focus:ring-1 focus:ring-[#6b4cde] transition-colors text-lg" placeholder="Contoh: 5" required>
            <p class="text-sm text-[#7a8559] font-semibold"><i class="fa-solid fa-bullseye"></i> Target harian: 8 Gelas</p>
        </div>

        <div class="flex flex-col gap-2 mt-2">
            <label class="font-bold text-gray-800 text-lg">Durasi Olahraga (Menit)</label>
            <input type="number" name="menit_olahraga" min="0" max="300" class="p-4 rounded-xl border-2 border-gray-200 focus:outline-none focus:border-[#6b4cde] focus:ring-1 focus:ring-[#6b4cde] transition-colors text-lg" placeholder="Contoh: 20" required>
            <p class="text-sm text-[#7a8559] font-semibold"><i class="fa-solid fa-bullseye"></i> Target harian: 30 Menit</p>
        </div>

        <div class="flex flex-col gap-2 mt-2">
            <label class="font-bold text-gray-800 text-lg">Kadar Gula Darah (mg/dL)</label>
            <input type="number" name="gula_darah" min="0" max="600" class="p-4 rounded-xl border-2 border-gray-200 focus:outline-none focus:border-[#6b4cde] focus:ring-1 focus:ring-[#6b4cde] transition-colors text-lg" placeholder="Contoh: 120" required>
            <p class="text-sm text-[#7a8559] font-semibold"><i class="fa-solid fa-bullseye"></i> Target batas aman: < 140 mg/dL</p>
        </div>

        <button type="submit" class="bg-[#6b4cde] text-white py-4 rounded-xl font-bold text-xl hover:bg-purple-700 transition-all shadow-lg active:scale-95 mt-6 flex justify-center items-center gap-3">
            <i class="fa-solid fa-floppy-disk"></i> Simpan Data Kesehatan
        </button>
    </form>
</section>