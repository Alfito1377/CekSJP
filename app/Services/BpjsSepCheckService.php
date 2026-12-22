<?php

namespace App\Services;

class BpjsSepCheckService
{
    /**
     * @return array<int, string>
     */
    public function parseNoSjp(string $raw): array
    {
        $parts = preg_split('/[\s,;]+/', trim($raw)) ?: [];
        $clean = array_filter(array_map(fn ($v) => strtoupper(trim($v)), $parts));

        return array_values(array_unique($clean));
    }

    /**
     * @param  array<int, object>  $rows
     * @param  array<int, string>  $inputSjp
     * @return array{rows: array<int, array<string, mixed>>, not_found: array<int, string>, summary: array<string, int>}
     */
    public function analyze(array $rows, array $inputSjp): array
    {
        $foundSjp = [];
        $processed = [];
        $issueCount = 0;

        foreach ($rows as $row) {
            $foundSjp[] = strtoupper((string) $row->no_sjp);

            $tarifIna = $row->tarif_ina !== null ? (float) $row->tarif_ina : 0.0;
            $tarifRs = $row->tarif_rs !== null ? (float) $row->tarif_rs : 0.0;
            $selisih = $tarifIna - $tarifRs;

            $issues = [];
            if (empty(trim((string) $row->dpjp))) {
                $issues[] = 'DPJP kosong';
            } elseif (strtoupper(trim((string) $row->dokter_yg_visite)) !== strtoupper(trim((string) $row->dpjp))) {
                $issues[] = 'Visite != DPJP';
            }

            if ($selisih < 0) {
                $issues[] = 'Tarif INA < RS';
            }

            if (! empty($issues)) {
                $issueCount++;
            }

            $processed[] = [
                'no_sjp' => $row->no_sjp,
                'tgl_mrs' => $row->tgl_mrs,
                'tgl_krs' => $row->tgl_krs,
                'no_mr' => $row->no_mr,
                'id_mrs' => $row->id_mrs,
                'nama_lengkap' => $row->nama_lengkap,
                'tgl_visite' => $row->tgl_visite,
                'uraian' => $row->uraian,
                'dokter_yg_visite' => $row->dokter_yg_visite,
                'dpjp' => $row->dpjp,
                'kode_tindakan' => $row->kode_tindakan,
                'tarif_ina' => $tarifIna,
                'tarif_rs' => $tarifRs,
                'selisih' => $selisih,
                'bulan_krs' => $row->bulan_krs,
                'op_input' => $row->op_input,
                'issues' => $issues,
                'status' => empty($issues) ? 'OK' : 'Perlu Dicek',
            ];
        }

        $foundUnique = array_unique($foundSjp);
        $notFound = array_values(array_diff($inputSjp, $foundUnique));

        return [
            'rows' => $processed,
            'not_found' => $notFound,
            'summary' => [
                'total_input' => count($inputSjp),
                'found' => count($foundUnique),
                'not_found' => count($notFound),
                'issues' => $issueCount,
            ],
        ];
    }
}
