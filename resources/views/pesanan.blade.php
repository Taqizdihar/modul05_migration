<!DOCTYPE html>
<html>
<head><title>Data Pesanan</title></head>
<body>
<h2>Daftar Pesanan</h2>
<table border="1" cellpadding="5">
<tr><th>ID</th><th>Nama Pelanggan</th><th>Tanggal</th><th>Total</th></tr>
@foreach($pesanans as $ps)
<tr>
<td>{{ $ps->id }}</td>
<td>{{ $ps->pelanggan->nama ?? '-' }}</td>
<td>{{ $ps->tanggal_pesan }}</td>
<td>{{ $ps->total_harga }}</td>
</tr>
@endforeach
</table>
</body>
</html>
