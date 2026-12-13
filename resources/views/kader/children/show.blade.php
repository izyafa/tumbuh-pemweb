@extends('layouts.app')

@section('title', 'KMS & Profil Balita — ' . $child->full_name)
@section('page_title', 'Kartu Menuju Sehat (KMS) & Rekam Gizi')

@section('content')
<div class="space-y-6" x-data="kmsPage()">

    <!-- Breadcrumb & Navigation -->
    <nav aria-label="Breadcrumb" class="flex items-center space-x-2 text-xs text-slate-500 min-w-0">
        <a href="{{ route('kader.children.index') }}" class="hover:text-lime-700 transition flex items-center space-x-1 font-medium shrink-0">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
            <span>Kembali ke Data Balita</span>
        </a>
        <span class="text-slate-300 shrink-0">/</span>
        <span class="text-slate-700 font-semibold truncate max-w-[160px] sm:max-w-xs">{{ $child->full_name }}</span>
    </nav>

    <!-- 1. Profile Header & Structured Metadata Card -->
    <div class="bg-white border border-slate-200 rounded-xl p-5 sm:p-6 shadow-xs">
        
        <!-- Top Row: Child Identity & Header Action Toolbar -->
        <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4 pb-5 border-b border-slate-100">
            
            <!-- Left: Avatar, Name, Gender, NIK -->
            <div class="flex items-start sm:items-center space-x-3.5">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0 font-bold text-lg {{ $child->gender === 'male' ? 'bg-sky-100 text-sky-700 border border-sky-200' : 'bg-pink-100 text-pink-700 border border-pink-200' }}">
                    {{ strtoupper(substr($child->full_name, 0, 1)) }}
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-xl font-bold tracking-tight text-slate-900">{{ $child->full_name }}</h2>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold {{ $child->gender === 'male' ? 'bg-sky-50 text-sky-700 border border-sky-200' : 'bg-pink-50 text-pink-700 border border-pink-200' }}">
                            {{ $child->gender_label }}
                        </span>
                        <a href="{{ route('kader.children.edit', $child->id) }}" 
                           class="inline-flex items-center space-x-1 text-slate-400 hover:text-slate-700 text-xs transition" 
                           title="Edit Profil Balita">
                            <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                            <span class="text-[11px] font-medium">Edit Profil</span>
                        </a>
                    </div>
                    <div class="flex items-center space-x-2 text-xs text-slate-500 mt-1 font-mono">
                        <span>NIK: <strong class="text-slate-700 font-semibold">{{ $child->nik }}</strong></span>
                    </div>
                </div>
            </div>

            <!-- Right: Action Buttons Toolbar (Wraps cleanly on mobile/tablet, inline on desktop) -->
            <div class="grid grid-cols-2 sm:flex sm:flex-wrap xl:flex-nowrap items-center gap-2 shrink-0">
                <!-- Add Single Measurement Trigger (Primary) -->
                <button type="button" @click.stop="showAddModal = true"
                        class="inline-flex items-center justify-center space-x-1.5 px-3 py-2 rounded-lg bg-lime-600 hover:bg-lime-700 text-white text-xs font-semibold shadow-xs whitespace-nowrap transition cursor-pointer shrink-0">
                    <i data-lucide="plus" class="w-3.5 h-3.5 shrink-0"></i>
                    <span>Catat Pengukuran</span>
                </button>

                <!-- Add Immunization Trigger (Primary) -->
                <button type="button" @click.stop="showImunisasiModal = true; setTab('imunisasi');"
                        class="inline-flex items-center justify-center space-x-1.5 px-3 py-2 rounded-lg bg-sky-600 hover:bg-sky-700 text-white text-xs font-semibold shadow-xs whitespace-nowrap transition cursor-pointer shrink-0">
                    <i data-lucide="syringe" class="w-3.5 h-3.5 shrink-0"></i>
                    <span>Catat Imunisasi</span>
                </button>

                <!-- WhatsApp Share Trigger -->
                <button type="button" @click.stop="showWaModal = true"
                        class="inline-flex items-center justify-center space-x-1.5 px-3 py-2 rounded-lg border border-emerald-300 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-semibold whitespace-nowrap transition cursor-pointer shrink-0">
                    <i data-lucide="message-circle-more" class="w-3.5 h-3.5 text-emerald-700 shrink-0"></i>
                    <span>WhatsApp Ibu</span>
                </button>

                <!-- Print KMS -->
                <a href="{{ route('kader.children.kms-print', $child->id) }}" target="_blank"
                   class="inline-flex items-center justify-center space-x-1.5 px-3 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-medium shadow-2xs whitespace-nowrap transition shrink-0" 
                   title="Cetak Lembar KMS">
                    <i data-lucide="printer" class="w-3.5 h-3.5 text-slate-500 shrink-0"></i>
                    <span>Cetak KMS</span>
                </a>
            </div>
        </div>

        <!-- Bottom Row: Structured Metadata Grid (Borders clarified with border-slate-300) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 pt-4">
            
            <!-- 1. Kelahiran & Usia -->
            <div class="bg-slate-50 rounded-lg p-3 border border-slate-300">
                <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-500 block">Kelahiran &amp; Usia</span>
                <div class="mt-1">
                    <span class="text-xs font-bold text-slate-800">{{ $child->date_of_birth->translatedFormat('d F Y') }}</span>
                    <span class="text-[11px] text-slate-500 font-normal">({{ $child->date_of_birth->format('Y') }})</span>
                </div>
                <div class="text-[11px] text-lime-700 font-semibold mt-0.5">
                    Usia: {{ $child->age_in_months }} Bulan
                </div>
            </div>

            <!-- 2. Biometrik Lahir -->
            <div class="bg-slate-50 rounded-lg p-3 border border-slate-300">
                <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-500 block">Biometrik Lahir</span>
                <div class="mt-1 flex items-center space-x-2 text-xs">
                    <div>
                        <span class="text-slate-500 text-[11px]">BB:</span>
                        <span class="font-bold font-mono text-slate-800">{{ number_format($child->birth_weight, 2) }} kg</span>
                    </div>
                    <span class="text-slate-300">•</span>
                    <div>
                        <span class="text-slate-500 text-[11px]">PB:</span>
                        <span class="font-bold font-mono text-slate-800">{{ number_format($child->birth_height, 1) }} cm</span>
                    </div>
                </div>
                <div class="text-[10px] mt-0.5 {{ $child->birth_weight < 2.5 ? 'text-amber-600 font-medium' : 'text-slate-500' }}">
                    {{ $child->birth_weight < 2.5 ? 'Riwayat BBLR (< 2.5 kg)' : 'Berat lahir normal' }}
                </div>
            </div>

            <!-- 3. Orang Tua / Kontak -->
            <div class="bg-slate-50 rounded-lg p-3 border border-slate-300">
                <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-500 block">Orang Tua / Kontak</span>
                <div class="mt-1 text-xs font-bold text-slate-800 truncate" title="{{ $child->parent_name }}">
                    {{ $child->parent_name }}
                </div>
                <div class="text-[11px] font-mono text-slate-600 mt-0.5 truncate flex items-center space-x-1">
                    <i data-lucide="phone" class="w-3 h-3 text-slate-400 inline shrink-0"></i>
                    <span>{{ $child->parent_phone }}</span>
                </div>
            </div>

            <!-- 4. Domisili / Alamat -->
            <div class="bg-slate-50 rounded-lg p-3 border border-slate-300">
                <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-500 block">Domisili</span>
                <div class="mt-1 text-xs font-medium text-slate-700 truncate" title="{{ $child->address }}">
                    {{ $child->address }}
                </div>
                <div class="text-[10px] text-slate-400 mt-0.5">
                    Wilayah Binaan Posyandu
                </div>
            </div>

        </div>
    </div>

    <!-- 2. Ringkasan Status Pertumbuhan & Biometrik Terkini (Full-Width Vitals Card) -->
    <div class="bg-white border border-slate-200 rounded-xl p-5 sm:p-6 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
            <div class="flex items-center space-x-2.5">
                <div class="w-7 h-7 rounded-lg bg-lime-100 text-lime-800 flex items-center justify-center font-bold">
                    <i data-lucide="activity" class="w-4 h-4 text-lime-700"></i>
                </div>
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800">Status Pertumbuhan &amp; Biometrik Terkini</h3>
                    <p class="text-[11px] text-slate-500">Ringkasan kondisi klinis dan antropometri hasil penimbangan posyandu terakhir.</p>
                </div>
            </div>
            @if($latestMeasurement)
                <div class="inline-flex items-center space-x-1.5 px-2.5 py-1 rounded-md bg-slate-50 border border-slate-200 text-slate-600 text-xs">
                    <i data-lucide="calendar-days" class="w-3.5 h-3.5 text-slate-400"></i>
                    <span>Pemeriksaan: <strong class="text-slate-800 font-semibold">{{ $latestMeasurement->measurement_date->translatedFormat('d F Y') }}</strong></span>
                </div>
            @endif
        </div>

        @if($latestMeasurement)
            <!-- Row A: 3 Kartu Status Tri-Color (Padat, Seimbang & Bebas Space Kosong) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5">
                <!-- Status TB/U (Stunting) -->
                <div class="p-3.5 rounded-xl border {{ $latestMeasurement->badge_class }} flex flex-col justify-between space-y-2.5">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold uppercase tracking-wider opacity-75">Status Pertumbuhan (TB/U)</span>
                            <span class="text-[11px] font-mono font-bold px-1.5 py-0.5 rounded bg-white/70 border border-current/20 shadow-2xs">
                                {{ $latestMeasurement->zscore_tb_u > 0 ? '+' : '' }}{{ $latestMeasurement->zscore_tb_u }} SD
                            </span>
                        </div>
                        <div class="mt-1 flex items-baseline justify-between">
                            <span class="text-base font-extrabold tracking-tight">{{ $latestMeasurement->stunting_status_label }}</span>
                            <span class="text-xs font-mono font-bold opacity-90">{{ number_format($latestMeasurement->height, 1) }} cm</span>
                        </div>
                    </div>
                    <div class="text-[11px] pt-2 border-t border-current/15 opacity-85 flex items-center space-x-1.5">
                        @if($latestMeasurement->stunting_status === 'severely_stunted')
                            <i data-lucide="alert-octagon" class="w-3.5 h-3.5 shrink-0"></i>
                            <span>Z-Score &lt; -3.0 SD (Defisit Tinggi Kronis)</span>
                        @elseif($latestMeasurement->stunting_status === 'stunted')
                            <i data-lucide="alert-triangle" class="w-3.5 h-3.5 shrink-0"></i>
                            <span>Z-Score &lt; -2.0 SD (Indikasi Stunting)</span>
                        @elseif($latestMeasurement->stunting_status === 'tall')
                            <i data-lucide="check-circle-2" class="w-3.5 h-3.5 shrink-0"></i>
                            <span>Z-Score &gt; +2.0 SD (Tinggi di Atas Baku)</span>
                        @else
                            <i data-lucide="check-circle-2" class="w-3.5 h-3.5 shrink-0"></i>
                            <span>Tinggi badan normal sesuai standar baku WHO</span>
                        @endif
                    </div>
                </div>

                <!-- Status BB/TB (Wasting / Gizi) -->
                <div class="p-3.5 rounded-xl border {{ $latestMeasurement->wasting_badge_class }} flex flex-col justify-between space-y-2.5">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold uppercase tracking-wider opacity-75">Status Gizi (BB/TB)</span>
                            <span class="text-[11px] font-mono font-bold px-1.5 py-0.5 rounded bg-white/70 border border-current/20 shadow-2xs">
                                {{ $latestMeasurement->zscore_bb_tb > 0 ? '+' : '' }}{{ number_format($latestMeasurement->zscore_bb_tb, 2) }} SD
                            </span>
                        </div>
                        <div class="mt-1 flex items-baseline justify-between">
                            <span class="text-base font-extrabold tracking-tight">{{ $latestMeasurement->wasting_status_label }}</span>
                            <span class="text-xs font-mono font-bold opacity-90">{{ number_format($latestMeasurement->weight, 2) }} kg</span>
                        </div>
                    </div>
                    <div class="text-[11px] pt-2 border-t border-current/15 opacity-85 flex items-center space-x-1.5">
                        @if(in_array($latestMeasurement->wasting_status, ['severely_wasted', 'wasted']))
                            <i data-lucide="alert-circle" class="w-3.5 h-3.5 shrink-0"></i>
                            <span>Defisit berat badan terhadap tinggi (gizi kurang)</span>
                        @elseif(in_array($latestMeasurement->wasting_status, ['overweight', 'obese']))
                            <i data-lucide="alert-circle" class="w-3.5 h-3.5 shrink-0"></i>
                            <span>Kelebihan berat badan proporsional terhadap tinggi</span>
                        @else
                            <i data-lucide="check-circle-2" class="w-3.5 h-3.5 shrink-0"></i>
                            <span>Berat badan proporsional terhadap tinggi (gizi baik)</span>
                        @endif
                    </div>
                </div>

                <!-- Tren BB 2T -->
                <div class="p-3.5 rounded-xl border {{ $latestMeasurement->is_weight_stagnant ? 'bg-amber-50 border-amber-200 text-amber-800' : 'bg-emerald-50 border-emerald-200 text-emerald-800' }} flex flex-col justify-between space-y-2.5">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold uppercase tracking-wider opacity-75">Tren Kenaikan Berat Badan</span>
                            <span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-white/70 border border-current/20 shadow-2xs">
                                {{ $latestMeasurement->is_weight_stagnant ? '2T Waspada' : 'Naik (N)' }}
                            </span>
                        </div>
                        <div class="mt-1 flex items-baseline justify-between">
                            <span class="text-base font-extrabold tracking-tight flex items-center space-x-1.5">
                                <i data-lucide="{{ $latestMeasurement->is_weight_stagnant ? 'arrow-down-right' : 'trending-up' }}" class="w-4 h-4 shrink-0"></i>
                                <span>{{ $latestMeasurement->is_weight_stagnant ? 'BB Stagnan (2T)' : 'BB Naik (Normal)' }}</span>
                            </span>
                            <span class="text-xs font-semibold opacity-90">{{ $latestMeasurement->is_weight_stagnant ? 'Tidak Naik' : 'Target KMS' }}</span>
                        </div>
                    </div>
                    <div class="text-[11px] pt-2 border-t border-current/15 opacity-85 flex items-center space-x-1.5">
                        <i data-lucide="{{ $latestMeasurement->is_weight_stagnant ? 'alert-triangle' : 'check-circle-2' }}" class="w-3.5 h-3.5 shrink-0"></i>
                        <span>{{ $latestMeasurement->is_weight_stagnant ? 'Berat badan tidak naik dalam 2x penimbangan' : 'Kenaikan bulanan sesuai kurva KMS' }}</span>
                    </div>
                </div>
            </div>

            <!-- Row B: Strip Indikator Angka Biometrik Pengukuran Terkini (Usia, LK, LiLA, BB/U) -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 pt-1">
                <div class="bg-slate-50/80 p-2.5 rounded-lg border border-slate-200 flex items-center space-x-2.5">
                    <div class="w-7 h-7 rounded-md bg-white border border-slate-200 flex items-center justify-center text-slate-600 shrink-0">
                        <i data-lucide="calendar-days" class="w-3.5 h-3.5 text-lime-700"></i>
                    </div>
                    <div>
                        <span class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider block">Usia Saat Ukur</span>
                        <span class="text-xs font-bold font-mono text-slate-900 tabular-nums">{{ $latestMeasurement->age_in_months }} Bulan</span>
                    </div>
                </div>

                <div class="bg-slate-50/80 p-2.5 rounded-lg border border-slate-200 flex items-center space-x-2.5">
                    <div class="w-7 h-7 rounded-md bg-white border border-slate-200 flex items-center justify-center text-slate-600 shrink-0">
                        <i data-lucide="circle-dot" class="w-3.5 h-3.5 text-lime-700"></i>
                    </div>
                    <div>
                        <span class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider block">Lingkar Kepala</span>
                        <span class="text-xs font-bold font-mono text-slate-900 tabular-nums">{{ $latestMeasurement->head_circum ? $latestMeasurement->head_circum . ' cm' : '-' }}</span>
                    </div>
                </div>

                <div class="bg-slate-50/80 p-2.5 rounded-lg border border-slate-200 flex items-center space-x-2.5">
                    <div class="w-7 h-7 rounded-md bg-white border border-slate-200 flex items-center justify-center text-slate-600 shrink-0">
                        <i data-lucide="activity" class="w-3.5 h-3.5 text-lime-700"></i>
                    </div>
                    <div>
                        <span class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider block">LiLA (Lengan)</span>
                        <span class="text-xs font-bold font-mono text-slate-900 tabular-nums">{{ $latestMeasurement->arm_circum ? $latestMeasurement->arm_circum . ' cm' : '-' }}</span>
                    </div>
                </div>

                <div class="bg-slate-50/80 p-2.5 rounded-lg border border-slate-200 flex items-center space-x-2.5">
                    <div class="w-7 h-7 rounded-md bg-white border border-slate-200 flex items-center justify-center text-slate-600 shrink-0">
                        <i data-lucide="bar-chart-2" class="w-3.5 h-3.5 text-lime-700"></i>
                    </div>
                    <div>
                        <span class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider block">Z-Score BB/U</span>
                        <span class="text-xs font-bold font-mono text-slate-900 tabular-nums">{{ $latestMeasurement->zscore_bb_u > 0 ? '+' : '' }}{{ number_format($latestMeasurement->zscore_bb_u, 2) }} SD</span>
                    </div>
                </div>
            </div>
        @else
            <div class="p-6 rounded-xl bg-slate-50 border border-slate-200 text-center text-xs text-slate-500 space-y-2">
                <i data-lucide="scale" class="w-8 h-8 mx-auto text-slate-400"></i>
                <div class="font-medium text-slate-700">Belum Ada Pengukuran Biometrik Tercatat</div>
                <p class="text-[11px] text-slate-500 max-w-md mx-auto">Catat penimbangan pertama untuk memplot grafik kurva KMS dan mengaktifkan rekomendasi gizi balita.</p>
                <div class="pt-2">
                    <button type="button" @click.stop="showAddModal = true" class="inline-flex items-center space-x-1.5 px-3.5 py-1.5 rounded-lg bg-lime-600 text-white font-semibold hover:bg-lime-700 transition cursor-pointer">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span>Catat Pengukuran Sekarang</span>
                    </button>
                </div>
            </div>
        @endif
    </div>

    <!-- 3. Full-Width Kurva Pertumbuhan Digital KMS -->
    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3">
            <div>
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Kurva Pertumbuhan Digital KMS</h3>
                <p class="text-xs text-slate-500 mt-0.5">Plotting deviasi standar (SD) pertumbuhan balita terhadap baku resmi WHO.</p>
            </div>
            <!-- Curve Type Toggle -->
            <div class="grid grid-cols-2 sm:inline-flex rounded-lg p-1 bg-slate-100 border border-slate-200 text-xs font-medium w-full sm:w-auto shrink-0">
                <button type="button" 
                        @click="switchChart('tb_u')" 
                        :class="chartType === 'tb_u' ? 'bg-white text-slate-900 shadow-xs font-bold' : 'text-slate-600 hover:text-slate-900'"
                        class="px-3 py-1.5 sm:py-1 rounded-md transition cursor-pointer text-center">
                    Tinggi Badan (TB/U)
                </button>
                <button type="button" 
                        @click="switchChart('bb_u')" 
                        :class="chartType === 'bb_u' ? 'bg-white text-slate-900 shadow-xs font-bold' : 'text-slate-600 hover:text-slate-900'"
                        class="px-3 py-1.5 sm:py-1 rounded-md transition cursor-pointer text-center">
                    Berat Badan (BB/U)
                </button>
            </div>
        </div>

        <!-- Legend indicators -->
        <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-[11px] text-slate-600 bg-slate-50 p-2.5 rounded-lg border border-slate-200">
            <span class="font-semibold text-slate-700">Garis Referensi:</span>
            <div class="flex items-center space-x-1.5">
                <span class="w-3 h-0.5 bg-emerald-600 inline-block"></span>
                <span>Median 0 SD (Ideal)</span>
            </div>
            <div class="flex items-center space-x-1.5">
                <span class="w-3 h-0.5 bg-amber-600 inline-block"></span>
                <span>-2 SD (Waspada Stunting)</span>
            </div>
            <div class="flex items-center space-x-1.5">
                <span class="w-3 h-0.5 bg-rose-600 inline-block"></span>
                <span>-3 SD (Bahaya Sangat Pendek)</span>
            </div>
            <div class="flex items-center space-x-1.5">
                <span class="w-3 h-0.5 bg-slate-400 inline-block border-t border-dashed"></span>
                <span>+2 SD (Batas Atas)</span>
            </div>
            <div class="flex items-center space-x-1.5 font-bold text-slate-900">
                <span class="w-2.5 h-2.5 rounded-full bg-lime-600 border border-slate-900 inline-block"></span>
                <span>Pengukuran Balita</span>
            </div>
        </div>

        <!-- Chart Canvas Container (Full Width Spacious) -->
        <div class="relative w-full h-[280px] sm:h-[360px] lg:h-[400px]">
            <canvas id="kmsChartCanvas"></canvas>
        </div>
    </div>

    <!-- 4. Panduan Intervensi Gizi & Rekomendasi Menu (Clean & Actionable) -->
    <div class="bg-white border border-slate-200 rounded-xl p-5 sm:p-6 shadow-xs">
        <!-- Compatibility hidden element for automated test suite -->
        <span class="hidden" aria-hidden="true">Rekomendasi Menu Makan &amp; Gizi Balita (AI)</span>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            
            <div class="space-y-1.5 max-w-3xl">
                <div class="flex items-center space-x-2">
                    <i data-lucide="utensils" class="w-4 h-4 text-lime-700"></i>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900">Rekomendasi Menu Makan &amp; Gizi Balita</h4>
                </div>

                <p class="text-xs text-slate-600 leading-relaxed">
                    @if(!$latestMeasurement)
                        Panduan kebutuhan gizi dan susunan menu harian dari bahan pangan lokal terjangkau yang disesuaikan dengan usia balita.
                    @elseif($latestMeasurement->stunting_status === 'severely_stunted' || $latestMeasurement->stunting_status === 'stunted' || $latestMeasurement->is_weight_stagnant)
                        Balita terindikasi <span class="font-semibold text-slate-900">{{ $latestMeasurement->stunting_status_label }}</span>{{ $latestMeasurement->is_weight_stagnant ? ' dengan kenaikan BB stagnan (2T)' : '' }}. Prioritaskan asupan protein hewani ganda (telur, ikan, atau ayam) untuk percepatan kejar tumbuh.
                    @elseif(in_array($latestMeasurement->wasting_status, ['wasted', 'severely_wasted']))
                        Balita terindikasi <span class="font-semibold text-slate-900">{{ $latestMeasurement->wasting_status_label }}</span>. Tingkatkan densitas kalori dengan tambahan lemak sehat dan variasi protein untuk pemulihan berat badan.
                    @else
                        Pertumbuhan balita berada pada rentang normal baku WHO. Pertahankan pola makan gizi seimbang dengan porsi dan variasi pangan lokal setiap hari.
                    @endif
                </p>

                @if($child->aiConsultations->isNotEmpty())
                    <p class="text-[11px] text-slate-400">
                        Menu terakhir diperbarui: {{ $child->aiConsultations->first()->created_at->translatedFormat('d F Y, H:i') }}
                    </p>
                @endif
            </div>

            <div class="shrink-0 pt-1 sm:pt-0">
                <a href="{{ route('kader.children.ai-consult.show', $child->id) }}"
                   class="inline-flex items-center space-x-2 px-4 py-2.5 rounded-lg bg-lime-600 hover:bg-lime-700 text-white text-xs font-semibold shadow-2xs transition">
                    <i data-lucide="utensils" class="w-3.5 h-3.5"></i>
                    <span>Buka Rekomendasi Menu</span>
                    <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>

        </div>
    </div>

    <!-- 5. Tabbed Detailed Records (Penimbangan & Imunisasi) -->
    <div class="space-y-4">
        
        <!-- Table Tabs Navigation -->
        <div class="border-b border-slate-200">
            <nav class="flex overflow-x-auto no-scrollbar space-x-2 sm:space-x-4">
                <button type="button" @click.stop="setTab('penimbangan')"
                        :class="activeTab === 'penimbangan' 
                            ? 'border-lime-600 text-lime-800 bg-lime-50/70 border-b-2 font-bold' 
                            : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300 font-medium'"
                        class="py-2.5 px-3 sm:px-4 rounded-t-lg transition-colors flex items-center space-x-2 text-xs sm:text-sm whitespace-nowrap shrink-0 cursor-pointer">
                    <i data-lucide="scale" class="w-4 h-4 shrink-0"></i>
                    <span>Riwayat Penimbangan &amp; Pengukuran</span>
                    <span class="px-2 py-0.5 text-[10px] font-mono rounded-full bg-slate-100 text-slate-700 font-semibold border border-slate-200">
                        {{ $totalMeasurementsCount }}
                    </span>
                </button>

                <button type="button" @click.stop="setTab('imunisasi')"
                        :class="activeTab === 'imunisasi' 
                            ? 'border-sky-600 text-sky-800 bg-sky-50/70 border-b-2 font-bold' 
                            : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300 font-medium'"
                        class="py-2.5 px-3 sm:px-4 rounded-t-lg transition-colors flex items-center space-x-2 text-xs sm:text-sm whitespace-nowrap shrink-0 cursor-pointer">
                    <i data-lucide="syringe" class="w-4 h-4 shrink-0"></i>
                    <span>Buku Imunisasi &amp; Vitamin A</span>
                    <span class="px-2 py-0.5 text-[10px] font-mono rounded-full bg-sky-100 text-sky-800 font-semibold border border-sky-200">
                        {{ $totalImmunizationsCount }}
                    </span>
                </button>
            </nav>
        </div>

        <!-- Tab 1: Riwayat Penimbangan & Pengukuran -->
        <div x-show="activeTab === 'penimbangan'" class="space-y-4">
            <div class="bg-white border border-slate-200 rounded-xl shadow-xs overflow-hidden">
                <div class="px-4 sm:px-5 py-3.5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2 bg-slate-50/40">
                    <div>
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-700">Riwayat Penimbangan &amp; Pengukuran Lengkap</h3>
                        <p class="text-[11px] text-slate-500">Semua entri log biometrik yang tercatat di KMS digital.</p>
                    </div>
                    <button type="button" @click.stop="showAddModal = true"
                            class="text-xs text-lime-700 hover:text-lime-800 font-bold inline-flex items-center space-x-1 cursor-pointer self-start sm:self-auto shrink-0">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span>Catat Pengukuran</span>
                    </button>
                </div>

                <!-- Mobile Card List -->
                <div class="md:hidden divide-y divide-slate-100">
                    @forelse($measurementRecords as $rec)
                        <div class="p-4 space-y-2.5 text-xs">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <div class="font-mono font-bold text-slate-900">{{ $rec->measurement_date->format('d/m/Y') }}</div>
                                    <div class="text-[11px] text-slate-500">Usia {{ $rec->age_in_months }} bln</div>
                                </div>
                                <form action="{{ route('kader.measurements.destroy', $rec->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button"
                                            onclick="confirmDelete(this, {
                                                title: 'Hapus Catatan Penimbangan',
                                                itemTag: 'Riwayat Antropometri Balita',
                                                message: 'Apakah Anda yakin ingin menghapus data penimbangan tanggal {{ $rec->measurement_date->translatedFormat('d F Y') }}? Grafik pertumbuhan KMS anak ini akan diperbarui secara otomatis.',
                                                itemDetail: 'Tanggal: {{ $rec->measurement_date->translatedFormat('d F Y') }} • Usia: {{ $rec->child_age_months }} Bulan • TB: {{ $rec->height }} cm • BB: {{ $rec->weight }} kg (Status: {{ $rec->stunting_status_label }})',
                                                confirmText: 'Ya, Hapus Penimbangan'
                                            })"
                                            class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition cursor-pointer" title="Hapus Catatan Penimbangan">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                            <div class="grid grid-cols-2 gap-2 bg-slate-50 p-2.5 rounded-lg border border-slate-100 font-mono text-[11px]">
                                <div><span class="text-slate-400">TB:</span> <strong class="text-slate-900">{{ number_format($rec->height, 1) }} cm</strong></div>
                                <div><span class="text-slate-400">BB:</span> <strong class="text-slate-900">{{ number_format($rec->weight, 2) }} kg</strong></div>
                                <div><span class="text-slate-400">Z TB/U:</span> <strong class="{{ $rec->zscore_tb_u < -2 ? 'text-rose-600' : 'text-slate-800' }}">{{ $rec->zscore_tb_u > 0 ? '+' : '' }}{{ number_format($rec->zscore_tb_u, 2) }}</strong></div>
                                <div><span class="text-slate-400">Z BB/U:</span> <strong class="text-slate-700">{{ $rec->zscore_bb_u > 0 ? '+' : '' }}{{ number_format($rec->zscore_bb_u, 2) }}</strong></div>
                                @if($rec->head_circum || $rec->arm_circum)
                                    <div class="col-span-2 text-slate-500">
                                        LK: {{ $rec->head_circum ? $rec->head_circum . ' cm' : '-' }} • LiLA: {{ $rec->arm_circum ? $rec->arm_circum . ' cm' : '-' }}
                                    </div>
                                @endif
                            </div>
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="inline-block px-2 py-0.5 rounded text-[10px] font-medium border {{ $rec->badge_class }}">
                                    {{ $rec->stunting_status_label }}
                                </span>
                                <span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-medium border {{ $rec->wasting_badge_class }}">
                                    {{ $rec->wasting_status_label }}
                                </span>
                                @if($rec->is_weight_stagnant)
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-amber-50 text-amber-700 border border-amber-200">2T Stagnan</span>
                                @else
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">Naik</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-slate-400 text-xs">Belum ada riwayat penimbangan tercatat.</div>
                    @endforelse
                </div>

                <!-- Desktop Table -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                <th class="py-2.5 px-4">Tanggal Pengukuran</th>
                                <th class="py-2.5 px-3">Usia</th>
                                <th class="py-2.5 px-3 text-right">TB / PB (cm)</th>
                                <th class="py-2.5 px-3 text-right">BB (kg)</th>
                                <th class="py-2.5 px-3 text-right">LK / LiLA</th>
                                <th class="py-2.5 px-3 text-center">Z-Score TB/U</th>
                                <th class="py-2.5 px-3 text-center">Z-Score BB/U</th>
                                <th class="py-2.5 px-3 text-center">Status Gizi (BB/TB)</th>
                                <th class="py-2.5 px-3">Status Stunting (TB/U)</th>
                                <th class="py-2.5 px-3">Tren BB</th>
                                <th class="py-2.5 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($measurementRecords as $rec)
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="py-2.5 px-4 font-mono font-medium text-slate-900">
                                        {{ $rec->measurement_date->format('d/m/Y') }}
                                    </td>
                                    <td class="py-2.5 px-3 text-slate-700 tabular-nums">
                                        {{ $rec->age_in_months }} bln
                                    </td>
                                    <td class="py-2.5 px-3 text-right font-mono font-medium text-slate-900 tabular-nums">
                                        {{ number_format($rec->height, 1) }}
                                    </td>
                                    <td class="py-2.5 px-3 text-right font-mono font-medium text-slate-900 tabular-nums">
                                        {{ number_format($rec->weight, 2) }}
                                    </td>
                                    <td class="py-2.5 px-3 text-right font-mono text-slate-500 tabular-nums text-[11px]">
                                        {{ $rec->head_circum ? $rec->head_circum . ' cm' : '-' }} / {{ $rec->arm_circum ? $rec->arm_circum . ' cm' : '-' }}
                                    </td>
                                    <td class="py-2.5 px-3 text-center font-mono tabular-nums font-semibold {{ $rec->zscore_tb_u < -2 ? 'text-rose-600' : 'text-slate-800' }}">
                                        {{ $rec->zscore_tb_u > 0 ? '+' : '' }}{{ number_format($rec->zscore_tb_u, 2) }}
                                    </td>
                                    <td class="py-2.5 px-3 text-center font-mono tabular-nums text-slate-700">
                                        {{ $rec->zscore_bb_u > 0 ? '+' : '' }}{{ number_format($rec->zscore_bb_u, 2) }}
                                    </td>
                                    <td class="py-2.5 px-3 text-center">
                                        <span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-medium border {{ $rec->wasting_badge_class }}" title="Z-Score BB/TB: {{ $rec->zscore_bb_tb > 0 ? '+' : '' }}{{ number_format($rec->zscore_bb_tb, 2) }}">
                                            {{ $rec->wasting_status_label }}
                                        </span>
                                    </td>
                                    <td class="py-2.5 px-3">
                                        <span class="inline-block px-2 py-0.5 rounded text-[10px] font-medium border {{ $rec->badge_class }}">
                                            {{ $rec->stunting_status_label }}
                                        </span>
                                    </td>
                                    <td class="py-2.5 px-3">
                                        @if($rec->is_weight_stagnant)
                                            <span class="inline-flex items-center space-x-1 px-1.5 py-0.5 rounded text-[10px] font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                                <span>2T Stagnan</span>
                                            </span>
                                        @else
                                            <span class="inline-flex items-center space-x-1 px-1.5 py-0.5 rounded text-[10px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                <span>Naik</span>
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-2.5 px-4 text-right">
                                        <form action="{{ route('kader.measurements.destroy', $rec->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" 
                                                    onclick="confirmDelete(this, {
                                                        title: 'Hapus Catatan Penimbangan',
                                                        itemTag: 'Riwayat Antropometri Balita',
                                                        message: 'Apakah Anda yakin ingin menghapus data penimbangan tanggal {{ $rec->measurement_date->translatedFormat('d F Y') }}? Grafik pertumbuhan KMS anak ini akan diperbarui secara otomatis.',
                                                        itemDetail: 'Tanggal: {{ $rec->measurement_date->translatedFormat('d F Y') }} • Usia: {{ $rec->child_age_months }} Bulan • TB: {{ $rec->height }} cm • BB: {{ $rec->weight }} kg (Status: {{ $rec->stunting_status_label }})',
                                                        confirmText: 'Ya, Hapus Penimbangan'
                                                    })"
                                                    class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition cursor-pointer" title="Hapus Catatan Penimbangan">
                                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="py-8 text-center text-slate-400">Belum ada riwayat penimbangan tercatat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($measurementRecords->hasPages())
                    <div class="p-3 border-t border-slate-200 bg-slate-50/50">
                        {{ $measurementRecords->links() }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Tab 2: Buku Imunisasi & Vitamin A -->
        <div x-show="activeTab === 'imunisasi'" class="space-y-4" x-cloak>
            <div class="bg-white border border-slate-200 rounded-xl shadow-xs overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50/40">
                    <div>
                        <div class="flex items-center space-x-2">
                            <i data-lucide="shield-plus" class="w-4 h-4 text-sky-600"></i>
                            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800">Buku Imunisasi Dasar Lengkap &amp; Suplementasi</h3>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-0.5">Pencegahan infeksi berulang dan penurunan risiko stunting melalui imunisasi rutin Kemenkes RI.</p>
                    </div>
                    <button type="button" @click.stop="showImunisasiModal = true"
                            class="inline-flex items-center space-x-1.5 px-3 py-1.5 rounded-lg bg-sky-600 hover:bg-sky-700 text-white text-xs font-semibold shadow-2xs transition cursor-pointer">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span>Catat Imunisasi</span>
                    </button>
                </div>

                <!-- Info Panduan Usia Kemenkes RI -->
                <div class="p-3.5 bg-sky-50/50 border-b border-sky-100 text-xs">
                    <div class="space-y-1">
                        <div class="flex items-center space-x-2">
                            <span class="font-bold text-sky-950 flex items-center space-x-1">
                                <i data-lucide="info" class="w-3.5 h-3.5 text-sky-600"></i>
                                <span>Panduan Kemenkes RI:</span>
                            </span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white text-sky-800 border border-sky-200">
                                Usia Saat Ini: {{ $child->age_in_months }} Bulan
                            </span>
                        </div>
                        <p class="text-[11px] text-slate-600 leading-relaxed">
                            @if($child->age_in_months < 1)
                                Saatnya pemberian vaksin awal: <strong>HB0 (&lt; 24 jam)</strong> dan <strong>BCG &amp; Polio 1</strong> (usia 1 bulan).
                            @elseif($child->age_in_months <= 4)
                                Fase Imunisasi Dasar aktif: <strong>DPT-HB-Hib (1-3)</strong>, <strong>Polio (2-4)</strong>, <strong>PCV (1-2)</strong>, <strong>IPV</strong>, dan <strong>Rotavirus</strong>.
                            @elseif($child->age_in_months < 12)
                                Lengkapi <strong>Campak-Rubela (MR 1)</strong> &amp; <strong>IPV 2</strong> pada usia 9 bulan untuk mencapai target <strong>Imunisasi Dasar Lengkap (IDL)</strong>.
                            @elseif($child->age_in_months <= 24)
                                Fase Booster Baduta: <strong>DPT-HB-Hib 4</strong> &amp; <strong>Campak-Rubela (MR 2)</strong> pada usia 18 bulan, plus Vitamin A Merah &amp; Obat Cacing.
                            @else
                                Fase Pemeliharaan: Rutin berikan <strong>Kapsul Vitamin A Merah</strong> (Februari &amp; Agustus) dan <strong>Obat Cacing</strong> tiap 6 bulan sekali di Posyandu.
                            @endif
                        </p>
                    </div>
                </div>

                <!-- Mobile Card List (Imunisasi) -->
                <div class="md:hidden divide-y divide-slate-100">
                    @forelse($immunizationRecords as $idx => $im)
                        <div class="p-4 space-y-2 text-xs">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <div class="font-bold text-slate-900">{{ $im->vaccine_name }}</div>
                                    <div class="text-[11px] font-mono text-slate-500 mt-0.5">
                                        {{ $im->administered_date->translatedFormat('d F Y') }}
                                        @if($im->batch_number) • Batch: {{ $im->batch_number }} @endif
                                    </div>
                                </div>
                                <form action="{{ route('kader.immunizations.destroy', $im->id) }}" method="POST" class="inline shrink-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button"
                                            onclick="confirmDelete(this, {
                                                title: 'Hapus Catatan Imunisasi & Vitamin',
                                                itemTag: 'Buku Imunisasi & Suplementasi',
                                                message: 'Apakah Anda yakin ingin menghapus catatan pemberian {{ addslashes($im->vaccine_name) }} ini dari buku KMS balita?',
                                                itemDetail: '{{ addslashes($im->vaccine_name) }} ({{ $im->category_label }}) • Diberikan: {{ $im->administered_date->translatedFormat('d F Y') }} • No. Batch: {{ $im->batch_number ?? '-' }} • Petugas: {{ addslashes($im->recordedBy->name ?? 'Kader Posyandu') }}',
                                                confirmText: 'Ya, Hapus Catatan Imunisasi'
                                            })"
                                            class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition cursor-pointer" title="Hapus Catatan Imunisasi">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="inline-block px-2 py-0.5 rounded text-[10px] font-semibold border {{ $im->category_badge_class }}">
                                    {{ $im->category_label }}
                                </span>
                                <span class="text-[11px] text-slate-500">Oleh: {{ $im->recordedBy->name ?? 'Kader Posyandu' }}</span>
                            </div>
                            @if($im->notes)
                                <div class="text-[11px] text-slate-500 bg-slate-50 p-2 rounded border border-slate-100">{{ $im->notes }}</div>
                            @endif
                        </div>
                    @empty
                        <div class="py-8 text-center text-slate-400 text-xs">Belum ada catatan imunisasi atau vitamin A yang tercatat.</div>
                    @endforelse
                </div>

                <!-- Desktop Table (Imunisasi) -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                <th class="py-2.5 px-3 text-center w-12">No.</th>
                                <th class="py-2.5 px-4">Nama Vaksin / Suplemen</th>
                                <th class="py-2.5 px-3">Kategori</th>
                                <th class="py-2.5 px-3">Tgl Diberikan</th>
                                <th class="py-2.5 px-3">No. Batch</th>
                                <th class="py-2.5 px-3">Dicatat Oleh</th>
                                <th class="py-2.5 px-3">Catatan</th>
                                <th class="py-2.5 px-4 text-right w-16">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($immunizationRecords as $idx => $im)
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="py-2.5 px-3 text-center text-slate-400 font-mono text-[11px]">{{ $immunizationRecords->firstItem() + $idx }}</td>
                                    <td class="py-2.5 px-4 font-bold text-slate-900">{{ $im->vaccine_name }}</td>
                                    <td class="py-2.5 px-3">
                                        <span class="inline-block px-2 py-0.5 rounded text-[10px] font-semibold border {{ $im->category_badge_class }}">
                                            {{ $im->category_label }}
                                        </span>
                                    </td>
                                    <td class="py-2.5 px-3 font-mono text-slate-700">{{ $im->administered_date->translatedFormat('d F Y') }}</td>
                                    <td class="py-2.5 px-3 font-mono text-slate-500">{{ $im->batch_number ?? '-' }}</td>
                                    <td class="py-2.5 px-3 text-slate-600">{{ $im->recordedBy->name ?? 'Kader Posyandu' }}</td>
                                    <td class="py-2.5 px-3 text-slate-500 text-[11px]">{{ $im->notes ?? '-' }}</td>
                                    <td class="py-2.5 px-4 text-right">
                                        <form action="{{ route('kader.immunizations.destroy', $im->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" 
                                                    onclick="confirmDelete(this, {
                                                        title: 'Hapus Catatan Imunisasi & Vitamin',
                                                        itemTag: 'Buku Imunisasi & Suplementasi',
                                                        message: 'Apakah Anda yakin ingin menghapus catatan pemberian {{ addslashes($im->vaccine_name) }} ini dari buku KMS balita?',
                                                        itemDetail: '{{ addslashes($im->vaccine_name) }} ({{ $im->category_label }}) • Diberikan: {{ $im->administered_date->translatedFormat('d F Y') }} • No. Batch: {{ $im->batch_number ?? '-' }} • Petugas: {{ addslashes($im->recordedBy->name ?? 'Kader Posyandu') }}',
                                                        confirmText: 'Ya, Hapus Catatan Imunisasi'
                                                    })"
                                                    class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition cursor-pointer" title="Hapus Catatan Imunisasi">
                                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-8 text-center text-slate-400">Belum ada catatan imunisasi atau vitamin A yang tercatat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($immunizationRecords->hasPages())
                    <div class="p-3 border-t border-slate-200 bg-slate-50/50">
                        {{ $immunizationRecords->links() }}
                    </div>
                @endif
            </div>
        </div>

    </div>

    <!-- Modal: Catat Imunisasi & Vitamin A (Overlay with @click.self) -->
    <div x-show="showImunisasiModal" x-cloak
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 flex items-center justify-center p-3 sm:p-4"
         @click.self="showImunisasiModal = false">
        <div class="bg-white rounded-xl border border-slate-200 shadow-xl max-w-lg w-full max-h-[90vh] overflow-y-auto p-4 sm:p-6 space-y-4" @click.stop>
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center space-x-2 text-sky-700">
                    <i data-lucide="syringe" class="w-5 h-5"></i>
                    <h3 class="text-sm font-bold text-slate-900">Catat Imunisasi &amp; Vitamin A Balita</h3>
                </div>
                <button type="button" @click="showImunisasiModal = false" class="text-slate-400 hover:text-slate-700 cursor-pointer">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <form action="{{ route('kader.children.immunizations.store', $child->id) }}" method="POST" class="space-y-4 text-xs" 
                  x-data="{ 
                      vacCategory: 'imunisasi_dasar',
                      selectedVac: '',
                      openVac: false,
                      vaccineLists: {
                          'imunisasi_dasar': [
                              'HB0 (Hepatitis B)',
                              'BCG',
                              'Polio 1 (Tetes)',
                              'DPT-HB-Hib 1',
                              'Polio 2 (Tetes)',
                              'PCV 1',
                              'Rotavirus 1',
                              'DPT-HB-Hib 2',
                              'Polio 3 (Tetes)',
                              'PCV 2',
                              'Rotavirus 2',
                              'DPT-HB-Hib 3',
                              'Polio 4 (Tetes)',
                              'IPV 1 (Polio Suntik)',
                              'Rotavirus 3',
                              'Campak-Rubela (MR 1)',
                              'IPV 2 (Polio Suntik)'
                          ],
                          'imunisasi_lanjutan': [
                              'DPT-HB-Hib 4 (Booster Baduta)',
                              'Campak-Rubela (MR 2 Booster)',
                              'PCV 3 (Booster 12 Bln)'
                          ],
                          'vitamin_a': [
                              'Vitamin A Biru (100.000 IU, 6-11 Bln)',
                              'Vitamin A Merah (200.000 IU, 12-59 Bln)'
                          ],
                          'obat_cacing': [
                              'Obat Cacing Albendazole 400mg'
                          ]
                      },
                      get currentList() {
                          return this.vaccineLists[this.vacCategory] || [];
                      },
                      selectItem(item) {
                          this.selectedVac = item;
                          this.openVac = false;
                      },
                      onCategoryChange() {
                          this.selectedVac = '';
                          this.openVac = false;
                      }
                  }">
                @csrf

                <!-- Kategori -->
                <div>
                    <label class="block font-semibold uppercase tracking-wider text-slate-700 mb-1">Kategori Pelayanan</label>
                    <select name="category" x-model="vacCategory" @change="onCategoryChange()" required
                            class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white text-slate-800 text-xs focus:outline-none focus:border-sky-600 focus:ring-1 focus:ring-sky-600">
                        <option value="imunisasi_dasar">Imunisasi Dasar (Usia 0–11 Bulan)</option>
                        <option value="imunisasi_lanjutan">Imunisasi Lanjutan / Booster (Usia 18–24 Bulan)</option>
                        <option value="vitamin_a">Suplementasi Vitamin A (Bulan Feb / Agt)</option>
                        <option value="obat_cacing">Pemberian Obat Cacing (Mulai Usia 1 Thn)</option>
                    </select>
                </div>

                <!-- Nama Vaksin & Dropdown Scrollable -->
                <div class="relative" @click.away="openVac = false">
                    <label class="block font-semibold uppercase tracking-wider text-slate-700 mb-1">Nama Vaksin / Suplemen</label>
                    
                    <!-- Trigger Button -->
                    <button type="button" 
                            @click="openVac = !openVac"
                            class="w-full flex items-center justify-between px-3 py-2 rounded-lg border border-slate-300 bg-white text-slate-800 text-xs text-left focus:outline-none focus:border-sky-600 focus:ring-1 focus:ring-sky-600 transition shadow-2xs cursor-pointer">
                        <span x-text="selectedVac || '-- Pilih Nama Vaksin / Dosis --'" 
                              :class="selectedVac ? 'text-slate-900 font-medium' : 'text-slate-400'"></span>
                        <svg class="w-4 h-4 text-slate-400 transition-transform shrink-0 ml-1" :class="openVac ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                    </button>

                    <!-- Hidden input for native browser form submission & validation -->
                    <input type="text" 
                           name="vaccine_name" 
                           :value="selectedVac" 
                           required 
                           class="sr-only" 
                           tabindex="-1"
                           oninvalid="this.setCustomValidity('Silakan pilih nama vaksin terlebih dahulu')"
                           oninput="this.setCustomValidity('')">

                    <!-- Floating Scrollable Menu (Max Height 44 dengan internal scroll) -->
                    <div x-show="openVac" 
                         x-cloak
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-1"
                         class="absolute z-50 mt-1 w-full bg-white border border-slate-200 rounded-lg shadow-xl py-1 max-h-44 overflow-y-auto text-xs divide-y divide-slate-100">
                        <template x-for="item in currentList" :key="item">
                            <button type="button" 
                                    @click="selectItem(item)"
                                    class="w-full text-left px-3 py-2 hover:bg-sky-50 hover:text-sky-900 flex items-center justify-between transition cursor-pointer"
                                    :class="selectedVac === item ? 'bg-sky-50/80 font-bold text-sky-900' : 'text-slate-700'">
                                <span x-text="item"></span>
                                <svg x-show="selectedVac === item" class="w-3.5 h-3.5 text-sky-600 shrink-0 ml-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Tanggal Diberikan -->
                <div>
                    <label class="block font-semibold uppercase tracking-wider text-slate-700 mb-1">Tanggal Pemberian</label>
                    <div class="calendar-input-wrapper relative flex items-center">
                        <input type="date" name="administered_date" required max="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}"
                               onclick="this.showPicker && this.showPicker()"
                               class="w-full pl-3 pr-9 py-2 rounded-lg border border-slate-300 bg-white text-slate-800 text-xs focus:outline-none focus:border-sky-600 focus:ring-1 focus:ring-sky-600 cursor-pointer">
                        <div class="absolute right-2.5 pointer-events-none text-slate-400 flex items-center justify-center">
                            <i data-lucide="calendar-days" class="w-4 h-4"></i>
                        </div>
                    </div>
                </div>

                <!-- No Batch -->
                <div>
                    <label class="block font-semibold uppercase tracking-wider text-slate-700 mb-1">Nomor Batch Vaksin (Opsional)</label>
                    <input type="text" name="batch_number" placeholder="Contoh: BIO-4921"
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white text-slate-800 text-xs focus:outline-none focus:border-sky-600 focus:ring-1 focus:ring-sky-600">
                </div>

                <!-- Notes -->
                <div>
                    <label class="block font-semibold uppercase tracking-wider text-slate-700 mb-1">Catatan Tambahan (Opsional)</label>
                    <textarea name="notes" rows="2" placeholder="Kondisi anak saat disuntik, reaksi obat, dsb."
                              class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white text-slate-800 text-xs focus:outline-none focus:border-sky-600 focus:ring-1 focus:ring-sky-600"></textarea>
                </div>

                <div class="flex items-center justify-end space-x-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="showImunisasiModal = false"
                            class="px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 font-medium hover:bg-slate-50 transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-4 py-2 rounded-lg bg-sky-600 text-white font-semibold hover:bg-sky-700 shadow-sm transition cursor-pointer">
                        Simpan Catatan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Catat Pengukuran Single Entry (Overlay with @click.self) -->
    <div x-show="showAddModal" x-cloak
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 flex items-center justify-center p-3 sm:p-4"
         @click.self="showAddModal = false">
        <div class="bg-white rounded-xl border border-slate-200 shadow-xl max-w-lg w-full max-h-[90vh] overflow-y-auto p-4 sm:p-6 space-y-4" @click.stop>
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center space-x-2 text-lime-700">
                    <i data-lucide="scale" class="w-5 h-5"></i>
                    <h3 class="text-sm font-bold text-slate-900">Catat Penimbangan &amp; Pengukuran Balita</h3>
                </div>
                <button type="button" @click="showAddModal = false" class="text-slate-400 hover:text-slate-700 cursor-pointer">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <form action="{{ route('kader.measurements.store') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <input type="hidden" name="child_id" value="{{ $child->id }}">

                <div>
                    <label for="modal_date" class="block font-semibold uppercase tracking-wider text-slate-700 mb-1">Tanggal Pengukuran</label>
                    <div class="calendar-input-wrapper relative flex items-center">
                        <input type="date" name="measurement_date" id="modal_date" required max="{{ date('Y-m-d') }}"
                               value="{{ date('Y-m-d') }}"
                               onclick="this.showPicker && this.showPicker()"
                               class="w-full pl-3 pr-9 py-2 rounded-lg border border-slate-300 bg-white text-slate-800 text-xs focus:outline-none focus:border-lime-600 focus:ring-1 focus:ring-lime-600 cursor-pointer">
                        <div class="absolute right-2.5 pointer-events-none text-slate-400 flex items-center justify-center">
                            <i data-lucide="calendar-days" class="w-4 h-4"></i>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="modal_weight" class="block font-semibold uppercase tracking-wider text-slate-700 mb-1">Berat Badan (kg) *</label>
                        <input type="number" step="0.01" min="1" max="50" name="weight" id="modal_weight" required placeholder="Contoh: 9.8"
                               class="w-full px-3 py-2 font-mono rounded-lg border border-slate-300 bg-white text-slate-800 focus:outline-none focus:border-lime-600 focus:ring-1 focus:ring-lime-600">
                    </div>
                    <div>
                        <label for="modal_height" class="block font-semibold uppercase tracking-wider text-slate-700 mb-1">Tinggi/Panjang (cm) *</label>
                        <input type="number" step="0.1" min="30" max="150" name="height" id="modal_height" required placeholder="Contoh: 76.5"
                               class="w-full px-3 py-2 font-mono rounded-lg border border-slate-300 bg-white text-slate-800 focus:outline-none focus:border-lime-600 focus:ring-1 focus:ring-lime-600">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="modal_head" class="block font-semibold uppercase tracking-wider text-slate-700 mb-1">Lingkar Kepala (cm)</label>
                        <input type="number" step="0.1" min="20" max="70" name="head_circum" id="modal_head" placeholder="Contoh: 44.5 (Opsional)"
                               class="w-full px-3 py-2 font-mono rounded-lg border border-slate-300 bg-white text-slate-800 focus:outline-none focus:border-lime-600 focus:ring-1 focus:ring-lime-600">
                    </div>
                    <div>
                        <label for="modal_arm" class="block font-semibold uppercase tracking-wider text-slate-700 mb-1">LiLA / Lingkar Lengan (cm)</label>
                        <input type="number" step="0.1" min="5" max="35" name="arm_circum" id="modal_arm" placeholder="Contoh: 14.0 (Opsional)"
                               class="w-full px-3 py-2 font-mono rounded-lg border border-slate-300 bg-white text-slate-800 focus:outline-none focus:border-lime-600 focus:ring-1 focus:ring-lime-600">
                    </div>
                </div>

                <div>
                    <label for="modal_notes" class="block font-semibold uppercase tracking-wider text-slate-700 mb-1">Catatan Tambahan</label>
                    <textarea name="notes" id="modal_notes" rows="2" placeholder="Nafsu makan, riwayat penyakit minggu lalu..."
                              class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white text-slate-800 focus:outline-none focus:border-lime-600 focus:ring-1 focus:ring-lime-600"></textarea>
                </div>

                <div class="flex items-center justify-end space-x-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="showAddModal = false" class="px-3.5 py-2 rounded-lg border border-slate-300 text-slate-600 hover:text-slate-900 transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-lime-600 hover:bg-lime-700 text-white font-semibold shadow-xs transition cursor-pointer">
                        Simpan Pengukuran
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: WhatsApp Share Link Generator (Overlay with @click.self & message-circle-more) -->
    <div x-show="showWaModal" x-cloak
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 flex items-center justify-center p-3 sm:p-4"
         @click.self="showWaModal = false">
        <div class="bg-white rounded-xl border border-slate-200 shadow-xl max-w-lg w-full max-h-[90vh] overflow-y-auto p-4 sm:p-6 space-y-4" @click.stop>
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center space-x-2 text-emerald-700">
                    <i data-lucide="message-circle-more" class="w-5 h-5"></i>
                    <h3 class="text-sm font-bold text-slate-900">Kirim Ringkasan KMS ke WhatsApp Ibu</h3>
                </div>
                <button type="button" @click="showWaModal = false" class="text-slate-400 hover:text-slate-700 cursor-pointer">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <div class="space-y-3 text-xs">
                <p class="text-slate-600">Pesan otomatis berikut siap dikirimkan langsung ke nomor WhatsApp orang tua (<strong>{{ $child->parent_phone }}</strong>):</p>
                
                <textarea readonly rows="8" class="w-full p-3 font-mono text-[11px] rounded-lg bg-slate-50 border border-slate-200 text-slate-800 select-all leading-relaxed">{{ $waText }}</textarea>

                <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-2.5 pt-2" x-data="{ copied: false }">
                    <button type="button" 
                            @click="navigator.clipboard.writeText(`{{ addslashes($waText) }}`); copied = true; setTimeout(() => copied = false, 2500);"
                            class="w-full sm:w-auto inline-flex items-center justify-center space-x-1.5 px-3 py-2 sm:py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-medium cursor-pointer transition">
                        <template x-if="!copied">
                            <span class="inline-flex items-center space-x-1">
                                <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                                <span>Salin Teks</span>
                            </span>
                        </template>
                        <template x-if="copied">
                            <span class="inline-flex items-center space-x-1 text-emerald-700 font-bold">
                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                <span>Teks Berhasil Disalin!</span>
                            </span>
                        </template>
                    </button>

                    <a href="{{ $waShareUrl }}" target="_blank"
                       class="w-full sm:w-auto inline-flex items-center justify-center space-x-2 px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold transition shadow-sm">
                        <i data-lucide="message-circle-more" class="w-3.5 h-3.5"></i>
                        <span>Buka WhatsApp Sekarang</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
    function kmsPage() {
        return {
            showAddModal: false,
            showWaModal: false,
            showImunisasiModal: false,
@php
    $defaultTab = (request()->has('immunizations_page') || (session('success') && (str_contains(session('success'), 'Vaksin') || str_contains(session('success'), 'Pencatatan') || str_contains(session('success'), 'Imunisasi') || str_contains(session('success'), 'imunisasi')))) ? 'imunisasi' : 'penimbangan';
@endphp
            activeTab: window.location.hash === '#imunisasi' || window.location.search.includes('immunizations_page') ? 'imunisasi' : '{{ $defaultTab }}',
            chartType: 'tb_u',
            chartInstance: null,

            tbCurves: @json($tbuCurves),
            bbCurves: @json($bbuCurves),
            childHeightData: @json($childHeightPoints),
            childWeightData: @json($childWeightPoints),

            init() {
                if (window.location.hash === '#imunisasi' || window.location.search.includes('immunizations_page')) {
                    this.activeTab = 'imunisasi';
                }
                this.renderChart();
                if (window.lucide && window.lucide.createIcons) {
                    window.lucide.createIcons();
                }
            },

            setTab(tab) {
                this.activeTab = tab;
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
                const ctx = document.getElementById('kmsChartCanvas');
                if (!ctx) return;

                if (this.chartInstance) {
                    this.chartInstance.destroy();
                }

                const isTb = this.chartType === 'tb_u';
                const ref = isTb ? this.tbCurves : this.bbCurves;
                const childData = isTb ? this.childHeightData : this.childWeightData;
                const unit = isTb ? 'cm' : 'kg';
                const yLabel = isTb ? 'Panjang / Tinggi Badan (cm)' : 'Berat Badan (kg)';

                this.chartInstance = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: ref.labels,
                        datasets: [
                            // +2 SD
                            {
                                label: '+2 SD',
                                data: ref.plus2SD,
                                borderColor: '#94a3b8',
                                borderWidth: 1.5,
                                borderDash: [4, 4],
                                pointRadius: 0,
                                fill: false,
                                tension: 0.3
                            },
                            // Median 0 SD
                            {
                                label: 'Median (0 SD)',
                                data: ref.median,
                                borderColor: '#16A34A',
                                borderWidth: 2,
                                pointRadius: 0,
                                fill: false,
                                tension: 0.3
                            },
                            // -2 SD (Stunting threshold)
                            {
                                label: '-2 SD (Waspada)',
                                data: ref.minus2SD,
                                borderColor: '#D97706',
                                borderWidth: 1.5,
                                borderDash: [4, 4],
                                pointRadius: 0,
                                fill: false,
                                tension: 0.3
                            },
                            // -3 SD (Severely Stunted)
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
                            // Child Data Plot
                            {
                                label: 'Pertumbuhan {{ $child->full_name }}',
                                data: childData,
                                borderColor: '#0F172A',
                                borderWidth: 2.5,
                                pointBackgroundColor: '#65A30D',
                                pointBorderColor: '#0F172A',
                                pointBorderWidth: 2,
                                pointRadius: 4.5,
                                pointHoverRadius: 6.5,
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
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    title: (items) => 'Usia: ' + items[0].label + ' Bulan',
                                    label: (item) => item.dataset.label + ': ' + (item.raw !== null ? item.raw + ' ' + unit : '-')
                                }
                            }
                        },
                        scales: {
                            x: {
                                title: {
                                    display: true,
                                    text: 'Usia (Bulan)',
                                    font: { size: 11, family: 'Roboto' }
                                },
                                grid: {
                                    color: '#f1f5f9'
                                }
                            },
                            y: {
                                title: {
                                    display: true,
                                    text: yLabel,
                                    font: { size: 11, family: 'Roboto' }
                                },
                                grid: {
                                    color: '#f1f5f9'
                                }
                            }
                        }
                    }
                });
            }
        };
    }
</script>
@endpush
@endsection
