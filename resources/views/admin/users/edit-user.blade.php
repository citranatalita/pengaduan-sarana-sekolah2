<h3>Edit Akun Siswa</h3>

<a href="/admin/users">← Kembali</a>
<br><br>

<form action="/admin/users/{{ $user->id }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nama</label><br>
    <input type="text" name="name" value="{{ $user->name }}" required>
    <br><br>

    <label>Username</label><br>
    <input type="text" name="username" value="{{ $user->username }}" required>
    <br><br>

    <label>Role</label><br>
    <select name="role">
        <option value="siswa" {{ $user->role == 'siswa' ? 'selected' : '' }}>Siswa</option>
        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
    </select>
    <br><br>

    <button type="submit">Simpan Perubahan</button>
</form>
