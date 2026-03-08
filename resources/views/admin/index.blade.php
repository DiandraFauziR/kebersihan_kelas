<x-app-layout>

    {{-- Header --}}
    <div class="pt-6 text-center mb-12">
        <h1 class="text-4xl font-black text-slate-900 tracking-tight">
            Kelola Admin
        </h1>
        <p class="text-slate-500 mt-2 text-sm sm:text-base">
            Kelola data admin dengan mudah
        </p>
    </div>

    {{-- TOOLBAR --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">

        {{-- Search --}}
        <div class="relative w-full lg:w-80">
            <form method="GET" action="{{ route('admin.index') }}" class="mb-6">
                <div class="relative w-full lg:w-96 group">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                        <svg class="w-4 h-4 text-slate-400 group-focus-within:text-[#008F5D] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>

                    <input type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari admin atau email..."
                        class="w-full pl-10 px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none bg-white shadow-sm"
                        autocomplete="off">

                    @if(request('search'))
                        <a href="{{ route('admin.index') }}"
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

        {{-- Tambah --}}
        <div class="flex gap-3">
            <a href="{{ route('admin.create') }}" class="px-5 py-2.5 rounded-xl bg-indigo-600 text-white hover:bg-indigo-700 shadow-sm transition font-medium">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" d="M17.997 4.17A3 3 0 0 1 20 7v12a3 3 0 0 1-3 3H7a3 3 0 0 1-3-3V7a3 3 0 0 1 2.003-2.83A4 4 0 0 0 10 8h4a4 4 0 0 0 3.98-3.597zM12 11a1 1 0 0 0-1 1v1h-1a1 1 0 0 0 0 2h1v1a1 1 0 0 0 2 0v-1h1a1 1 0 0 0 0-2h-1v-1a1 1 0 0 0-1-1m2-9a2 2 0 1 1 0 4h-4a2 2 0 1 1 0-4z"/></svg>
            </a>
        </div>

    </div>

    @if($users->isEmpty())
        <div class="p-4 mb-4 text-sm text-yellow-800 rounded-lg bg-yellow-50" role="alert">
            Data dengan keyword "<span class="font-bold">{{ request('search') }}</span>" tidak ditemukan.
        </div>
    @endif

    {{-- Alert --}}
    @if(session('success'))
        <div class="mb-4 bg-green-100 text-green-700 p-4 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 bg-red-100 text-red-700 p-4 rounded-xl">
            {{ session('error') }}
        </div>
    @endif

    {{-- Table --}}
    <div class="bg-white rounded-3xl shadow-md overflow-hidden">

        {{-- HEADER TABLE --}}
        <div class="grid grid-cols-4 bg-slate-100 px-8 py-5 text-slate-600 font-semibold text-sm uppercase tracking-wide">

            <div>Nama</div>
            <div>Role</div>
            <div class="text-right">Aksi</div>

        </div>


        {{-- BODY --}}
        @forelse($users as $item)

            <div class="grid grid-cols-3 items-center px-8 py-6 border-t hover:bg-slate-50 transition">

                {{-- Kelas --}}
                <div>
                    <p class="font-semibold text-slate-800 text-lg">
                        {{ $item->name }}
                    </p>
                </div>

                {{-- Role --}}
                <div>
                    <span class="inline-flex items-center px-4 py-2 rounded-full bg-indigo-50 text-indigo-600 font-bold text-lg">
                        {{ $item->role }}
                    </span>
                </div>

                {{-- Navigation --}}
                <div class="flex justify-end gap-3">

                    <a href="{{ url('admin/'.$item->id.'/edit') }}"
                        class="w-10 h-10 flex items-center justify-center rounded-xl bg-yellow-400 text-white hover:bg-yellow-500 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m14 6l2.293-2.293a1 1 0 0 1 1.414 0l2.586 2.586a1 1 0 0 1 0 1.414L18 10m-4-4l-9.707 9.707a1 1 0 0 0-.293.707V19a1 1 0 0 0 1 1h2.586a1 1 0 0 0 .707-.293L18 10m-4-4l4 4"/></svg>
                    </a>

                    <form action="{{ url('admin/'.$item->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Yakin hapus?')" class="w-10 h-10 flex items-center justify-center rounded-xl bg-red-500 text-white hover:bg-red-600 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10v7m-4-7v7M6 6v11.8c0 1.12 0 1.68.218 2.108a2 2 0 0 0 .874.874c.427.218.987.218 2.105.218h5.606c1.118 0 1.677 0 2.104-.218c.377-.192.683-.498.875-.874c.218-.428.218-.987.218-2.105V6M6 6h2M6 6H4m4 0h8M8 6c0-.932 0-1.398.152-1.765a2 2 0 0 1 1.082-1.083C9.602 3 10.068 3 11 3h2c.932 0 1.398 0 1.765.152a2 2 0 0 1 1.083 1.083C16 4.602 16 5.068 16 6m0 0h2m0 0h2"/></svg>
                        </button>
                    </form>
                </div>

            </div>

        @empty

            <div class="py-16 text-center text-slate-400">
                Belum ada data penilaian
            </div>

        @endforelse

    </div>

</x-app-layout>

