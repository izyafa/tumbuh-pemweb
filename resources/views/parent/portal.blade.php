@extends('layouts.guest')

@section('title', 'Pemantauan Pertumbuhan — ' . $child->full_name)

@section('content')
<div class="max-w-4xl mx-auto px-4 py-5 sm:py-8 space-y-5 sm:space-y-6" x-data="parentKms()">

    <!-- Top Mother-Friendly Header -->
    <div class="bg-white border border-slate-200 rounded-lg p-4 sm:p-5 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1 min-w-0">
                <span class="inline-flex items-center space-x-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-lime-50 text-lime-800 border border-lime-200">
                    <i data-lucide="shield-check" class="w-3 h-3 text-lime-600 shrink-0"></i>
                    <span>Portal Resmi Pemantauan Posyandu</span>
                </span>
                <h1 class="text-lg sm:text-xl font-bold tracking-tight text-slate-900">{{ $child->full_name }}</h1>
                <p class="text-xs text-slate-500">
                    Lahir: {{ $child->date_of_birth->translatedFormat('d F Y') }} • Usia: <strong>{{ $child->age_in_months }} Bulan</strong> • {{ $child->gender_label }}
                </p>
            </div>

            <!-- Actions: Print KMS & WhatsApp -->
            <div class="w-full sm:w-auto shrink-0 flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                <a href="{{ route('parent.kms-print', $child->public_token) }}" target="_blank"
                   class="inline-flex items-center justify-center space-x-1.5 px-3.5 py-2.5 rounded-md border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition shadow-2xs">
                    <i data-lucide="printer" class="w-4 h-4 text-slate-500 shrink-0"></i>
                    <span>Cetak KMS</span>
                </a>
                <a href="{{ $waShareUrl }}" target="_blank"
                   class="inline-flex items-center justify-center space-x-2 px-4 py-2.5 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-sm">
                    <i data-lucide="message-circle-more" class="w-4 h-4 shrink-0"></i>
                    <span>Bagikan ke WhatsApp</span>
                </a>
            </div>
        </div>

        <!-- 60-Month Milestone Progress Bar -->
        <div class="mt-5 pt-4 border-t border-slate-100">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 text-xs text-slate-600 mb-1.5 font-medium">
                <span>Perjalanan 1.000 Hari Pertama Kehidupan (HPK)</span>
                <span class="tabular-nums font-mono font-bold text-lime-800">{{ $child->age_in_months }} / 60 Bulan ({{ round(min(100, ($child->age_in_months / 60) * 100)) }}%)</span>
            </div>
            <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                <div class="bg-lime-600 h-2 rounded-full transition-all duration-500" style="width: {{ min(100, ($child->age_in_months / 60) * 100) }}%"></div>
            </div>
        </div>
    </div>

    <!-- Current Biometric Status Cards (Mother-Friendly Design) -->
    <div class="bg-white border border-slate-200 rounded-xl p-5 sm:p-6 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
            <div class="flex items-center space-x-2.5">
                <div class="w-8 h-8 rounded-lg bg-lime-100 text-lime-800 flex items-center justify-center font-bold">
                    <i data-lucide="sparkles" class="w-4 h-4 text-lime-700"></i>
                </div>
                <div>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-800">Hasil Penimbangan Posyandu Terakhir</h2>
                    <p class="text-[11px] text-slate-500">Ringkasan kondisi tumbuh kembang ananda dalam bahasa yang mudah dipahami.</p>
                </div>
            </div>
            @if($latestMeasurement)
                <div class="inline-flex items-center space-x-1.5 px-2.5 py-1 rounded-md bg-slate-50 border border-slate-200 text-slate-600 text-xs">
                    <i data-lucide="calendar-days" class="w-3.5 h-3.5 text-slate-400"></i>
                    <span>Penimbangan: <strong class="text-slate-800 font-semibold">{{ $latestMeasurement->measurement_date->translatedFormat('d F Y') }}</strong></span>
                </div>
            @endif
        </div>

        @if($latestMeasurement)
            <!-- 2 Kartu Metrik Utama: Berat Badan & Tinggi Badan -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                
                <!-- Kartu Berat Badan -->
                <div class="p-4 rounded-xl border {{ $latestMeasurement->is_weight_stagnant ? 'bg-amber-50/70 border-amber-200 text-amber-900' : 'bg-emerald-50/70 border-emerald-200 text-emerald-900' }} space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-bold uppercase tracking-wider opacity-75">Berat Badan Saat Ini</span>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $latestMeasurement->is_weight_stagnant ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-emerald-100 text-emerald-800 border border-emerald-200' }}">
                            {{ $latestMeasurement->is_weight_stagnant ? 'Perlu Perhatian (2T)' : 'Kenaikan Normal (N)' }}
                        </span>
                    </div>

                    <div class="flex items-baseline space-x-2">
                        <span class="text-2xl sm:text-3xl font-extrabold font-mono tracking-tight">{{ number_format($latestMeasurement->weight, 2) }}</span>
                        <span class="text-sm font-semibold opacity-75">kg</span>
                    </div>

                    <!-- Keterangan Kenaikan Gram dari Bulan Lalu -->
                    <div class="pt-2 border-t border-current/15 text-xs opacity-90 flex items-center space-x-1.5">
                        @if($weightDiffGram !== null)
                            @if($weightDiffGram > 0)
                                <i data-lucide="trending-up" class="w-4 h-4 shrink-0 text-emerald-600"></i>
                                <span>Naik <strong>+{{ $weightDiffGram }} gram</strong> dari penimbangan sebelumnya</span>
                            @elseif($weightDiffGram === 0)
                                <i data-lucide="minus" class="w-4 h-4 shrink-0 text-amber-600"></i>
                                <span>Berat badan sama (belum bertambah dari bulan lalu)</span>
                            @else
                                <i data-lucide="arrow-down-right" class="w-4 h-4 shrink-0 text-rose-600"></i>
                                <span>Turun <strong>{{ abs($weightDiffGram) }} gram</strong> dari penimbangan sebelumnya</span>
                            @endif
                        @else
                            <i data-lucide="info" class="w-4 h-4 shrink-0"></i>
                            <span>Penimbangan pertama tercatat (Lahir: {{ $child->birth_weight }} kg)</span>
                        @endif
                    </div>
                </div>

                <!-- Kartu Tinggi Badan & Status Stunting -->
                <div class="p-4 rounded-xl border {{ $latestMeasurement->badge_class }} space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-bold uppercase tracking-wider opacity-75">Tinggi / Panjang Badan</span>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-white/70 border border-current/20">
                            {{ $latestMeasurement->stunting_status_label }}
                        </span>
                    </div>

                    <div class="flex items-baseline space-x-2">
                        <span class="text-2xl sm:text-3xl font-extrabold font-mono tracking-tight">{{ number_format($latestMeasurement->height, 1) }}</span>
                        <span class="text-sm font-semibold opacity-75">cm</span>
                    </div>

                    <div class="pt-2 border-t border-current/15 text-xs opacity-90 flex flex-wrap items-center justify-between gap-1.5">
                        <span class="flex items-center space-x-1.5">
                            <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0"></i>
                            <span>Status Gizi: <strong>{{ $latestMeasurement->wasting_status_label }}</strong></span>
                        </span>
                        <span class="text-[11px] opacity-75 font-mono">Lahir: {{ $child->birth_height }} cm</span>
                    </div>
                </div>

            </div>

            <!-- Pesan Panduan Posyandu untuk Bunda -->
            <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-200 text-xs text-slate-700 leading-relaxed flex items-start space-x-3">
                <i data-lucide="info" class="w-4 h-4 text-slate-500 shrink-0 mt-0.5"></i>
                <div>
                    @if($latestMeasurement->stunting_status === 'severely_stunted' || $latestMeasurement->stunting_status === 'stunted' || $latestMeasurement->is_weight_stagnant)
                        <strong class="text-slate-900 block font-semibold mb-0.5">Catatan Bidan Posyandu untuk Bunda:</strong>
                        <span>Pertumbuhan si kecil membutuhkan asupan protein hewani tambahan (kombinasi telur, hati ayam, atau ikan kembung) untuk memacu kenaikan berat badan. Yuk konsultasikan dengan kader Posyandu saat jadwal penimbangan berikutnya.</span>
                    @else
                        <strong class="text-slate-900 block font-semibold mb-0.5">Catatan Bidan Posyandu untuk Bunda:</strong>
                        <span>Pertumbuhan si kecil berada pada kurva ideal anak sehat. Pertahankan pola makan gizi seimbang dengan porsi dan variasi pangan lokal setiap hari ya Bunda!</span>
                    @endif
                </div>
            </div>
        @else
            <div class="p-6 text-center text-xs text-slate-400 space-y-1">
                <i data-lucide="scale" class="w-6 h-6 mx-auto text-slate-300"></i>
                <p class="font-medium text-slate-600">Belum Ada Catatan Penimbangan</p>
                <p class="text-[11px]">Bawa si kecil ke Posyandu untuk melakukan penimbangan dan pengukuran pertama.</p>
            </div>
        @endif
    </div>

    <!-- Portal Tab Navigation -->
    <div class="border-b border-slate-200">
        <nav class="flex overflow-x-auto no-scrollbar space-x-2 sm:space-x-4">
            <button type="button" @click="setTab('kms')"
                    :class="activeTab === 'kms' 
                        ? 'border-lime-600 text-lime-800 bg-lime-50/70 border-b-2 font-bold' 
                        : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300 font-medium'"
                    class="py-2.5 px-3 sm:px-4 rounded-t-lg transition-colors flex items-center space-x-2 text-xs sm:text-sm whitespace-nowrap shrink-0 cursor-pointer">
                <i data-lucide="line-chart" class="w-4 h-4 shrink-0"></i>
                <span>Grafik Pertumbuhan KMS</span>
            </button>
            <button type="button" @click="setTab('imunisasi')"
                    :class="activeTab === 'imunisasi' 
                        ? 'border-sky-600 text-sky-800 bg-sky-50/70 border-b-2 font-bold' 
                        : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300 font-medium'"
                    class="py-2.5 px-3 sm:px-4 rounded-t-lg transition-colors flex items-center space-x-2 text-xs sm:text-sm whitespace-nowrap shrink-0 cursor-pointer">
                <i data-lucide="shield-plus" class="w-4 h-4 shrink-0"></i>
                <span>Buku Imunisasi &amp; Vitamin A</span>
                <span class="px-2 py-0.5 text-[10px] font-mono rounded-full bg-sky-100 text-sky-800 font-semibold border border-sky-200">
                    {{ $child->immunizationRecords->count() }}
                </span>
            </button>
        </nav>
    </div>

    <!-- Tab 1: Grafik Pertumbuhan KMS & Edukasi Nutrisi -->
    <div x-show="activeTab === 'kms'" class="space-y-6">
        <!-- Digital KMS Growth Chart (Accordion / Collapsible WHO Standard) -->
        <div class="bg-white border border-slate-200 rounded-xl shadow-xs overflow-hidden">
            <!-- Accordion Header Button -->
            <button type="button" @click="toggleKmsChart()"
                    class="w-full p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-left hover:bg-slate-50/80 transition cursor-pointer">
                <div class="flex items-start sm:items-center space-x-3.5 min-w-0">
                    <div class="w-10 h-10 rounded-lg bg-lime-100 text-lime-800 flex items-center justify-center shrink-0">
                        <i data-lucide="line-chart" class="w-5 h-5 text-lime-700"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                            <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Grafik Digital Balita</h2>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5">Kurva Pertumbuhan Standar Antropometri WHO 2006 (Kemenkes RI)</p>
                    </div>
                </div>
                <div class="flex items-center justify-center space-x-2 text-xs font-bold text-lime-800 shrink-0 bg-lime-50 hover:bg-lime-100/80 px-3 py-1.5 rounded-lg border border-lime-200 transition self-start sm:self-auto">
                    <span x-text="showKmsChart ? 'Sembunyikan Kurva' : 'Buka Kurva'">Buka Kurva</span>
                    <i data-lucide="chevron-down" class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': showKmsChart }"></i>
                </div>
            </button>

            <!-- Accordion Body -->
            <div x-show="showKmsChart" x-cloak class="p-4 sm:p-5 border-t border-slate-100 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <p class="text-xs text-slate-500">
                        Pilih jenis kurva antropometri untuk melihat perbandingan dengan standar median WHO:
                    </p>
                    <!-- Toggle TB/U vs BB/U -->
                    <div class="grid grid-cols-2 sm:inline-flex rounded-lg p-1 bg-slate-100 border border-slate-200 text-xs font-medium w-full sm:w-auto">
                        <button type="button" @click="switchChart('tb_u')"
                                :class="chartType === 'tb_u' ? 'bg-white text-slate-900 shadow-xs font-bold' : 'text-slate-600 hover:text-slate-900'"
                                class="px-3 py-1.5 rounded-md transition cursor-pointer text-center">
                            Tinggi Badan (TB/U)
                        </button>
                        <button type="button" @click="switchChart('bb_u')"
                                :class="chartType === 'bb_u' ? 'bg-white text-slate-900 shadow-xs font-bold' : 'text-slate-600 hover:text-slate-900'"
                                class="px-3 py-1.5 rounded-md transition cursor-pointer text-center">
                            Berat Badan (BB/U)
                        </button>
                    </div>
                </div>

                <div class="relative w-full h-[280px] sm:h-[380px]">
                    <canvas id="parentKmsCanvas"></canvas>
                </div>

                <div class="p-3 bg-slate-50 rounded-lg border border-slate-200 text-[11px] text-slate-600 leading-relaxed flex items-start space-x-2">
                    <i data-lucide="info" class="w-4 h-4 text-slate-400 shrink-0 mt-0.5"></i>
                    <span><strong>Cara Membaca KMS:</strong> Titik pertumbuhan balita (lingkaran hijau gelap) idealnya berada di sekitar garis hijau tengah (Median 0 SD). Bila berada di bawah garis kuning (-2 SD), ananda disarankan berkonsultasi lebih lanjut dengan kader atau bidan Posyandu.</span>
                </div>
            </div>
        </div>

        <!-- AI Meal Recommendation Info Banner -->
        <div class="bg-gradient-to-br from-lime-50/90 via-white to-emerald-50/90 border border-lime-200 rounded-xl p-5 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start space-x-3.5">
                <div class="w-10 h-10 rounded-lg bg-lime-600 text-white flex items-center justify-center shrink-0 shadow-xs">
                    <i data-lucide="utensils" class="w-5 h-5"></i>
                </div>
                <div class="space-y-1">
                    <div class="flex items-center space-x-2">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900">Rekomendasi Menu Gizi &amp; MPASI Seimbang</h3>
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed max-w-xl">
                        Bingung mengolah menu makan si kecil hari ini? Racik menu harian bergizi tinggi dari bahan pangan lokal (kombinasi telur, ikan kembung, sayur) yang disesuaikan dengan anggaran belanja harian keluarga.
                    </p>
                </div>
            </div>
            <div class="shrink-0">
                <a href="{{ route('parent.menu-gizi', $child->public_token) }}"
                   class="w-full sm:w-auto inline-flex items-center justify-center space-x-2 px-4 py-2.5 rounded-lg bg-lime-700 hover:bg-lime-800 text-white text-xs font-bold transition shadow-xs">
                    <i data-lucide="sparkles" class="w-4 h-4"></i>
                    <span>Racik Menu Makan Hari Ini</span>
                </a>
            </div>
        </div>

        <!-- Educational Videos Banner for Parents -->
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs space-y-3.5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-start space-x-3.5">
                    <div class="w-10 h-10 rounded-lg bg-slate-900 text-white flex items-center justify-center shrink-0 shadow-xs">
                        <i data-lucide="video" class="w-5 h-5"></i>
                    </div>
                    <div class="space-y-0.5">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900">Tumbuh Academy — Panduan Gizi &amp; Parenting</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">Pelajari cara memasak MPASI lokal kaya protein hewani, panduan ASI eksklusif, sanitasi PHBS, dan ikuti kuis pemahaman mandiri.</p>
                    </div>
                </div>
                <div class="shrink-0">
                    <a href="{{ route('edukasi.index') }}"
                       class="inline-flex items-center space-x-1.5 px-4 py-2.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition shadow-xs">
                        <i data-lucide="play-circle" class="w-4 h-4"></i>
                        <span>Buka Modul</span>
                    </a>
                </div>
            </div>

            <!-- Quick Search Bar from Parent Portal -->
            <form action="{{ route('edukasi.index') }}" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 pt-2 border-t border-slate-100">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="search" class="w-3.5 h-3.5"></i>
                    </div>
                    <input type="text" name="search" placeholder="Cari materi edukasi (contoh: MPASI, telur, ASI, sanitasi)..."
                           class="w-full pl-9 pr-4 py-2 text-xs rounded-lg border border-slate-200 bg-slate-50 text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:bg-white focus:border-transparent">
                </div>
                <button type="submit" class="px-3.5 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold transition shrink-0 cursor-pointer">
                    Cari Modul
                </button>
            </form>
        </div>
    </div>

    <!-- Tab 2: Buku Imunisasi & Vitamin A -->
    <div x-show="activeTab === 'imunisasi'" class="space-y-6" x-cloak>
        <!-- Child Immunization History Card for Parents -->
        <div class="bg-white border border-slate-200 rounded-lg p-4 sm:p-5 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 border-b border-slate-100 pb-3">
                <div class="flex items-center space-x-2.5">
                    <div class="w-8 h-8 rounded-md bg-sky-100 text-sky-700 flex items-center justify-center font-bold shrink-0">
                        <i data-lucide="shield-plus" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Buku Imunisasi & Vitamin A Ananda</h2>
                        <p class="text-xs text-slate-500">Catatan resmi imunisasi dasar dan suplementasi yang diberikan oleh Posyandu/Puskesmas.</p>
                    </div>
                </div>
                <span class="text-xs font-mono px-2 py-0.5 rounded bg-sky-50 text-sky-800 font-semibold border border-sky-200 self-start sm:self-auto shrink-0">
                    {{ $child->immunizationRecords->count() }} Vaksin/Dosis
                </span>
            </div>

            @if($child->immunizationRecords->isEmpty())
                <div class="p-8 text-center text-slate-400 text-xs">
                    <i data-lucide="clipboard" class="w-8 h-8 mx-auto text-slate-300 mb-2"></i>
                    <p class="font-medium text-slate-600 text-sm">Belum Ada Riwayat Imunisasi Tercatat</p>
                    <p class="text-xs text-slate-400 mt-1">Bawa buku KIA saat Posyandu untuk didata oleh kader.</p>
                </div>
            @else
                <!-- Mobile Card List -->
                <div class="md:hidden divide-y divide-slate-100 -mx-4 px-4">
                    @foreach($child->immunizationRecords as $im)
                        <div class="py-3 space-y-2 text-xs">
                            <div class="flex items-start justify-between gap-2">
                                <div class="font-semibold text-slate-900">{{ $im->vaccine_name }}</div>
                                <span class="inline-flex items-center space-x-1 text-emerald-700 text-[11px] font-semibold shrink-0">
                                    <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                                    <span>Lengkap</span>
                                </span>
                            </div>
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="inline-block px-2 py-0.5 rounded text-[10px] font-medium border {{ $im->category_badge_class }}">
                                    {{ $im->category_label }}
                                </span>
                                <span class="font-mono text-[11px] text-slate-600">
                                    {{ $im->administered_date->translatedFormat('d F Y') }}
                                </span>
                            </div>
                            @if($im->notes)
                                <div class="text-[11px] text-slate-500">{{ $im->notes }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <!-- Desktop Table -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                <th class="py-2.5 px-3">Jenis Imunisasi / Suplemen</th>
                                <th class="py-2.5 px-3">Kategori</th>
                                <th class="py-2.5 px-3">Tanggal Diberikan</th>
                                <th class="py-2.5 px-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($child->immunizationRecords as $im)
                                <tr class="hover:bg-slate-50/50">
                                    <td class="py-2.5 px-3 font-semibold text-slate-900">
                                        {{ $im->vaccine_name }}
                                        @if($im->notes)
                                            <div class="text-[10px] text-slate-400 font-normal">{{ $im->notes }}</div>
                                        @endif
                                    </td>
                                    <td class="py-2.5 px-3">
                                        <span class="inline-block px-2 py-0.5 rounded text-[10px] font-medium border {{ $im->category_badge_class }}">
                                            {{ $im->category_label }}
                                        </span>
                                    </td>
                                    <td class="py-2.5 px-3 font-mono text-slate-700">
                                        {{ $im->administered_date->translatedFormat('d F Y') }}
                                    </td>
                                    <td class="py-2.5 px-3">
                                        <span class="inline-flex items-center space-x-1 text-emerald-700 text-xs font-semibold">
                                            <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                                            <span>Lengkap</span>
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <!-- Info Box for Parents about Immunization Schedule -->
            <div class="p-3.5 bg-sky-50/60 rounded-md border border-sky-100 text-xs text-slate-600 flex items-start space-x-3">
                <i data-lucide="info" class="w-4 h-4 text-sky-600 shrink-0 mt-0.5"></i>
                <div class="space-y-0.5">
                    <p class="font-semibold text-sky-900">Pentingnya Kelengkapan Imunisasi Rutin</p>
                    <p class="text-[11px] text-slate-600 leading-relaxed">
                        Imunisasi dasar lengkap dan suplementasi Vitamin A (Februari &amp; Agustus) melindungi daya tahan tubuh balita, mencegah infeksi berulang, dan mendukung penyerapan nutrisi optimal guna mencegah stunting.
                    </p>
                </div>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
    function parentKms() {
        return {
            activeTab: window.location.hash === '#imunisasi' ? 'imunisasi' : 'kms',
            showKmsChart: false,
            chartType: 'tb_u',
            chartInstance: null,

            tbCurves: @json($tbuCurves),
            bbCurves: @json($bbuCurves),
            childHeightData: @json($childHeightPoints),
            childWeightData: @json($childWeightPoints),

            init() {
                if (window.location.hash === '#imunisasi') {
                    this.activeTab = 'imunisasi';
                }
                if (this.showKmsChart) {
                    this.renderChart();
                }
                if (window.lucide && window.lucide.createIcons) {
                    window.lucide.createIcons();
                }
            },

            toggleKmsChart() {
                this.showKmsChart = !this.showKmsChart;
                if (this.showKmsChart) {
                    this.$nextTick(() => {
                        if (!this.chartInstance) {
                            this.renderChart();
                        } else {
                            this.chartInstance.resize();
                        }
                        if (window.lucide && window.lucide.createIcons) {
                            window.lucide.createIcons();
                        }
                    });
                }
            },

            setTab(tab) {
                this.activeTab = tab;
                if (tab === 'kms' && this.showKmsChart) {
                    this.$nextTick(() => {
                        if (this.chartInstance) {
                            this.chartInstance.resize();
                        } else {
                            this.renderChart();
                        }
                    });
                }
                this.$nextTick(() => {
                    if (window.lucide && window.lucide.createIcons) {
                        window.lucide.createIcons();
                    }
                });
            },

            switchChart(type) {
                this.chartType = type;
                this.renderChart();
            },

            renderChart() {
                const ctx = document.getElementById('parentKmsCanvas');
                if (!ctx) return;

                if (this.chartInstance) {
                    this.chartInstance.destroy();
                }

                const isTb = this.chartType === 'tb_u';
                const ref = isTb ? this.tbCurves : this.bbCurves;
                const childData = isTb ? this.childHeightData : this.childWeightData;
                const unit = isTb ? 'cm' : 'kg';
                const yLabel = isTb ? 'Tinggi Badan (cm)' : 'Berat Badan (kg)';

                this.chartInstance = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: ref.labels,
                        datasets: [
                            {
                                label: '+2 SD (Batas Atas)',
                                data: ref.plus2SD,
                                borderColor: '#94a3b8',
                                borderWidth: 1.5,
                                borderDash: [4, 4],
                                pointRadius: 0,
                                fill: false,
                                tension: 0.3
                            },
                            {
                                label: 'Median 0 SD (Ideal)',
                                data: ref.median,
                                borderColor: '#16A34A',
                                borderWidth: 2,
                                pointRadius: 0,
                                fill: false,
                                tension: 0.3
                            },
                            {
                                label: '-2 SD (Waspada Stunting)',
                                data: ref.minus2SD,
                                borderColor: '#D97706',
                                borderWidth: 1.5,
                                borderDash: [4, 4],
                                pointRadius: 0,
                                fill: false,
                                tension: 0.3
                            },
                            {
                                label: '-3 SD (Bahaya)',
                                data: ref.minus3SD,
                                borderColor: '#DC2626',
                                borderWidth: 1.5,
                                borderDash: [4, 4],
                                pointRadius: 0,
                                fill: false,
                                tension: 0.3
                            },
                            {
                                label: 'Pertumbuhan {{ $child->full_name }}',
                                data: childData,
                                borderColor: '#0F172A',
                                borderWidth: 2.5,
                                pointBackgroundColor: '#65A30D',
                                pointBorderColor: '#0F172A',
                                pointBorderWidth: 2,
                                pointRadius: 5,
                                pointHoverRadius: 7,
                                spanGaps: true,
                                fill: false,
                                tension: 0.2
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            mode: 'index',
                            intersect: false,
                        },
                        scales: {
                            x: {
                                title: { display: true, text: 'Usia (Bulan)', font: { size: 11, family: 'Roboto' } },
                                grid: { color: '#f1f5f9' }
                            },
                            y: {
                                title: { display: true, text: yLabel, font: { size: 11, family: 'Roboto' } },
                                grid: { color: '#f1f5f9' }
                            }
                        }
                    }
                });
            }
        }
    }
</script>
@endpush
@endsection
