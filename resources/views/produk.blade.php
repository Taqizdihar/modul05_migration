<!DOCTYPE html>
<html>
<head><title>Data Produk</title></head>
<body>
<h2>Daftar Produk</h2>
<table border="1" cellpadding="5">
<tr><th>ID</th><th>Nama</th><th>Harga</th><th>Stok</th></tr>
@foreach($produks as $p)
<tr>
<td>{{ $p->id }}</td>
<td>{{ $p->nama }}</td>
<td>{{ $p->harga }}</td>
<td>{{ $p->stok }}</td>
</tr>
@endforeach
</table>
</body>
</html>
