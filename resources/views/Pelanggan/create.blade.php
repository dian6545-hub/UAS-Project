<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pelanggan</title>
    <style>
        body {
            font-family: Segoe UI, sans-serif;
            background: #ffeef5;
            padding: 30px;
        }

        .card {
            background: white;
            max-width: 500px;
            margin: auto;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        }

        h3 {
            color: #d45b8c;
            text-align: center;
        }

        label {
            font-weight: 600;
            margin-top: 10px;
            display: block;
        }

        input, textarea {
            width: 100%;
            padding: 8px;
            margin-top: 4px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-family: Segoe UI, sans-serif;
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        button {
            background: #f7b6cf;
            border: none;
            padding: 10px;
            margin-top: 15px;
            width: 100%;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #f39fc1;
        }
    </style>
</head>
<body>

<div class="card">
    <h3>Tambah Pelanggan</h3>

    <form action="{{ route('pelanggan.store') }}" method="POST">
    @csrf

    <div class="form-group">
        <label>Nama</label>
        <input type="text" name="nama" required>
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" required>
    </div>

    <div class="form-group">
        <label>Alamat</label>
        <input type="text" name="alamat" required>
    </div>

     <div>
    <label>No HP</label>
    <input type="text"
           name="nomor_telepon"
           value="{{ old('nomor_telepon', $pelanggan->nomor_telepon ?? '') }}">
    </div>

    <button type="submit">💾 Simpan Pelanggan</button>
</form>

</div>

</body>
</html>
