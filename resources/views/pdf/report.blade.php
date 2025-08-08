<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan #{{ $report->id }}</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #333; font-size: 12px; }
        .container { width: 100%; margin: 0 auto; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 24px; }
        .header p { margin: 0; font-size: 14px; color: #777; }
        .details-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .details-table th, .details-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .details-table th { background-color: #f2f2f2; width: 150px; }
        .section-title { font-size: 16px; font-weight: bold; margin-top: 20px; margin-bottom: 10px; border-bottom: 1px solid #ddd; padding-bottom: 5px; }
        .image-container { text-align: center; margin-top: 20px; }
        .image-container img { max-width: 80%; max-height: 300px; border: 1px solid #ddd; padding: 5px; }
        .no-image { color: #888; text-align: center; padding: 50px; border: 1px dashed #ccc; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Detail Laporan Kerusakan</h1>
            <p>careFacility - Laporan #{{ $report->id }}</p>
        </div>

        <div class="section-title">Informasi Utama</div>
        <table class="details-table">
            <tr>
                <th>Judul Laporan</th>
                <td>{{ $report->title }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>{{ $report->status }}</td>
            </tr>
            <tr>
                <th>Pelapor</th>
                <td>{{ $report->user->name ?? 'N/A' }} ({{ $report->user->role ?? 'N/A' }})</td>
            </tr>
            <tr>
                <th>Lokasi</th>
                <td>{{ $report->location->name_location ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Waktu Laporan</th>
                <td>{{ $report->created_at->format('d F Y, H:i') }} WIB</td>
            </tr>
            @if($report->verified_at)
            <tr>
                <th>Waktu Verifikasi</th>
                <td>{{ $report->verified_at->format('d F Y, H:i') }} WIB</td>
            </tr>
            @endif
        </table>

        <div class="section-title">Deskripsi Lengkap</div>
        <p>{{ $report->description }}</p>

        <div class="section-title">Bukti Gambar</div>
        <div class="image-container">
            {{-- --- PERBAIKAN UTAMA DI SINI --- --}}
            @if($report->getRawOriginal('image') && file_exists(public_path('storage/' . $report->getRawOriginal('image'))))
                {{-- Menggunakan path mentah untuk membangun path file yang benar --}}
                <img src="{{ public_path('storage/' . $report->getRawOriginal('image')) }}" alt="Gambar Bukti">
            @else
                <div class="no-image">Tidak ada gambar bukti yang diunggah atau file tidak ditemukan.</div>
            @endif
        </div>
    </div>
</body>
</html>
