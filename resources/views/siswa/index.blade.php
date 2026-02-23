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

<h3>Halo, Siswa {{ auth()->user()->name }}!</h3>

<a href="/logout" onclick="return confirm('Yakin mau logout?')">
    <button>Logout</button>
</a>

<a href="/siswa/create">
    <button>+ Aspirasi Baru</button>
</a>

<br><br>

<table border="1" cellpadding="2">
<tr>
    <th>No</th>
    <th>Tanggal</th>
    <th>Judul</th>
    <th>Status</th>
    <th>Detail</th>
</tr>

@foreach($aspirasi as $i => $a)
<tr>
    <td>{{ $i + 1 }}</td>
    <td>{{ $a->created_at->format('d-m-Y') }}</td>
    <td>{{ $a->title }}</td>
    <td>{{ $a->status }}</td>
    <td>
        {{ $a->desc }} 
        <br><br>

        <b>Komentar:</b><br>
        @forelse($a->responses as $r)
            <p>- {{ $r->user->name }}: {{ $r->pesan }}</p>
        @empty
            <i>Belum ada komentar</i>
        @endforelse

        <br>

        @if($a->status != 'selesai')
            <form method="post" action="/siswa/komentar/{{ $a->id }}">
                @csrf
                <input 
                    type="text" 
                    name="pesan" 
                    placeholder="Balas admin..." 
                    required
                >
                <button type="submit">Kirim</button>
            </form>
        @else
            <i>Komentar ditutup</i>
        @endif
    </td>
</tr>
@endforeach
</table>
