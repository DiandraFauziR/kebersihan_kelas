<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; font-size:12px; }
        table { width:100%; border-collapse: collapse; margin-top:10px; }
        th, td { border:1px solid #000; padding:5px; }
        th { background:#eee; }
        .header { text-align:center; }
        img { width:70px; }
    </style>
</head>
<body>

<div class="header">
    <img src="{{ public_path('logo.png') }}">
    <h2>LAPORAN PENILAIAN KEBERSIHAN</h2>
    <p>Periode: {{ $dari }} s/d {{ $sampai }}</p>
    <p>Tanggal Cetak: {{ date('d-m-Y') }}</p>
</div>

<h3>Ranking Kelas</h3>
<table>
<tr>
    <th>Peringkat</th>
    <th>Kelas</th>
    <th>Rata-rata</th>
</tr>
@foreach($ranking as $i => $r)
<tr>
    <td>{{ $i+1 }}</td>
    <td>{{ $r->kelas->nama_kelas }}</td>
    <td>{{ number_format($r->rata_rata,2) }}</td>
</tr>
@endforeach
</table>

<h3>Detail Penilaian</h3>
<table>
<tr>
    <th>No</th>
    <th>Kelas</th>
    <th>Tanggal</th>
    <th>Total</th>
    <th>Foto</th>
</tr>
@foreach($data as $i => $d)
<tr>
    <td>{{ $i+1 }}</td>
    <td>{{ $d->kelas->nama_kelas }}</td>
    <td>{{ $d->tanggal_penilaian }}</td>
    <td>{{ number_format($d->skor_total,2) }}</td>
    <td>
        @if($d->foto)
            <img src="{{ public_path('storage/'.$d->foto) }}">
        @endif
    </td>
</tr>
@endforeach
</table>

<br><br>
<p style="text-align:right;">
    Mengetahui,<br><br><br>
    (___________________)
</p>

</body>
</html>
