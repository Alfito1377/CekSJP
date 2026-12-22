<?php

namespace App\Http\Controllers;

use App\Queries\BpjsVisiteAuditQuery;
use App\Queries\MockBpjsVisiteAuditQuery;
use App\Services\BpjsSepCheckService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BpjsSepCheckController extends Controller
{
    public function index()
    {
        return view('sjp.cek-sjp');
    }

    public function check(Request $request, BpjsSepCheckService $service)
    {
        $validated = $request->validate([
            'no_sjp_raw' => ['required', 'string'],
            'id_jnsbiaya' => ['nullable', 'integer', 'min:1'],
            'bulan_krs' => ['nullable', 'integer', 'between:1,12'],
        ]);

        $noSjpList = $service->parseNoSjp($validated['no_sjp_raw']);
        $idJnsBiaya = (int) ($validated['id_jnsbiaya'] ?? 6);
        $bulanKrs = isset($validated['bulan_krs']) ? (int) $validated['bulan_krs'] : null;

        $query = $this->resolveQuery();
        $rows = $query->run($noSjpList, $idJnsBiaya, $bulanKrs);
        $result = $service->analyze($rows, $noSjpList);

        return view('sjp.cek-sjp', [
            'rawInput' => $validated['no_sjp_raw'],
            'idJnsBiaya' => $idJnsBiaya,
            'bulanKrs' => $bulanKrs,
            'rows' => $result['rows'],
            'notFound' => $result['not_found'],
            'summary' => $result['summary'],
        ]);
    }

    // public function exportCsv(Request $request, BpjsSepCheckService $service): StreamedResponse
    // {
    //     $validated = $request->validate([
    //         'no_sjp_raw' => ['required', 'string'],
    //         'id_jnsbiaya' => ['nullable', 'integer', 'min:1'],
    //         'bulan_krs' => ['nullable', 'integer', 'between:1,12'],
    //     ]);

    //     $noSjpList = $service->parseNoSjp($validated['no_sjp_raw']);
    //     $idJnsBiaya = (int) ($validated['id_jnsbiaya'] ?? 6);
    //     $bulanKrs = isset($validated['bulan_krs']) ? (int) $validated['bulan_krs'] : null;

    //     $query = $this->resolveQuery();
    //     $rows = $query->run($noSjpList, $idJnsBiaya, $bulanKrs);
    //     $result = $service->analyze($rows, $noSjpList);

    //     $filename = 'cek_sjp_wava_' . now()->format('Ymd_His') . '.csv';

    //     return response()->streamDownload(function () use ($result) {
    //         $out = fopen('php://output', 'w');
    //         fputcsv($out, [
    //             'no_sjp', 'tgl_mrs', 'tgl_krs', 'no_mr', 'id_mrs', 'nama_lengkap',
    //             'tgl_visite', 'uraian', 'dokter_yg_visite', 'dpjp', 'kode_tindakan',
    //             'tarif_ina', 'tarif_rs', 'selisih', 'bulan_krs', 'op_input', 'status', 'catatan',
    //         ]);

    //         foreach ($result['rows'] as $r) {
    //             fputcsv($out, [
    //                 $r['no_sjp'], $r['tgl_mrs'], $r['tgl_krs'], $r['no_mr'], $r['id_mrs'],
    //                 $r['nama_lengkap'], $r['tgl_visite'], $r['uraian'], $r['dokter_yg_visite'],
    //                 $r['dpjp'], $r['kode_tindakan'], $r['tarif_ina'], $r['tarif_rs'],
    //                 $r['selisih'], $r['bulan_krs'], $r['op_input'], $r['status'],
    //                 implode('; ', $r['issues']),
    //             ]);
    //         }
    //         fclose($out);
    //     }, $filename, [
    //         'Content-Type' => 'text/csv; charset=UTF-8',
    //     ]);
    // }
    public function exportExcel(Request $request, BpjsSepCheckService $service)
{
    $validated = $request->validate([
        'no_sjp_raw' => ['required', 'string'],
        'id_jnsbiaya' => ['nullable', 'integer', 'min:1'],
        'bulan_krs' => ['nullable', 'integer', 'between:1,12'],
    ]);

    $noSjpList = $service->parseNoSjp($validated['no_sjp_raw']);
    $idJnsBiaya = (int) ($validated['id_jnsbiaya'] ?? 6);
    $bulanKrs = isset($validated['bulan_krs']) ? (int) $validated['bulan_krs'] : null;

    $query = $this->resolveQuery();
    $rows = $query->run($noSjpList, $idJnsBiaya, $bulanKrs);
    $result = $service->analyze($rows, $noSjpList);

    $filename = 'cek_sjp_wava_' . now()->format('Ymd_His') . '.xls';

    return response(
        view('sjp.export-excel', ['rows' => $result['rows']])->render(),
        200,
        [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]
    );
}


    private function resolveQuery(): BpjsVisiteAuditQuery
    {
        return config('services.ceksjp.use_mock')
            ? app(MockBpjsVisiteAuditQuery::class)
            : app(BpjsVisiteAuditQuery::class);
    }
}
