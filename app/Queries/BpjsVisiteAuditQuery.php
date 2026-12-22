<?php

namespace App\Queries;

use Illuminate\Support\Facades\DB;

class BpjsVisiteAuditQuery
{
    /**
     * @param  array<int, string>  $noSjpList
     * @return array<int, object>
     */
    public function run(array $noSjpList, int $idJnsBiaya = 6, ?int $bulanKrs = null): array
    {
        if (empty($noSjpList)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($noSjpList), '?'));
        $params = $noSjpList;
        $params[] = $idJnsBiaya;

        $bulanClause = '';
        if ($bulanKrs !== null && $bulanKrs >= 1 && $bulanKrs <= 12) {
            $bulanClause = 'AND EXTRACT(month FROM m.tgl_krs) = ?';
            $params[] = $bulanKrs;
        }

        $sql = <<<SQL
SELECT
    m.no_sjp,
    m.tgl_mrs::date AS tgl_mrs,
    m.tgl_krs::date AS tgl_krs,
    m.no_mr,
    m.id_mrs,
    m.nama_lengkap,
    t.tgl_transaksi::date AS tgl_visite,
    trf.uraian,
    gk.nama_lengkap AS dokter_yg_visite,
    COALESCE(b.nama_dokter, UPPER(dok.nama_lengkap)) AS dpjp,
    b.kode_tindakan,
    b.jumlah::numeric AS tarif_ina,
    i.total::numeric AS tarif_rs,
    EXTRACT(month FROM m.tgl_krs)::int AS bulan_krs,
    gk1.nama_lengkap AS op_input
FROM tpp.gabung_mrs m
JOIN ply.tindakan t ON m.id_mrs = t.id_mrs
JOIN hrd.gabung_karyawan gk ON t.oleh = gk.id_karyawan
JOIN keu.m_tarif trf ON t.id_tarif = trf.id_tarif
LEFT JOIN bpj.bpjs_tmp b ON m.id_mrs = b.id_mrs
LEFT JOIN kas.invoice i ON m.id_mrs = i.id_mrs
LEFT JOIN hrd.gabung_karyawan gk1 ON t.operator = gk1.id_karyawan
LEFT JOIN LATERAL (
    SELECT x.id_mrs, x.nik, x.nama_lengkap, x.ruang
    FROM (
        SELECT gm.id_mrs, gk_rj.nik, gk_rj.nama_lengkap, gm.ruang
        FROM tpp.gabung_mrs gm
        LEFT JOIN hrd.gabung_karyawan gk_rj ON gm.dokter = gk_rj.id_karyawan
        WHERE gm.ri_rj = 'RJ' AND gm.id_mrs = m.id_mrs

        UNION ALL

        SELECT gm.id_mrs, gk_hd.nik, gk_hd.nama_lengkap, gm.ruang
        FROM tpp.gabung_mrs gm
        LEFT JOIN rkm.reg_hd rh ON gm.id_mrs = rh.id_mrs
        LEFT JOIN hrd.gabung_karyawan gk_hd ON rh.dokter_hd = gk_hd.id_karyawan
        WHERE gm.ri_rj = 'RJ' AND gm.id_mrs = m.id_mrs

        UNION ALL

        SELECT gm.id_mrs, gk_igd.nik, gk_igd.nama_lengkap, 'Bed IGD' AS ruang
        FROM tpp.gabung_mrs gm
        LEFT JOIN ply.tindakan t_igd ON gm.id_mrs = t_igd.id_mrs
        LEFT JOIN hrd.gabung_karyawan gk_igd ON t_igd.oleh = gk_igd.id_karyawan
        WHERE gm.ri_rj = 'RJ'
          AND gm.id_mrs = m.id_mrs
          AND t_igd.id_jnsbiaya = (
              SELECT id_jnsbiaya
              FROM sim.m_settingsystem
              WHERE deskripsi = 'DokterIGD' AND aktif = 1::bit
              LIMIT 1
          )

        UNION ALL

        SELECT ru.id_mrs, gk_ri.nik, gk_ri.nama_lengkap, 'RI' AS ruang
        FROM rkm.reg_unit ru
        LEFT JOIN hrd.gabung_karyawan gk_ri ON ru.dokter = gk_ri.id_karyawan
        WHERE ru.id_mrs = m.id_mrs
          AND ru.id_kamar IN (
              SELECT id_kamar FROM keu.m_kamar WHERE ri_rj = 'RI'
          )
    ) x
    WHERE x.nama_lengkap IS NOT NULL
    LIMIT 1
) dok ON TRUE
WHERE m.no_sjp IN ({$placeholders})
  AND trf.id_jnsbiaya = ?
  {$bulanClause}
ORDER BY m.id_mrs, t.tgl_transaksi
SQL;

        return DB::connection('pgsql_simrs_ro')->select($sql, $params);
    }
}
