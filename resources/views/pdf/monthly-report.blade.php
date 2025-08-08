<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Bulanan - {{ $monthName }} {{ $year }}</title>
    <style>
        @page { margin: 25px; }
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #333; font-size: 10px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 20px; }
        .header p { margin: 0; font-size: 12px; color: #777; }
        .report-table { width: 100%; border-collapse: collapse; }
        .report-table th, .report-table td { border: 1px solid #ccc; padding: 6px; text-align: left; }
        .report-table th { background-color: #f2f2f2; font-weight: bold; }
        .footer { position: fixed; bottom: 0px; left: 0px; right: 0px; height: 50px; text-align: center; font-size: 9px; color: #888; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Fasilitas Bulanan</h1>
        <p>careFacility - Periode: {{ $monthName }} {{ $year }}</p>
    </div>

    <table class="report-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Judul Laporan</th>
                <th>Pelapor</th>
                <th>Lokasi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reports as $report)
                <tr>
                    <td>{{ $report->id }}</td>
                    <td>{{ $report->created_at->format('d/m/Y') }}</td>
                    <td>{{ $report->title }}</td>
                    <td>{{ $report->user->name ?? 'N/A' }}</td>
                    <td>{{ $report->location->name_location ?? 'N/A' }}</td>
                    <td>{{ $report->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Tidak ada laporan pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen ini dibuat secara otomatis pada {{ now()->format('d F Y, H:i') }} WIB.
    </div>
</body>
</html>
