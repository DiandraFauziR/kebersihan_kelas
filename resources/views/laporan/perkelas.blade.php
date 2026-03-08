<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Per Kelas</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }
        th {
            background: #f2f2f2;
        }
        .header {
            text-align: center;
        }
        .logo {
            width: 80px;
            margin-bottom: 5px;
        }
        .info {
            margin-top: 10px;
        }
        .foto {
            width: 70px;
            height: auto;
        }
    </style>
</head>
<body>

<div class="header">
    <img src="{{ public_path('logo.png') }}" class="logo">
    <h2>LAPORAN PENILAIAN KEBERSIHAN</h2>
    <h3>KELAS {{ $kelas->nama_kelas }}</h3>
    <p>Periode: {{ $dari }} s/d {{ $sampai }}</p>
    <p>Tanggal Cetak: {{ date('d-m-Y') }}</p>
</div>

<div class="info">
    <p><strong>Rata-rata Skor:</strong> {{ number_format($rata, 2) }}</p>
</div>

<table>
    <tr>
        <th>No</th>
        <th>Tanggal</th>
        <th>Skor Total</th>
        <th>Catatan</th>
        <th>Foto</th>
    </tr>

    @foreach($data as $i => $d)
    <tr>
        <td>{{ $i+1 }}</td>
        <td>{{ $d->tanggal_penilaian }}</td>
        <td>{{ number_format($d->skor_total, 2) }}</td>
        <td>{{ $d->catatan }}</td>
        <td>
            @if($d->foto)
                <img src="{{ public_path('storage/'.$d->foto) }}" class="foto">
            @else
                -
            @endif
        </td>
    </tr>
    @endforeach
</table>

<br><br><br>

<p style="text-align:right;">
    Mengetahui,<br><br><br><br>
    (__________________________)
</p>

</body>
</html>
