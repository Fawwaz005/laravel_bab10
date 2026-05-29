<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Produk</title>
</head>
<body style="font-family: sans-serif; padding: 20px;">
    <h1>Master Data Produk</h1>

    <a href="{{ route('products.create') }}" style="background: green; color: white; padding: 10px; text-decoration: none; border-radius: 5px;">+ Tambah Produk Baru</a>
    
    <br><br>

    <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #eee;">
                <th>ID</th>
                <th>Nama Barang</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->name }}</td>
                    <td>Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                    <td>
                        <form action="{{ route('products.destroy', $p->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background: red; color: white; border: none; padding: 5px 10px; cursor: pointer;">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center;">Belum ada data produk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>