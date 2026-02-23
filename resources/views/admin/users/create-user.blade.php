<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pengguna</title>
</head>
<body>

<h2>Tambah Pengguna</h2>

<a href="/admin/users">← Kembali</a>
<br><br>

<form method="post" action="/admin/users">
@csrf

<label>Nama</label><br>
<input type="text" name="name" required><br><br>

<label>Username</label><br>
<input type="text" name="username" required><br><br>

<label>NIS (khusus siswa)</label><br>
<input type="text" name="nis"><br><br>

<label>Password (minimal 8 karakter)</label><br>
<input type="password" name="password" required><br><br>

<label>Role</label><br>
<select name="role">
    <option value="ADMIN">ADMIN</option>
    <option value="SISWA">SISWA</option>
</select><br><br>

<button type="submit">Simpan</button>

</form>

</body>
</html>