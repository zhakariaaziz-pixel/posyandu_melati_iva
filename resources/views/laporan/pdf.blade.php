<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $judul }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1f2937; }
        .header { border-bottom: 2px solid #0F5C56; padding-bottom: 8px; margin-bottom: 12px; }
        .header h1 { margin: 0; font-size: 15px; color: #0F5C56; }
        .header p { margin: 2px 0 0; font-size: 9px; color: #4b5563; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #cbd5e1; padding: 5px 6px; text-align: left; }
        th { background-color: #EEF7F6; color: #0B4641; font-weight: bold; }
        .footer { margin-top: 16px; font-size: 8.5px; color: #64748b; }
    </style>
</head>
<body>
    <div class="header">
        <h1>PELITA (Posyandu Melati IV A) — {{ $judul }}</h1>
        <p>Periode: {{ $periode }} | Dicetak oleh: {{ $dicetakOleh }} | Waktu cetak: {{ $waktuCetak }}</p>
    </div>

    <table>
        <thead>
            <tr>
                @foreach($headers as $h)
                    <th>{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
                <tr>
                    @foreach($row as $cell)
                        <td>{{ $cell }}</td>
                    @endforeach
                </tr>
            @empty
                <tr><td colspan="{{ count($headers) }}" style="text-align:center;">Tidak ada data untuk periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Catatan: Hasil skrining pada laporan ini merupakan alat bantu pemantauan awal, bukan diagnosis medis otomatis.
    </div>
</body>
</html>
