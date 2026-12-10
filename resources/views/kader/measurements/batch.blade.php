@extends('layouts.app')

@section('title', 'Input Cepat Penimbangan Posyandu')
@section('page_title', 'Pencatatan Penimbangan Massal')

@section('content')
<div x-data="batchEntry()" class="space-y-6">

    <!-- Information Header -->
    <div class="bg-white border border-slate-200 rounded-lg p-5 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Formulir Cepat Penimbangan Posyandu</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Masukkan hasil penimbangan balita secara berurutan. Sistem secara otomatis menghitung Z-Score WHO & mendeteksi stunting atau risiko 2T secara real-time.
                </p>
            </div>
            <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:space-x-3 shrink-0">
                <label for="batch_date" class="text-xs font-semibold uppercase tracking-wider text-slate-600">Tanggal Pemeriksaan:</label>
                <div class="calendar-input-wrapper relative flex items-center">
                    <input type="date" name="measurement_date" id="batch_date" x-model="measurementDate"
                           onclick="this.showPicker && this.showPicker()"
                           class="w-full sm:w-auto pl-3 pr-9 py-1.5 rounded-md border border-slate-300 text-xs text-slate-800 bg-white focus:outline-none focus:border-lime-600 focus:ring-1 focus:ring-lime-600 cursor-pointer">
                    <div class="absolute right-2.5 pointer-events-none text-slate-400 flex items-center justify-center">
                        <i data-lucide="calendar-days" class="w-4 h-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Table Form -->
    <form action="{{ route('kader.measurements.storeBatch') }}" method="POST">
        @csrf
        <input type="hidden" name="measurement_date" :value="measurementDate">

        <div class="bg-white border border-slate-200 rounded-lg shadow-sm overflow-hidden">
            <div class="lg:overflow-x-auto">
                <table class="block lg:table w-full text-left text-xs">
                    <thead class="hidden lg:table-header-group">
                        <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold uppercase tracking-wider text-slate-600 whitespace-nowrap">
                            <th class="py-2.5 px-1.5 w-9 text-center">No.</th>
                            <th class="py-2.5 px-2 w-44 min-w-[150px]">Pilih Balita</th>
                            <th class="py-2.5 px-1.5 w-18 text-right">BB (kg)</th>
                            <th class="py-2.5 px-1.5 w-18 text-right whitespace-nowrap">TB/PB (cm)</th>
                            <th class="py-2.5 px-1 w-14 text-right">LK (cm)</th>
                            <th class="py-2.5 px-1 w-14 text-right">LiLA (cm)</th>
                            <th class="py-2.5 px-2 w-32 text-center">Status Gizi (BB/TB)</th>
                            <th class="py-2.5 px-2 w-32 text-center">Status Stunting (TB/U)</th>
                            <th class="py-2.5 px-2 min-w-[100px]">Catatan Kader</th>
                            <th class="py-2.5 px-1 w-9 text-center">Hapus</th>
                        </tr>
                    </thead>
                    <tbody class="block lg:table-row-group divide-y divide-slate-200 lg:divide-slate-100">
                        <template x-for="(row, index) in rows" :key="row.id">
                            <tr class="grid grid-cols-2 gap-3 p-4 lg:table-row lg:p-0 hover:bg-slate-50/50 relative">
                                <td class="col-span-2 flex items-center justify-between lg:table-cell py-0 lg:py-2 px-0 lg:px-1.5 text-left lg:text-center text-slate-500 lg:text-slate-400 font-mono text-[11px]">
                                    <span class="lg:hidden font-sans font-bold text-slate-700 text-xs" x-text="'Balita #' + (index + 1)"></span>
                                    <span class="hidden lg:inline" x-text="index + 1"></span>
                                    <button type="button" @click="removeRow(index)"
                                            class="lg:hidden inline-flex items-center space-x-1 px-2 py-1 rounded text-slate-500 hover:text-rose-600 hover:bg-rose-50 transition text-[11px]"
                                            :disabled="rows.length === 1">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        <span>Hapus</span>
                                    </button>
                                </td>
                                
                                <!-- Child Selector -->
                                <td class="col-span-2 lg:table-cell py-0 lg:py-2 px-0 lg:px-2">
                                    <label class="block lg:hidden text-[10px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Pilih Balita *</label>
                                    <select :name="'measurements[' + index + '][child_id]'" 
                                            x-model="row.child_id"
                                            @change="calculateRow(index)"
                                            required
                                            class="w-full py-2 lg:py-1.5 px-2 text-xs rounded border border-slate-300 bg-white text-slate-800 focus:border-lime-600 focus:ring-1 focus:ring-lime-600">
                                        <option value="">-- Pilih Nama Balita --</option>
                                        @foreach($children as $ch)
                                            <option value="{{ $ch->id }}">
                                                {{ $ch->full_name }} ({{ $ch->gender === 'male' ? 'L' : 'P' }} • {{ $ch->date_of_birth->format('d/m/Y') }})
                                            </option>
                                        @endforeach
                                    </select>
                                </td>

                                <!-- Weight (BB) -->
                                <td class="lg:table-cell py-0 lg:py-2 px-0 lg:px-1.5">
                                    <label class="block lg:hidden text-[10px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Berat Badan (kg) *</label>
                                    <input type="number" step="0.01" min="1" max="50" placeholder="10.5"
                                           :name="'measurements[' + index + '][weight]'"
                                           x-model="row.weight"
                                           @input.debounce.400ms="calculateRow(index)"
                                           required
                                           :class="parseFloat(row.weight) > 35 ? 'border-rose-400 focus:border-rose-600 focus:ring-rose-600 bg-rose-50/40 text-rose-900 font-bold' : 'border-slate-300 focus:border-lime-600 focus:ring-lime-600 bg-white text-slate-800 font-medium'"
                                           class="w-full py-2 lg:py-1.5 px-2 lg:px-1 text-xs text-right font-mono rounded border focus:ring-1 tabular-nums transition">
                                </td>

                                <!-- Height (TB/PB) -->
                                <td class="lg:table-cell py-0 lg:py-2 px-0 lg:px-1.5">
                                    <label class="block lg:hidden text-[10px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Tinggi / PB (cm) *</label>
                                    <input type="number" step="0.1" min="30" max="150" placeholder="78.5"
                                           :name="'measurements[' + index + '][height]'"
                                           x-model="row.height"
                                           @input.debounce.400ms="calculateRow(index)"
                                           required
                                           :class="(parseFloat(row.height) > 130 || (parseFloat(row.height) < 40 && parseFloat(row.height) > 0)) ? 'border-rose-400 focus:border-rose-600 focus:ring-rose-600 bg-rose-50/40 text-rose-900 font-bold' : 'border-slate-300 focus:border-lime-600 focus:ring-lime-600 bg-white text-slate-800 font-medium'"
                                           class="w-full py-2 lg:py-1.5 px-2 lg:px-1 text-xs text-right font-mono rounded border focus:ring-1 tabular-nums transition">
                                </td>

                                <!-- Head Circumference (LK) -->
                                <td class="lg:table-cell py-0 lg:py-2 px-0 lg:px-1">
                                    <label class="block lg:hidden text-[10px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Lingkar Kepala (cm)</label>
                                    <input type="number" step="0.1" min="20" max="70" placeholder="LK"
                                           :name="'measurements[' + index + '][head_circum]'"
                                           x-model="row.head_circum"
                                           class="w-full py-2 lg:py-1.5 px-2 lg:px-1 text-xs text-right font-mono rounded border border-slate-200 bg-white text-slate-600 focus:border-lime-600 focus:ring-1 focus:ring-lime-600 tabular-nums">
                                </td>

                                <!-- Arm Circumference (LiLA) -->
                                <td class="lg:table-cell py-0 lg:py-2 px-0 lg:px-1">
                                    <label class="block lg:hidden text-[10px] font-semibold uppercase tracking-wider text-slate-500 mb-1">LiLA (cm)</label>
                                    <input type="number" step="0.1" min="5" max="35" placeholder="LiLA"
                                           :name="'measurements[' + index + '][arm_circum]'"
                                           x-model="row.arm_circum"
                                           class="w-full py-2 lg:py-1.5 px-2 lg:px-1 text-xs text-right font-mono rounded border border-slate-200 bg-white text-slate-600 focus:border-lime-600 focus:ring-1 focus:ring-lime-600 tabular-nums">
                                </td>

                                <!-- Status Gizi (BB/TB) Column -->
                                <td class="lg:table-cell py-0 lg:py-2 px-0 lg:px-2 text-left lg:text-center align-middle">
                                    <span class="block lg:hidden text-[10px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Status Gizi (BB/TB)</span>
                                    <template x-if="row.loading">
                                        <span class="inline-flex items-center space-x-1 px-1.5 py-0.5 rounded text-[10px] font-medium text-slate-500 bg-slate-100 border border-slate-200">
                                            <svg class="animate-spin h-2.5 w-2.5 text-lime-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                            </svg>
                                            <span>Hitung...</span>
                                        </span>
                                    </template>
                                    <template x-if="!row.loading && row.preview">
                                        <div class="flex flex-col items-start lg:items-center justify-center space-y-0.5 py-0.5">
                                            <template x-if="row.preview.is_extreme">
                                                <span class="inline-flex items-center px-1 py-0.2 rounded text-[8px] font-bold bg-rose-100 text-rose-800 border border-rose-300 animate-pulse whitespace-nowrap mb-0.5">
                                                    ⚠️ Ekstrem!
                                                </span>
                                            </template>
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold border inline-flex items-center whitespace-nowrap"
                                                  :class="row.preview.bb_tb_badge_class"
                                                  :title="'BB/TB: ' + (row.preview.bb_tb.zScore > 0 ? '+' : '') + row.preview.bb_tb.zScore + ' SD'">
                                                <span x-text="row.preview.bb_tb.label"></span>
                                            </span>
                                            <span class="text-[9px] text-slate-500 font-mono tabular-nums whitespace-nowrap"
                                                  x-text="'Z: ' + (row.preview.bb_tb.zScore > 0 ? '+' : '') + row.preview.bb_tb.zScore">
                                            </span>
                                        </div>
                                    </template>
                                    <template x-if="!row.loading && !row.preview">
                                        <span class="inline-flex items-center space-x-1 px-2 py-0.5 rounded text-[10px] text-slate-400 bg-slate-50 border border-dashed border-slate-200 font-medium whitespace-nowrap">
                                            <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                                            <span>Menunggu</span>
                                        </span>
                                    </template>
                                </td>

                                <!-- Status Stunting (TB/U) Column -->
                                <td class="lg:table-cell py-0 lg:py-2 px-0 lg:px-2 text-left lg:text-center align-middle">
                                    <span class="block lg:hidden text-[10px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Status Stunting (TB/U)</span>
                                    <template x-if="row.loading">
                                        <span class="inline-flex items-center space-x-1 px-1.5 py-0.5 rounded text-[10px] font-medium text-slate-500 bg-slate-100 border border-slate-200">
                                            <svg class="animate-spin h-2.5 w-2.5 text-lime-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                            </svg>
                                            <span>Hitung...</span>
                                        </span>
                                    </template>
                                    <template x-if="!row.loading && row.preview">
                                        <div class="flex flex-col items-start lg:items-center justify-center space-y-0.5 py-0.5">
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold border inline-flex items-center whitespace-nowrap"
                                                  :class="row.preview.tb_u_badge_class"
                                                  :title="'TB/U: ' + (row.preview.tb_u.zScore > 0 ? '+' : '') + row.preview.tb_u.zScore + ' SD'">
                                                <span x-text="row.preview.tb_u.label"></span>
                                            </span>
                                            <div class="flex items-center justify-start lg:justify-center space-x-1 whitespace-nowrap">
                                                <span class="text-[9px] text-slate-500 font-mono tabular-nums"
                                                      x-text="'Z: ' + (row.preview.tb_u.zScore > 0 ? '+' : '') + row.preview.tb_u.zScore">
                                                </span>
                                                <template x-if="row.preview.is_weight_stagnant">
                                                    <span class="text-amber-700 font-bold bg-amber-50 px-1 py-0.2 rounded border border-amber-200 text-[8px]" title="Berat badan tidak naik 2x penimbangan">
                                                        ⚠️ 2T
                                                    </span>
                                                </template>
                                            </div>
                                        </div>
                                    </template>
                                    <template x-if="!row.loading && !row.preview">
                                        <span class="inline-flex items-center space-x-1 px-2 py-0.5 rounded text-[10px] text-slate-400 bg-slate-50 border border-dashed border-slate-200 font-medium whitespace-nowrap">
                                            <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                                            <span>Menunggu</span>
                                        </span>
                                    </template>
                                </td>

                                <!-- Notes -->
                                <td class="col-span-2 lg:table-cell py-0 lg:py-2 px-0 lg:px-2">
                                    <label class="block lg:hidden text-[10px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Catatan Kader</label>
                                    <input type="text" placeholder="Catatan kader (opsional)..."
                                           :name="'measurements[' + index + '][notes]'"
                                           x-model="row.notes"
                                           class="w-full py-2 lg:py-1.5 px-2 text-xs rounded border border-slate-200 bg-white text-slate-700 focus:border-lime-600 focus:ring-1 focus:ring-lime-600">
                                </td>

                                <!-- Desktop Remove Button -->
                                <td class="hidden lg:table-cell py-2 px-1 text-center">
                                    <button type="button" @click="removeRow(index)" 
                                            class="p-1 rounded text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition"
                                            :disabled="rows.length === 1">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            <!-- Table Action Buttons Footer -->
            <div class="p-4 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                <button type="button" @click="addRow()"
                        class="w-full sm:w-auto inline-flex items-center justify-center space-x-1.5 px-3.5 py-2 rounded-md border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-medium transition shadow-sm cursor-pointer">
                    <i data-lucide="plus-circle" class="w-4 h-4 text-lime-700"></i>
                    <span>Tambah Baris Balita (+1)</span>
                </button>

                <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center gap-2 sm:gap-3">
                    <a href="{{ route('kader.dashboard') }}" class="px-3.5 py-2 rounded-md text-xs font-medium text-slate-600 hover:text-slate-900 border border-slate-200 sm:border-transparent text-center transition">
                        Batal
                    </a>
                    <button type="submit" 
                            class="inline-flex items-center justify-center space-x-2 px-5 py-2.5 sm:py-2 rounded-md bg-lime-600 hover:bg-lime-700 text-white text-xs font-semibold transition shadow-sm cursor-pointer">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        <span>Simpan Data Penimbangan</span>
                    </button>
                </div>
            </div>
        </div>
    </form>

