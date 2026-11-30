<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tiket Antrean {{ $queueTicket->nomor_antrean }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #0f172a; margin: 16px; }
        .box { border: 2px solid #059669; border-radius: 10px; padding: 16px; }
        .header { text-align: center; border-bottom: 1px dashed #94a3b8; padding-bottom: 10px; }
        .title { font-size: 13px; font-weight: bold; color: #047857; }
        .number { font-size: 32px; font-weight: bold; margin: 8px 0; color: #0f172a; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        td { padding: 5px 2px; border-bottom: 1px solid #e2e8f0; }
        .label { color: #64748b; width: 42%; }
        .val { font-weight: bold; text-align: right; }
        .footer { margin-top: 14px; font-size: 9px; text-align: center; color: #475569; }
    </style>
</head>
<body>
    <div class="box">
        <div class="header">
            <div class="title">{{ $setting->nama }}</div>
            <div>{{ $setting->dinas }}</div>
            <div class="number">{{ $queueTicket->nomor_antrean }}</div>
            <div>Poli Tujuan: <strong>{{ $queueTicket->poli->nama }}</strong> ({{ $queueTicket->poli->ruangan }})</div>
        </div>

        <table>
            <tr>
                <td class="label">Nama Pasien</td>
                <td class="val">{{ $queueTicket->nama_pasien }}</td>
            </tr>
            <tr>
                <td class="label">NIK</td>
                <td class="val">{{ $queueTicket->nik }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Kunjungan</td>
                <td class="val">{{ $queueTicket->tanggal_kunjungan->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td class="label">Pembiayaan</td>
                <td class="val">{{ $queueTicket->jenis_pasien }}</td>
            </tr>
            <tr>
                <td class="label">Status Antrean</td>
                <td class="val">{{ $queueTicket->status }}</td>
            </tr>
        </table>

        <div class="footer">
            Harap tiba 15 menit sebelum jam pelayanan dimulai dengan membawa KTP / Kartu BPJS asli.<br>
            {{ $setting->alamat }}
        </div>
    </div>
</body>
</html>
