@extends('layouts.app')

@section('title', 'Laporan Bulanan Posyandu (SKDN / SIP)')
@section('page_title', 'Laporan Bulanan & Ekspor Rekapitulasi')

@section('page_badge')
    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-lime-50 text-lime-800 border border-lime-200">
        {{ $posyanduName }}
    </span>
@endsection

@section('content')
<div class="space-y-6">

    <!-- Top Action & Month Filter Bar -->
    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs">
        <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-bold text-slate-900">Rekapitulasi Kinerja SKDN & Deteksi Stunting</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Laporan berkala untuk Bidan Desa, Puskesmas Pembina, dan Dinas Kesehatan.
                </p>
            </div>

            <!-- Month Selector & Export Buttons (Clean & Aligned) -->
            <div class="w-full xl:w-auto flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-2 sm:gap-2.5 shrink-0">
                @php
                    $monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                    $monthShort = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                    $selectedYear = (int) substr($selectedMonth, 0, 4);
                    $selectedMonthNum = (int) substr($selectedMonth, 5, 2);
                    $currentYear = (int) now()->year;
                    $currentMonth = (int) now()->month;
                @endphp
                <form method="GET" action="{{ route('kader.reports.index') }}" class="flex items-center space-x-2 shrink-0" id="report-month-form"
                      x-data="{
                          open: false,
                          month: {{ $selectedMonthNum }},
                          selYear: {{ $selectedYear }},
                          viewYear: {{ $selectedYear }},
                          monthNames: {{ Js::from($monthNames) }},
                          monthShort: {{ Js::from($monthShort) }},
                          minYear: 2023,
                          maxYear: {{ $currentYear + 1 }},
                          curYear: {{ $currentYear }},
                          curMonth: {{ $currentMonth }},
                          get label() { return this.monthNames[this.month - 1] + ' ' + this.selYear; },
                          toggle() { this.open = !this.open; if (this.open) this.viewYear = this.selYear; },
                          pick(mm) {
                              this.open = false;
                              document.getElementById('month').value = this.viewYear + '-' + String(mm).padStart(2, '0');
                              document.getElementById('report-month-form').submit();
                          },
                          thisMonth() {
                              this.open = false;
                              document.getElementById('month').value = this.curYear + '-' + String(this.curMonth).padStart(2, '0');
                              document.getElementById('report-month-form').submit();
                          },
                          clearMonth() {
                              this.open = false;
                              document.getElementById('month').removeAttribute('name');
                              document.getElementById('report-month-form').submit();
                          },
                          prevYear() { if (this.viewYear > this.minYear) this.viewYear--; },
                          nextYear() { if (this.viewYear < this.maxYear) this.viewYear++; }
                      }">
                    <label class="text-xs font-semibold uppercase tracking-wider text-slate-600 shrink-0 whitespace-nowrap">
                        Bulan:
                    </label>
                    <input type="hidden" name="month" id="month" value="{{ $selectedMonth }}">
                    <div class="relative shrink-0" @click.outside="open = false">
                        <button type="button" @click="toggle()"
                                class="relative flex items-center pl-3 pr-8 py-1.5 rounded-lg border border-slate-300 text-xs text-slate-800 bg-white focus:outline-none focus:border-lime-600 focus:ring-1 focus:ring-lime-600 cursor-pointer shadow-2xs whitespace-nowrap min-w-[150px]">
                            <span x-text="label">{{ $monthNames[$selectedMonthNum - 1] }} {{ $selectedYear }}</span>
                            <i data-lucide="calendar-days" class="w-4 h-4 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none text-slate-500"></i>
                        </button>
                        <div x-show="open" x-cloak x-transition.opacity
                             class="absolute z-20 mt-1 right-0 w-64 rounded-lg border border-slate-300 bg-white shadow-lg overflow-hidden">
                            <!-- Header Tahun -->
                            <div class="grid grid-cols-3 items-center bg-slate-100 border-b border-slate-200 px-2 py-1.5">
                                <div></div>
                                <span class="text-xs font-semibold text-slate-700 tabular-nums text-center" x-text="viewYear"></span>
                                <div class="flex items-center justify-end gap-0.5">
                                    <button type="button" @click="prevYear()" :disabled="viewYear <= minYear"
                                            class="p-0.5 rounded hover:bg-slate-200 disabled:opacity-30 disabled:cursor-not-allowed cursor-pointer">
                                        <i data-lucide="chevron-left" class="w-4 h-4 text-slate-600"></i>
                                    </button>
                                    <button type="button" @click="nextYear()" :disabled="viewYear >= maxYear"
                                            class="p-0.5 rounded hover:bg-slate-200 disabled:opacity-30 disabled:cursor-not-allowed cursor-pointer">
                                        <i data-lucide="chevron-right" class="w-4 h-4 text-slate-600"></i>
                                    </button>
                                </div>
                            </div>
                            <!-- Grid Bulan 4 x 3 -->
                            <div class="grid grid-cols-4 gap-1 p-2">
                                <template x-for="(name, idx) in monthShort" :key="idx">
                                    <button type="button" @click="pick(idx + 1)"
                                            class="py-1.5 text-xs rounded text-center transition"
                                            :class="(month === idx + 1 && viewYear === selYear) ? 'bg-lime-600 text-white font-bold ring-1 ring-slate-900' : 'text-slate-700 hover:bg-slate-100'"
                                            x-text="name"></button>
                                </template>
                            </div>
                            <!-- Footer Aksi -->
                            <div class="flex items-center justify-between border-t border-slate-200 px-2 py-1.5">
                                <button type="button" @click="clearMonth()" class="text-xs font-medium text-lime-700 hover:underline cursor-pointer">Hapus</button>
                                <button type="button" @click="thisMonth()" class="text-xs font-medium text-lime-700 hover:underline cursor-pointer">Bulan ini</button>
                            </div>
                        </div>
                    </div>
                </form>

                <div class="grid grid-cols-2 sm:flex items-center gap-2">
                    <a href="{{ route('kader.reports.export-csv', ['month' => $selectedMonth]) }}"
                       class="inline-flex items-center justify-center space-x-1.5 px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-xs whitespace-nowrap shrink-0 transition">
                        <i data-lucide="sheet" class="w-4 h-4 shrink-0"></i>
                        <span>Unduh CSV</span>
                    </a>

                    <a href="{{ route('kader.reports.print', ['month' => $selectedMonth]) }}" target="_blank"
                       class="inline-flex items-center justify-center space-x-1.5 px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold shadow-2xs whitespace-nowrap shrink-0 transition">
                        <i data-lucide="printer" class="w-4 h-4 text-slate-500 shrink-0"></i>
                        <span>Cetak PDF</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- SKDN Key Performance Indicators (Grid 4) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <!-- Sasaran (S) -->
        <div class="bg-white border border-slate-200 rounded-lg p-3.5 sm:p-4 shadow-sm">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 block mb-1">Sasaran Balita (S)</span>
            <div class="flex flex-wrap items-baseline gap-x-2">
                <span class="text-xl sm:text-2xl font-bold text-slate-900 tabular-nums">{{ $totalChildren }}</span>
                <span class="text-xs text-slate-500">anak terdaftar</span>
            </div>
            <p class="text-[10px] text-slate-400 mt-1.5">Memiliki KMS: {{ $totalWithKms }} (100%)</p>
        </div>

        <!-- Ditimbang (D) & Cakupan D/S -->
        <div class="bg-white border border-slate-200 rounded-lg p-3.5 sm:p-4 shadow-sm">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 block mb-1">Balita Ditimbang (D)</span>
            <div class="flex flex-wrap items-baseline gap-x-2">
                <span class="text-xl sm:text-2xl font-bold text-lime-700 tabular-nums">{{ $totalMeasured }}</span>
                <span class="text-xs font-semibold text-lime-800">D/S: {{ $dsCoverage }}%</span>
            </div>
            <div class="w-full bg-slate-100 rounded-full h-1.5 mt-2 overflow-hidden">
                <div class="bg-lime-600 h-1.5 rounded-full" style="width: {{ min(100, $dsCoverage) }}%"></div>
            </div>
        </div>

        <!-- Naik BB (N) & Keberhasilan N/D -->
        <div class="bg-white border border-slate-200 rounded-lg p-3.5 sm:p-4 shadow-sm">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 block mb-1">Naik Berat Badan (N)</span>
            <div class="flex flex-wrap items-baseline gap-x-2">
                <span class="text-xl sm:text-2xl font-bold text-emerald-700 tabular-nums">{{ $totalWeightGain }}</span>
                <span class="text-xs font-semibold text-emerald-800">N/D: {{ $ndSuccess }}%</span>
            </div>
            <p class="text-[10px] text-amber-600 mt-1.5 font-medium">BB Stagnan (2T): {{ $totalStagnant }} anak</p>
        </div>

        <!-- Stunting Rate -->
        <div class="bg-white border border-slate-200 rounded-lg p-3.5 sm:p-4 shadow-sm">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 block mb-1">Prevalensi Stunting</span>
            <div class="flex flex-wrap items-baseline gap-x-2">
                <span class="text-xl sm:text-2xl font-bold text-rose-600 tabular-nums">{{ $stuntingRate }}%</span>
                <span class="text-xs text-slate-600">({{ $stuntedCount }} kasus)</span>
            </div>
            <p class="text-[10px] text-rose-700 mt-1.5 font-medium">Sangat Pendek: {{ $severelyStuntedCount }} anak</p>
        </div>
    </div>

    <!-- Monthly Detailed Measurement Table -->
    <div class="bg-white border border-slate-200 rounded-lg shadow-sm overflow-hidden">
        <div class="px-4 sm:px-5 py-3.5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2 bg-slate-50/50">
            <div class="flex items-center space-x-2 min-w-0">
                <i data-lucide="clipboard-list" class="w-4 h-4 text-slate-600 shrink-0"></i>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700">
                    Daftar Hasil Penimbangan Periode {{ $monthCarbon->translatedFormat('F Y') }}
                </h3>
            </div>
            <span class="text-xs text-slate-500 font-mono shrink-0">{{ $records->total() }} catatan</span>
        </div>

        @if($records->isEmpty())
            <div class="p-10 text-center text-slate-400 text-sm">
                <i data-lucide="calendar-x" class="w-8 h-8 mx-auto text-slate-300 mb-2"></i>
                <p class="font-medium text-slate-700">Belum Ada Data Penimbangan pada Bulan Ini</p>
                <p class="text-xs mt-1">Pilih bulan sebelumnya atau lakukan input penimbangan batch untuk bulan ini.</p>
            </div>
        @else
            <!-- Mobile Card List -->
            <div class="md:hidden divide-y divide-slate-100">
                @foreach($records as $index => $rec)
                    <div class="p-4 space-y-2.5 text-xs">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <a href="{{ route('kader.children.show', $rec->child_id) }}" class="font-bold text-slate-900 hover:text-lime-700 hover:underline block truncate">
                                    {{ $records->firstItem() + $index }}. {{ $rec->child->full_name }}
                                </a>
                                <div class="text-[11px] text-slate-500 font-mono">
                                    {{ $rec->measurement_date->format('d/m/Y') }} • {{ $rec->age_in_months }} bln ({{ $rec->child->gender === 'male' ? 'L' : 'P' }})
                                </div>
                            </div>
                            <a href="{{ route('kader.children.show', $rec->child_id) }}"
                               class="px-2.5 py-1 rounded bg-lime-50 border border-lime-200 text-lime-800 font-semibold shrink-0">
                                KMS &rarr;
                            </a>
                        </div>
                        <div class="grid grid-cols-3 gap-2 bg-slate-50 p-2 rounded border border-slate-100 font-mono text-[11px]">
                            <div><span class="text-slate-400">TB:</span> <strong>{{ number_format($rec->height, 1) }}</strong></div>
                            <div><span class="text-slate-400">BB:</span> <strong>{{ number_format($rec->weight, 2) }}</strong></div>
                            <div><span class="text-slate-400">Z:</span> <strong class="{{ $rec->zscore_tb_u < -3 ? 'text-rose-600' : ($rec->zscore_tb_u < -2 ? 'text-amber-600' : 'text-slate-700') }}">{{ $rec->zscore_tb_u > 0 ? '+' : '' }}{{ number_format($rec->zscore_tb_u, 2) }}</strong></div>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="inline-block px-2 py-0.5 rounded text-[10px] font-medium border {{ $rec->badge_class }}">
                                    {{ $rec->stunting_status_label }}
                                </span>
                                @if($rec->is_weight_stagnant)
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-amber-50 text-amber-700 border border-amber-200">2T (Stagnan)</span>
                                @else
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">N (Naik)</span>
                                @endif
                            </div>
                            <span class="text-[11px] text-slate-500">{{ $rec->child->parent_name }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Desktop Table -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            <th class="py-2.5 px-3 text-center w-12">No.</th>
                            <th class="py-2.5 px-4">Nama Balita / NIK</th>
                            <th class="py-2.5 px-3">Tgl Timbang</th>
                            <th class="py-2.5 px-3">Usia</th>
                            <th class="py-2.5 px-3 text-right">TB (cm)</th>
                            <th class="py-2.5 px-3 text-right">BB (kg)</th>
                            <th class="py-2.5 px-3 text-center">Z-Score TB/U</th>
                            <th class="py-2.5 px-3">Status Stunting</th>
                            <th class="py-2.5 px-3">Status 2T</th>
                            <th class="py-2.5 px-4">Nama Orang Tua</th>
                            <th class="py-2.5 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($records as $index => $rec)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="py-2.5 px-3 text-center text-slate-400 font-mono text-[11px]">{{ $records->firstItem() + $index }}</td>
                                <td class="py-2.5 px-4 font-medium text-slate-900">
                                    <a href="{{ route('kader.children.show', $rec->child_id) }}" class="hover:text-lime-700 hover:underline">
                                        {{ $rec->child->full_name }}
                                    </a>
                                    <div class="text-[10px] text-slate-400 font-mono">{{ $rec->child->nik }}</div>
                                </td>
                                <td class="py-2.5 px-3 text-slate-600 font-mono">
                                    {{ $rec->measurement_date->format('d/m/Y') }}
                                </td>
                                <td class="py-2.5 px-3 text-slate-600 tabular-nums">
                                    {{ $rec->age_in_months }} bln ({{ $rec->child->gender === 'male' ? 'L' : 'P' }})
                                </td>
                                <td class="py-2.5 px-3 text-right tabular-nums font-mono font-medium text-slate-900">
                                    {{ number_format($rec->height, 1) }}
                                </td>
                                <td class="py-2.5 px-3 text-right tabular-nums font-mono font-medium text-slate-900">
                                    {{ number_format($rec->weight, 2) }}
                                </td>
                                <td class="py-2.5 px-3 text-center tabular-nums font-mono">
                                    <span class="{{ $rec->zscore_tb_u < -3 ? 'text-rose-600 font-bold' : ($rec->zscore_tb_u < -2 ? 'text-amber-600 font-medium' : 'text-slate-700') }}">
                                        {{ $rec->zscore_tb_u > 0 ? '+' : '' }}{{ number_format($rec->zscore_tb_u, 2) }}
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
                                            <span>2T (Stagnan)</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center space-x-1 px-1.5 py-0.5 rounded text-[10px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span>N (Naik)</span>
                                        </span>
                                    @endif
                                </td>
                                <td class="py-2.5 px-4 text-slate-600">
                                    {{ $rec->child->parent_name }}
                                    <div class="text-[10px] text-slate-400">{{ $rec->child->parent_phone }}</div>
                                </td>
                                <td class="py-2.5 px-3 text-right">
                                    <a href="{{ route('kader.children.show', $rec->child_id) }}" 
                                       class="text-lime-700 hover:text-lime-900 font-medium text-xs">
                                        KMS &rarr;
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($records->hasPages())
                <div class="px-5 py-3 border-t border-slate-200 bg-slate-50/50">
                    {{ $records->links() }}
                </div>
            @endif
        @endif
    </div>

</div>
@endsection
