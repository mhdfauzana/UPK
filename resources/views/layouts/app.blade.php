<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Informasi Penatausahaan Uang Pihak Ketiga dan Kepailitan')</title>

    <!-- Tailwind CSS Play CDN & Inter Font -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>

    <!-- Anti-FOUC Dark Mode Theme Detection -->
    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        // Biru Kemenkumham (Logo Pengayoman)
                        navy: {
                            50: '#f0f6ff',
                            100: '#e0effe',
                            200: '#bae0fd',
                            500: '#0052a3',
                            600: '#003e7e',
                            700: '#003366', // Resmi Biru Kemenkumham
                            800: '#0b2545',
                            900: '#07162c',
                            950: '#040d1a',
                        },
                        // Kuning Emas Pengayoman (Logo Pengayoman)
                        gold: {
                            50: '#fefce8',
                            100: '#fef9c3',
                            200: '#fef08a',
                            300: '#fde047',
                            400: '#facc15',
                            500: '#eab308', // Emas Pengayoman
                            600: '#ca8a04',
                            700: '#a16207',
                            800: '#854d0e',
                            900: '#713f12',
                        },
                        // Alias brand ke Navy & Gold
                        brand: {
                            50: '#f0f6ff',
                            100: '#e0effe',
                            200: '#bae0fd',
                            300: '#7cc2fb',
                            400: '#38a3f8',
                            500: '#003366',
                            600: '#002850',
                            700: '#0b2545',
                            800: '#07162c',
                            900: '#040d1a',
                            950: '#020810',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="h-full flex flex-col font-sans text-slate-800 dark:text-slate-100 bg-slate-50 dark:bg-slate-950 antialiased selection:bg-gold-500 selection:text-navy-950 transition-colors duration-200">

    <!-- Topbar Resmi Kementerian Hukum & HAM (Pengayoman) -->
    <div class="bg-navy-950 text-slate-300 text-xs py-2 px-4 border-b border-navy-900">
        <div class="max-w-7xl mx-auto flex flex-wrap justify-between items-center gap-2">
            <div class="flex items-center gap-2.5">
                <span class="inline-flex items-center gap-1.5 text-gold-400 font-extrabold uppercase tracking-wider text-[11px]">
                    <i class="fa-solid fa-scale-balanced text-gold-400"></i>
                    Kementerian Hukum Republik Indonesia
                </span>
                <span class="hidden sm:inline text-navy-600 dark:text-slate-600">|</span>
                <span class="hidden sm:inline text-slate-300 dark:text-slate-400 text-xs">Balai Harta Peninggalan & Pengadilan Niaga</span>
            </div>
            <div class="flex items-center gap-4 text-xs text-slate-400">
                <span class="text-gold-300/90"><i class="fa-solid fa-shield-halved text-gold-400 mr-1"></i> Enkripsi UU PDP</span>
                <span class="hidden md:inline text-slate-700">|</span>
                <span class="hidden md:inline"><i class="fa-regular fa-clock mr-1"></i> {{ date('d M Y') }}</span>
            </div>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <header class="bg-white/95 dark:bg-navy-950/95 border-b border-slate-200 dark:border-navy-900 sticky top-0 z-40 shadow-sm backdrop-blur-md transition-colors">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <!-- Logo & Brand Identitas Pengayoman -->
                <a href="{{ route('portal.index') }}" class="flex items-center gap-3 group">
                    <div class="w-11 h-11 rounded-xl bg-navy-800 dark:bg-navy-900 border border-gold-400/50 flex items-center justify-center text-gold-400 shadow-md group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-scale-balanced text-xl"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-1.5">
                            <span class="font-extrabold text-xl tracking-tight text-navy-900 dark:text-white">SIM-UPK</span>
                            <span class="px-2 py-0.5 text-[10px] font-extrabold tracking-wider uppercase bg-gold-100 text-gold-800 dark:bg-gold-500/20 dark:text-gold-300 border border-gold-300/60 dark:border-gold-500/30 rounded-md">KEPAILITAN</span>
                        </div>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 font-medium">Penatausahaan Dana Pihak Ketiga</p>
                    </div>
                </a>

                <!-- Desktop Navigation Links (Simpel & Rapi) -->
                <nav class="hidden md:flex items-center gap-1">
                    <a href="{{ route('portal.index') }}" class="px-3.5 py-2 text-sm font-semibold rounded-lg {{ request()->routeIs('portal.index') ? 'text-navy-900 dark:text-gold-300 bg-gold-50 dark:bg-navy-900' : 'text-slate-600 dark:text-slate-300 hover:text-navy-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-navy-900/60' }}">
                        Beranda
                    </a>
                    <a href="{{ route('portal.index') }}#layanan-mandiri" class="px-3.5 py-2 text-sm font-medium rounded-lg text-slate-600 dark:text-slate-300 hover:text-navy-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-navy-900/60">
                        Hubungi Petugas
                    </a>
                    <a href="{{ route('portal.index') }}#transparansi-upk" class="px-3.5 py-2 text-sm font-medium rounded-lg text-slate-600 dark:text-slate-300 hover:text-navy-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-navy-900/60">
                        Transparansi UPK
                    </a>
                    <a href="{{ route('portal.index') }}#katalog-perkara" class="px-3.5 py-2 text-sm font-medium rounded-lg text-slate-600 dark:text-slate-300 hover:text-navy-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-navy-900/60">
                        Katalog Perkara
                    </a>
                    <a href="{{ route('portal.regulasi') }}" class="px-3.5 py-2 text-sm font-semibold rounded-lg {{ request()->routeIs('portal.regulasi') ? 'text-navy-900 dark:text-gold-300 bg-gold-50 dark:bg-navy-900' : 'text-slate-600 dark:text-slate-300 hover:text-navy-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-navy-900/60' }}">
                        Regulasi & SOP
                    </a>
                </nav>

                <!-- Action Button & Dark Mode Toggle -->
                <div class="flex items-center gap-3">
                    <!-- Dark Mode Toggle Button -->
                    <button type="button" 
                            x-data="{
                                isDark: document.documentElement.classList.contains('dark'),
                                toggle() {
                                    if (document.documentElement.classList.contains('dark')) {
                                        document.documentElement.classList.remove('dark');
                                        localStorage.theme = 'light';
                                        this.isDark = false;
                                    } else {
                                        document.documentElement.classList.add('dark');
                                        localStorage.theme = 'dark';
                                        this.isDark = true;
                                    }
                                }
                            }"
                            @click="toggle()"
                            class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-navy-900 border border-slate-200 dark:border-navy-800 text-slate-600 dark:text-gold-400 hover:text-navy-900 dark:hover:text-gold-300 hover:bg-slate-200/70 dark:hover:bg-navy-800 flex items-center justify-center transition-all focus:outline-none"
                            aria-label="Alihkan Tema Gelap / Terang"
                            title="Alihkan Tema Gelap / Terang">
                        <i x-show="!isDark" class="fa-solid fa-moon text-sm"></i>
                        <i x-show="isDark" class="fa-solid fa-sun text-sm text-gold-400" x-cloak></i>
                    </button>

                    <a href="{{ route('dashboard.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-navy-800 hover:bg-navy-900 dark:bg-navy-800 dark:hover:bg-navy-700 text-white text-xs font-bold border border-gold-500/30 shadow-sm transition-all">
                        <i class="fa-solid fa-user-shield text-gold-400"></i>
                        <span>Akses Admin</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Clean Governmental Footer -->
    <footer class="bg-navy-950 text-slate-400 border-t border-navy-900 text-xs mt-16 transition-colors">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Col 1: Pengayoman Identity -->
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-9 h-9 rounded-lg bg-navy-900 border border-gold-500/50 flex items-center justify-center text-gold-400 text-base">
                            <i class="fa-solid fa-scale-balanced"></i>
                        </div>
                        <div>
                            <span class="text-white font-bold text-base tracking-tight">Kementerian Hukum Republik Indonesia</span>
                            <p class="text-[11px] text-gold-400">Balai Harta Peninggalan • Penatausahaan Dana UPK</p>
                        </div>
                    </div>
                    <p class="text-slate-400 text-xs leading-relaxed max-w-md">
                        Sistem informasi terpadu keterbukaan informasi boedel pailit dan penatausahaan rekening kas Uang Pihak Ketiga (UPK) berlandaskan Undang-Undang Kepailitan & PKPU.
                    </p>
                </div>

                <!-- Col 2: Tautan Layanan -->
                <div>
                    <h4 class="text-gold-400 text-xs font-bold uppercase tracking-wider mb-3">Layanan Publik</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('portal.index') }}#layanan-mandiri" class="hover:text-white transition-colors">Informasi via WhatsApp</a></li>
                        <li><a href="{{ route('portal.index') }}#transparansi-upk" class="hover:text-white transition-colors">Data Transparansi UPK</a></li>
                        <li><a href="{{ route('portal.index') }}#katalog-perkara" class="hover:text-white transition-colors">Katalog Putusan Pailit</a></li>
                        <li><a href="{{ route('portal.regulasi') }}" class="hover:text-white transition-colors">Regulasi & Formulir SOP</a></li>
                    </ul>
                </div>

                <!-- Col 3: Pengawasan Internal -->
                <div>
                    <h4 class="text-gold-400 text-xs font-bold uppercase tracking-wider mb-3">Akses Internal</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('dashboard.index') }}" class="hover:text-white transition-colors">Dashboard Admin UPK</a></li>
                        <li><a href="{{ route('dashboard.index') }}" class="hover:text-white transition-colors">Persetujuan 4-Tier SP2D</a></li>
                        <li><a href="{{ route('dashboard.index') }}" class="hover:text-white transition-colors">Buku Kas & Mutasi</a></li>
                        <li><a href="{{ route('dashboard.index') }}" class="hover:text-white transition-colors">Aging & Daluwarsa 30 Thn</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-navy-900 flex flex-wrap justify-between items-center text-[11px] text-slate-500 gap-2">
                <p>&copy; {{ date('Y') }} Kementerian Hukum Republik Indonesia. Balai Harta Peninggalan.</p>
                <div class="flex items-center gap-3 text-gold-400/80">
                    <span>UU No. 37/2004</span>
                    <span>•</span>
                    <span>UU No. 27/2022 (PDP)</span>
                </div>
            </div>
        </div>
    </footer>

    @yield('scripts')
</body>
</html>
