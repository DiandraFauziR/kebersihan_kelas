<x-app-layout>

    {{-- HEADER --}}
    <div class="pt-6 text-center mb-12">
        <h1 class="text-4xl font-black text-slate-900 tracking-tight">
            Data Penilaian
        </h1>
        <p class="text-slate-500 mt-2 text-sm sm:text-base">
            Daftar hasil penilaian kebersihan kelas
        </p>
    </div>


    {{-- TOOLBAR --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">

        {{-- Search --}}
        <div class="relative w-full lg:w-80">
            <form method="GET" action="{{ route('penilaian.index') }}" class="mb-6">
                <div class="relative w-full lg:w-96 group">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                        <svg class="w-4 h-4 text-slate-400 group-focus-within:text-[#008F5D] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>

                    <input type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari penilaian atau tanggal..."
                        class="w-full pl-10 px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none bg-white shadow-sm"
                        autocomplete="off">

                    @if(request('search'))
                        <a href="{{ route('penilaian.index') }}"
                        class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-red-500 transition-all"
                        title="Bersihkan pencarian">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="flex gap-3">

            {{-- Download PDF --}}
            <button onclick="openModal('modalSemua')" class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-100 shadow-sm transition">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" d="M11.625 15.513q-.175-.063-.325-.213l-3.6-3.6q-.3-.3-.288-.7t.288-.7q.3-.3.713-.312t.712.287L11 12.15V5q0-.425.288-.712T12 4t.713.288T13 5v7.15l1.875-1.875q.3-.3.713-.288t.712.313q.275.3.288.7t-.288.7l-3.6 3.6q-.15.15-.325.213t-.375.062t-.375-.062M6 20q-.825 0-1.412-.587T4 18v-2q0-.425.288-.712T5 15t.713.288T6 16v2h12v-2q0-.425.288-.712T19 15t.713.288T20 16v2q0 .825-.587 1.413T18 20z"/></svg>
            </button>

            {{-- Tambah --}}
            <a href="{{ route('penilaian.create') }}"
                class="px-5 py-2.5 rounded-xl bg-indigo-600 text-white hover:bg-indigo-700 shadow-sm transition font-medium">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" d="M17.997 4.17A3 3 0 0 1 20 7v12a3 3 0 0 1-3 3H7a3 3 0 0 1-3-3V7a3 3 0 0 1 2.003-2.83A4 4 0 0 0 10 8h4a4 4 0 0 0 3.98-3.597zM12 11a1 1 0 0 0-1 1v1h-1a1 1 0 0 0 0 2h1v1a1 1 0 0 0 2 0v-1h1a1 1 0 0 0 0-2h-1v-1a1 1 0 0 0-1-1m2-9a2 2 0 1 1 0 4h-4a2 2 0 1 1 0-4z"/></svg>
            </a>

        </div>

    </div>

    @if(session('success'))
        <div class="mb-4 bg-green-100 text-green-700 p-4 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    {{-- TABLE CARD --}}
    <div class="bg-white rounded-3xl shadow-md overflow-hidden">

        {{-- HEADER TABLE --}}
        <div class="grid grid-cols-3 bg-slate-100 px-8 py-5 text-slate-600 font-semibold text-sm uppercase tracking-wide">

            <div>Kelas & Tanggal</div>
            <div>Skor Akhir</div>
            <div class="text-right">Aksi</div>

        </div>


        {{-- BODY --}}
        @forelse($penilaians as $penilaian)

            <div class="grid grid-cols-3 items-center px-8 py-6 border-t hover:bg-slate-50 transition">

                {{-- Kelas --}}
                <div>
                    <p class="font-semibold text-slate-800 text-lg">
                        {{ $penilaian->kelas->nama_kelas }}
                    </p>
                    <p class="text-sm text-slate-500 mt-1">
                        {{ \Carbon\Carbon::parse($penilaian->tanggal_penilaian)->format('d F Y') }}
                    </p>
                </div>

                {{-- Skor --}}
                <div>
                    <span class="inline-flex items-center px-4 py-2 rounded-full bg-indigo-50 text-indigo-600 font-bold text-lg">
                        {{ $penilaian->skor_total }}
                    </span>
                </div>

                {{-- Navigation --}}
                <div class="flex justify-end gap-3">

                    <a href="{{ route('penilaian.show', $penilaian->id) }}"
                        class="w-10 h-10 flex items-center justify-center rounded-xl bg-slate-100 hover:bg-slate-200 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0-4 0"/><path d="M21 12q-3.6 6-9 6t-9-6q3.6-6 9-6t9 6"/></g></svg>
                    </a>

                    <button onclick="openModal('modalKelas{{ $penilaian->kelas_id }}')" class="w-10 h-10 flex items-center justify-center rounded-xl bg-slate-100 hover:bg-slate-200 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" d="M11.625 15.513q-.175-.063-.325-.213l-3.6-3.6q-.3-.3-.288-.7t.288-.7q.3-.3.713-.312t.712.287L11 12.15V5q0-.425.288-.712T12 4t.713.288T13 5v7.15l1.875-1.875q.3-.3.713-.288t.712.313q.275.3.288.7t-.288.7l-3.6 3.6q-.15.15-.325.213t-.375.062t-.375-.062M6 20q-.825 0-1.412-.587T4 18v-2q0-.425.288-.712T5 15t.713.288T6 16v2h12v-2q0-.425.288-.712T19 15t.713.288T20 16v2q0 .825-.587 1.413T18 20z"/></svg>
                    </button>

                </div>

            </div>

        @empty

            <div class="py-16 text-center text-slate-400">
                Belum ada data penilaian
            </div>

        @endforelse

    </div>


    {{-- PAGINATION --}}
    <div class="mt-8">
        {{ $penilaians->links() }}
    </div>

    <!-- MODAL EXPORT SEMUA -->
    <div id="modalSemua" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm px-4">

        <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl p-8 relative animate-[fadeIn_.2s_ease-in-out]">

            {{-- Close Button (pojok kanan atas) --}}
            <button onclick="closeModal('modalSemua')"
                    class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 text-xl">
                &times;
            </button>

            {{-- Title --}}
            <h2 class="text-xl font-semibold text-slate-800 mb-6">
                Export Semua Kelas
            </h2>

            <form method="GET" action="{{ route('laporan.semua') }}" class="space-y-5">

                {{-- Dari Tanggal --}}
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">
                        Dari Tanggal
                    </label>
                    <input type="date"
                        name="dari"
                        class="w-full rounded-xl border border-slate-200 px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 outline-none transition"
                        required>
                </div>

                {{-- Sampai Tanggal --}}
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">
                        Sampai Tanggal
                    </label>
                    <input type="date"
                        name="sampai"
                        class="w-full rounded-xl border border-slate-200 px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 outline-none transition"
                        required>
                </div>

                {{-- Button --}}
                <div class="flex justify-end gap-3 pt-4">

                    <button type="button"
                            onclick="closeModal('modalSemua')"
                            class="px-4 py-2 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-100 transition">
                        Batal
                    </button>

                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-medium shadow-sm transition">
                        Download PDF
                    </button>

                </div>

            </form>

        </div>
    </div>

    @foreach ($penilaians as $item)

<div id="modalKelas{{ $item->kelas_id }}"
     class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm px-4">

    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl p-8 relative animate-[fadeIn_.2s_ease-in-out]">

        {{-- Close Button --}}
        <button onclick="closeModal('modalKelas{{ $item->kelas_id }}')"
                class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 text-xl">
            &times;
        </button>

        {{-- Title --}}
        <h2 class="text-xl font-semibold text-slate-800 mb-6">
            Export {{ $item->kelas->nama_kelas }}
        </h2>

        <form method="GET"
              action="{{ route('laporan.kelas', $item->kelas_id) }}"
              class="space-y-5">

            {{-- Dari --}}
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-2">
                    Dari Tanggal
                </label>
                <input type="date"
                       name="dari"
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 outline-none transition"
                       required>
            </div>

            {{-- Sampai --}}
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-2">
                    Sampai Tanggal
                </label>
                <input type="date"
                       name="sampai"
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 outline-none transition"
                       required>
            </div>

            {{-- Buttons --}}
            <div class="flex justify-end gap-3 pt-4">

                <button type="button"
                        onclick="closeModal('modalKelas{{ $item->kelas_id }}')"
                        class="px-4 py-2 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-100 transition">
                    Batal
                </button>

                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-medium shadow-sm transition">
                    Download PDF
                </button>

            </div>

        </form>

    </div>
</div>

@endforeach

<script>
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }

    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }
</script>
</x-app-layout>
