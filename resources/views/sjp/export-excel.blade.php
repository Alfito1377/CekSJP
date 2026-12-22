<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        table { border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; font-size: 11pt; }
        th { background-color: #1e3a8a; color: #ffffff; font-weight: bold; border: 1px solid #cbd5e1; padding: 8px; }
        td { border: 1px solid #cbd5e1; padding: 6px 8px; vertical-align: top; }
        .warn { background-color: #fef3c7; }
        .num { text-align: right; mso-number-format: "#,##0"; }
        .text { mso-number-format: "\@"; }
        .title { font-size: 14pt; font-weight: bold; margin-bottom: 6px; }
    </style>
</head>
<body>
    <div class="title">CekSJP Wava — Rekap Audit Visite &amp; Tarif BPJS</div>
    <table>
        <thead>
            <tr>
                <th>No. SJP</th>
                <th>Tgl MRS</th>
                <th>Tgl KRS</th>
                <th>No. MR</th>
                <th>ID MRS</th>
                <th>Nama Pasien</th>
                <th>Tgl Visite</th>
                <th>Uraian</th>
                <th>Dokter Visite</th>
                <th>DPJP</th>
                <th>Kode</th>
                <th>Tarif INA</th>
                <th>Tarif RS</th>
                <th>Selisih</th>
                <th>Bulan</th>
                <th>Operator</th>
                <th>Status</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $r)
                <tr class="{{ $r['status'] === 'Perlu Dicek' ? 'warn' : '' }}">
                    <td class="text">{{ $r['no_sjp'] }}</td>
                    <td>{{ $r['tgl_mrs'] }}</td>
                    <td>{{ $r['tgl_krs'] }}</td>
                    <td class="text">{{ $r['no_mr'] }}</td>
                    <td>{{ $r['id_mrs'] }}</td>
                    <td>{{ $r['nama_lengkap'] }}</td>
                    <td>{{ $r['tgl_visite'] }}</td>
                    <td>{{ $r['uraian'] }}</td>
                    <td>{{ $r['dokter_yg_visite'] }}</td>
                    <td>{{ $r['dpjp'] }}</td>
                    <td class="text">{{ $r['kode_tindakan'] }}</td>
                    <td class="num">{{ $r['tarif_ina'] }}</td>
                    <td class="num">{{ $r['tarif_rs'] }}</td>
                    <td class="num">{{ $r['selisih'] }}</td>
                    <td>{{ $r['bulan_krs'] }}</td>
                    <td>{{ $r['op_input'] }}</td>
                    <td>{{ $r['status'] }}</td>
                    <td>{{ implode('; ', $r['issues']) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
