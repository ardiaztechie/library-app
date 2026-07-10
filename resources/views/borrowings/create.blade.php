<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peminjaman</title>
</head>

<body>
    <h1>Tambah Transaksi Peminjaman</h1>

    <form action="{{ route('borrowings.store') }}" method="POST">
        @csrf
        <div>
            <label for="borrower_id">Pilih Peminjam:</label>
            <select name="borrower_id" id="borrower_id" required>
                <option value="">-- Pilih Nama --</option>
                @foreach($borrowers as $borrower)
                <option value="{{ $borrower->id }}">{{ $borrower->name }}</option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label for="book_id">Pilih Buku:</label>
            <select name="book_id" id="book_id" required>
                <option value="">-- Pilih Judul Buku --</option>
                @foreach($books as $book)
                <option value="{{ $book->id }}">{{ $book->title }}</option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label for="borrow_date">Tanggal Pinjam:</label>
            <input type="date" name="borrow_date" id="borrow_date" required>
        </div>

        <br>

        <button type="submit">Simpan Transaksi</button>
        <a href="{{ route('borrowings.index') }}">Batal</a>
    </form>
</body>

</html>