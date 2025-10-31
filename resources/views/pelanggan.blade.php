<!DOCTYPE html>
<html>
<head><title>Data Pelanggan</title></head>
<body>
<h2>Daftar Pelanggan</h2>
<table border="1" cellpadding="5">
<tr><th>ID</th><th>Nama</th><th>Email</th><th>Alamat</th></tr>
@foreach($pelanggans as $p)
<tr>
<td>{{ $p->id }}</td>
<td>{{ $p->nama }}</td>
<td>{{ $p->email }}</td>
<td>{{ $p->alamat }}</td>
</tr>
@endforeach
</table>
</body>
</html>
