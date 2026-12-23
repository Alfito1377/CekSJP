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
        [$validated, $result] = $this->buildAuditResult($request, $service);

        return view('sjp.cek-sjp', [
            'rawInput' => $validated['no_sjp_raw'],
            'idJnsBiaya' => (int) ($validated['id_jnsbiaya'] ?? 6),
            'bulanKrs' => isset($validated['bulan_krs']) ? (int) $validated['bulan_krs'] : null,
            'rows' => $result['rows'],
            'notFound' => $result['not_found'],
            'summary' => $result['summary'],
        ]);
    }


    public function exportExcel(Request $request, BpjsSepCheckService $service): StreamedResponse
    {
        [, $result] = $this->buildAuditResult($request, $service);

        $filename = 'cek_sjp_wava_' . now()->format('Ymd_His') . '.xlsx';

        return response()->streamDownload(function () use ($result) {

            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setTitle('Rekap Audit SJP');
            $sheet->setShowGridlines(false);

            // JUDUL
            $sheet->mergeCells('A1:R1');
            $sheet->setCellValue('A1', 'Rekap SJP');

            $sheet->mergeCells('A2:R2');
            $sheet->setCellValue(
                'A2',
                'CekSJP Wava | Tanggal Export: ' . now()->format('d/m/Y H:i')
            );

            $sheet->getStyle('A1')->applyFromArray([
                'font' => [
                    'bold' => true,
                    'size' => 16,
                    'color' => ['rgb' => '1F2937'],
                ],
            ]);

            $sheet->getStyle('A2')->applyFromArray([
                'font' => [
                    'size' => 9,
                    'color' => ['rgb' => '6B7280'],
                ],
            ]);

            $sheet->getRowDimension(1)->setRowHeight(28);
            $sheet->getRowDimension(2)->setRowHeight(22);

            // HEADER
            $headers = [
                'No. SJP',
                'Tgl MRS',
                'Tgl KRS',
                'No. MR',
                'ID MRS',
                'Nama Pasien',
                'Tgl Visite',
                'Uraian',
                'Dokter Visite',
                'DPJP',
                'Kode Tindakan',
                'Tarif INA',
                'Tarif RS',
                'Selisih',
                'Bulan KRS',
                'Operator Input',
                'Status',
                'Catatan',
            ];

            $sheet->fromArray($headers, null, 'A4');

            $sheet->getStyle('A4:R4')->applyFromArray([
                'font' => [
                    'bold' => true,
                    'size' => 10,
                    'color' => ['rgb' => '24476B'],
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'DCEBFA'],
                ],
                'alignment' => [
                    'vertical' => 'center',
                    'horizontal' => 'center',
                    'wrapText' => true,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        'color' => ['rgb' => 'B8C7D9'],
                    ],
                ],
            ]);

            $sheet->getRowDimension(4)->setRowHeight(32);

            // DATA
            $row = 5;

            foreach ($result['rows'] as $r) {

                $data = [
                    (string) $r['no_sjp'],
                    (string) $r['tgl_mrs'],
                    (string) $r['tgl_krs'],
                    (string) $r['no_mr'],
                    (string) $r['id_mrs'],
                    (string) $r['nama_lengkap'],
                    (string) $r['tgl_visite'],
                    (string) $r['uraian'],
                    (string) $r['dokter_yg_visite'],
                    (string) ($r['dpjp'] ?? ''),
                    (string) ($r['kode_tindakan'] ?? ''),
                    (float) $r['tarif_ina'],
                    (float) $r['tarif_rs'],
                    (float) $r['selisih'],
                    (int) $r['bulan_krs'],
                    (string) ($r['op_input'] ?? ''),
                    (string) $r['status'],
                    implode('; ', $r['issues']),
                ];

                $sheet->fromArray($data, null, 'A' . $row);

                foreach (['A', 'D', 'E', 'K'] as $column) {
                    $index = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($column) - 1;

                    $sheet->getCell($column . $row)->setValueExplicit(
                        $data[$index],
                        \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
                    );
                }

                if ($r['status'] === 'Perlu Dicek') {
                    $sheet->getStyle("Q{$row}")->applyFromArray([
                        'font' => [
                            'bold' => true,
                            'color' => ['rgb' => '92400E'],
                        ],
                        'fill' => [
                            'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                            'startColor' => ['rgb' => 'FEF3C7'],
                        ],
                    ]);
                } else {
                    $sheet->getStyle("Q{$row}")->applyFromArray([
                        'font' => [
                            'color' => ['rgb' => '166534'],
                        ],
                    ]);
                }

                $sheet->getRowDimension($row)->setRowHeight(23);

                $row++;
            }

            $lastRow = max(4, $row - 1);

            // FORMAT ISI TABEL
            if ($lastRow >= 5) {

                $sheet->getStyle("A5:R{$lastRow}")->applyFromArray([
                    'font' => [
                        'size' => 10,
                        'color' => ['rgb' => '374151'],
                    ],
                    'alignment' => [
                        'vertical' => 'center',
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['rgb' => 'D1D5DB'],
                        ],
                    ],
                ]);

                $sheet->getStyle("L5:N{$lastRow}")
                    ->getNumberFormat()
                    ->setFormatCode('"Rp" #,##0');

                $sheet->getStyle("L5:N{$lastRow}")
                    ->getAlignment()
                    ->setHorizontal('right');

                // Bungkus teks untuk kolom panjang
                foreach (['F', 'H', 'I', 'J', 'R'] as $column) {
                    $sheet->getStyle("{$column}5:{$column}{$lastRow}")
                        ->getAlignment()
                        ->setWrapText(true);
                }

                // Filter
                $sheet->setAutoFilter("A4:R{$lastRow}");
            }

            // LEBAR KOLOM
            $widths = [
                'A' => 19,
                'B' => 13,
                'C' => 13,
                'D' => 14,
                'E' => 13,
                'F' => 24,
                'G' => 13,
                'H' => 28,
                'I' => 22,
                'J' => 22,
                'K' => 16,
                'L' => 16,
                'M' => 16,
                'N' => 16,
                'O' => 12,
                'P' => 17,
                'Q' => 16,
                'R' => 40,
            ];

            foreach ($widths as $column => $width) {
                $sheet->getColumnDimension($column)->setWidth($width);
            }

            // PENGATURAN TAMPILAN
            $sheet->freezePane('A5');

            $sheet->getPageSetup()->setOrientation(
                \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE
            );

            $sheet->getPageSetup()->setFitToWidth(1);
            $sheet->getPageSetup()->setFitToHeight(0);
            $sheet->getPageSetup()->setFitToPage(true);

            // EXPORT
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save('php://output');

            $spreadsheet->disconnectWorksheets();
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * @return array{0: array<string, mixed>, 1: array{rows: array<int, array<string, mixed>>, not_found: array<int, string>, summary: array<string, int>}}
     */
    private function buildAuditResult(Request $request, BpjsSepCheckService $service): array
    {
        $validated = $request->validate([
            'no_sjp_raw' => ['required', 'string'],
            'id_jnsbiaya' => ['nullable', 'integer', 'min:1'],
            'bulan_krs' => ['nullable', 'integer', 'between:1,12'],
        ]);

        $noSjpList = $service->parseNoSjp($validated['no_sjp_raw']);
        $idJnsBiaya = (int) ($validated['id_jnsbiaya'] ?? 6);
        $bulanKrs = isset($validated['bulan_krs']) ? (int) $validated['bulan_krs'] : null;

        $rows = $this->resolveQuery()->run($noSjpList, $idJnsBiaya, $bulanKrs);
        $result = $service->analyze($rows, $noSjpList);

        return [$validated, $result];
    }

    private function resolveQuery(): BpjsVisiteAuditQuery
    {
        return config('services.ceksjp.use_mock')
            ? app(MockBpjsVisiteAuditQuery::class)
            : app(BpjsVisiteAuditQuery::class);
    }
}
