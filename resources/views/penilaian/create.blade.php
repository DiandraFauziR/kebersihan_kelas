<x-app-layout>

<div class="bg-slate-50 min-h-screen py-10">

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- HEADER --}}
        <div class="flex items-center justify-between mb-10">
            <div>
                <h1 class="text-4xl font-black text-slate-900 tracking-tight">
                    Form Penilaian
                </h1>
                <p class="text-slate-500 mt-2">
                    Input hasil penilaian kebersihan kelas
                </p>
            </div>

            <a href="{{ route('penilaian.index') }}"
                class="px-5 py-2.5 bg-white  border border-slate-200 rounded-xl shadow-sm hover:bg-slate-100 transition">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 12H4.121m6.129 6.75l-5.69-5.69A1.5 1.5 0 0 1 4.122 12m6.129-6.75l-5.69 5.69A1.5 1.5 0 0 0 4.122 12"/></svg>
            </a>
        </div>

        <form action="{{ route('penilaian.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-8">

            @csrf

            {{-- CARD INFORMASI --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 sm:p-8 space-y-6">

                {{-- PILIH KELAS --}}
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">
                        Pilih Kelas
                    </label>

                    <select name="kelas_id"
                            class="w-full rounded-xl border border-slate-200 px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 outline-none"
                            required>
                        <option value="">Pilih Kelas</option>
                        @foreach($kelas as $k)
                            <option value="{{ $k->id }}">
                                {{ $k->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- TANGGAL --}}
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">
                        Tanggal Penilaian
                    </label>

                    <input type="date"
                           name="tanggal_penilaian"
                           class="w-full rounded-xl border border-slate-200 px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 outline-none"
                           required>
                </div>

            </div>


            {{-- CARD INPUT SKOR --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 sm:p-8">

                <h2 class="text-lg font-semibold text-slate-700 mb-6">
                    Input Skor Penilaian
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                    @foreach($kriteria as $item)
                        <div>
                            <label class="block text-sm text-slate-600 mb-2">
                                {{ $item->nama_kriteria }}
                            </label>

                            <input type="number"
                                   name="skor[{{ $item->id }}]"
                                   min="0"
                                   max="100"
                                   class="w-full rounded-xl border border-slate-200 px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 outline-none"
                                   required>
                        </div>
                    @endforeach

                </div>

            </div>


            {{-- CARD FOTO & CATATAN --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 sm:p-8 space-y-6">

                {{-- FOTO --}}
                <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm mb-10"
                    x-data="{ photoPreview: null }">

                    <label class="block text-sm font-bold text-slate-700 mb-4 text-center">Bukti Kondisi Kelas</label>

                    <div class="relative group">
                        <input type="file" name="foto" id="foto" class="hidden" accept="image/*"
                            @change="
                                const file = $event.target.files[0];
                                if (file) {
                                    const reader = new FileReader();
                                    reader.onload = (e) => { photoPreview = e.target.result; };
                                    reader.readAsDataURL(file);
                                }
                            ">

                        <div x-show="!photoPreview"
                            onclick="document.getElementById('foto').click()"
                            class="border-2 border-dashed border-slate-200 rounded-3xl p-10 bg-slate-50/50 text-center cursor-pointer hover:border-emerald-400 hover:bg-emerald-50/30 transition duration-300">
                            <div class="flex flex-col items-center">
                                <div class="w-16 h-16 bg-white rounded-2xl shadow-sm flex items-center justify-center text-3xl mb-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="33" height="33" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M12 20H5a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2h1a2 2 0 0 0 2-2a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1a2 2 0 0 0 2 2h1a2 2 0 0 1 2 2v3.5M16 19h6m-3-3v6"/><path d="M9 13a3 3 0 1 0 6 0a3 3 0 0 0-6 0"/></g></svg>
                                </div>
                                <p class="text-slate-500 font-bold">Pilih File</p>
                                <p class="text-slate-400 text-xs mt-1">Klik di sini untuk membuka kamera/galeri</p>
                            </div>
                        </div>

                        <div x-show="photoPreview" class="relative overflow-hidden rounded-3xl border-4 border-white shadow-lg aspect-video bg-slate-100">
                            <img :src="photoPreview" class="w-full h-full object-cover">

                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-3">
                                <button type="button" onclick="document.getElementById('foto').click()"
                                        class="bg-white text-slate-900 px-4 py-2 rounded-xl font-bold text-sm hover:bg-emerald-500 hover:text-white transition">
                                    Ganti Foto
                                </button>
                                <button type="button" @click="photoPreview = null; document.getElementById('foto').value = ''"
                                        class="bg-red-500 text-white px-4 py-2 rounded-xl font-bold text-sm hover:bg-red-600 transition">
                                    Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- CATATAN --}}
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">
                        Catatan
                    </label>

                    <textarea name="catatan"
                              rows="3"
                              class="w-full rounded-xl border border-slate-200 px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 outline-none"></textarea>
                </div>

            </div>


            {{-- SUBMIT --}}
            <div class="flex justify-end">
                <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-xl shadow-sm transition font-medium">
                    Simpan Penilaian
                </button>
            </div>

        </form>

    </div>

</div>

</x-app-layout>
