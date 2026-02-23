<h3>Form Tambah Aspirasi</h3>

<form action="/siswa" method="POST" enctype="multipart/form-data">
    @csrf

    <div>
        <label>Judul Aspirasi</label><br>
        <input type="text" name="title">
    </div>

    <br>

    <div>
        <label>Isi Aspirasi</label><br>
        <textarea name="desc" rows="4"></textarea>
    </div>

    <br>

    <div>
        <label>Kategori</label><br>
        <select name="kategori_id">
            <option value="">Pilih salah satu</option>
            @foreach ($kategori as $k)
                <option value="{{ $k->id }}">{{ $k->ket_kategori }}</option>
            @endforeach
        </select>
    </div>

    <br>

    <div>
        <label>Upload Foto (jika ada)</label><br>
        <input type="file" name="photo">
    </div>

    <br>

    <button type="submit">Kirim Aspirasi</button>
</form>

<br>
<a href="/siswa">Kembali ke daftar</a>