</div>

@push('scripts')
<script>
    function batchEntry() {
        return {
            measurementDate: '{{ now()->toDateString() }}',
            rows: [
                { id: 1, child_id: '', weight: '', height: '', head_circum: '', arm_circum: '', notes: '', preview: null, loading: false },
                { id: 2, child_id: '', weight: '', height: '', head_circum: '', arm_circum: '', notes: '', preview: null, loading: false },
                { id: 3, child_id: '', weight: '', height: '', head_circum: '', arm_circum: '', notes: '', preview: null, loading: false }
            ],
            nextId: 4,

            addRow() {
                this.rows.push({
                    id: this.nextId++,
                    child_id: '',
                    weight: '',
                    height: '',
                    head_circum: '',
                    arm_circum: '',
                    notes: '',
                    preview: null,
                    loading: false
                });
                this.$nextTick(() => {
                    if (window.refreshIcons) {
                        window.refreshIcons();
                    } else if (window.lucide && window.lucide.createIcons) {
                        window.lucide.createIcons();
                    }
                });
            },

            removeRow(index) {
                if (this.rows.length > 1) {
                    this.rows.splice(index, 1);
                    this.$nextTick(() => {
                        if (window.refreshIcons) {
                            window.refreshIcons();
                        } else if (window.lucide && window.lucide.createIcons) {
                            window.lucide.createIcons();
                        }
                    });
                }
            },

            async calculateRow(index) {
                const row = this.rows[index];
                if (!row.child_id || !row.weight || !row.height || parseFloat(row.weight) <= 0 || parseFloat(row.height) <= 0) {
                    row.preview = null;
                    return;
                }

                row.loading = true;
                try {
                    const response = await fetch('{{ route("measurements.preview") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            child_id: row.child_id,
                            weight: row.weight,
                            height: row.height,
                            measurement_date: this.measurementDate
                        })
                    });

                    if (response.ok) {
                        const data = await response.json();
                        row.preview = data;
                    } else {
                        row.preview = null;
                    }
                } catch (e) {
                    console.error('Preview error:', e);
                } finally {
                    row.loading = false;
                }
            }
        }
    }
</script>
@endpush
@endsection
