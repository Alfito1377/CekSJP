<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CekSJP Wava</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
    <main class="mx-auto max-w-[1600px] space-y-6 px-4 py-6 sm:px-6 lg:px-8">

        {{-- Header --}}
        <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="flex items-center gap-2">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 11l3 3L22 4" />
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                        </svg>
                    </span>
                    <div>
                        <h1 class="text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">CekSJP Wava</h1>
                        <p class="text-sm text-slate-500">Pemeriksaan dan audit data SEP</p>
                    </div>
                </div>
            </div>

            {{-- <div class="flex items-center gap-2 self-start sm:self-auto">
                <span
                    class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    Mode Read-Only
                </span>
                <a href="{{ route('bpjs.cek-sjp') }}"
                    class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100">
                    Reset
                </a>
            </div> --}}
        </header>

        {{-- Form pemeriksaan --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                <h2 class="text-base font-semibold text-slate-900">Input data pemeriksaan</h2>
                <p class="mt-1 text-sm text-slate-500">Masukkan satu atau beberapa nomor SEP untuk mulai melakukan
                    pengecekan.</p>
            </div>

            <form method="POST" action="{{ route('bpjs.cek-sjp.check') }}" class="space-y-5 p-5 sm:p-6">
                @csrf

                <div>
                    <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                        <label for="no_sjp_raw" class="text-sm font-semibold text-slate-700">
                            Daftar Nomor SEP <span class="text-red-500">*</span>
                        </label>
                        <span class="text-xs text-slate-400">Satu nomor SEP per baris</span>
                    </div>

                    <textarea id="no_sjp_raw" name="no_sjp_raw" rows="5" required
                        placeholder="Contoh:&#10;0185R0111025V001815&#10;0185R0111025V001884"
                        class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 font-mono text-sm leading-6 text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-500/10">{{ old('no_sjp_raw', $rawInput ?? '') }}</textarea>

                    @error('no_sjp_raw')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-2 text-xs text-slate-500">Pastikan nomor SEP sudah benar sebelum menekan tombol cek
                        data.</p>
                </div>

                <div class="grid grid-cols-1 gap-4 border-t border-slate-100 pt-5 sm:grid-cols-2 lg:grid-cols-3">
                    <div>
                        <label for="id_jnsbiaya" class="mb-2 block text-sm font-medium text-slate-700">ID Jenis
                            Biaya</label>
                        <input id="id_jnsbiaya" type="number" name="id_jnsbiaya"
                            value="{{ old('id_jnsbiaya', $idJnsBiaya ?? 6) }}"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/10">
                    </div>

                    <div>
                        <label for="bulan_krs" class="mb-2 block text-sm font-medium text-slate-700">Bulan KRS</label>
                        <select id="bulan_krs" name="bulan_krs"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/10">
                            <option value="">Semua Bulan</option>
                            @for ($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" @selected((int) old('bulan_krs', $bulanKrs ?? 0) === $m)>Bulan
                                    {{ $m }}</option>
                            @endfor
                        </select>
                    </div>


                    <div class="flex flex-col gap-2 sm:flex-row sm:items-end">
                        <button type="submit"
                            class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                            Cek Data SEP
                        </button>

                        <a href="{{ route('bpjs.cek-sjp') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </section>

        @isset($summary)
            {{-- Ringkasan --}}
            <section class="space-y-3">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Ringkasan pemeriksaan</h2>
                    <p class="mt-1 text-sm text-slate-500">Gambaran hasil pengecekan dari nomor SEP yang dimasukkan.</p>
                </div>

                <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <p class="text-xs font-medium text-slate-500">Total SEP Input</p>
                        <p class="mt-2 text-2xl font-bold tabular-nums text-slate-900">{{ $summary['total_input'] }}</p>
                    </div>
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50/50 p-4">
                        <p class="text-xs font-medium text-emerald-700">SEP Ditemukan</p>
                        <p class="mt-2 text-2xl font-bold tabular-nums text-emerald-700">{{ $summary['found'] }}</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <p class="text-xs font-medium text-slate-500">Tidak Ditemukan</p>
                        <p class="mt-2 text-2xl font-bold tabular-nums text-slate-700">{{ $summary['not_found'] }}</p>
                    </div>
                    <div class="rounded-2xl border border-amber-200 bg-amber-50/60 p-4">
                        <p class="text-xs font-medium text-amber-700">Perlu Dicek</p>
                        <p class="mt-2 text-2xl font-bold tabular-nums text-amber-700">{{ $summary['issues'] }}</p>
                    </div>
                </div>
            </section>

            {{-- Hasil audit --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div
                    class="flex flex-col gap-3 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div>
                        <h2 class="font-semibold text-slate-900">Hasil audit</h2>
                        <p class="mt-1 text-xs text-slate-500">{{ count($rows) }} baris data hasil pemeriksaan</p>
                    </div>

                    <form method="POST" action="{{ route('bpjs.cek-sjp.export-excel') }}">
                        @csrf
                        <input type="hidden" name="no_sjp_raw" value="{{ $rawInput }}">
                        <input type="hidden" name="id_jnsbiaya" value="{{ $idJnsBiaya }}">
                        <input type="hidden" name="bulan_krs" value="{{ $bulanKrs }}">
                        <button type="submit"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-emerald-600 bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700 sm:w-auto">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                <path d="M14 2v6h6M8 13h8M8 17h8" />
                            </svg>
                            Export Excel
                        </button>
                    </form>
                </div>

                @if (!empty($rows))
                    <div class="space-y-3 border-b border-slate-100 bg-slate-50/70 px-5 py-4 sm:px-6">
                        <div class="flex flex-wrap items-center gap-2" id="statusFilterGroup">
                            <button type="button" data-filter="all"
                                class="filter-btn rounded-lg bg-slate-800 px-3 py-2 text-xs font-semibold text-white transition">
                                Semua ({{ count($rows) }})
                            </button>
                            <button type="button" data-filter="Perlu Dicek"
                                class="filter-btn rounded-lg border border-amber-200 bg-white px-3 py-2 text-xs font-medium text-amber-800 transition hover:bg-amber-50">
                                Perlu Dicek ({{ collect($rows)->where('status', 'Perlu Dicek')->count() }})
                            </button>
                            <button type="button" data-filter="OK"
                                class="filter-btn rounded-lg border border-emerald-200 bg-white px-3 py-2 text-xs font-medium text-emerald-800 transition hover:bg-emerald-50">
                                OK ({{ collect($rows)->where('status', 'OK')->count() }})
                            </button>
                        </div>

                        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                            <label class="relative block w-full sm:max-w-sm">
                                <span class="sr-only">Cari data audit</span>
                                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="11" cy="11" r="7" />
                                    <path d="m20 20-4-4" />
                                </svg>
                                <input type="search" id="tableSearchInput"
                                    placeholder="Cari nomor SEP, MR, nama, dokter..."
                                    class="w-full rounded-lg border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/10">
                            </label>
                            <span id="visibleRowCount" class="text-xs text-slate-500">{{ count($rows) }} dari
                                {{ count($rows) }} data</span>
                        </div>
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-[1400px] w-full text-left text-xs">
                        <thead class="bg-slate-100 text-[11px] font-semibold uppercase tracking-wide text-slate-600">
                            <tr>
                                <th class="px-3 py-3">No. SEP</th>
                                <th class="px-3 py-3">No. MR</th>
                                <th class="px-3 py-3">ID MRS</th>
                                <th class="px-3 py-3">Nama Pasien</th>
                                <th class="px-3 py-3">Tgl MRS</th>
                                <th class="px-3 py-3">Tgl KRS</th>
                                <th class="px-3 py-3 text-center">Bln KRS</th>
                                <th class="px-3 py-3">Tgl Visite</th>
                                <th class="px-3 py-3">Kode Tindakan</th>
                                <th class="px-3 py-3">Uraian</th>
                                <th class="px-3 py-3">Dokter Visite</th>
                                <th class="px-3 py-3">DPJP</th>
                                <th class="px-3 py-3 text-right">Tarif INA</th>
                                <th class="px-3 py-3 text-right">Tarif RS</th>
                                <th class="px-3 py-3 text-right">Selisih</th>
                                <th class="px-3 py-3">Status</th>
                                <th class="px-3 py-3">Op. Input</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($rows as $r)
                                <tr class="audit-row transition hover:bg-blue-50/40 {{ $r['status'] === 'Perlu Dicek' ? 'bg-amber-50/40' : 'bg-white' }}"
                                    data-status="{{ $r['status'] }}">
                                    <td class="whitespace-nowrap px-3 py-3 font-mono text-slate-700">{{ $r['no_sjp'] }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3 font-mono">{{ $r['no_mr'] }}</td>
                                    <td class="whitespace-nowrap px-3 py-3 font-mono">{{ $r['id_mrs'] }}</td>
                                    <td class="px-3 py-3 font-semibold text-slate-800">{{ $r['nama_lengkap'] }}</td>
                                    <td class="whitespace-nowrap px-3 py-3">{{ $r['tgl_mrs'] }}</td>
                                    <td class="whitespace-nowrap px-3 py-3">{{ $r['tgl_krs'] }}</td>
                                    <td class="px-3 py-3 text-center">{{ $r['bulan_krs'] }}</td>
                                    <td class="whitespace-nowrap px-3 py-3">{{ $r['tgl_visite'] }}</td>
                                    <td class="whitespace-nowrap px-3 py-3 font-mono">{{ $r['kode_tindakan'] ?: '-' }}
                                    </td>
                                    <td class="min-w-[200px] whitespace-normal px-3 py-3">{{ $r['uraian'] }}</td>
                                    <td class="px-3 py-3">{{ $r['dokter_yg_visite'] }}</td>
                                    <td class="px-3 py-3">{{ $r['dpjp'] ?: '-' }}</td>
                                    <td class="whitespace-nowrap px-3 py-3 text-right font-mono">
                                        {{ number_format($r['tarif_ina'], 0, ',', '.') }}</td>
                                    <td class="whitespace-nowrap px-3 py-3 text-right font-mono">
                                        {{ number_format($r['tarif_rs'], 0, ',', '.') }}</td>
                                    <td
                                        class="whitespace-nowrap px-3 py-3 text-right font-mono {{ $r['selisih'] < 0 ? 'font-semibold text-red-600' : 'text-slate-700' }}">
                                        {{ number_format($r['selisih'], 0, ',', '.') }}
                                    </td>
                                    <td class="min-w-[140px] whitespace-normal px-3 py-3">
                                        @if ($r['status'] === 'OK')
                                            <span
                                                class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">OK</span>
                                        @else
                                            <span
                                                class="inline-flex rounded-lg bg-amber-100 px-2.5 py-1 text-[11px] font-medium leading-5 text-amber-800">{{ implode(', ', $r['issues']) }}</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3 text-slate-600">{{ $r['op_input'] ?: '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="17" class="px-4 py-10 text-center text-sm text-slate-500">
                                        Tidak ada data yang cocok untuk daftar SEP tersebut.
                                    </td>
                                </tr>
                            @endforelse
                            <tr id="noMatchRow" class="hidden">
                                <td colspan="17" class="px-4 py-10 text-center text-sm text-slate-500">
                                    Tidak ada data yang cocok dengan filter atau kata kunci.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-slate-100 px-5 py-3 text-xs text-slate-500">
                    Geser tabel ke samping untuk melihat seluruh kolom data.
                </div>
            </section>

            {{-- SEP tidak ditemukan --}}
            @if (!empty($notFound))
                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h2 class="font-semibold text-slate-900">SEP tidak ditemukan</h2>
                            <p class="mt-1 text-sm text-slate-500">{{ count($notFound) }} nomor SEP tidak ditemukan pada
                                data.</p>
                        </div>
                        <button type="button" id="copyNotFoundBtn" data-copy="{{ implode("\n", $notFound) }}"
                            class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                            Salin daftar SEP
                        </button>
                    </div>
                    <textarea readonly rows="3"
                        class="mt-4 w-full rounded-xl border border-slate-200 bg-slate-50 p-3 font-mono text-xs leading-6 text-slate-700">{{ implode("\n", $notFound) }}</textarea>
                </section>
            @endif
        @endisset
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const searchInput = document.getElementById('tableSearchInput');
            const filterButtons = document.querySelectorAll('.filter-btn');
            const rows = Array.from(document.querySelectorAll('.audit-row'));
            const countLabel = document.getElementById('visibleRowCount');
            const noMatchRow = document.getElementById('noMatchRow');
            const copyBtn = document.getElementById('copyNotFoundBtn');

            let activeFilter = 'all';

            function applyFilters() {
                const keyword = (searchInput?.value || '').trim().toLowerCase();
                let visible = 0;

                rows.forEach((row) => {
                    const status = row.getAttribute('data-status') || '';
                    const text = row.textContent.toLowerCase();
                    const matchStatus = activeFilter === 'all' || status === activeFilter;
                    const matchKeyword = keyword === '' || text.includes(keyword);
                    const show = matchStatus && matchKeyword;

                    row.classList.toggle('hidden', !show);
                    if (show) visible++;
                });

                if (countLabel) countLabel.textContent = `${visible} dari ${rows.length} data`;
                if (noMatchRow) noMatchRow.classList.toggle('hidden', visible > 0 || rows.length === 0);
            }

            filterButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    activeFilter = button.getAttribute('data-filter') || 'all';

                    filterButtons.forEach((item) => {
                        item.classList.remove('bg-slate-800', 'text-white');
                        item.classList.add('border', 'bg-white');
                    });

                    button.classList.remove('border', 'bg-white');
                    button.classList.add('bg-slate-800', 'text-white');
                    applyFilters();
                });
            });

            searchInput?.addEventListener('input', applyFilters);

            copyBtn?.addEventListener('click', async () => {
                const text = copyBtn.getAttribute('data-copy') || '';
                const original = copyBtn.textContent;

                try {
                    await navigator.clipboard.writeText(text);
                    copyBtn.textContent = 'Berhasil disalin';
                } catch {
                    copyBtn.textContent = 'Gagal menyalin';
                }

                window.setTimeout(() => {
                    copyBtn.textContent = original;
                }, 1800);
            });
        });
    </script>
</body>

</html>
