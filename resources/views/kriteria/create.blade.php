<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Kriteria
        </h2>
    </x-slot>

    <div class="py-8 px-6">
        <div class="max-w-3xl mx-auto">

            <div class="bg-white shadow-xl rounded-2xl p-8">

                {{-- Error Message --}}
                @if ($errors->any())
                    <div class="mb-4 bg-red-100 text-red-700 p-4 rounded-xl">
                        <ul class="list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('kriteria.store') }}" method="POST" class="space-y-6">
                    @csrf

                    {{-- Nama Kriteria --}}
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">
                            Nama Kriteria
                        </label>
                        <input type="text" name="nama_kriteria"
                            value="{{ old('nama_kriteria') }}"
                            class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                            required>
                    </div>

                    {{-- Bobot --}}
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">
                            Bobot
                        </label>
                        <input type="number" step="0.01" name="bobot"
                            value="{{ old('bobot') }}"
                            class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                            required>
                    </div>

                    {{-- Buttons --}}
                    <div class="flex justify-end gap-3">
                        <a href="{{ route('kriteria.index') }}"
                            class="px-4 py-2 bg-gray-200 rounded-xl hover:bg-gray-300 transition">
                            Batal
                        </a>

                        <button type="submit"
                            class="px-6 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 shadow-md transition">
                            Simpan
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>
