<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Histori Aspirasi</title>
</head>
<body>

<h3>Histori Aspirasi (Selesai)</h3>

<a href="/admin">← Kembali ke Dashboard</a>
<br><br>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Nama (NIS)</th>
    <th>Judul</th>
    <th>Tanggal Selesai</th>
</tr>

@foreach($aspirasi as $i => $a)
<tr>
    <td>{{ $i + 1 }}</td>

    <td>
        @if($a->user)
            {{ $a->user->name }} ({{ $a->user->nis }})
        @else
            <i>Akun siswa sudah dihapus</i>
        @endif
    </td>

    <td>{{ $a->title }}</td>
    <td>{{ $a->updated_at->format('d-m-Y H:i') }}</td>
</tr>
@endforeach

</table>

</body>
</html>
