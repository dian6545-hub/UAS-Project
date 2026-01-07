<!DOCTYPE html>
<html>
<head>
    <title>Data Pelanggan - PetShop</title>

    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background-color: #ffeef5; 
            margin: 0;
            padding: 20px;
            color: #444;
        }

        h1, h3 {
            color: #d45b8c;
        }

        a {
            color: #d45b8c;
            text-decoration: none;
            font-weight: 600;
        }

        a:hover {
            text-decoration: underline;
        }

        .container {
            background: white;
            padding: 20px;
            border-radius: 12px;
            width: 90%;
            max-width: 900px;
            margin: auto;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.05);
        }

        .btn-add {
            display: inline-block;
            background: #f7b6cf;
            padding: 8px 14px;
            border-radius: 8px;
            color: #5a2c3e;
            margin-bottom: 12px;
            transition: 0.2s;
        }

        .btn-add:hover {
            background: #f29fbe;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.05);
            margin-top: 10px;
        }

        th {
            background: #f7c8d9;
            padding: 12px;
            color: #4a2a35;
            font-weight: bold;
            text-align: left;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #f3dbe4;
        }

        .btn-edit {
            background: #fce0eb;
            padding: 6px 12px;
            border-radius: 6px;
            color: #a34d6c;
            margin-right: 5px;
        }

        .btn-edit:hover {
            background: #f7c8d9;
        }

        .btn-delete {
            background: #f6b0c5;
            padding: 6px 12px;
            border-radius: 6px;
            color: white;
        }

        .btn-delete:hover {
            background: #e88ea9;
        }
    </style>
</head>

<body>

    <div class="container">
        
        <h1 style="display: flex; align-items: center; gap: 10px;">
    <img src="https://cdn-icons-png.flaticon.com/512/616/616408.png" 
         alt="logo kucing" 
         style="width: 40px; height: 40px;">
    PetShop App
</h1>

        <h3>Data Pelanggan</h3>

        <a class="btn-add" href="/pelanggan/create">+ Tambah Pelanggan</a>

<table border="1" cellpadding="10">
    <tr>
        <th>Nama</th>
        <th>Email</th>
        <th>No HP</th>
        <th>Alamat</th>
        <th>Aksi</th>
    </tr>

    @foreach ($pelanggan as $p)
    <tr>
        <td>{{ $p->nama }}</td>
        <td>{{ $p->email }}</td>
        <td>{{ $p->nomor_telepon }}</td>
        <td>{{ $p->alamat }}</td>
        <td>
            <a href="{{ route('pelanggan.edit', $p->id) }}">Edit</a>

            <form action="{{ route('pelanggan.destroy', $p->id) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Hapus data?')">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>


    </div>

</body>
</html>
