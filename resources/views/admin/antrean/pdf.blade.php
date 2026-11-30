<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Antrean Pasien — {{ $tanggal }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #0f172a; }
        .header { border-bottom: 2px solid #059669; padding-bottom: 8px; margin-bottom: 14px; }
        .header h1 { margin: 0; font-size: 16px; color: #047857; }
        .header p { margin: 2px 0 0; font-size: 10px; color: #475569; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #ecfdf5; border: 1px solid #cbd5e1; padding: 6px; text-align: left; font-size: 10px; }
        td { border: 1px solid #e2e8f0; padding: 6px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $setting->nama }} — Rekapitulasi Antrean Pasien</h1>
        <p>{{ $setting->dinas }} | Tanggal Kunjungan: {{ $tanggal }} | Dicetak: {{ now('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Antrean</th>
                <th>NIK</th>
                <th>Nama Pasien</th>
                <th>Poli Tujuan</th>
                <th>Jenis</th>
                <th>Keluhan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($queues as $index => $q)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $q->nomor_antrean }}</strong></td>
                    <td>{{ $q->nik }}</td>
                    <td>{{ $q->nama_pasien }}</td>
                    <td>{{ $q->poli->nama }}</td>
                    <td>{{ $q->jenis_pasien }}</td>
                    <td>{{ $q->keluhan ?: '-' }}</td>
                    <td>{{ $q->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
