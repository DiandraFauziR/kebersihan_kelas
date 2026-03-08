<x-app-layout>

<div class="px-6 py-10 bg-slate-50 min-h-screen">

    {{-- HEADER --}}
    <div class="flex items-center justify-between mb-10">

        <div>
            <h1 class="text-4xl font-black text-slate-900 tracking-tight">
                Detail Penilaian
            </h1>
            <p class="text-slate-500 mt-2">
                Informasi lengkap hasil penilaian kelas
            </p>
        </div>

        <a href="{{ route('penilaian.index') }}"
            class="px-5 py-2.5 bg-white border border-slate-200 rounded-xl shadow-sm hover:bg-slate-100 transition">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 12H4.121m6.129 6.75l-5.69-5.69A1.5 1.5 0 0 1 4.122 12m6.129-6.75l-5.69 5.69A1.5 1.5 0 0 0 4.122 12"/></svg>
        </a>

    </div>


    {{-- GRID --}}
    <div class="grid lg:grid-cols-3 gap-8">

        {{-- LEFT CONTENT --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- INFORMASI KELAS --}}
            <div class="bg-white rounded-3xl shadow-md p-8">

                <h2 class="text-xl font-semibold text-slate-700 mb-6">
                    Informasi Kelas
                </h2>

                <div class="grid md:grid-cols-2 gap-6">

                    <div>
                        <p class="text-sm text-slate-500">Nama Kelas</p>
                        <p class="text-lg font-semibold text-slate-800">
                            {{ $penilaian->kelas->nama_kelas }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Tanggal Penilaian</p>
                        <p class="text-lg font-semibold text-slate-800">
                            {{ $penilaian->created_at->format('d F Y') }}
                        </p>
                    </div>

                </div>

            </div>

            {{-- FOTO --}}
            @if($penilaian->foto)

            <div class="bg-white rounded-3xl shadow-md p-6">

                <h3 class="text-sm text-slate-500 mb-4 text-center">
                    Foto Dokumentasi
                </h3>

                <img src="{{ asset('storage/' . $penilaian->foto) }}"
                    class="rounded-2xl w-full object-cover">

            </div>

            @endif


            {{-- DETAIL NILAI --}}
            <div class="bg-white rounded-3xl shadow-md p-8">

                <h2 class="text-xl font-semibold text-slate-700 mb-6">
                    Rincian Penilaian
                </h2>

                <div class="space-y-5">

                    @forelse ($penilaian->details as $detail)
                        <div class="flex justify-between items-center border-b pb-3">
                            <span class="text-slate-600">
                                {{ $detail->kriteria->nama_kriteria}}
                            </span>
                            <span class="font-semibold text-slate-800">
                                {{ $detail->skor }}
                            </span>
                        </div>
                    @empty
                        <div class="text-slate-400">
                            Tidak ada rincian nilai.
                        </div>
                    @endforelse

                </div>

            </div>

        </div>


        {{-- RIGHT SIDE --}}
        <div class="space-y-6">

            {{-- SKOR AKHIR --}}
            <div class="bg-indigo-600 text-white rounded-3xl shadow-lg p-8 text-center">

                <p class="text-indigo-100 text-sm mb-3">
                    Skor Akhir
                </p>

                <h2 class="text-5xl font-bold">
                    {{ $penilaian->skor_total }}
                </h2>

                <p class="mt-4 text-indigo-200">
                    Hasil evaluasi kebersihan kelas
                </p>

            </div>


            {{-- STATUS --}}
            <div class="bg-white rounded-3xl shadow-md p-8 text-center">

                <p class="text-sm text-slate-500 mb-3">
                    Status Penilaian
                </p>

                @if($penilaian->skor_total >= 80)
                    <span class="px-5 py-2 rounded-full bg-green-100 text-green-600 font-semibold">
                        Sangat Baik
                    </span>
                @elseif($penilaian->skor_total >= 75)
                    <span class="px-5 py-2 rounded-full bg-yellow-100 text-yellow-600 font-semibold">
                        Baik
                    </span>
                @else
                    <span class="px-5 py-2 rounded-full bg-red-100 text-red-600 font-semibold">
                        Perlu Evaluasi
                    </span>
                @endif

            </div>

        </div>

    </div>

</div>

</x-app-layout>
