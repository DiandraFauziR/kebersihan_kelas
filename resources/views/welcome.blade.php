<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <title>CleanSchool</title>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F8FAFC; scroll-behavior: smooth; }

        .brand-green { background-color: #008F5D; }
        .brand-green-text { color: #008F5D; }
        .brand-green-light { background-color: #E6F4EF; }

        .glass-card { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); border: 1px solid rgba(0, 143, 93, 0.1); }
        .rank-1 { background: linear-gradient(135deg, #008F5D, #006341); color: white; }

        /* Animasi Mengambang untuk Ikon */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }
        .animate-float { animation: float 4s ease-in-out infinite; }
    </style>
</head>
<body class="text-slate-800 overflow-x-hidden">

    <nav class="fixed w-full z-50 p-4 md:p-6">
        <div class="max-w-6xl mx-auto bg-white/80 backdrop-blur-md rounded-2xl px-6 py-4 flex justify-between items-center shadow-sm border border-green-50">
            <span class="font-extrabold text-xl text-[#008F5D]">CleanSchool</span>

            <input type="checkbox" id="menu-toggle" class="hidden peer">
            <label for="menu-toggle" class="md:hidden cursor-pointer p-2">
                <svg class="w-6 h-6 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                </svg>
            </label>

            <div class="absolute md:static top-20 left-4 right-4 bg-white md:bg-transparent rounded-xl p-6 md:p-0 shadow-xl md:shadow-none
                        hidden peer-checked:block md:flex gap-6 md:gap-8 font-bold text-sm uppercase tracking-widest text-slate-500 items-center">
                <a href="#beranda" class="hover:text-[#008F5D] block py-2 md:py-0">Beranda</a>
                <a href="#ranking" class="hover:text-[#008F5D] block py-2 md:py-0">Ranking</a>
                <a href="#tentang" class="hover:text-[#008F5D] block py-2 md:py-0">Tentang</a>
            </div>
        </div>
    </nav>

    <section id="beranda" class="pt-48 pb-20 px-6">
        <div class="max-w-6xl mx-auto text-center" data-aos="fade-up" data-aos-duration="1000">
            <span class="brand-green-light brand-green-text px-4 py-2 rounded-full text-xs font-bold uppercase tracking-widest border border-green-100">
                Sistem penilaian kebersihan kelas
            </span>
            <h2 class="text-5xl md:text-7xl font-extrabold mt-6 leading-tight">Kelas Bersih, <br><span class="brand-green-text italic">Belajar Lebih Nyaman.</span></h2>
            <p class="mt-6 text-slate-500 max-w-2xl mx-auto text-lg" data-aos="fade-up" data-aos-delay="200">
                Pantau peringkat kebersihan kelasmu setiap minggu. Jadilah yang terbaik di <b>CleanSchool</b>!
            </p>
        </div>
    </section>

    <section id="ranking" class="py-24 px-6">
        <div class="max-w-4xl mx-auto" data-aos="zoom-in-up" data-aos-duration="800">
            <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-green-900/5 overflow-hidden border border-slate-100">
                <div class="p-8 border-b border-slate-50 flex justify-between items-center bg-slate-50/50">
                    <h3 class="text-2xl font-extrabold">Papan Peringkat</h3>
                    <div class="flex gap-2">
                        <span class="w-3 h-3 rounded-full brand-green"></span>
                    </div>
                </div>

                <div class="p-4">
                    @forelse($rankings as $index => $rank)
                    @php
                        // Ambil hasil rata-rata (defaultnya adalah penilaians_avg_skor_total)
                        $rataRata = $rank->penilaians_avg_skor_total ?? 0;
                    @endphp

                    <div class="{{ $loop->first ? 'rank-1 shadow-lg' : 'hover:bg-green-50 border-b' }} transition-all p-6 mb-4 rounded-3xl flex justify-between items-center"
                        data-aos="fade-left" data-aos-delay="{{ $index * 100 }}">

                        <div class="flex items-center gap-6">
                            <span class="font-black italic {{ $loop->first ? 'text-4xl opacity-50' : 'text-2xl text-slate-300' }}">
                                {{ sprintf('%02d', $index + 1) }}
                            </span>
                            <div>
                                <h4 class="font-bold {{ $loop->first ? 'text-2xl' : 'text-lg' }}">
                                    {{ $rank->nama_kelas }}
                                </h4>
                                <p class="text-xs {{ $loop->first ? 'opacity-80' : 'text-slate-400' }}">
                                    Wali: {{ $rank->wali_kelas }}
                                </p>
                            </div>
                        </div>

                        <div class="text-right">
                            <span class="block font-black {{ $loop->first ? 'text-3xl' : 'text-xl text-[#008F5D]' }}">
                                {{ number_format($rataRata, 1) }} {{-- Menampilkan 1 desimal, misal: 85.5 --}}
                            </span>
                            <span class="text-[10px] uppercase opacity-60 font-bold">Rata-rata Skor</span>
                        </div>
                    </div>
                    @empty
                        <p class="text-center py-10 text-slate-400 italic">Data belum tersedia.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <section id="tentang" class="py-24 px-6 bg-white">
        <div class="max-w-7xl mx-auto grid md:grid-cols-[1.5fr,1fr] gap-12 items-center">

            <div class="rounded-3xl aspect-video overflow-hidden shadow-2xl animate-float border-4 border-[#E6F4EF]" data-aos="reveal-right">
                <img src="{{ asset('foto-sekolah.jpg') }}"
                    alt="Kegiatan Kebersihan CleanSchool"
                    class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
            </div>

            <div data-aos="fade-left" class="space-y-6">
                <h3 class="text-5xl font-extrabold leading-tight text-[#008F5D]">
                    Kenapa <br>CleanSchool?
                </h3>
                <p class="text-slate-600 text-lg leading-relaxed">
                    Sistem penilaian transparan untuk mendorong budaya hidup bersih di lingkungan sekolah.
                </p>
                <ul class="space-y-4 font-bold text-slate-700">
                    <li class="flex items-center gap-3">
                        <span class="w-7 h-7 bg-[#E6F4EF] text-[#008F5D] rounded-full flex items-center justify-center text-sm shadow-sm">✓</span>
                        Penilaian Objektif & Terukur
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="w-7 h-7 bg-[#E6F4EF] text-[#008F5D] rounded-full flex items-center justify-center text-sm shadow-sm">✓</span>
                        Update Ranking Setiap Minggu
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="w-7 h-7 bg-[#E6F4EF] text-[#008F5D] rounded-full flex items-center justify-center text-sm shadow-sm">✓</span>
                        Reward Menarik untuk Kelas Terbersih
                    </li>
                </ul>
            </div>
        </div>
    </section>

    @auth
    <div class="fixed bottom-8 right-8 group">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 bg-[#008F5D] text-white px-6 py-4 rounded-[2rem] shadow-2xl hover:scale-105 transition-all shadow-green-900/20">
            <span class="font-extrabold text-sm tracking-widest opacity-0 group-hover:opacity-100 max-w-0 group-hover:max-w-xs transition-all duration-500 overflow-hidden whitespace-nowrap">Dashboard</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
        </a>
    </div>
    @else
    <div class="fixed bottom-8 right-8 group">
        <a href="{{ route('login') }}" class="flex items-center gap-3 bg-[#008F5D] text-white px-6 py-4 rounded-[2rem] shadow-2xl hover:scale-105 transition-all shadow-green-900/20">
            <span class="font-extrabold text-sm tracking-widest opacity-0 group-hover:opacity-100 max-w-0 group-hover:max-w-xs transition-all duration-500 overflow-hidden whitespace-nowrap">Login Admin</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path fill="currentColor" d="M6 8V7a6 6 0 1 1 12 0v1h2a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1zm13 2H5v10h14zm-8 5.732A2 2 0 0 1 12 12a2 2 0 0 1 1 3.732V18h-2zM8 8h8V7a4 4 0 0 0-8 0z"/>
            </svg>
        </a>
    </div>
    @endauth

    <footer class="bg-white py-12 px-6 border-t border-slate-50 overflow-hidden">
        <div class="max-w-6xl mx-auto">
            <div class="flex flex-col md:flex-row justify-between items-center gap-10">

                <div class="text-center md:text-left" data-aos="fade-up">
                    <h4 class="text-[#008F5D] font-extrabold text-xl tracking-tight">CleanSchool</h4>
                    <p class="text-slate-400 text-sm mt-1">Kelas Bersih, Belajar Lebih Nyaman.</p>
                </div>

                <div class="grid grid-cols-3 gap-6 md:flex md:gap-10 text-sm font-medium text-slate-500" data-aos="fade-up" data-aos-delay="200">
                    <a href="#beranda" class="hover:text-[#008F5D] transition-colors text-center">Beranda</a>
                    <a href="#ranking" class="hover:text-[#008F5D] transition-colors text-center">Ranking</a>
                    <a href="#tentang" class="hover:text-[#008F5D] transition-colors text-center">Tentang</a>
                </div>

                <div class="flex items-center gap-4 text-slate-400">
                    <a href="https://www.instagram.com/drfzrmdhn/" class="hover:text-[#008F5D] transition-all duration-300 hover:-translate-y-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"><path fill="currentColor" d="M7.03.084c-1.277.06-2.149.264-2.91.563a5.9 5.9 0 0 0-2.124 1.388a5.9 5.9 0 0 0-1.38 2.127C.321 4.926.12 5.8.064 7.076s-.069 1.688-.063 4.947s.021 3.667.083 4.947c.061 1.277.264 2.149.563 2.911c.308.789.72 1.457 1.388 2.123a5.9 5.9 0 0 0 2.129 1.38c.763.295 1.636.496 2.913.552c1.278.056 1.689.069 4.947.063s3.668-.021 4.947-.082c1.28-.06 2.147-.265 2.91-.563a5.9 5.9 0 0 0 2.123-1.388a5.9 5.9 0 0 0 1.38-2.129c.295-.763.496-1.636.551-2.912c.056-1.28.07-1.69.063-4.948c-.006-3.258-.02-3.667-.081-4.947c-.06-1.28-.264-2.148-.564-2.911a5.9 5.9 0 0 0-1.387-2.123a5.9 5.9 0 0 0-2.128-1.38c-.764-.294-1.636-.496-2.914-.55C15.647.009 15.236-.006 11.977 0S8.31.021 7.03.084m.14 21.693c-1.17-.05-1.805-.245-2.228-.408a3.7 3.7 0 0 1-1.382-.895a3.7 3.7 0 0 1-.9-1.378c-.165-.423-.363-1.058-.417-2.228c-.06-1.264-.072-1.644-.08-4.848c-.006-3.204.006-3.583.061-4.848c.05-1.169.246-1.805.408-2.228c.216-.561.477-.96.895-1.382a3.7 3.7 0 0 1 1.379-.9c.423-.165 1.057-.361 2.227-.417c1.265-.06 1.644-.072 4.848-.08c3.203-.006 3.583.006 4.85.062c1.168.05 1.804.244 2.227.408c.56.216.96.475 1.382.895s.681.817.9 1.378c.165.422.362 1.056.417 2.227c.06 1.265.074 1.645.08 4.848c.005 3.203-.006 3.583-.061 4.848c-.051 1.17-.245 1.805-.408 2.23c-.216.56-.477.96-.896 1.38a3.7 3.7 0 0 1-1.378.9c-.422.165-1.058.362-2.226.418c-1.266.06-1.645.072-4.85.079s-3.582-.006-4.848-.06m9.783-16.192a1.44 1.44 0 1 0 1.437-1.442a1.44 1.44 0 0 0-1.437 1.442M5.839 12.012a6.161 6.161 0 1 0 12.323-.024a6.162 6.162 0 0 0-12.323.024M8 12.008A4 4 0 1 1 12.008 16A4 4 0 0 1 8 12.008"/></svg>
                    </a>
                    <a href="https://github.com/DiandraFauziR" class="hover:text-[#008F5D] transition-all duration-300 hover:-translate-y-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"><path fill="currentColor" d="M12 .297c-6.63 0-12 5.373-12 12c0 5.303 3.438 9.8 8.205 11.385c.6.113.82-.258.82-.577c0-.285-.01-1.04-.015-2.04c-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729c1.205.084 1.838 1.236 1.838 1.236c1.07 1.835 2.809 1.305 3.495.998c.108-.776.417-1.305.76-1.605c-2.665-.3-5.466-1.332-5.466-5.93c0-1.31.465-2.38 1.235-3.22c-.135-.303-.54-1.523.105-3.176c0 0 1.005-.322 3.3 1.23c.96-.267 1.98-.399 3-.405c1.02.006 2.04.138 3 .405c2.28-1.552 3.285-1.23 3.285-1.23c.645 1.653.24 2.873.12 3.176c.765.84 1.23 1.91 1.23 3.22c0 4.61-2.805 5.625-5.475 5.92c.42.36.81 1.096.81 2.22c0 1.606-.015 2.896-.015 3.286c0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/></svg>
                    </a>
                </div>
            </div>

            <div class="mt-12 text-center text-slate-300 text-[10px] tracking-[0.2em] uppercase" data-aos="zoom-in">
                &copy; 2026 CleanSchool - Diandra Fauzi Ramadhani
            </div>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
    AOS.init({
        once: true, // Animasi hanya berjalan sekali saat scroll
        offset: 50
    });
    </script>
</body>
</html>
