<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
</head>
<body>

{{-- NOTIFIKASI --}}
@if(session('success'))
    <div style="background:#c8f7c5;padding:10px;margin-bottom:10px;">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div style="background:#ffd2d2;padding:10px;margin-bottom:10px;">
        {{ session('error') }}
    </div>
@endif

<h3>Halo, Admin {{ auth()->user()->name }}!</h3>

<a href="/admin/users"><button>Manajemen Akun</button></a>
<a href="/admin/histori"><button>Histori</button></a>
<a href="/logout" onclick="return confirm('Yakin mau logout?')">
    <button>Logout</button>
</a>

<br><br>

<form method="GET" action="/admin">
    <input type="text" name="cari" placeholder="Cari Nama / NIS" value="{{ $keyword ?? '' }}">
    <button type="submit">Cari</button>
</form>

<table border="1" width="100%" cellpadding="5">
<tr>
    <th>No</th>
    <th>Tanggal</th>
    <th>Nama (NIS)</th>
    <th>Judul</th>
    <th>Foto</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

@foreach($aspirasi as $i => $a)
<tr>
    <td>{{ $i+1 }}</td>
    <td>{{ $a->created_at->format('d-m-Y') }}</td>
    <td>{{ $a->user->name }} ({{ $a->user->nis }})</td>
    <td>{{ $a->title }}</td>

    <td>
        @if($a->photo)
            <img src="{{ asset('storage/' . $a->photo) }}" width="120">
        @else
            Tidak ada foto
        @endif
    </td>

    <td>{{ $a->status }}</td>
    <td>
        <form method="post" action="/admin/update-status/{{ $a->id }}">
            @csrf
            <select name="status">
                <option value="dikirim" {{ $a->status=='dikirim'?'selected':'' }}>Dikirim</option>
                <option value="diproses" {{ $a->status=='diproses'?'selected':'' }}>Diproses</option>
                <option value="selesai" {{ $a->status=='selesai'?'selected':'' }}>Selesai</option>
            </select>
            <button>Update</button>
        </form>
    </td>
</tr>

<tr>
<td colspan="7">
    <b>Komentar:</b><br>
    @foreach($a->responses as $r)
        <p>- {{ $r->user->name }}: {{ $r->pesan }}</p>
    @endforeach

    @if($a->status != 'selesai')
        <form method="post" action="/admin/komentar/{{ $a->id }}">
            @csrf
            <input type="text" name="pesan" placeholder="Balas siswa..." required>
            <button>Kirim</button>
        </form>
    @else
        <i>Komentar ditutup</i>
    @endif
</td>
</tr>
@endforeach
</table>

</body>
</html>
