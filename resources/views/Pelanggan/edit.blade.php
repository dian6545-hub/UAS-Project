<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pelanggan - PetShop</title>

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

        input, textarea {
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
    <h2>✏️ Edit Pelanggan</h2>

    <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST">
    @csrf
    @method('PUT')

    <!-- Nama -->
    <label>Nama</label>
    <input type="text" name="nama"
           value="{{ $pelanggan->nama }}" required>

    <!-- Email -->
    <label>Email</label>
    <input type="email" name="email"
           value="{{ $pelanggan->email }}" required>

    <!-- No HP -->
    <label>No HP</label>
    <input type="text"
           name="nomor_telepon"
           value="{{ old('nomor_telepon', $pelanggan->nomor_telepon ?? '') }}">
    
    <!-- Alamat -->
    <label>Alamat</label>
    <textarea name="alamat" required>{{ $pelanggan->alamat }}</textarea>

    <button type="submit">Update</button>
</form>

    <a href="{{ route('pelanggan.index') }}">← Kembali</a>

    <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="nama" value="{{ $pelanggan->nama }}" required>
    <input type="email" name="email" value="{{ $pelanggan->email }}" required>
    <input type="text" name="nomor_telepon" value="{{ $pelanggan->nomor_telepon }}">
    <textarea name="alamat">{{ $pelanggan->alamat }}</textarea>

    <button type="submit">Update</button>
</form>

</div>

</body>
</html>
