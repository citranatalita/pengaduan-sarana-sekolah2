<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Akun</title>
</head>
<body>

<h2>Manajemen Akun</h2>

<a href="/admin">← Kembali ke Dashboard</a>
<br><br>

{{-- NOTIFIKASI --}}
@if(session('success'))
    <div style="padding:10px; background:#d4edda; color:#155724; width:fit-content; margin-bottom:10px;">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div style="padding:10px; background:#f8d7da; color:#721c24; width:fit-content; margin-bottom:10px;">
        {{ session('error') }}
    </div>
@endif

<a href="/admin/users/create">
    <button>+ Tambah Pengguna</button>
</a>

<br><br>

<table border="1" cellpadding="10">
<tr>
    <th>NO</th>
    <th>NAMA</th>
    <th>USERNAME</th>
    <th>ROLE</th>
    <th>AKSI</th>
</tr>

@foreach($users as $i => $u)
<tr>
    <td>{{ $i+1 }}</td>
    <td>{{ $u->name }}</td>
    <td>{{ $u->username }}</td>
    <td>{{ $u->role }}</td>
    <td>
        <a href="/admin/users/{{ $u->id }}/edit">
            <button>Edit</button>
        </a>

        @if($u->id != auth()->id())
        <form action="/admin/users/{{ $u->id }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button onclick="return confirm('Yakin hapus akun ini?')">Hapus</button>
        </form>
        @endif
    </td>
</tr>
@endforeach

</table>

</body>
</html>
