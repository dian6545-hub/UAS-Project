<!DOCTYPE html>
<html>
<head>
    <title>Tambah Transaksi - PetShop</title>

    <style>
        body {
            font-family: "Segoe UI", sans-serif;
            background: #ffeef5;
            padding: 30px;
        }

        .container {
            background: white;
            max-width: 500px;
            margin: auto;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.08);
        }

        h2 {
            text-align: center;
            color: #d45b8c;
        }

        label {
            font-weight: 600;
            margin-top: 12px;
            display: block;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 8px;
            border: 1px solid #f2b7cd;
        }

        button {
            width: 100%;
            margin-top: 20px;
            padding: 12px;
            background: #f7b6cf;
            border: none;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
        }
        
    </style>
</head>

<body>

<div class="container">
    <h2>🐾 Tambah Transaksi</h2>

    <form action="{{ route('transaksi.store') }}" method="POST">
        @csrf

        <label>Pelanggan</label>
        <select name="pelanggan_id" required>
            <option value="">-- Pilih Pelanggan --</option>
            @foreach ($pelanggans as $p)
                <option value="{{ $p->id }}">{{ $p->nama }}</option>
            @endforeach
        </select>

        <label>Nama Produk</label>
        <input type="text" name="nama_produk" required>

        <label>Harga</label>
        <input type="number" name="harga" required>

        <label>Qty</label>
        <input type="number" name="qty" required>

        <button type="submit">💾 Simpan Transaksi</button>
    </form>
</div>

</body>
</html>
