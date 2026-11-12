<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Workspace - BHP MEDAN E-Office')</title>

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
                        navy: {
                            50: '#f0f6ff',
                            100: '#e0effe',
                            200: '#bae0fd',
                            500: '#0052a3',
                            600: '#003e7e',
                            700: '#003366', // Biru Resmi Kemenkumham
                            800: '#0b2545',
                            850: '#0f1a36', // Warna Sidebar Persis Screenshot
                            900: '#0d1b38', // Warna Sidebar Deep Navy
                            950: '#07162c',
                        },
                        gold: {
                            50: '#fefce8',
                            100: '#fef9c3',
                            200: '#fef08a',
                            300: '#fde047',
                            400: '#fbbf24',
                            500: '#f59e0b', // Kuning Emas Aktif Persis Screenshot
                            600: '#d97706',
                            700: '#b45309',
                        },
                        brand: {
                            50: '#f0f6ff',
                            100: '#e0effe',
                            500: '#003366',
                            600: '#002850',
                            700: '#0b2545',
                            800: '#0d1b38',
                            900: '#07162c',
                            950: '#040d1a',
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
<body class="h-full font-sans antialiased text-slate-800 dark:text-slate-100 bg-slate-50 dark:bg-slate-950 transition-colors duration-200">
    <div x-data="backOfficeApp()" class="min-h-screen flex flex-col md:flex-row">

        <!-- Mobile Header Toggle (Hanya Muncul di Layar Kecil) -->
        <div class="md:hidden bg-[#0d1b38] text-white p-4 flex items-center justify-between border-b border-navy-800">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-navy-800 border border-gold-400 flex items-center justify-center text-gold-400 text-sm">
                    <i class="fa-solid fa-scale-balanced"></i>
                </div>
                <div>
                    <span class="font-extrabold text-sm tracking-wide block">BHP MEDAN</span>
                    <span class="text-[10px] text-slate-400 block -mt-0.5">E-Office</span>
                </div>
            </div>
            <button @click="isSidebarOpen = !isSidebarOpen" class="text-slate-300 hover:text-white p-2">
                <i class="fa-solid fa-bars text-lg"></i>
            </button>
        </div>

        <!-- ======================================================== -->
        <!-- SIDEBAR RESMI BHP MEDAN E-OFFICE (PERSIS GAMBAR)         -->
        <!-- ======================================================== -->
        <aside :class="isSidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
               class="fixed inset-y-0 left-0 z-40 w-64 bg-[#0d1b38] text-white flex flex-col justify-between transition-transform duration-300 ease-in-out md:static md:translate-x-0 md:min-h-screen shadow-xl border-r border-[#15274d]">

            <!-- Top Section: Brand Header & Menus -->
            <div class="p-6">
                <!-- Brand Header (Persis Screenshot) -->
                <div class="flex items-center gap-3 mb-8">
                    <!-- Logo Pengayoman Persis Screenshot -->
                    <div class="w-11 h-11 rounded-xl bg-[#081226] border border-amber-400/50 flex flex-col items-center justify-center text-amber-400 shadow-md flex-shrink-0">
                        <i class="fa-solid fa-scale-balanced text-base leading-none"></i>
                        <span class="text-[6.5px] font-black tracking-tighter text-amber-400 uppercase mt-0.5">PENGAYOMAN</span>
                    </div>
                    <div>
                        <h1 class="font-extrabold text-base tracking-wider uppercase text-white leading-tight">
                            BHP MEDAN
                        </h1>
                        <p class="text-xs text-slate-400 font-medium tracking-wide">
                            E-Office
                        </p>
                    </div>
                </div>

                <!-- Navigation Menu Groups -->
                <nav class="space-y-6">
                    <!-- Group 1: DASHBOARD -->
                    <div>
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400 block px-3 mb-2">
                            DASHBOARD
                        </span>
                        <div class="space-y-1">
                            <button @click="adminTab = 'ringkasan'; isSidebarOpen = false"
                                    :class="adminTab === 'ringkasan' ? 'bg-[#ffbf00] text-[#0d1b38] font-bold shadow-md' : 'text-slate-200 hover:bg-white/5 hover:text-white font-medium'"
                                    class="w-full flex items-center gap-3 px-3.5 py-3 rounded-2xl text-xs text-left transition-all">
                                <i class="fa-solid fa-house text-sm" :class="adminTab === 'ringkasan' ? 'text-[#0d1b38]' : 'text-slate-300'"></i>
                                <span>Beranda</span>
                            </button>
                        </div>
                    </div>

                    <!-- Group 2: SURAT & PERSETUJUAN -->
                    <div>
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400 block px-3 mb-2">
                            SURAT
                        </span>
                        <div class="space-y-1">
                            <!-- Persetujuan PPK / Klaim 4-Tier (Signature Yellow Pill saat aktif) -->
                            <button @click="adminTab = 'approval'; isSidebarOpen = false"
                                    :class="adminTab === 'approval' ? 'bg-[#ffbf00] text-[#0d1b38] font-bold shadow-md' : 'text-slate-200 hover:bg-white/5 hover:text-white font-medium'"
                                    class="w-full flex items-center gap-3 px-3.5 py-3 rounded-2xl text-xs text-left transition-all">
                                <i class="fa-solid fa-file-signature text-sm" :class="adminTab === 'approval' ? 'text-[#0d1b38]' : 'text-slate-300'"></i>
                                <span class="flex-1">Persetujuan PPK</span>
                                @if(isset($kpi) && ($kpi['klaim_perlu_tindakan'] ?? 0) > 0)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold"
                                          :class="adminTab === 'approval' ? 'bg-[#0d1b38] text-white' : 'bg-amber-500 text-white'">
                                        {{ $kpi['klaim_perlu_tindakan'] }}
                                    </span>
                                @endif
                            </button>

                            <!-- Dana Titipan UPK Transparansi -->
                            <button @click="adminTab = 'dana_titipan'; isSidebarOpen = false"
                                    :class="adminTab === 'dana_titipan' ? 'bg-[#ffbf00] text-[#0d1b38] font-bold shadow-md' : 'text-slate-200 hover:bg-white/5 hover:text-white font-medium'"
                                    class="w-full flex items-center gap-3 px-3.5 py-3 rounded-2xl text-xs text-left transition-all">
                                <i class="fa-solid fa-scale-balanced text-sm" :class="adminTab === 'dana_titipan' ? 'text-[#0d1b38]' : 'text-slate-300'"></i>
                                <span class="flex-1">Dana Titipan UPK</span>
                                @if(isset($danaTitipanList) && count($danaTitipanList) > 0)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold"
                                          :class="adminTab === 'dana_titipan' ? 'bg-[#0d1b38] text-white' : 'bg-emerald-600 text-white'">
                                        {{ count($danaTitipanList) }}
                                    </span>
                                @endif
                            </button>

                            <!-- Buku Kas UPK -->
                            <button @click="adminTab = 'buku_kas'; isSidebarOpen = false"
                                    :class="adminTab === 'buku_kas' ? 'bg-[#ffbf00] text-[#0d1b38] font-bold shadow-md' : 'text-slate-200 hover:bg-white/5 hover:text-white font-medium'"
                                    class="w-full flex items-center gap-3 px-3.5 py-3 rounded-2xl text-xs text-left transition-all">
                                <i class="fa-solid fa-book-bookmark text-sm" :class="adminTab === 'buku_kas' ? 'text-[#0d1b38]' : 'text-slate-300'"></i>
                                <span>Buku Kas & Mutasi</span>
                            </button>
                        </div>
                    </div>

                    <!-- Group 3: PENGAWASAN & PERKARA -->
                    <div>
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400 block px-3 mb-2">
                            PENGAWASAN
                        </span>
                        <div class="space-y-1">
                            <!-- Aging Analysis -->
                            <button @click="adminTab = 'aging'; isSidebarOpen = false"
                                    :class="adminTab === 'aging' ? 'bg-[#ffbf00] text-[#0d1b38] font-bold shadow-md' : 'text-slate-200 hover:bg-white/5 hover:text-white font-medium'"
                                    class="w-full flex items-center gap-3 px-3.5 py-3 rounded-2xl text-xs text-left transition-all">
                                <i class="fa-solid fa-hourglass-half text-sm" :class="adminTab === 'aging' ? 'text-[#0d1b38]' : 'text-slate-300'"></i>
                                <span>Aging & Daluwarsa</span>
                            </button>

                            <!-- Daftar Perkara -->
                            <button @click="adminTab = 'perkara'; isSidebarOpen = false"
                                    :class="adminTab === 'perkara' ? 'bg-[#ffbf00] text-[#0d1b38] font-bold shadow-md' : 'text-slate-200 hover:bg-white/5 hover:text-white font-medium'"
                                    class="w-full flex items-center gap-3 px-3.5 py-3 rounded-2xl text-xs text-left transition-all">
                                <i class="fa-solid fa-gavel text-sm" :class="adminTab === 'perkara' ? 'text-[#0d1b38]' : 'text-slate-300'"></i>
                                <span>Daftar Perkara</span>
                            </button>

                            <!-- Audit Trail Log -->
                            <button @click="adminTab = 'audit'; isSidebarOpen = false"
                                    :class="adminTab === 'audit' ? 'bg-[#ffbf00] text-[#0d1b38] font-bold shadow-md' : 'text-slate-200 hover:bg-white/5 hover:text-white font-medium'"
                                    class="w-full flex items-center gap-3 px-3.5 py-3 rounded-2xl text-xs text-left transition-all">
                                <i class="fa-solid fa-shield-halved text-sm" :class="adminTab === 'audit' ? 'text-[#0d1b38]' : 'text-slate-300'"></i>
                                <span>Audit Trail Log</span>
                            </button>
                        </div>
                    </div>
                </nav>
            </div>

            <!-- Bottom Section: Portal Shortcut & Copyright (Persis Screenshot) -->
            <div class="p-6 border-t border-[#182a52] text-center">
                <!-- Tautan ke Portal Publik & Mode Gelap -->
                <div class="flex items-center justify-center gap-2 mb-4">
                    <a href="{{ route('portal.index') }}"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/5 hover:bg-white/10 text-slate-300 hover:text-white text-[11px] font-semibold border border-white/10 transition-colors">
                        <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-gold-400"></i>
                        <span>Portal Publik</span>
                    </a>

                    <button type="button" @click="toggleTheme()"
                            class="w-8 h-8 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-gold-400 flex items-center justify-center text-xs transition-colors"
                            title="Alihkan Tema Gelap / Terang" aria-label="Alihkan Tema Gelap / Terang">
                        <i x-show="!isDark" class="fa-solid fa-moon"></i>
                        <i x-show="isDark" class="fa-solid fa-sun text-gold-400" x-cloak></i>
                    </button>
                </div>

                <!-- Copyright Text Persis Screenshot -->
                <p class="text-[11px] text-slate-400">
                    &copy; 2026 E-Office
                </p>
                <p class="text-xs font-extrabold text-white uppercase tracking-wider mt-0.5">
                    BHP MEDAN
                </p>
            </div>
        </aside>

        <!-- Overlay saat sidebar mobile terbuka -->
        <div x-show="isSidebarOpen" @click="isSidebarOpen = false" x-cloak
             class="fixed inset-0 bg-black/50 z-30 md:hidden backdrop-blur-sm"></div>

        <!-- ======================================================== -->
        <!-- MAIN CONTENT WORKSPACE (TANPA NAVBAR PUBLIK)              -->
        <!-- ======================================================== -->
        <main class="flex-1 min-w-0 bg-slate-50 dark:bg-slate-950 flex flex-col transition-colors">
            <!-- Top Admin Breadcrumb Bar -->
            <header class="bg-white dark:bg-navy-900 border-b border-slate-200 dark:border-navy-800 px-6 py-4 flex flex-wrap items-center justify-between gap-4 sticky top-0 z-20">
                <div class="flex items-center gap-2 text-xs">
                    <span class="text-slate-400">E-Office</span>
                    <span class="text-slate-300">/</span>
                    <span class="font-bold text-navy-900 dark:text-gold-400 uppercase tracking-wider"
                          x-text="adminTab === 'ringkasan' ? 'Beranda Ringkasan' : (adminTab === 'approval' ? 'Persetujuan PPK / Klaim (4-Tier)' : (adminTab === 'dana_titipan' ? 'Dana Titipan UPK (Transparansi)' : (adminTab === 'buku_kas' ? 'Buku Kas & Mutasi' : (adminTab === 'aging' ? 'Aging Analysis' : (adminTab === 'perkara' ? 'Daftar Perkara' : 'Audit Trail')))))">
                    </span>
                </div>

                <div class="flex items-center gap-3">
                    <button @click="openDanaTitipanModal()" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition-all">
                        <i class="fa-solid fa-plus-circle"></i>
                        <span>Catat Dana UPK</span>
                    </button>
                    <button @click="openMutasiModal()" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#ffbf00] hover:bg-[#eab308] text-navy-950 text-xs font-bold shadow-sm transition-all">
                        <i class="fa-solid fa-money-bill-transfer"></i>
                        <span>Setor Boedel Pailit</span>
                    </button>
                </div>
            </header>

            <!-- Page Body -->
            <div class="flex-1 p-6 sm:p-8">
                @yield('content')
            </div>
        </main>

    </div>

    @yield('scripts')
</body>
</html>
