<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Peminjaman</title>
</head>

<body>
    <h1>Daftar Transaksi Peminjaman</h1>

    <a href="{{ route('borrowings.create') }}">Tambah Transaksi Baru</a>

    <table border="1" style="margin-top: 10px; width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th>ID Transaksi</th>
                <th>Nama Peminjam</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($borrowings as $borrowing)
            <tr>
                <td>{{ $borrowing->id }}</td>
                <td>Peminjam ID: {{ $borrowing->borrower_id }}</td>
                <td>Buku ID: {{ $borrowing->book_id }}</td>
                <td>{{ $borrowing->borrow_date }}</td>
            </tr>
            @endforeach

            @if($borrowings->isEmpty())
            <tr>
                <td colspan="4" style="text-align: center;">Belum ada data peminjaman.</td>
            </tr>
            @endif
        </tbody>
    </table>

    <br>
    <a href="{{ route('books.index') }}">Kembali ke Daftar Buku</a>
</body>

</html>