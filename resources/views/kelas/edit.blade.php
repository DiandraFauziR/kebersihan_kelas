<x-app-layout>

<div class="bg-slate-50 min-h-screen py-10">

    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="mb-8">
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-800">
                Edit Kelas
            </h1>
            <p class="text-slate-500 mt-1 text-sm sm:text-base">
                Perbarui informasi data kelas
            </p>
        </div>

        {{-- Card Form --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 sm:p-8">

            <form action="{{ url('kelas/'.$kelas->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Nama Kelas --}}
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">
                        Nama Kelas
                    </label>
                    <input type="text"
                           name="nama_kelas"
                           value="{{ $kelas->nama_kelas }}"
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
                           value="{{ $kelas->wali_kelas }}"
                           class="w-full rounded-xl border border-slate-200 px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 outline-none transition"
                           required>
                </div>

                {{-- Buttons --}}
                <div class="flex justify-end gap-3 pt-4">

                    <a href="{{ url('kelas') }}"
                       class="px-4 py-2 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-100 transition">
                        Batal
                    </a>

                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-medium shadow-sm transition">
                        Update
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

</x-app-layout>
