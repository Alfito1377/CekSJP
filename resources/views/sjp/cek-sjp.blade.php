<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CekSJP Wava — Audit Visite &amp; Tarif BPJS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
<div class="max-w-7xl mx-auto px-4 py-6 space-y-6">

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">CekSJP Wava</h1>
            <p class="text-sm text-slate-500">Audit visite, DPJP, dan perbandingan tarif INA vs tarif RS</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="px-2.5 py-1 text-xs font-medium rounded-full bg-emerald-100 text-emerald-800">
                Mode Read-Only
            </span>
            <a href="{{ route('bpjs.cek-sjp') }}" class="px-3 py-1.5 text-sm rounded-lg border border-slate-300 bg-white hover:bg-slate-100">
                Reset
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('bpjs.cek-sjp.check') }}" class="bg-white rounded-xl border border-slate-200 p-5 space-y-4 shadow-sm">
        @csrf
        <div>
            <label for="no_sjp_raw" class="block text-sm font-medium text-slate-700 mb-1">
                Daftar Nomor SEP (`no_sjp`) — pisahkan dengan Enter atau koma
            </label>
            <textarea
                id="no_sjp_raw"
                name="no_sjp_raw"
                rows="5"
                required
                placeholder="0185R0111025V001815&#10;0185R0111025V001884"
                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-blue-500 focus:outline-none"
            >{{ old('no_sjp_raw', $rawInput ?? '') }}</textarea>
            @error('no_sjp_raw')
                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">ID Jenis Biaya</label>
                <input type="number" name="id_jnsbiaya" value="{{ old('id_jnsbiaya', $idJnsBiaya ?? 6) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Filter Bulan KRS (Opsional)</label>
                <select name="bulan_krs" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Semua Bulan</option>
                    @for ($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" @selected((int) old('bulan_krs', $bulanKrs ?? 0) === $m)>Bulan {{ $m }}</option>
                    @endfor
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700">
                    Cek Data
                </button>
            </div>
        </div>
    </form>

    @isset($summary)
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <div class="text-xs text-slate-500">Total SEP Input</div>
                <div class="text-2xl font-bold mt-1">{{ $summary['total_input'] }}</div>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <div class="text-xs text-slate-500">SEP Ditemukan</div>
                <div class="text-2xl font-bold text-emerald-600 mt-1">{{ $summary['found'] }}</div>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <div class="text-xs text-slate-500">Tidak Ditemukan</div>
                <div class="text-2xl font-bold text-slate-700 mt-1">{{ $summary['not_found'] }}</div>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <div class="text-xs text-slate-500">Baris Perlu Dicek</div>
                <div class="text-2xl font-bold text-amber-600 mt-1">{{ $summary['issues'] }}</div>
            </div>
        </div>

        {{-- Toolbar & Tabel --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <span class="text-sm font-semibold">Hasil Audit ({{ count($rows) }} baris)</span>
                </div>
                <form method="POST" action="{{ route('bpjs.cek-sjp.export-excel') }}">
                    @csrf
                    <input type="hidden" name="no_sjp_raw" value="{{ $rawInput }}">
                    <input type="hidden" name="id_jnsbiaya" value="{{ $idJnsBiaya }}">
                    <input type="hidden" name="bulan_krs" value="{{ $bulanKrs }}">
                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-medium hover:bg-emerald-700">
                        Export CSV
                    </button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-xs">
                    <thead class="bg-slate-100 text-slate-600 uppercase">
                        <tr>
                            <th class="px-3 py-2 text-left">No. SJP</th>
                            <th class="px-3 py-2 text-left">No. MR / Nama</th>
                            <th class="px-3 py-2 text-left">Tgl MRS / KRS</th>
                            <th class="px-3 py-2 text-left">Tgl Visite / Uraian</th>
                            <th class="px-3 py-2 text-left">Dokter Visite</th>
                            <th class="px-3 py-2 text-left">DPJP</th>
                            <th class="px-3 py-2 text-right">Tarif INA</th>
                            <th class="px-3 py-2 text-right">Tarif RS</th>
                            <th class="px-3 py-2 text-right">Selisih</th>
                            <th class="px-3 py-2 text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($rows as $r)
                            <tr class="{{ $r['status'] === 'Perlu Dicek' ? 'bg-amber-50' : '' }}">
                                <td class="px-3 py-2 font-mono">{{ $r['no_sjp'] }}</td>
                                <td class="px-3 py-2">
                                    <div class="font-medium">{{ $r['nama_lengkap'] }}</div>
                                    <div class="text-slate-500">{{ $r['no_mr'] }} (ID: {{ $r['id_mrs'] }})</div>
                                </td>
                                <td class="px-3 py-2">{{ $r['tgl_mrs'] }}<br><span class="text-slate-500">{{ $r['tgl_krs'] }}</span></td>
                                <td class="px-3 py-2">{{ $r['tgl_visite'] }}<br><span class="text-slate-500">{{ $r['uraian'] }}</span></td>
                                <td class="px-3 py-2">{{ $r['dokter_yg_visite'] }}</td>
                                <td class="px-3 py-2">{{ $r['dpjp'] ?: '-' }}</td>
                                <td class="px-3 py-2 text-right font-mono">{{ number_format($r['tarif_ina'], 0, ',', '.') }}</td>
                                <td class="px-3 py-2 text-right font-mono">{{ number_format($r['tarif_rs'], 0, ',', '.') }}</td>
                                <td class="px-3 py-2 text-right font-mono {{ $r['selisih'] < 0 ? 'text-red-600 font-semibold' : '' }}">
                                    {{ number_format($r['selisih'], 0, ',', '.') }}
                                </td>
                                <td class="px-3 py-2">
                                    @if ($r['status'] === 'OK')
                                        <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700">OK</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800">
                                            {{ implode(', ', $r['issues']) }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="px-3 py-6 text-center text-slate-500">
                                    Tidak ada data yang cocok untuk daftar SEP tersebut.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if (!empty($notFound))
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <h2 class="text-sm font-semibold text-slate-800 mb-2">SEP Tidak Ditemukan ({{ count($notFound) }})</h2>
                <textarea readonly rows="3" class="w-full rounded-lg border border-slate-200 bg-slate-50 p-2 text-xs font-mono">{{ implode("\n", $notFound) }}</textarea>
            </div>
        @endif
    @endisset

</div>
</body>
</html>
