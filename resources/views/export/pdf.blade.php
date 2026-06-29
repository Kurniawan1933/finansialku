<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<style>

body{
    font-family: DejaVu Sans;
    font-size:12px;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

table,th,td{
    border:1px solid #000;
}

th,td{
    padding:8px;
}

h2,h4{
    text-align:center;
}

</style>

</head>

<body>

<h2>

LAPORAN KEUANGAN

</h2>

<h4>

FinansialKu

</h4>

<table>

<tr>

<td>Total Pemasukan</td>

<td>

Rp {{ number_format($totalPemasukan,0,',','.') }}

</td>

</tr>

<tr>

<td>Total Pengeluaran</td>

<td>

Rp {{ number_format($totalPengeluaran,0,',','.') }}

</td>

</tr>

<tr>

<td>Saldo</td>

<td>

Rp {{ number_format($saldo,0,',','.') }}

</td>

</tr>

</table>

<table>

<thead>

<tr>

<th>Tanggal</th>

<th>Jenis</th>

<th>Kategori</th>

<th>Nominal</th>

<th>Keterangan</th>

</tr>

</thead>

<tbody>

@foreach($transaksi as $item)

<tr>

<td>{{ $item->tanggal }}</td>

<td>{{ $item->jenis }}</td>

<td>{{ $item->kategori->nama }}</td>

<td>

Rp {{ number_format($item->nominal,0,',','.') }}

</td>

<td>{{ $item->keterangan }}</td>

</tr>

@endforeach

</tbody>

</table>

</body>

</html>