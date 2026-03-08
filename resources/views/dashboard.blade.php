<x-app-layout>

    {{-- HEADER --}}
    <div class="pt-6 text-center mb-12">
        <h1 class="text-4xl font-black text-slate-900 tracking-tight">
            Ringkasan Statistik
        </h1>
        <p class="text-slate-500 mt-2">
            Laporan Kebersihan sekolah dalam angka.
        </p>
    </div>


    {{-- STAT CARDS --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-3">

        {{-- Ranking 1 --}}
        <div class="bg-white rounded-2xl shadow-sm p-6 flex flex-col justify-between">

            <div class="flex items-center justify-between mb-6">
                <p class="text-gray-500 text-sm">Ranking 1</p>
                <div class="w-10 h-10 rounded-xl bg-yellow-100 flex items-center justify-center text-yellow-600 font-bold">
                    1
                </div>
            </div>

            <div>
                <h2 class="text-2xl font-bold text-slate-900">
                    {{ $ranking->first()?->kelas->nama_kelas ?? '-' }}
                </h2>
                <p class="text-sm text-gray-400 mt-1">Kelas dengan nilai tertinggi</p>
            </div>

        </div>

        {{-- Jumlah Kelas --}}
        <div class="bg-white rounded-2xl shadow-sm p-6 flex flex-col justify-between">

            <div class="flex items-center justify-between mb-6">
                <p class="text-gray-500 text-sm">Jumlah Kelas</p>
                <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center text-blue-600 font-bold">
                    #
                </div>
            </div>

            <div>
                <h2 class="text-3xl font-bold text-slate-900">
                    {{ $jumlahKelas }}
                </h2>
                <p class="text-sm text-gray-400 mt-1">Total kelas terdaftar</p>
            </div>

        </div>

        {{-- Top 3 --}}
        <div class="bg-white rounded-2xl shadow-sm p-6 col-span-2">
            <p class="text-gray-500 mb-4">Top 3</p>

            @foreach($top3 as $index => $item)
                <div class="flex justify-between items-center mb-3">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 flex items-center justify-center rounded-full
                            {{ $index == 0 ? 'bg-yellow-400' : ($index == 1 ? 'bg-gray-300' : 'bg-orange-400') }}">
                            {{ $index + 1 }}
                        </span>

                        <span class="font-semibold">
                            {{ $item->kelas->nama_kelas }}
                        </span>
                    </div>

                    <span class="font-bold">
                        {{ number_format($item->rata_rata, 2) }}
                    </span>
                </div>
            @endforeach
        </div>

    </div>


    {{-- GRAFIK SECTION --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">

        {{-- Grafik Semua Kelas --}}
        <div class="bg-white rounded-2xl shadow-sm p-6">
            <h3 class="font-semibold text-lg mb-6">
                Grafik Rata-rata Semua Kelas
            </h3>

            <div class="relative w-full h-[260px] sm:h-[320px] lg:h-[380px]">
                <canvas id="chartSemua"></canvas>
            </div>
        </div>


        {{-- Grafik Perkelas --}}
        <div class="bg-white rounded-2xl shadow-sm p-6">

            @php
                $kategoriList = [];

                foreach($perkembangan as $namaKelas => $data) {
                    $parts = explode(' ', $namaKelas);
                    $kategori = $parts[0] . ' ' . ($parts[1] ?? '');
                    $kategoriList[] = $kategori;
                }

                $kategoriList = array_unique($kategoriList);
            @endphp

            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 mb-6">
                <h3 class="font-semibold text-lg">
                    Grafik Perkembangan Perkelas
                </h3>

                <div class="relative inline-block w-full sm:w-auto">
                    <div class="flex items-center justify-center gap-2 border rounded-lg px-3 py-2 text-sm bg-white hover:bg-gray-50 cursor-pointer shadow-sm pointer-events-none">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="none" stroke="#000" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.046 17.676v-3.918c0-.554 0-.832-.05-1.1a3 3 0 0 0-.219-.686c-.114-.247-.274-.474-.595-.926L5.935 6.467c-.566-.797-.849-1.196-.836-1.529a.98.98 0 0 1 .38-.735C5.743 4 6.232 4 7.21 4h9.581c.978 0 1.467 0 1.73.203a.97.97 0 0 1 .38.735c.014.333-.27.732-.835 1.53l-3.247 4.578c-.32.452-.481.679-.595.926a3 3 0 0 0-.22.687c-.05.267-.05.544-.05 1.1v5.871m-3.907-1.954c1.654-.732 3.908-.296 3.908 1.954m-3.908-1.954c-.033 2.235 2.262 2.792 3.908 1.954"/></svg>
                        <span class="font-medium text-gray-700">Filter</span>
                    </div>

                    <select id="filterKategori"
                        class="absolute inset-0 opacity-0 cursor-pointer w-full h-full text-center">
                        <option value="all">Semua</option>
                        @foreach($kategoriList as $kategori)
                            <option value="{{ $kategori }}">
                                {{ $kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="relative w-full h-[260px] sm:h-[320px] lg:h-[380px]">
                <canvas id="chartPerkelas"></canvas>
            </div>

        </div>

    </div>


{{-- CHART JS CDN --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

/* =======================
    GRAFIK RATA-RATA (PER TANGGAL)
========================== */
const ctxSemua = document.getElementById('chartSemua');

if (ctxSemua) {
    new Chart(ctxSemua, {
        type: 'bar', // Tetap Bar Chart sesuai keinginanmu
        data: {
            // Label sekarang berisi Tanggal
            labels: {!! json_encode($grafikBarTanggal->pluck('tanggal')) !!},
            datasets: [{
                label: 'Rata-rata Skor Sekolah',
                data: {!! json_encode($grafikBarTanggal->pluck('rata_rata')) !!},
                backgroundColor: 'rgba(54, 162, 235, 0.6)', // Warna biru seperti gambar
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false } // Sembunyikan legend agar bersih
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100
                }
            }
        }
    });
}


/* =======================
   GRAFIK PERKEMBANGAN PERKELAS
========================== */
const ctxPerkelas = document.getElementById('chartPerkelas');
const selectKategori = document.getElementById('filterKategori');

const dataPerkelas = @json($perkembangan ?? []);

if (ctxPerkelas && Object.keys(dataPerkelas).length > 0) {

    let labels = [];

    Object.values(dataPerkelas).forEach(kelas => {
        kelas.forEach(item => {
            if (!labels.includes(item.tanggal)) {
                labels.push(item.tanggal);
            }
        });
    });

    labels.sort();

    function generateDatasets(filter = "all") {

        let datasets = [];
        let hue = 0;

        Object.keys(dataPerkelas).forEach((kelas) => {

            const parts = kelas.split(' ');
            const kategori = parts[0] + ' ' + (parts[1] || '');

            if (filter !== "all" && kategori !== filter) return;

            let dataNilai = labels.map(tgl => {
                let found = dataPerkelas[kelas].find(item => item.tanggal === tgl);
                return found ? parseFloat(found.rata_rata) : null;
            });

            datasets.push({
                label: kelas,
                data: dataNilai,
                borderColor: `hsl(${hue}, 70%, 50%)`,
                backgroundColor: `hsl(${hue}, 70%, 50%)`,
                tension: 0.35,
                fill: false
            });

            hue += 60;
        });

        return datasets;
    }

    let chartPerkelas = new Chart(ctxPerkelas, {
        type: 'line',
        data: {
            labels: labels,
            datasets: generateDatasets()
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                legend: {
                    position: 'bottom'
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    selectKategori.addEventListener('change', function() {
        chartPerkelas.data.datasets = generateDatasets(this.value);
        chartPerkelas.update();
    });
}
</script>

</x-app-layout>
