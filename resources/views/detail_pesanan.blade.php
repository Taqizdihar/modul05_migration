<!DOCTYPE html>
<html>
<head><title>Detail Pesanan</title></head>
<body>
<h2>Detail Pesanan</h2>
<table border="1" cellpadding="5">
<tr><th>ID</th><th>ID Pesanan</th><th>Produk</th><th>Jumlah</th><th>Subtotal</th></tr>
@foreach($details as $d)
<tr>
<td>{{ $d->id }}</td>
<td>{{ $d->pesanan_id }}</td>
<td>{{ $d->produk->nama ?? '-' }}</td>
<td>{{ $d->jumlah }}</td>
<td>{{ $d->subtotal }}</td>
</tr>
@endforeach
</table>
</body>
</html>
