<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Transaksi - PetShop</title>

    <style>
        body {
            font-family: "Segoe UI", sans-serif;
            background: #ffeef5;
            padding: 30px;
        }

        .card {
            background: #fff;
            max-width: 500px;
            margin: auto;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        h2 {
            text-align: center;
            color: #d45b8c;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-top: 12px;
            font-weight: 600;
        }

        input, select, textarea {
            width: 100%;
            padding: 8px;
            margin-top: 4px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        button {
            margin-top: 20px;
            width: 100%;
            background: #f29fbe;
            border: none;
            padding: 10px;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
        }

        button:hover {
            background: #e88ea9;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #d45b8c;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>✏️ Edit Transaksi</h2>

    <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
    @csrf
    @method('PUT')

    <!-- SIMPAN pelanggan_id (tidak terlihat) -->
    <input type="hidden" name="pelanggan_id" value="{{ $transaksi->pelanggan_id }}">

    <!-- Tanggal -->
    <label>Tanggal Transaksi</label>
    <input type="date" name="tanggal"
           value="{{ $transaksi->tanggal }}" required>

    <!-- Total -->
    <label>Total Harga</label>
    <input type="number" name="total"
           value="{{ $transaksi->total }}" required>

    <!-- Status -->
    <label>Status</label>
    <select name="status" required>
        <option value="pending" {{ $transaksi->status == 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="selesai" {{ $transaksi->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
        <option value="batal" {{ $transaksi->status == 'batal' ? 'selected' : '' }}>Batal</option>
    </select>

    <button type="submit">Update Transaksi</button>
</form>

    <a href="{{ route('transaksi.index') }}">← Kembali</a>
</div>

</body>
</html>
