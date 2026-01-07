<!DOCTYPE html>
<html>
<head>
    <title>Tambah Hewan</title>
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

        input, select {
            width: 100%;
            padding: 8px;
            margin-top: 4px;
            border-radius: 6px;
            border: 1px solid #ccc;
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
    </style>
</head>
<body>

<div class="card">
    <h3>Tambah Hewan</h3>

    <form action="{{ route('hewan.store') }}" method="POST">
        @csrf

        <label>Nama Hewan</label>
        <input type="text" name="nama" required>

        <label>Spesies</label>
        <select name="spesies" required>
            <option value="Dog">Anjing</option>
            <option value="Cat">Kucing</option>
            <option value="Bird">Kelinci</option>
            <option value="Fish">Kura-kura</option>
        </select>

        <label>Jenis</label>
        <input type="text" name="jenis">

        <label>Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir">

        <label>Jenis Kelamin</label>
        <select name="jenis_kelamin" required>
            <option value="Male">Jantan</option>
            <option value="Female">Betina</option>
        </select>

        <button type="submit">💾 Simpan Hewan</button>
    </form>
</div>

</body>
</html>
