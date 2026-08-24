<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Pelatihan Online</title>
    <style>
        body { font-family: Helvetica, Arial, sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 25px; border-bottom: 2px solid #664930; padding-bottom: 15px; }
        .header h2 { margin: 0; color: #664930; text-transform: uppercase; font-size: 18px; letter-spacing: 1px; }
        .header p { margin: 5px 0 0; color: #997E67; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; vertical-align: middle; }
        th { background-color: #664930; color: #FFDBBB; font-weight: bold; text-align: center; text-transform: uppercase; font-size: 11px; }
        .text-center { text-align: center; }
        .img-poster { width: 70px; height: auto; border-radius: 4px; }
        .footer { margin-top: 40px; text-align: right; font-size: 10px; color: #777; border-top: 1px dashed #ddd; padding-top: 10px; }
    </style>
</head>
<body>

    <div class="header">
        <h2>Laporan Data Pelatihan Online</h2>
        <p>Dicetak pada: {{ \Carbon\Carbon::now()->format('d F Y, H:i') }} WIB</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Poster</th>
                <th width="25%">Tema Pelatihan</th>
                <th width="20%">Mentor Utama</th>
                <th width="15%">Platform</th>
                <th width="20%">Jadwal Pelaksanaan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pelatihans as $index => $p)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">
                    <img src="{{ public_path('storage/'.$p->gambar) }}" class="img-poster">
                </td>
                <td style="font-weight: bold; color: #664930;">{{ $p->tema }}</td>
                <td>{{ $p->mentor }}</td>
                <td>{{ $p->platform }}</td>
                <td>{{ \Carbon\Carbon::parse($p->waktu)->format('d-m-Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak dari Sistem Kelola Web Pelatihan &copy; {{ date('Y') }} - Universitas Pamulang
    </div>

</body>
</html>