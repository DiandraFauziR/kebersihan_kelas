<x-app-layout>

<div class="bg-slate-50 min-h-screen py-10">

    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="mb-8">
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-800">
                Tambah Kelas
            </h1>
            <p class="text-slate-500 mt-1 text-sm">
                Tambahkan data kelas baru ke sistem
            </p>
        </div>

        {{-- Card --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 sm:p-8">

            <form action="{{ route('kelas.store') }}" method="POST" class="space-y-6">
                @csrf

                {{-- Nama Kelas --}}
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">
                        Nama Kelas
                    </label>
                    <input type="text"
                           name="nama_kelas"
                           class="w-full rounded-xl border border-slate-200 px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 outline-none transition"
                           required>
                </div>

                {{-- Wali Kelas --}}
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">
                        Wali Kelas
                    </label>
                    <input type="text"
                           name="wali_kelas"
                           class="w-full rounded-xl border border-slate-200 px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 outline-none transition"
                           required>
                </div>

                {{-- Buttons --}}
                <div class="flex justify-end gap-3 pt-4">

                    <a href="{{ route('kelas.index') }}"
                       class="px-4 py-2 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-100 transition">
                        Batal
                    </a>

                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-medium shadow-sm transition">
                        Simpan
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

</x-app-layout>
