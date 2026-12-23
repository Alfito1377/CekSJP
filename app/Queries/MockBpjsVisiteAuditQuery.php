<?php

namespace App\Queries;

class MockBpjsVisiteAuditQuery extends BpjsVisiteAuditQuery
{
    /**
     * @param  array<int, string>  $noSjpList
     * @return array<int, object>
     */
    public function run(array $noSjpList, int $idJnsBiaya = 6, ?int $bulanKrs = null): array
    {
        $samples = [
            (object) [
                'no_sjp' => '0185R0111025V001815',
                'tgl_mrs' => '2025-10-01',
                'tgl_krs' => '2025-10-04',
                'no_mr' => '001234',
                'id_mrs' => 90001,
                'nama_lengkap' => 'Jono Joni',
                'tgl_visite' => '2025-10-02',
                'uraian' => 'Visite Dokter Spesialis',
                'dokter_yg_visite' => 'IR DR. ALFITO DWI, SP.PD',
                'dpjp' => 'IR DR. ALFITO DWI, SP.PD',
                'kode_tindakan' => 'I-401',
                'tarif_ina' => 4500000,
                'tarif_rs' => 4200000,
                'bulan_krs' => 10,
                'op_input' => 'OPERATOR DUMMY',
            ],
            (object) [
                'no_sjp' => '0185R0111025V001884',
                'tgl_mrs' => '2025-10-05',
                'tgl_krs' => '2025-10-09',
                'no_mr' => '001235',
                'id_mrs' => 90002,
                'nama_lengkap' => 'PASIEN DUMMY DUA',
                'tgl_visite' => '2025-10-06',
                'uraian' => 'Visite Dokter Spesialis',
                'dokter_yg_visite' => 'IR DR. ALFITO DWI, SP.PD',
                'dpjp' => 'IR DR. ALFITO DWI, SP.PD',
                'kode_tindakan' => 'I-402',
                'tarif_ina' => 3100000,
                'tarif_rs' => 3800000,
                'bulan_krs' => 10,
                'op_input' => 'OPERATOR DUMMY',
            ],
            (object) [
                'no_sjp' => '0185R0111025V001996',
                'tgl_mrs' => '2025-11-02',
                'tgl_krs' => '2025-11-05',
                'no_mr' => '001236',
                'id_mrs' => 90003,
                'nama_lengkap' => 'PASIEN DUMMY TIGA',
                'tgl_visite' => '2025-11-03',
                'uraian' => 'Visite Dokter Spesialis',
                'dokter_yg_visite' => 'IR DR. ALFITO DWI, SP.PD',
                'dpjp' => null,
                'kode_tindakan' => null,
                'tarif_ina' => 0,
                'tarif_rs' => 2500000,
                'bulan_krs' => 11,
                'op_input' => 'OPERATOR DUMMY',
            ],
        ];

        $wanted = array_flip(array_map('strtoupper', $noSjpList));

        return array_values(array_filter($samples, function ($row) use ($wanted, $bulanKrs) {
            if (! isset($wanted[strtoupper($row->no_sjp)])) {
                return false;
            }
            if ($bulanKrs !== null && (int) $row->bulan_krs !== $bulanKrs) {
                return false;
            }
            return true;
        }));
    }
}
