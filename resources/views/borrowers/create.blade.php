<!DOCTYPE html>
<html>

<head>
    <title>Tambah Peminjam</title>
</head>

<body>
    <h1>Tambah Peminjam Baru</h1>
    <form action="{{ route('borrowers.store') }}" method="POST">
        @csrf
        <div>
            <label>Nama:</label>
            <input type="text" name="name" required>
        </div>
        <div>
            <label>Email:</label>
            <input type="email" name="email" required>
        </div>
        <button type="submit">Simpan</button>
    </form>
</body>

</html>