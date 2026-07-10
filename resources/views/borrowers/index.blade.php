<!DOCTYPE html>
<html>

<head>
    <title>Daftar Peminjam</title>
</head>

<body>
    <h1>Daftar Peminjam</h1>
    <a href="{{ route('borrowers.create') }}">Tambah Peminjam Baru</a>
    <table border="1" style="margin-top: 10px;">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($borrowers as $borrower)
            <tr>
                <td>{{ $borrower->name }}</td>
                <td>{{ $borrower->email }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>