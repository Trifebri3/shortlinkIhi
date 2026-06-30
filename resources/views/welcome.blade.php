<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Institut Hijau Indonesia — Link Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Chart.js CDN for interactive analytics -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F4F7F6; scroll-behavior: smooth; }
        .glass-nav { background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(12px); }
        .custom-scrollbar::-webkit-scrollbar { height: 6px; width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #10B981; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #ECFDF5; }
        
        .fade-up { animation: fadeUp 0.5s ease-out; }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .qr-container svg { 
            width: 100% !important; 
            height: 100% !important; 
            display: block;
            filter: drop-shadow(0 4px 6px rgba(16, 185, 129, 0.1));
        }
        
        .text-green-deep { color: #064E3B; }
        .bg-green-soft { background-color: #ECFDF5; }
    </style>
</head>
<body class="text-[#2D3436] min-h-screen pb-10">

    {{-- Navigation --}}
    <nav class="sticky top-0 z-50 glass-nav border-b border-emerald-50/50 p-3 md:p-4 shadow-sm">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-2 md:space-x-3">
                <img src="{{ asset('images/logo.png') }}" alt="Institut Hijau Indonesia" class="h-10 md:h-12 object-contain">
                <div class="h-6 w-[1px] bg-emerald-100 mx-1"></div>
                <span class="font-bold text-[10px] md:text-sm tracking-tight text-green-deep uppercase">IHI Link Manager</span>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-[9px] md:text-xs font-bold text-emerald-600 hover:text-red-500 tracking-widest transition-all uppercase border border-emerald-100 px-4 py-2 rounded-full hover:bg-emerald-50">
                    Keluar
                </button>
            </form>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-8 md:py-12 space-y-12">

        {{-- Row 1: Analytics Statistics Overview --}}
        <section class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
            <!-- Total Link -->
            <div class="bg-white rounded-3xl p-5 md:p-6 border border-emerald-50 shadow-sm flex items-center space-x-4">
                <div class="p-3 bg-emerald-50 rounded-2xl text-emerald-600 hidden sm:block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                    </svg>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-emerald-800/40 uppercase tracking-widest block">Total Shortlink</span>
                    <span class="text-xl md:text-2xl font-bold text-green-deep">{{ number_format($totalLinks) }}</span>
                </div>
            </div>
            <!-- Total Kunjungan -->
            <div class="bg-white rounded-3xl p-5 md:p-6 border border-emerald-50 shadow-sm flex items-center space-x-4">
                <div class="p-3 bg-emerald-50 rounded-2xl text-emerald-600 hidden sm:block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-emerald-800/40 uppercase tracking-widest block">Total Kunjungan</span>
                    <span class="text-xl md:text-2xl font-bold text-green-deep">{{ number_format($totalClicks) }}</span>
                </div>
            </div>
            <!-- Kunjungan Hari Ini -->
            <div class="bg-gradient-to-br from-emerald-50 to-white rounded-3xl p-5 md:p-6 border border-emerald-100 shadow-sm flex items-center space-x-4">
                <div class="p-3 bg-emerald-500 rounded-2xl text-white hidden sm:block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-emerald-800/40 uppercase tracking-widest block">Hari Ini</span>
                    <span class="text-xl md:text-2xl font-bold text-emerald-700">{{ number_format($clicksToday) }}</span>
                </div>
            </div>
            <!-- Kunjungan Bulan Ini -->
            <div class="bg-gradient-to-br from-teal-50 to-white rounded-3xl p-5 md:p-6 border border-teal-100 shadow-sm flex items-center space-x-4">
                <div class="p-3 bg-teal-500 rounded-2xl text-white hidden sm:block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-emerald-800/40 uppercase tracking-widest block">Bulan Ini</span>
                    <span class="text-xl md:text-2xl font-bold text-teal-700">{{ number_format($clicksThisMonth) }}</span>
                </div>
            </div>
        </section>

        {{-- Result Card --}}
        @if(session('success') && session('url'))
        <section class="max-w-2xl mx-auto fade-up">
            <div class="bg-[#064E3B] rounded-[2.5rem] p-6 md:p-10 text-white shadow-2xl shadow-emerald-250/30 relative overflow-hidden text-center">
                
                {{-- QR Result Container --}}
                <div id="result-qr-container" class="qr-target relative w-44 h-44 bg-white p-4 rounded-3xl shadow-xl mb-8 mx-auto flex items-center justify-center">
                    <div class="qr-container w-full h-full">
                        {!! session('qr_result') !!}
                    </div>
                    {{-- Logo Overlay --}}
                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                        <div class="bg-white p-1 rounded-lg w-[24%] h-[24%] flex items-center justify-center shadow-md border border-emerald-50">
                            <img src="{{ asset('images/logo.png') }}" class="w-full h-full object-contain logo-to-draw">
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-center space-x-2 mb-4">
                    <div class="w-2 h-2 bg-emerald-400 rounded-full animate-pulse"></div>
                    <p class="text-emerald-100 text-[10px] font-bold uppercase tracking-[0.2em]">Shortlink Berhasil Dibuat</p>
                </div>

                <div class="bg-white/10 p-4 rounded-2xl border border-white/20 mb-8 w-full max-w-sm mx-auto backdrop-blur-sm">
                    <h3 class="text-sm md:text-base font-mono break-all font-medium text-emerald-50">{{ session('url') }}</h3>
                </div>

                <div class="flex gap-4 w-full max-w-sm mx-auto">
                    <button onclick="copyToClipboard('{{ session('url') }}')" class="flex-1 bg-white text-emerald-950 py-4 rounded-2xl font-bold shadow-lg hover:bg-emerald-50 transition active:scale-95 text-xs uppercase tracking-wider">
                        Salin Link
                    </button>
                    <button onclick="downloadQR('{{ session('slug') ?? 'IHI_QR' }}', document.getElementById('result-qr-container'))" class="flex-1 bg-emerald-500 text-white py-4 rounded-2xl font-bold shadow-lg hover:bg-emerald-400 transition active:scale-95 text-xs uppercase tracking-wider border border-emerald-400/50">
                        Unduh QR
                    </button>
                </div>
            </div>
        </section>
        @endif

        {{-- Form Input --}}
        <section class="max-w-2xl mx-auto">
            <div class="bg-white rounded-[2.5rem] shadow-xl shadow-emerald-950/5 border border-emerald-50 p-8 md:p-10 transition-all">
                <div class="text-center mb-8">
                    <div class="inline-flex p-3 bg-emerald-50 rounded-2xl text-emerald-600 mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h1 class="text-2xl font-bold text-green-deep tracking-tight">IHI Generator</h1>
                    <p class="text-emerald-700/60 text-xs font-medium">Buat shortlink dan QR Code instan berlogo resmi</p>
                </div>

                <form action="{{ route('link.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-emerald-800/40 ml-2 uppercase tracking-widest">Brand Prefix (Opsional)</label>
                            <input type="text" name="brand" placeholder="MISAL: IHI" value="{{ old('brand') }}"
                                class="w-full bg-emerald-50/20 border border-emerald-100 p-4 rounded-2xl text-sm focus:ring-2 focus:ring-emerald-500 focus:bg-white outline-none font-bold text-emerald-950 uppercase placeholder:text-emerald-250/70">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-emerald-800/40 ml-2 uppercase tracking-widest">Custom Slug (Wajib)</label>
                            <input type="text" name="slug" placeholder="nama-kegiatan" required value="{{ old('slug') }}"
                                class="w-full bg-emerald-50/20 border border-emerald-100 p-4 rounded-2xl text-sm focus:ring-2 focus:ring-emerald-500 focus:bg-white outline-none font-medium placeholder:text-emerald-250/70 text-emerald-950">
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-bold text-emerald-800/40 ml-2 uppercase tracking-widest">URL Destinasi (Wajib)</label>
                        <input type="url" name="url" placeholder="https://instagram.com/instituthijau..." required value="{{ old('url') }}"
                            class="w-full bg-emerald-50/20 border border-emerald-100 p-4 rounded-2xl text-sm focus:ring-2 focus:ring-emerald-500 focus:bg-white outline-none font-medium placeholder:text-emerald-250/70 text-emerald-950">
                    </div>
                    
                    @if($errors->any() && !session('success'))
                        <div class="p-4 bg-red-50 border border-red-100 rounded-2xl text-center">
                            <p class="text-xs text-red-600 font-medium">{{ $errors->first() }}</p>
                        </div>
                    @endif

                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-5 rounded-2xl shadow-lg shadow-emerald-200 transition-all uppercase tracking-widest text-xs">
                        Simpan Arsip & Buat Link
                    </button>
                </form>
            </div>
        </section>

        {{-- Table Arsip & Logs Container --}}
        <section class="max-w-7xl mx-auto space-y-6">
            
            {{-- Tabs Header & Title --}}
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 px-4">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v12m0 0l-4-4m4 4l4-4m0 6V7m0 0l4 4m-4-4l-4 4" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-green-deep">Database & Analitik Kunjungan</h2>
                        <p class="text-xs text-emerald-700/50">Kelola arsip link, grafik statistik, dan pantau trafik log</p>
                    </div>
                </div>

                {{-- Tab Buttons --}}
                <div class="bg-emerald-100/50 p-1.5 rounded-2xl flex space-x-1 self-start">
                    <button onclick="switchTab('links')" class="px-4 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider transition-all @if($tab === 'links') bg-emerald-600 text-white shadow @else text-emerald-700 hover:bg-emerald-100 @endif">
                        Arsip Link
                    </button>
                    <button onclick="switchTab('stats')" class="px-4 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider transition-all @if($tab === 'stats') bg-emerald-600 text-white shadow @else text-emerald-700 hover:bg-emerald-100 @endif">
                        Statistik & Grafik
                    </button>
                    <button onclick="switchTab('logs')" class="px-4 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider transition-all @if($tab === 'logs') bg-emerald-600 text-white shadow @else text-emerald-700 hover:bg-emerald-100 @endif">
                        Log Aktivitas
                    </button>
                </div>
            </div>

            {{-- Main Filtering and Sorting Card (Hide in Stats view as it's not applicable) --}}
            <div class="bg-white rounded-3xl shadow-sm border border-emerald-50 p-6 md:p-8 @if($tab === 'stats') hidden @endif">
                <form id="filter-form" action="{{ url('/') }}" method="GET" class="space-y-4">
                    <input type="hidden" name="tab" id="tab-input" value="{{ $tab }}">
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
                        <!-- Search Input -->
                        <div class="lg:col-span-4 space-y-1.5">
                            <label class="text-[9px] font-bold text-emerald-800/40 uppercase tracking-widest ml-1">Cari Data</label>
                            <div class="relative">
                                <input type="text" name="search" value="{{ $search }}" placeholder="Cari slug, brand, IP..."
                                    class="w-full bg-emerald-50/20 border border-emerald-100 pl-10 pr-4 py-3 rounded-xl text-xs outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white text-emerald-950 font-medium">
                                <span class="absolute left-3.5 top-3.5 text-emerald-600/45">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </span>
                            </div>
                        </div>

                        <!-- Period Filter -->
                        <div class="lg:col-span-3 space-y-1.5">
                            <label class="text-[9px] font-bold text-emerald-800/40 uppercase tracking-widest ml-1">Filter Periode</label>
                            <select name="period" id="period-select" onchange="toggleCustomDates(); submitFilters();"
                                class="w-full bg-emerald-50/20 border border-emerald-100 p-3 rounded-xl text-xs outline-none focus:ring-2 focus:ring-emerald-500 text-emerald-950 font-bold">
                                <option value="all" @if($period === 'all') selected @endif>Semua Waktu</option>
                                <option value="today" @if($period === 'today') selected @endif>Hari Ini</option>
                                <option value="yesterday" @if($period === 'yesterday') selected @endif>Kemarin</option>
                                <option value="this_week" @if($period === 'this_week') selected @endif>Minggu Ini</option>
                                <option value="this_month" @if($period === 'this_month') selected @endif>Bulan Ini</option>
                                <option value="custom" @if($period === 'custom') selected @endif>Kustom Tanggal...</option>
                            </select>
                        </div>

                        <!-- Sort By -->
                        <div class="lg:col-span-2 space-y-1.5">
                            <label class="text-[9px] font-bold text-emerald-800/40 uppercase tracking-widest ml-1">Urutan</label>
                            <select name="sort_by" onchange="submitFilters();"
                                class="w-full bg-emerald-50/20 border border-emerald-100 p-3 rounded-xl text-xs outline-none focus:ring-2 focus:ring-emerald-500 text-emerald-950 font-bold">
                                <option value="created_at" @if($sortBy === 'created_at') selected @endif>Tgl Dibuat</option>
                                <option value="clicks" @if($sortBy === 'clicks') selected @endif>Kunjungan</option>
                                <option value="slug" @if($sortBy === 'slug') selected @endif>Custom Slug</option>
                            </select>
                        </div>

                        <!-- Sort Order -->
                        <div class="lg:col-span-2 space-y-1.5">
                            <label class="text-[9px] font-bold text-emerald-800/40 uppercase tracking-widest ml-1">Tipe Urutan</label>
                            <select name="sort_order" onchange="submitFilters();"
                                class="w-full bg-emerald-50/20 border border-emerald-100 p-3 rounded-xl text-xs outline-none focus:ring-2 focus:ring-emerald-500 text-emerald-950 font-bold">
                                <option value="desc" @if($sortOrder === 'desc') selected @endif>Menurun (Z-A / Baru)</option>
                                <option value="asc" @if($sortOrder === 'asc') selected @endif>Meningkat (A-Z / Lama)</option>
                            </select>
                        </div>

                        <!-- Limit per page -->
                        <div class="lg:col-span-1 space-y-1.5">
                            <label class="text-[9px] font-bold text-emerald-800/40 uppercase tracking-widest ml-1">Limit</label>
                            <select name="per_page" onchange="submitFilters();"
                                class="w-full bg-emerald-50/20 border border-emerald-100 p-3 rounded-xl text-xs outline-none focus:ring-2 focus:ring-emerald-500 text-emerald-950 font-bold">
                                <option value="10" @if($perPage == 10) selected @endif>10</option>
                                <option value="25" @if($perPage == 25) selected @endif>25</option>
                                <option value="50" @if($perPage == 50) selected @endif>50</option>
                                <option value="100" @if($perPage == 100) selected @endif>100</option>
                            </select>
                        </div>
                    </div>

                    <!-- Custom Date range selection -->
                    <div id="custom-date-container" class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 @if($period !== 'custom') hidden @endif">
                        <div class="space-y-1.5">
                            <label class="text-[9px] font-bold text-emerald-800/40 uppercase tracking-widest ml-1">Tanggal Mulai</label>
                            <input type="date" name="start_date" id="start-date-input" value="{{ $startDate }}" onchange="submitFilters();"
                                class="w-full bg-emerald-50/20 border border-emerald-100 p-3 rounded-xl text-xs outline-none focus:ring-2 focus:ring-emerald-500 text-emerald-950 font-bold">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-[9px] font-bold text-emerald-800/40 uppercase tracking-widest ml-1">Tanggal Akhir</label>
                            <input type="date" name="end_date" id="end-date-input" value="{{ $endDate }}" onchange="submitFilters();"
                                class="w-full bg-emerald-50/20 border border-emerald-100 p-3 rounded-xl text-xs outline-none focus:ring-2 focus:ring-emerald-500 text-emerald-950 font-bold">
                        </div>
                    </div>
                </form>

                <div class="mt-8">
                    @if($tab === 'links')
                        {{-- Tab 1: Arsip Short Link --}}
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-emerald-50/10 p-4 border border-emerald-50 rounded-2xl mb-4">
                            <div class="text-xs font-bold text-green-deep uppercase tracking-widest">
                                Daftar Arsip Shortlink Resmi
                            </div>
                            <a href="{{ route('export.links') }}" class="inline-flex items-center space-x-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-4 py-2.5 rounded-xl text-xs uppercase tracking-wider transition-all shadow-sm self-start sm:self-auto">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                <span>Ekspor Excel</span>
                            </a>
                        </div>

                        <div class="overflow-x-auto custom-scrollbar">
                            <table class="w-full text-left border-collapse min-w-[900px]">
                                <thead>
                                    <tr class="bg-emerald-50/30 border-b border-emerald-50">
                                        <th class="px-8 py-5 text-[10px] font-bold text-emerald-800/40 uppercase tracking-[0.2em] w-32">Visual QR</th>
                                        <th class="px-8 py-5 text-[10px] font-bold text-emerald-800/40 uppercase tracking-[0.2em]">Detail Shortlink</th>
                                        <th class="px-8 py-5 text-[10px] font-bold text-emerald-800/40 uppercase tracking-[0.2em] text-center w-36">Statistik</th>
                                        <th class="px-8 py-5 text-[10px] font-bold text-emerald-800/40 uppercase tracking-[0.2em] w-48">Tanggal Dibuat</th>
                                        <th class="px-8 py-5 text-[10px] font-bold text-emerald-800/40 uppercase tracking-[0.2em] text-right w-36">Opsi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-emerald-50/50">
                                    @forelse($links as $link)
                                    <tr class="hover:bg-emerald-50/20 transition-colors group">
                                        <td class="px-8 py-5">
                                            <div class="qr-target relative w-16 h-16 bg-white p-2 border border-emerald-100 rounded-2xl shadow-sm cursor-pointer transition-all hover:scale-[2.4] hover:z-50 hover:shadow-2xl flex items-center justify-center">
                                                <div class="qr-container w-full h-full">
                                                    {!! $link->qr_code !!}
                                                </div>
                                                <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                                    <div class="bg-white p-[1px] rounded-[3px] w-[24%] h-[24%] flex items-center justify-center border-[0.5px] border-emerald-50">
                                                        <img src="{{ asset('images/logo.png') }}" class="w-full h-full object-contain logo-to-draw">
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-8 py-5">
                                            <a href="{{ url(($link->brand_prefix ? $link->brand_prefix . '/' : '') . $link->slug) }}" target="_blank" class="text-sm font-bold text-green-deep hover:text-emerald-600 transition-colors block mb-1">
                                                {{ $link->brand_prefix ? $link->brand_prefix . '/' : '' }}{{ $link->slug }}
                                            </a>
                                            <p class="text-[10px] text-emerald-600/50 truncate max-w-sm font-medium" title="{{ $link->original_url }}">
                                                {{ $link->original_url }}
                                            </p>
                                        </td>
                                        <td class="px-8 py-5 text-center">
                                            <span class="text-lg font-extrabold text-emerald-600 block leading-none">{{ number_format($link->clicks) }}</span>
                                            <span class="text-[9px] text-emerald-800/30 uppercase font-bold tracking-widest block mt-0.5">Kunjungan</span>
                                        </td>
                                        <td class="px-8 py-5 text-xs text-emerald-800/60 font-semibold">
                                            {{ $link->created_at->translatedFormat('d M Y H:i') }}
                                        </td>
                                        <td class="px-8 py-5 text-right">
                                            <div class="flex justify-end items-center space-x-2">
                                                <button onclick="copyToClipboard('{{ url(($link->brand_prefix ? $link->brand_prefix . '/' : '') . $link->slug) }}')"
                                                    class="p-2.5 bg-emerald-50 text-emerald-600 rounded-xl hover:bg-emerald-600 hover:text-white transition-all shadow-sm" title="Salin Link">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                                                    </svg>
                                                </button>
                                                <button onclick="downloadQR('{{ $link->slug }}', this.closest('tr').querySelector('.qr-target'))"
                                                    class="p-2.5 bg-emerald-50 text-emerald-600 rounded-xl hover:bg-emerald-600 hover:text-white transition-all shadow-sm" title="Unduh QR">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                                    </svg>
                                                </button>
                                                <form action="{{ route('link.destroy', $link->id) }}" method="POST" onsubmit="return confirm('Hapus link dari arsip IHI?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="p-2.5 bg-red-50 text-red-400 rounded-xl hover:bg-red-500 hover:text-white transition-all shadow-sm" title="Hapus">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="px-8 py-12 text-center text-xs text-emerald-800/40 font-medium">
                                            Tidak ditemukan arsip link yang cocok dengan filter Anda.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{-- Pagination custom for links --}}
                        <div class="mt-4">
                            @php $paginator = $links; @endphp
                            @include('partials.custom-pagination')
                        </div>
                    @else
                        {{-- Tab 3: Log Aktivitas Klik --}}
                        @php
                            if (!function_exists('parseUserAgent')) {
                                function parseUserAgent($ua) {
                                    if (empty($ua)) return 'Unknown';
                                    $os = 'Unknown OS';
                                    $browser = 'Unknown Browser';

                                    // OS
                                    if (preg_match('/windows|win32/i', $ua)) {
                                        $os = 'Windows';
                                    } elseif (preg_match('/android/i', $ua)) {
                                        $os = 'Android';
                                    } elseif (preg_match('/iphone|ipad|ipod/i', $ua)) {
                                        $os = 'iOS';
                                    } elseif (preg_match('/macintosh|mac os x/i', $ua)) {
                                        $os = 'macOS';
                                    } elseif (preg_match('/linux/i', $ua)) {
                                        $os = 'Linux';
                                    }

                                    // Browser
                                    if (preg_match('/chrome|crios/i', $ua) && !preg_match('/edge|edg|opr|opios|chromeframe/i', $ua)) {
                                        $browser = 'Chrome';
                                    } elseif (preg_match('/safari/i', $ua) && !preg_match('/chrome|crios|android/i', $ua)) {
                                        $browser = 'Safari';
                                    } elseif (preg_match('/firefox|fxios/i', $ua)) {
                                        $browser = 'Firefox';
                                    } elseif (preg_match('/edge|edg/i', $ua)) {
                                        $browser = 'Edge';
                                    } elseif (preg_match('/opera|opr|opios/i', $ua)) {
                                        $browser = 'Opera';
                                    }

                                    return "$browser ($os)";
                                }
                            }

                            if (!function_exists('parseReferer')) {
                                function parseReferer($ref) {
                                    if (empty($ref)) return 'Direct Access';
                                    $url = parse_url($ref);
                                    $host = isset($url['host']) ? strtolower($url['host']) : '';
                                    
                                    if (str_contains($host, 'instagram.com')) return 'Instagram';
                                    if (str_contains($host, 'facebook.com') || str_contains($host, 'fb.com')) return 'Facebook';
                                    if (str_contains($host, 'twitter.com') || str_contains($host, 't.co')) return 'Twitter';
                                    if (str_contains($host, 'google.com')) return 'Google Search';
                                    if (str_contains($host, 'linkedin.com')) return 'LinkedIn';
                                    if (str_contains($host, 'youtube.com')) return 'YouTube';
                                    if (str_contains($host, 'whatsapp.com') || str_contains($host, 'wa.me')) return 'WhatsApp';
                                    
                                    return $host;
                                }
                            }
                        @endphp

                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-emerald-50/10 p-4 border border-emerald-50 rounded-2xl mb-4">
                            <div class="text-xs font-bold text-green-deep uppercase tracking-widest">
                                Daftar Log Aktivitas Klik Shortlink
                            </div>
                            <a href="{{ route('export.logs') }}" class="inline-flex items-center space-x-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-4 py-2.5 rounded-xl text-xs uppercase tracking-wider transition-all shadow-sm self-start sm:self-auto">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                <span>Ekspor Log Excel</span>
                            </a>
                        </div>

                        <div class="overflow-x-auto custom-scrollbar">
                            <table class="w-full text-left border-collapse min-w-[950px]">
                                <thead>
                                    <tr class="bg-emerald-50/30 border-b border-emerald-50">
                                        <th class="px-8 py-5 text-[10px] font-bold text-emerald-800/40 uppercase tracking-[0.2em] w-48">Waktu Klik</th>
                                        <th class="px-8 py-5 text-[10px] font-bold text-emerald-800/40 uppercase tracking-[0.2em]">Shortlink</th>
                                        <th class="px-8 py-5 text-[10px] font-bold text-emerald-800/40 uppercase tracking-[0.2em]">IP Address</th>
                                        <th class="px-8 py-5 text-[10px] font-bold text-emerald-800/40 uppercase tracking-[0.2em]">Sumber Trafik</th>
                                        <th class="px-8 py-5 text-[10px] font-bold text-emerald-800/40 uppercase tracking-[0.2em]">Device / Perangkat</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-emerald-50/50">
                                    @forelse($logs as $log)
                                    <tr class="hover:bg-emerald-50/20 transition-colors">
                                        <td class="px-8 py-5 text-xs text-emerald-800/60 font-semibold">
                                            {{ \Carbon\Carbon::parse($log->created_at)->translatedFormat('d M Y H:i:s') }}
                                        </td>
                                        <td class="px-8 py-5">
                                            @if($log->shortLink)
                                                <span class="text-xs font-bold text-green-deep block">
                                                    {{ $log->shortLink->brand_prefix ? $log->shortLink->brand_prefix . '/' : '' }}{{ $log->shortLink->slug }}
                                                </span>
                                                <span class="text-[9px] text-emerald-600/40 font-medium block truncate max-w-xs" title="{{ $log->shortLink->original_url }}">
                                                    {{ $log->shortLink->original_url }}
                                                </span>
                                            @else
                                                <span class="text-xs font-bold text-red-500">Deleted Link</span>
                                            @endif
                                        </td>
                                        <td class="px-8 py-5 text-xs font-mono text-emerald-900 font-semibold">
                                            {{ $log->ip_address ?? '-' }}
                                        </td>
                                        <td class="px-8 py-5">
                                            @php $refererName = parseReferer($log->referer); @endphp
                                            @if($refererName === 'Direct Access')
                                                <span class="inline-flex px-2.5 py-1 bg-gray-100 text-gray-700 rounded-full text-[10px] font-bold">
                                                    {{ $refererName }}
                                                </span>
                                            @elseif(in_array($refererName, ['Instagram', 'Facebook', 'Twitter', 'WhatsApp']))
                                                <span class="inline-flex px-2.5 py-1 bg-blue-50 text-blue-700 border border-blue-100 rounded-full text-[10px] font-bold">
                                                    {{ $refererName }}
                                                </span>
                                            @elseif($refererName === 'Google Search')
                                                <span class="inline-flex px-2.5 py-1 bg-red-50 text-red-700 border border-red-100 rounded-full text-[10px] font-bold">
                                                    {{ $refererName }}
                                                </span>
                                            @else
                                                <span class="inline-flex px-2.5 py-1 bg-emerald-50 text-emerald-800 border border-emerald-100 rounded-full text-[10px] font-bold truncate max-w-[150px]" title="{{ $log->referer }}">
                                                    {{ $refererName }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-8 py-5 text-xs text-emerald-800/70 font-medium" title="{{ $log->user_agent }}">
                                            {{ parseUserAgent($log->user_agent) }}
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="px-8 py-12 text-center text-xs text-emerald-800/40 font-medium">
                                            Belum ada log aktivitas klik terdaftar untuk periode ini.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{-- Pagination custom for logs --}}
                        <div class="mt-4">
                            @php $paginator = $logs; @endphp
                            @include('partials.custom-pagination')
                        </div>
                    @endif
                </div>
            </div>

            {{-- Tab 2: Statistik & Grafik Panel --}}
            @if($tab === 'stats')
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 fade-up">
                <!-- Daily click trend chart (Spans 2 columns on lg screens) -->
                <div class="lg:col-span-2 bg-white border border-emerald-50 rounded-3xl p-6 shadow-sm">
                    <h3 class="text-sm font-bold text-green-deep mb-4 uppercase tracking-wider flex items-center gap-2">
                        <span class="w-2.5 h-2.5 bg-emerald-500 rounded-full"></span>
                        Tren Kunjungan Harian (30 Hari Terakhir)
                    </h3>
                    <div class="relative w-full h-[320px]">
                        <canvas id="dailyClicksChart"></canvas>
                    </div>
                </div>
                
                <!-- Referrer breakdown chart -->
                <div class="bg-white border border-emerald-50 rounded-3xl p-6 shadow-sm flex flex-col justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-green-deep mb-4 uppercase tracking-wider flex items-center gap-2">
                            <span class="w-2.5 h-2.5 bg-teal-500 rounded-full"></span>
                            Sumber Trafik (Referer)
                        </h3>
                        <div class="relative w-full h-[220px] flex items-center justify-center">
                            @if(empty($refererStats))
                                <p class="text-xs text-emerald-800/40 font-medium">Belum ada data rujukan log.</p>
                            @else
                                <canvas id="referrerChart"></canvas>
                            @endif
                        </div>
                    </div>
                    @if(!empty($refererStats))
                        <div class="mt-4 border-t border-emerald-50 pt-4 grid grid-cols-2 gap-2 text-[10px] font-bold uppercase tracking-wider text-emerald-800/70">
                            @foreach($refererStats as $label => $value)
                                <div class="flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full inline-block" style="background-color: {{ ['Direct'=>'#10B981','Instagram'=>'#EC4899','Facebook'=>'#3B82F6','Twitter'=>'#1DA1F2','WhatsApp'=>'#25D366','Google'=>'#EA4335','Lainnya'=>'#9CA3AF'][$label] ?? '#9CA3AF' }};"></span>
                                    <span>{{ $label }}: {{ $value }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Device breakdown chart -->
                <div class="lg:col-span-3 bg-white border border-emerald-50 rounded-3xl p-6 shadow-sm">
                    <h3 class="text-sm font-bold text-green-deep mb-4 uppercase tracking-wider flex items-center gap-2">
                        <span class="w-2.5 h-2.5 bg-blue-500 rounded-full"></span>
                        Analitik Sistem Operasi / Perangkat
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
                        <div class="relative w-full h-[220px] flex items-center justify-center">
                            @if(empty($deviceStats))
                                <p class="text-xs text-emerald-800/40 font-medium">Belum ada data perangkat.</p>
                            @else
                                <canvas id="deviceChart"></canvas>
                            @endif
                        </div>
                        <div class="space-y-3">
                            <p class="text-xs text-emerald-700/60 font-semibold leading-relaxed">
                                Data perangkat diringkas secara real-time dari request HTTP user agent header. Pelacakan ini membantu administrator mengoptimalkan layout shortlink di masa mendatang.
                            </p>
                            @if(!empty($deviceStats))
                                <div class="grid grid-cols-2 gap-3 text-xs font-bold uppercase tracking-wider text-emerald-950">
                                    @foreach($deviceStats as $label => $value)
                                        <div class="bg-emerald-50/50 p-2.5 rounded-xl border border-emerald-50 flex items-center justify-between">
                                            <span class="flex items-center gap-2">
                                                <span class="w-2.5 h-2.5 rounded-full inline-block" style="background-color: {{ ['Windows'=>'#4F46E5','Android'=>'#10B981','iOS'=>'#EF4444','macOS'=>'#F59E0B','Linux'=>'#3B82F6','Lainnya'=>'#9CA3AF'][$label] ?? '#9CA3AF' }};"></span>
                                                {{ $label }}
                                            </span>
                                            <span class="text-emerald-700 font-extrabold">{{ $value }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endif

        </section>
    </main>

    {{-- Toast Notification --}}
    <div id="toast" class="fixed bottom-10 left-1/2 -translate-x-1/2 glass-nav text-emerald-955 border border-emerald-100 px-8 py-4 rounded-2xl text-xs font-bold shadow-2xl transition-all opacity-0 translate-y-10 z-[100]">
        <div class="flex items-center space-x-3">
            <span id="toast-text">Berhasil!</span>
        </div>
    </div>

    <script>
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                showToast('🍃 Link IHI Tersalin ke Clipboard!');
            });
        }

        function downloadQR(filename, element) {
            const svgElement = element.querySelector('svg');
            const logoImg = element.querySelector('.logo-to-draw');

            const canvas = document.createElement("canvas");
            const ctx = canvas.getContext("2d");

            canvas.width = 2000;
            canvas.height = 2000;

            const svgData = new XMLSerializer().serializeToString(svgElement);
            const svgBlob = new Blob([svgData], {type: 'image/svg+xml;charset=utf-8'});
            const svgUrl = URL.createObjectURL(svgBlob);

            const qrImage = new Image();
            qrImage.onload = function() {
                ctx.fillStyle = "white";
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                
                ctx.drawImage(qrImage, 0, 0, 2000, 2000);

                const logo = new Image();
                logo.crossOrigin = "anonymous";
                logo.onload = function() {
                    const logoSize = 480; 
                    const x = (canvas.width - logoSize) / 2;
                    const y = (canvas.height - logoSize) / 2;

                    ctx.fillStyle = "white";
                    ctx.beginPath();
                    ctx.roundRect(x - 30, y - 30, logoSize + 60, logoSize + 60, 40);
                    ctx.fill();

                    ctx.drawImage(logo, x, y, logoSize, logoSize);

                    const downloadLink = document.createElement("a");
                    downloadLink.download = `IHI_Digital_QR_${filename.replace(/\s+/g, '_')}.png`;
                    downloadLink.href = canvas.toDataURL("image/png", 1.0);
                    downloadLink.click();

                    URL.revokeObjectURL(svgUrl);
                    showToast('✅ QR Code IHI Berhasil Disimpan!');
                };
                logo.src = logoImg.src;
            };
            qrImage.src = svgUrl;
        }

        function showToast(message) {
            const toast = document.getElementById('toast');
            document.getElementById('toast-text').innerText = message;
            toast.classList.remove('opacity-0', 'translate-y-10');
            toast.classList.add('opacity-100', 'translate-y-0');
            setTimeout(() => {
                toast.classList.add('opacity-0', 'translate-y-10');
                toast.classList.remove('opacity-100', 'translate-y-0');
            }, 3000);
        }

        function switchTab(tabName) {
            // Set input filter tab and submit
            const input = document.getElementById('tab-input') || document.createElement('input');
            if (!input.parentNode) {
                input.type = 'hidden';
                input.name = 'tab';
                input.id = 'tab-input';
                document.getElementById('filter-form').appendChild(input);
            }
            input.value = tabName;
            
            // If switching to stats, we submit filter form directly to page reload with stats tab
            submitFilters();
        }

        function toggleCustomDates() {
            const periodSelect = document.getElementById('period-select');
            if (!periodSelect) return;
            const period = periodSelect.value;
            const container = document.getElementById('custom-date-container');
            if (!container) return;
            
            if (period === 'custom') {
                container.classList.remove('hidden');
            } else {
                container.classList.add('hidden');
                document.getElementById('start-date-input').value = '';
                document.getElementById('end-date-input').value = '';
            }
        }

        function submitFilters() {
            const form = document.getElementById('filter-form');
            if (form) {
                form.submit();
            } else {
                // If on stats view form doesn't exist, reload with tab=stats query
                const tabVal = document.getElementById('tab-input') ? document.getElementById('tab-input').value : 'stats';
                window.location.href = "{{ url('/') }}?tab=" + tabVal;
            }
        }
    </script>

    {{-- Render Charts script only if we are on stats tab --}}
    @if($tab === 'stats')
    @php
        // Prepare arrays of last 30 days
        $dates = [];
        $counts = [];
        for ($i = 29; $i >= 0; $i--) {
            $dateString = now()->subDays($i)->toDateString();
            $dates[] = now()->subDays($i)->translatedFormat('d M');
            $counts[] = $dailyClicksData[$dateString] ?? 0;
        }
        
        $refLabels = array_keys($refererStats);
        $refValues = array_values($refererStats);
        
        $devLabels = array_keys($deviceStats);
        $devValues = array_values($deviceStats);
    @endphp
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // 1. Daily Clicks Chart (Line)
            const ctxDaily = document.getElementById('dailyClicksChart').getContext('2d');
            new Chart(ctxDaily, {
                type: 'line',
                data: {
                    labels: {!! json_encode($dates) !!},
                    datasets: [{
                        label: 'Jumlah Klik',
                        data: {!! json_encode($counts) !!},
                        borderColor: '#10B981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.3,
                        pointBackgroundColor: '#064E3B',
                        pointBorderColor: '#white',
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1, color: '#6B7280' },
                            grid: { color: '#E5E7EB' }
                        },
                        x: {
                            ticks: { color: '#6B7280' },
                            grid: { display: false }
                        }
                    }
                }
            });

            // 2. Referrer Chart (Doughnut)
            const refEl = document.getElementById('referrerChart');
            if (refEl) {
                const ctxRef = refEl.getContext('2d');
                const colorsMap = {
                    'Direct': '#10B981',
                    'Instagram': '#EC4899',
                    'Facebook': '#3B82F6',
                    'Twitter': '#1DA1F2',
                    'WhatsApp': '#25D366',
                    'Google': '#EA4335',
                    'Lainnya': '#9CA3AF'
                };
                const labels = {!! json_encode($refLabels) !!};
                const bgColors = labels.map(l => colorsMap[l] || '#9CA3AF');

                new Chart(ctxRef, {
                    type: 'doughnut',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: {!! json_encode($refValues) !!},
                            backgroundColor: bgColors,
                            borderWidth: 2,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        cutout: '65%'
                    }
                });
            }

            // 3. Device Chart (Doughnut)
            const devEl = document.getElementById('deviceChart');
            if (devEl) {
                const ctxDev = devEl.getContext('2d');
                const colorsMapDev = {
                    'Windows': '#4F46E5',
                    'Android': '#10B981',
                    'iOS': '#EF4444',
                    'macOS': '#F59E0B',
                    'Linux': '#3B82F6',
                    'Lainnya': '#9CA3AF'
                };
                const labelsDev = {!! json_encode($devLabels) !!};
                const bgColorsDev = labelsDev.map(l => colorsMapDev[l] || '#9CA3AF');

                new Chart(ctxDev, {
                    type: 'doughnut',
                    data: {
                        labels: labelsDev,
                        datasets: [{
                            data: {!! json_encode($devValues) !!},
                            backgroundColor: bgColorsDev,
                            borderWidth: 2,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        cutout: '65%'
                    }
                });
            }
        });
    </script>
    @endif
</body>
</html>